<?php

declare(strict_types=1);

namespace frontend\models;

use PhpOffice\PhpSpreadsheet\IOFactory;
use XBase\Record\RecordInterface;
use XBase\TableReader;
use Yii;
use yii\base\Model;
use yii\db\Exception as DbException;
use yii\db\Query;
use yii\db\Transaction;
use yii\web\UploadedFile;

class Grade9ScoreImportForm extends Model
{
    public UploadedFile|null $excelFile = null;
    public UploadedFile|null $dbfFile = null;
    public string|int|null $bmYear = null;

    private const SCORE_FIELDS = [
        'yw',
        'sx',
        'yy',
        'wlcj',
        'hxcj',
        'ls',
        'df',
        'tyzf',
        'zcj',
    ];

    public function rules(): array
    {
        return [
            [['excelFile', 'dbfFile'], 'safe'],
            [['bmYear'], 'required'],
            ['excelFile', 'file', 'extensions' => ['xlsx'], 'checkExtensionByMimeType' => false],
            ['dbfFile', 'file', 'extensions' => ['dbf'], 'checkExtensionByMimeType' => false],
            ['bmYear', 'in', 'range' => array_map('strval', range(2019, 2026))],
        ];
    }

    /**
     * @return array{processed: int, matched: int, unmatched: int}|null
     */
    public function import(): array|null
    {
        if (!$this->validate()) {
            return null;
        }

        if (!$this->excelFile instanceof UploadedFile && !$this->dbfFile instanceof UploadedFile) {
            $this->addError('excelFile', '请选择要导入的 Excel 或 DBF 文件。');
            return null;
        }

        if ($this->dbfFile instanceof UploadedFile) {
            return $this->importDbf();
        }

        if (!$this->excelFile instanceof UploadedFile) {
            $this->addError('excelFile', '请选择要导入的 Excel 文件。');
            return null;
        }

        try {
            $spreadsheet = IOFactory::load($this->excelFile->tempName);
        } catch (\Throwable $exception) {
            $this->addError('excelFile', '无法读取 Excel 文件，请确认文件格式正确。');
            Yii::warning('Unable to open grade 9 score xlsx file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $transaction = null;
        try {
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);
            if ($rows === []) {
                $this->addError('excelFile', 'Excel 文件中没有表头和数据。');
                return null;
            }

            $headers = array_map(
                static fn (mixed $header): string => is_scalar($header)
                    ? strtolower(trim((string) $header))
                    : '',
                $rows[0],
            );
            $columnIndexes = array_flip($headers);
            foreach ([
                'bmh' => 'bmxh',
                'sfzh' => 'shzh',
                'wlcj' => 'wl',
                'hxcj' => 'hx',
                'df' => 'ddfz',
                'tyzf' => 'ty',
            ] as $standard => $alias) {
                if (!array_key_exists($standard, $columnIndexes) && array_key_exists($alias, $columnIndexes)) {
                    $columnIndexes[$standard] = $columnIndexes[$alias];
                }
            }

            $requiredColumns = self::SCORE_FIELDS;
            $missingColumns = array_diff($requiredColumns, array_keys($columnIndexes));
            if ($missingColumns !== []) {
                $this->addError(
                    'excelFile',
                    'Excel 文件缺少成绩列：' . implode('、', $missingColumns) . '。',
                );
                return null;
            }

            $hasIdentifier = array_key_exists('sfzh', $columnIndexes)
                || array_key_exists('bmh', $columnIndexes)
                || array_key_exists('zkzh', $columnIndexes);
            if (!$hasIdentifier) {
                $this->addError('excelFile', 'Excel 文件缺少匹配列：sfzh/shzh、bmh/bmxh 或 zkzh。');
                return null;
            }

            $transaction = Yii::$app->db->beginTransaction();
            $processed = 0;
            $matched = 0;
            $unmatched = 0;

            foreach (array_slice($rows, 1) as $index => $values) {
                if ($this->isEmptyRow($values)) {
                    continue;
                }

                $row = $this->readRow($values, $columnIndexes);
                $recordNumber = $index + 2;
                if ($row === null) {
                    $transaction->rollBack();
                    $this->addError(
                        'excelFile',
                        "第 {$recordNumber} 行的准考证号或成绩无效，未导入任何数据。",
                    );
                    return null;
                }

                $registrationIds = $this->findGrade9RegistrationIds(
                    $row['sfzh'],
                    $row['bmh'],
                    $row['zkzh'],
                    $row['bmYear'],
                );

                if ($registrationIds === []) {
                    $unmatched++;
                } else {
                    foreach ($registrationIds as $registrationId) {
                        $this->updateGrade9Registration($registrationId, $row['scores'], $row['zkzh']);
                    }
                    $matched++;
                }
                $processed++;
            }

            if ($processed === 0) {
                $transaction->rollBack();
                $this->addError('excelFile', 'Excel 文件中没有可导入的有效数据。');
                return null;
            }

            $transaction->commit();
            return [
                'processed' => $processed,
                'matched' => $matched,
                'unmatched' => $unmatched,
            ];
        } catch (DbException $exception) {
            $this->rollBackTransaction($transaction);
            Yii::error('Grade 9 score import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('excelFile', '导入失败，数据库未保存本次导入的数据。');
            return null;
        } catch (\Throwable $exception) {
            $this->rollBackTransaction($transaction);
            Yii::warning('Unable to import grade 9 score xlsx: ' . $exception->getMessage(), __METHOD__);
            $this->addError('excelFile', '读取 Excel 文件时发生错误，未导入任何数据。');
            return null;
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    private function importDbf(): array|null
    {
        if (!$this->dbfFile instanceof UploadedFile) {
            $this->addError('dbfFile', '请选择要导入的 DBF 文件。');
            return null;
        }

        try {
            $table = new TableReader($this->dbfFile->tempName);
        } catch (\Throwable $exception) {
            $this->addError('dbfFile', '无法读取 DBF 文件，请确认文件格式正确。');
            Yii::warning('Unable to open grade 9 score DBF file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $columns = [];
        foreach (array_keys($table->getColumns()) as $column) {
            $columns[strtolower(trim((string) $column))] = $column;
        }
        if (!isset($columns['bmh']) && isset($columns['bmxh'])) {
            $columns['bmh'] = $columns['bmxh'];
        }
        if (!isset($columns['sfzh']) && isset($columns['shzh'])) {
            $columns['sfzh'] = $columns['shzh'];
        }
        if (!isset($columns['wlcj']) && isset($columns['wl'])) {
            $columns['wlcj'] = $columns['wl'];
        }
        if (!isset($columns['hxcj']) && isset($columns['hx'])) {
            $columns['hxcj'] = $columns['hx'];
        }
        if (!isset($columns['df']) && isset($columns['ddfz'])) {
            $columns['df'] = $columns['ddfz'];
        }
        if (!isset($columns['tyzf']) && isset($columns['ty'])) {
            $columns['tyzf'] = $columns['ty'];
        }

        $availableScoreFields = array_values(array_filter(
            self::SCORE_FIELDS,
            static fn(string $field): bool => isset($columns[$field]),
        ));
        if ($availableScoreFields === []) {
            $table->close();
            $this->addError('dbfFile', 'DBF 文件缺少成绩字段：至少包含一个成绩字段（yw/sx/yy 等）。');
            return null;
        }

        $hasIdentifier = isset($columns['sfzh']) || isset($columns['bmh']) || isset($columns['zkzh']);
        if (!$hasIdentifier) {
            $table->close();
            $this->addError('dbfFile', 'DBF 文件缺少匹配字段：sfzh、bmh/bmxh 或 zkzh。');
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        $processed = 0;
        $matched = 0;
        $unmatched = 0;
        $recordNumber = 0;

        try {
            while (($record = $table->nextRecord()) !== null) {
                $recordNumber++;
                $row = $this->readDbfRow($record, $columns, $availableScoreFields);
                if ($row === null) {
                    $transaction->rollBack();
                    $this->addError('dbfFile', "第 {$recordNumber} 条记录的匹配信息或成绩无效，未导入任何数据。");
                    return null;
                }

                $registrationIds = $this->findGrade9RegistrationIds(
                    $row['sfzh'],
                    $row['bmh'],
                    $row['zkzh'],
                    $row['bmYear'],
                );

                if ($registrationIds === []) {
                    $unmatched++;
                } else {
                    foreach ($registrationIds as $registrationId) {
                        $this->updateGrade9Registration($registrationId, $row['scores'], $row['zkzh']);
                    }
                    $matched++;
                }
                $processed++;
            }

            if ($recordNumber === 0) {
                $transaction->rollBack();
                $this->addError('dbfFile', 'DBF 文件中没有可导入的有效记录。');
                return null;
            }

            $transaction->commit();
            return ['processed' => $processed, 'matched' => $matched, 'unmatched' => $unmatched];
        } catch (DbException $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::error('Grade 9 score DBF import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '导入失败，数据库未保存本次导入的数据。');
            return null;
        } catch (\Throwable $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::warning('Unable to read grade 9 score DBF record: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '读取 DBF 文件时发生错误，未导入任何数据。');
            return null;
        } finally {
            $table->close();
        }
    }

    /**
     * @param array<string, string> $columns
     * @param list<string> $availableScoreFields
     * @return array{sfzh: string, bmh: string, zkzh: string, bmYear: int, scores: array<string, string>}|null
     */
    private function readDbfRow(RecordInterface $record, array $columns, array $availableScoreFields): array|null
    {
        $sfzh = isset($columns['sfzh']) ? $this->recordString($record, $columns['sfzh'], true) : '';
        $bmh = isset($columns['bmh']) ? $this->recordString($record, $columns['bmh'], true) : '';
        $zkzh = isset($columns['zkzh']) ? $this->recordString($record, $columns['zkzh'], true) : '';

        if (
            ($sfzh === null || mb_strlen($sfzh) > 18)
            || ($bmh === null || mb_strlen($bmh) > 12)
            || ($zkzh === null || mb_strlen($zkzh) > 12)
        ) {
            return null;
        }

        $bmYear = (int) $this->bmYear;
        if (isset($columns['bmyear'])) {
            $yearValue = $this->recordString($record, $columns['bmyear'], true);
            if ($yearValue !== null && $yearValue !== '' && ctype_digit($yearValue)) {
                $bmYear = (int) $yearValue;
            }
        }
        if ($bmYear < 2019 || $bmYear > 2026) {
            return null;
        }

        $scores = [];
        foreach ($availableScoreFields as $field) {
            $score = $this->recordString($record, $columns[$field], false);
            $maximum = $field === 'zcj' ? 9999.99 : 999.99;
            if (
                $score === null
                || !preg_match('/^-?\d{1,4}(?:\.\d{1,2})?$/', $score)
                || abs((float) $score) > $maximum
            ) {
                return null;
            }
            $scores[$field] = $score;
        }

        if ($sfzh === '' && $bmh === '' && $zkzh === '') {
            return null;
        }

        return ['sfzh' => $sfzh, 'bmh' => $bmh, 'zkzh' => $zkzh, 'bmYear' => $bmYear, 'scores' => $scores];
    }

    /**
     * @param array<string, string> $scores
     */
    private function updateGrade9Registration(int $registrationId, array $scores, string $uploadedZkzh): void
    {
        $attributes = $scores;
        if ($uploadedZkzh !== '') {
            $localZkzh = (new Query())
                ->select('zkzh')
                ->from('{{%zk}}')
                ->where(['id' => $registrationId])
                ->scalar();
            if ($localZkzh === null || trim((string) $localZkzh) === '') {
                $attributes['zkzh'] = $uploadedZkzh;
            }
        }

        Yii::$app->db->createCommand()->update(
            '{{%zk}}',
            $attributes,
            ['id' => $registrationId],
        )->execute();
    }

    /**
     * @return list<int>
     */
    private function findGrade9RegistrationIds(string $sfzh, string $bmh, string $zkzh, int $bmYear): array
    {
        if ($sfzh !== '') {
            $studentId = (new Query())
                ->select('id')
                ->from('{{%student}}')
                ->where(['sfzh' => $sfzh])
                ->scalar();
            if ($studentId !== false) {
                $ids = (new Query())
                    ->select('id')
                    ->from('{{%zk}}')
                    ->where(['stu_id' => (int) $studentId, 'bmYear' => $bmYear])
                    ->column();
                if ($ids !== []) {
                    return array_map('intval', $ids);
                }
            }
        }

        if ($bmh !== '') {
            $ids = (new Query())
                ->select('id')
                ->from('{{%zk}}')
                ->where(['bmh' => $bmh, 'bmYear' => $bmYear])
                ->column();
            if ($ids !== []) {
                return array_map('intval', $ids);
            }
        }

        if ($zkzh !== '') {
            $ids = (new Query())
                ->select('id')
                ->from('{{%zk}}')
                ->where(['zkzh' => $zkzh, 'bmYear' => $bmYear])
                ->column();
            if ($ids !== []) {
                return array_map('intval', $ids);
            }
        }

        return [];
    }

    private function recordString(RecordInterface $record, string $column, bool $allowEmpty): string|null
    {
        $value = $record->get($column);
        if ($allowEmpty && $value === null) {
            return '';
        }
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return null;
        }
        $value = trim((string) $value);
        if ($value !== '' && !mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'CP936');
        }
        return $value;
    }

    private function rollBackTransaction(Transaction|null $transaction): void
    {
        if ($transaction !== null && $transaction->isActive) {
            $transaction->rollBack();
        }
    }

    /**
     * @param list<mixed> $values
     * @param array<string, int> $columnIndexes
     * @return array{sfzh: string, bmh: string, zkzh: string, bmYear: int, scores: array<string, string>}|null
     */
    private function readRow(array $values, array $columnIndexes): array|null
    {
        $sfzh = array_key_exists('sfzh', $columnIndexes)
            ? ($this->cellString($values[$columnIndexes['sfzh']] ?? null) ?? '')
            : '';
        $bmh = array_key_exists('bmh', $columnIndexes)
            ? ($this->cellString($values[$columnIndexes['bmh']] ?? null) ?? '')
            : '';
        $zkzh = array_key_exists('zkzh', $columnIndexes)
            ? ($this->cellString($values[$columnIndexes['zkzh']] ?? null) ?? '')
            : '';

        if (
            mb_strlen($sfzh) > 18
            || mb_strlen($bmh) > 12
            || mb_strlen($zkzh) > 12
            || ($sfzh === '' && $bmh === '' && $zkzh === '')
        ) {
            return null;
        }

        $bmYear = (int) $this->bmYear;
        if (array_key_exists('bmyear', $columnIndexes)) {
            $yearValue = $this->cellString($values[$columnIndexes['bmyear']] ?? null);
            if ($yearValue !== null && ctype_digit($yearValue)) {
                $bmYear = (int) $yearValue;
            }
        }

        $scores = [];
        foreach (self::SCORE_FIELDS as $field) {
            $score = $this->cellString($values[$columnIndexes[$field]] ?? null);
            $maximum = $field === 'zcj' ? 9999.99 : 999.99;
            if (
                $score === null
                || !preg_match('/^-?\d{1,4}(?:\.\d{1,2})?$/', $score)
                || abs((float) $score) > $maximum
            ) {
                return null;
            }
            $scores[$field] = $score;
        }

        if ($bmYear < 2019 || $bmYear > 2026) {
            return null;
        }

        return [
            'sfzh' => $sfzh,
            'bmh' => $bmh,
            'zkzh' => $zkzh,
            'bmYear' => $bmYear,
            'scores' => $scores,
        ];
    }

    /**
     * @param list<mixed> $values
     */
    private function isEmptyRow(array $values): bool
    {
        foreach ($values as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function cellString(mixed $value): string|null
    {
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return null;
        }

        return trim((string) $value);
    }
}
