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

class ExamVenueImportForm extends Model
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
     * @return array{processed: int, matched: int, created: int, studentsCreated: int}|null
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
        } catch (\Throwable $exception) {
            $this->addError('dbfFile', '无法读取 DBF 文件，请确认文件格式正确。');
            Yii::warning('Unable to open uploaded exam venue DBF file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $columns = [];
        foreach (array_keys($table->getColumns()) as $column) {
            $columns[strtolower(trim($column))] = $column;
        }
        if (!isset($columns['bmh']) && isset($columns['bmxh'])) {
            $columns['bmh'] = $columns['bmxh'];
        }
        if (!isset($columns['sfzh']) && isset($columns['shzh'])) {
            $columns['sfzh'] = $columns['shzh'];
        }

        $missingColumns = array_diff($this->requiredDbfColumns(), array_keys($columns));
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
        $processed = 0;
        $matched = 0;
        $created = 0;
        $studentsCreated = 0;
        $recordNumber = 0;

        try {
            while (($record = $table->nextRecord()) !== null) {
                $recordNumber++;
                $row = $this->readRow($record, $columns);
                if ($row === null) {
                    $transaction->rollBack();
                    $this->addError(
                        'dbfFile',
                        "第 {$recordNumber} 条记录包含空值或超长字段，未导入任何数据。",
                    );
                    return null;
                }

                $identityMode = isset($row['sfzh'], $row['xm'], $row['school_code']);

                $matchingId = (new Query())
                    ->select('id')
                    ->from($this->registrationTable())
                    ->where([
                        'bmh' => $row['bmh'],
                        'bmYear' => (int) $this->bmYear,
                    ])
                    ->scalar();

                if ($matchingId !== false) {
                    Yii::$app->db->createCommand()->update(
                        $this->registrationTable(),
                        $this->venueUpdateAttributes($row),
                        [
                            'bmh' => $row['bmh'],
                            'bmYear' => (int) $this->bmYear,
                        ],
                    )->execute();
                    $matched++;
                } elseif ($identityMode) {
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
                        $studentsCreated++;
                    }

                    Yii::$app->db->createCommand()->insert(
                        $this->registrationTable(),
                        $this->newRegistrationAttributes($studentId, $row),
                    )->execute();
                    $created++;
                }
                $processed++;
            }

            if ($recordNumber === 0) {
                $transaction->rollBack();
                $this->addError('dbfFile', 'DBF 文件中没有可导入的有效记录。');
                return null;
            }

            $transaction->commit();
            return [
                'processed' => $processed,
                'matched' => $matched,
                'created' => $created,
                'studentsCreated' => $studentsCreated,
            ];
        } catch (DbException $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::error('Exam venue DBF import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '导入失败，数据库未保存本次导入的数据，请检查数据后重试。');
            return null;
        } catch (\Throwable $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::warning('Unable to read uploaded exam venue DBF record: ' . $exception->getMessage(), __METHOD__);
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
     * @return list<string>
     */
    protected function requiredDbfColumns(): array
    {
        return ['bmh', 'zkzh'];
    }

    /**
     * @param array{bmh: string, zkzh: string, bkkm: string, sfzh: string, xm: string, school_code: string} $row
     * @return array<string, string>
     */
    protected function venueUpdateAttributes(array $row): array
    {
        return [
            'zkzh' => $row['zkzh'],
            'bz' => $row['bkkm'],
        ];
    }

    /**
     * @param int|string $studentId
     * @param array{bmh: string, zkzh: string, bkkm: string, sfzh: string, xm: string, school_code: string} $row
     * @return array<string, int|string>
     */
    protected function newRegistrationAttributes(int|string $studentId, array $row): array
    {
        return [
            'stu_id' => $studentId,
            'bmh' => $row['bmh'],
            'bmYear' => (int) $this->bmYear,
            'school_code' => $row['school_code'],
            'zkzh' => $row['zkzh'],
            'bz' => $row['bkkm'],
        ];
    }

    /**
     * @param array<string, string> $columns
     * @return array{bmh: string, zkzh: string, bkkm: string, sfzh?: string, xm?: string, school_code?: string}|null
     */
    private function readRow(RecordInterface $record, array $columns): array|null
    {
        $row = [];
        $columnMap = [
            'bmh' => 'bmh',
            'zkzh' => 'zkzh',
        ];
        $identityMode = isset($columns['sfzh'], $columns['xm'], $columns['byxxdm']);
        if ($identityMode) {
            $columnMap['sfzh'] = 'sfzh';
            $columnMap['xm'] = 'xm';
            $columnMap['school_code'] = 'byxxdm';
        }

        $maxLengths = [
            'bmh' => 12,
            'zkzh' => 12,
            'bkkm' => 255,
            'sfzh' => 18,
            'xm' => 20,
            'school_code' => 6,
        ];
        foreach ($columnMap as $name => $columnName) {
            $sourceColumns = [$columns[$columnName]];
            if (
                $name === 'bmh'
                && isset($columns['bmxh'])
                && $columns['bmxh'] !== $columns[$columnName]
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
            if ($value === '' || mb_strlen($value) > $maxLengths[$name]) {
                return null;
            }
            $row[$name] = $value;
        }
        $row['bkkm'] = '';
        if (isset($columns['bkkm'])) {
            $value = $record->get($columns['bkkm']);
            if (!is_string($value) && !is_int($value) && !is_float($value)) {
                return null;
            }

            $value = trim((string) $value);
            if ($value !== '' && !mb_check_encoding($value, 'UTF-8')) {
                $value = mb_convert_encoding($value, 'UTF-8', 'CP936');
            }
            if (mb_strlen($value) > $maxLengths['bkkm']) {
                return null;
            }
            $row['bkkm'] = $value;
        }

        return $row;
    }
}
