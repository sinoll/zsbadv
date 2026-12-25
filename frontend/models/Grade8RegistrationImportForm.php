<?php

declare(strict_types=1);

namespace frontend\models;

use Yii;
use XBase\Record\RecordInterface;
use XBase\TableReader;
use yii\base\Model;
use yii\db\Exception as DbException;
use yii\db\Query;
use yii\web\UploadedFile;

class Grade8RegistrationImportForm extends Model
{
    public UploadedFile|null $dbfFile = null;
    public string|int|null $bmYear = null;

    public function rules(): array
    {
        return [
            [['dbfFile', 'bmYear'], 'required'],
            ['dbfFile', 'file', 'extensions' => ['dbf'], 'checkExtensionByMimeType' => false],
            ['bmYear', 'in', 'range' => array_map('strval', range(2019, 2026))],
        ];
    }

    /**
     * Imports the uploaded DBF file as one atomic batch.
     *
     * @return array{imported: int, created: int}|null
     */
    public function import(): array|null
    {
        if (!$this->validate()) {
            return null;
        }

        if (!$this->dbfFile instanceof UploadedFile) {
            $this->addError('dbfFile', '请选择要导入的 DBF 文件。');
            return null;
        }

        try {
            $table = new TableReader($this->dbfFile->tempName);
        } catch (\Exception $exception) {
            $this->addError('dbfFile', '无法读取 DBF 文件，请确认文件格式正确。');
            Yii::warning('Unable to open uploaded DBF file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $columns = [];
        foreach (array_keys($table->getColumns()) as $column) {
            $columns[strtolower(trim($column))] = $column;
        }
        if (!isset($columns['bmh']) && isset($columns['bmxh'])) {
            $columns['bmh'] = $columns['bmxh'];
        }

        $requiredColumns = ['sfzh', 'xm', 'bmh', 'byxxdm'];
        $missingColumns = array_diff($requiredColumns, array_keys($columns));
        if ($missingColumns !== []) {
            $table->close();
            $missingColumns = array_map(
                static fn(string $column): string => $column === 'bmh' ? 'bmh/bmxh' : $column,
                $missingColumns,
            );
            $this->addError(
                'dbfFile',
                'DBF 文件缺少必需字段：' . implode('、', $missingColumns) . '。',
            );
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        $imported = 0;
        $created = 0;
        $recordNumber = 0;

        try {
            while (($record = $table->nextRecord()) !== null) {
                $recordNumber++;
                $row = $this->readRow($record, $columns);
                if ($row === null) {
                    $transaction->rollBack();
                    $this->addError('dbfFile', "第 {$recordNumber} 条记录包含空值或超长字段，未导入任何数据。");
                    return null;
                }

                $studentId = (new Query())
                    ->select('id')
                    ->from('{{%student}}')
                    ->where(['sfzh' => $row['sfzh']])
                    ->scalar();

                if ($studentId === false) {
                    Yii::$app->db->createCommand()->insert('{{%student}}', [
                        'sfzh' => $row['sfzh'],
                        'xm' => $row['xm'],
                    ])->execute();
                    $studentId = Yii::$app->db->getLastInsertID();
                    $created++;
                }

                Yii::$app->db->createCommand()->insert(
                    $this->registrationTable(),
                    $this->registrationAttributes($studentId, $row),
                )->execute();
                $imported++;
            }

            if ($recordNumber === 0) {
                $transaction->rollBack();
                $this->addError('dbfFile', 'DBF 文件中没有可导入的有效记录。');
                return null;
            }

            $transaction->commit();
            return ['imported' => $imported, 'created' => $created];
        } catch (DbException $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::error('DBF registration import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '导入失败，数据库未保存本次导入的数据。请检查报名号、学校代码和数据约束后重试。');
            return null;
        } catch (\Exception $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::warning('Unable to read uploaded DBF record: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '读取 DBF 文件时发生错误，未导入任何数据。');
            return null;
        } finally {
            $table->close();
        }
    }

    protected function registrationTable(): string
    {
        return '{{%zk_xuekao}}';
    }

    /**
     * @param int|string $studentId
     * @param array{sfzh: string, xm: string, bmh: string, school_code: string} $row
     * @return array<string, int|string>
     */
    protected function registrationAttributes(int|string $studentId, array $row): array
    {
        return [
            'stu_id' => $studentId,
            'bmh' => $row['bmh'],
            'school_code' => $row['school_code'],
            'bmYear' => (int) $this->bmYear,
        ];
    }

    /**
     * @param array<string, string> $columns
     * @return array{sfzh: string, xm: string, bmh: string, school_code: string}|null
     */
    private function readRow(RecordInterface $record, array $columns): array|null
    {
        $row = [];
        $columnMap = [
            'sfzh' => 'sfzh',
            'xm' => 'xm',
            'bmh' => 'bmh',
            'school_code' => 'byxxdm',
        ];
        foreach ($columnMap as $name => $sourceColumn) {
            $sourceColumns = [$columns[$sourceColumn]];
            if (
                $name === 'bmh'
                && isset($columns['bmxh'])
                && $columns['bmxh'] !== $columns[$sourceColumn]
            ) {
                $sourceColumns[] = $columns['bmxh'];
            }

            $value = null;
            foreach ($sourceColumns as $candidateColumn) {
                $candidate = $record->get($candidateColumn);
                if (
                    (is_string($candidate) || is_int($candidate) || is_float($candidate))
                    && trim((string) $candidate) !== ''
                ) {
                    $value = $candidate;
                    break;
                }
            }
            if (!is_string($value) && !is_int($value) && !is_float($value)) {
                return null;
            }

            $value = trim((string) $value);
            if ($value !== '' && !mb_check_encoding($value, 'UTF-8')) {
                $value = mb_convert_encoding($value, 'UTF-8', 'CP936');
            }
            if ($value === '') {
                return null;
            }
            $row[$name] = $value;
        }

        if (
            mb_strlen($row['sfzh']) > 18
            || mb_strlen($row['xm']) > 20
            || mb_strlen($row['bmh']) > 12
            || mb_strlen($row['school_code']) > 6
        ) {
            return null;
        }

        return $row;
    }
}
