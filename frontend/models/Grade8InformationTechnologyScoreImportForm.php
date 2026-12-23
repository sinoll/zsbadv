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

class Grade8InformationTechnologyScoreImportForm extends Model
{
    public UploadedFile|null $excelFile = null;
    public string|int|null $bmYear = null;

    public function rules(): array
    {
        return [
            [['excelFile', 'bmYear'], 'required'],
            ['excelFile', 'file', 'extensions' => ['xlsx'], 'checkExtensionByMimeType' => false],
            ['bmYear', 'in', 'range' => array_map('strval', range(2019, 2026))],
        ];
    }

    /**
     * @return array{processed: int, matched: int, unmatched: int, studentsCreated: int}|null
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
            Yii::warning('Unable to open information technology score xlsx file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $transaction = null;
        try {
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray(null, true, true, false);
            if ($rows === []) {
                $this->addError('excelFile', 'Excel 文件中没有表头和数据。');
                return null;
            }

            $headers = array_map(
                static fn (mixed $header): string => is_scalar($header) ? trim((string) $header) : '',
                $rows[0],
            );
            $columnIndexes = array_flip($headers);
            $requiredColumns = ['证件号', '考生姓名', '成绩', '省级成绩'];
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
            $studentsCreated = 0;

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
                        "第 {$recordNumber} 行的证件号、考生姓名或成绩无效，未导入任何数据。",
                    );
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
                    $studentsCreated++;
                }

                $registrationIds = (new Query())
                    ->select(['id', 'bz'])
                    ->from('{{%zk_xuekao}}')
                    ->where([
                        'stu_id' => $studentId,
                        'bmYear' => (int) $this->bmYear,
                    ])
                    ->all();

                if ($registrationIds === []) {
                    $unmatched++;
                } else {
                    foreach ($registrationIds as $registrationId) {
                        $attributes = ['xxjs' => $row['provinceScore'] === '缺考' && $row['score'] === '-1'
                            ? '0'
                            : $row['score']];
                        if ($row['provinceScore'] === '缺考' && $row['score'] === '-1') {
                            $existingNote = (string) ($registrationId['bz'] ?? '');
                            $absenceNote = '信息技术缺考';
                            $attributes['bz'] = trim($existingNote) === ''
                                ? $absenceNote
                                : $existingNote . '；' . $absenceNote;
                            if (mb_strlen($attributes['bz']) > 255) {
                                $transaction->rollBack();
                                $this->addError(
                                    'excelFile',
                                    "第 {$recordNumber} 行追加备注后超过字段长度限制，未导入任何数据。",
                                );
                                return null;
                            }
                        }

                        Yii::$app->db->createCommand()->update(
                            '{{%zk_xuekao}}',
                            $attributes,
                            ['id' => $registrationId['id']],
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
                'studentsCreated' => $studentsCreated,
            ];
        } catch (DbException $exception) {
            $this->rollBackTransaction($transaction);
            Yii::error('Information technology score import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('excelFile', '导入失败，数据库未保存本次导入的数据。');
            return null;
        } catch (\Throwable $exception) {
            $this->rollBackTransaction($transaction);
            Yii::warning('Unable to import information technology score xlsx: ' . $exception->getMessage(), __METHOD__);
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
     * @return array{sfzh: string, xm: string, score: string, provinceScore: string}|null
     */
    private function readRow(array $values, array $columnIndexes): array|null
    {
        $row = [];
        foreach (['sfzh' => '证件号', 'xm' => '考生姓名'] as $name => $header) {
            $value = $this->cellString($values[$columnIndexes[$header]] ?? null);
            $maximumLength = $name === 'sfzh' ? 18 : 20;
            if ($value === null || $value === '' || mb_strlen($value) > $maximumLength) {
                return null;
            }
            $row[$name] = $value;
        }

        $score = $this->cellString($values[$columnIndexes['成绩']] ?? null);
        if (
            $score === null
            || (
                $score !== '-1'
                && (
                    !preg_match('/^\d{1,3}(?:\.\d{1,2})?$/', $score)
                    || (float) $score > 999.99
                )
            )
        ) {
            return null;
        }

        $row['score'] = $score;
        $provinceScore = $this->cellString($values[$columnIndexes['省级成绩']] ?? null);
        if ($provinceScore === null) {
            return null;
        }
        $row['provinceScore'] = $provinceScore;
        return $row;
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
