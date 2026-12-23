<?php

declare(strict_types=1);

namespace frontend\models;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Yii;
use yii\base\Model;
use yii\db\Exception as DbException;
use yii\db\Query;
use yii\db\Transaction;
use yii\web\UploadedFile;

class Grade9ScoreImportForm extends Model
{
    public UploadedFile|null $excelFile = null;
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
            [['excelFile', 'bmYear'], 'required'],
            ['excelFile', 'file', 'extensions' => ['xlsx'], 'checkExtensionByMimeType' => false],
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
                static fn (mixed $header): string => is_scalar($header) ? trim((string) $header) : '',
                $rows[0],
            );
            $columnIndexes = array_flip($headers);
            $requiredColumns = array_merge(['zkzh'], self::SCORE_FIELDS);
            $missingColumns = array_diff($requiredColumns, array_keys($columnIndexes));
            if ($missingColumns !== []) {
                $this->addError(
                    'excelFile',
                    'Excel 文件缺少必需列：' . implode('、', $missingColumns) . '。',
                );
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

                $registrationIds = (new Query())
                    ->select('id')
                    ->from('{{%zk}}')
                    ->where([
                        'zkzh' => $row['zkzh'],
                        'bmYear' => (int) $this->bmYear,
                    ])
                    ->column();

                if ($registrationIds === []) {
                    $unmatched++;
                } else {
                    foreach ($registrationIds as $registrationId) {
                        Yii::$app->db->createCommand()->update(
                            '{{%zk}}',
                            $row['scores'],
                            ['id' => $registrationId],
                        )->execute();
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

    private function rollBackTransaction(Transaction|null $transaction): void
    {
        if ($transaction !== null && $transaction->isActive) {
            $transaction->rollBack();
        }
    }

    /**
     * @param list<mixed> $values
     * @param array<string, int> $columnIndexes
     * @return array{zkzh: string, scores: array<string, string>}|null
     */
    private function readRow(array $values, array $columnIndexes): array|null
    {
        $zkzh = $this->cellString($values[$columnIndexes['zkzh']] ?? null);
        if ($zkzh === null || $zkzh === '' || mb_strlen($zkzh) > 12) {
            return null;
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

        return ['zkzh' => $zkzh, 'scores' => $scores];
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
