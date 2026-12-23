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

class Grade8BiologyScoreImportForm extends Model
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
     * @return array{processed: int, matched: int, unmatched: int}|null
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
            Yii::warning('Unable to open uploaded biology score DBF file: ' . $exception->getMessage(), __METHOD__);
            return null;
        }

        $columns = [];
        foreach (array_keys($table->getColumns()) as $column) {
            $columns[strtolower($column)] = $column;
        }

        $scoreField = $this->scoreField();
        $missingColumns = array_diff(['bmh', 'zkzh', $scoreField], array_keys($columns));
        if ($missingColumns !== []) {
            $table->close();
            $this->addError(
                'dbfFile',
                'DBF 文件缺少必需字段：' . implode('、', $missingColumns) . '。',
            );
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
                $row = $this->readRow($record, $columns);
                if ($row === null) {
                    $transaction->rollBack();
                    $this->addError(
                        'dbfFile',
                        "第 {$recordNumber} 条记录的报名号、准考证号或{$this->scoreLabel()}成绩无效，未导入任何数据。",
                    );
                    return null;
                }

                $registrationRows = (new Query())
                    ->select(['id', 'bz'])
                    ->from('{{%zk_xuekao}}')
                    ->where([
                        'zkzh' => $row['zkzh'],
                        'bmYear' => (int) $this->bmYear,
                    ])
                    ->all();

                if ($registrationRows === []) {
                    $unmatched++;
                } else {
                    foreach ($registrationRows as $registrationRow) {
                        $attributes = [$scoreField => $row[$scoreField]];
                        if ($row['bz'] !== '') {
                            $existingNote = (string) ($registrationRow['bz'] ?? '');
                            $scoreNote = $this->scoreLabel() . $row['bz'];
                            $attributes['bz'] = trim($existingNote) === ''
                                ? $scoreNote
                                : $existingNote . '；' . $scoreNote;
                            if (mb_strlen($attributes['bz']) > 255) {
                                $transaction->rollBack();
                                $this->addError(
                                    'dbfFile',
                                    "第 {$recordNumber} 条记录追加备注后超过字段长度限制，未导入任何数据。",
                                );
                                return null;
                            }
                        }

                        Yii::$app->db->createCommand()->update(
                            '{{%zk_xuekao}}',
                            $attributes,
                            ['id' => $registrationRow['id']],
                        )->execute();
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
            return [
                'processed' => $processed,
                'matched' => $matched,
                'unmatched' => $unmatched,
            ];
        } catch (DbException $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::error('Biology score DBF import failed: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '导入失败，数据库未保存本次导入的数据。');
            return null;
        } catch (\Throwable $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::warning('Unable to read uploaded biology score DBF record: ' . $exception->getMessage(), __METHOD__);
            $this->addError('dbfFile', '读取 DBF 文件时发生错误，未导入任何数据。');
            return null;
        } finally {
            $table->close();
        }
    }

    /**
     * @param array<string, string> $columns
     * @return array<string, string>|null
     */
    private function readRow(RecordInterface $record, array $columns): array|null
    {
        $row = [];
        foreach (['bmh', 'zkzh'] as $name) {
            $value = $this->readString($record, $columns[$name]);
            if ($value === null || $value === '' || mb_strlen($value) > 12) {
                return null;
            }
            $row[$name] = $value;
        }

        $scoreField = $this->scoreField();
        $score = $this->readString($record, $columns[$scoreField]);
        if (
            $score === null
            || !preg_match('/^\d{1,3}(?:\.\d{1,2})?$/', $score)
            || (float) $score > 999.99
        ) {
            return null;
        }
        $row[$scoreField] = $score;

        $row['bz'] = '';
        if (isset($columns['bz'])) {
            $note = $this->readString($record, $columns['bz'], true);
            if ($note === null || mb_strlen($note) > 255) {
                return null;
            }
            $row['bz'] = $note;
        }

        return $row;
    }

    protected function scoreField(): string
    {
        return 'sw';
    }

    protected function scoreLabel(): string
    {
        return '生物';
    }

    private function readString(RecordInterface $record, string $column, bool $allowEmpty = false): string|null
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
}
