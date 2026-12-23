<?php

declare(strict_types=1);

namespace frontend\models;

use yii\data\ActiveDataProvider;
use yii\db\Query;

final class StudentHistorySearchForm extends \yii\base\Model
{
    public string $sfzh = '';
    public string $xm = '';

    public function rules(): array
    {
        return [
            [['sfzh', 'xm'], 'trim'],
            [['sfzh'], 'validateSearchCriteria'],
            [['sfzh'], 'string', 'max' => 18],
            [['xm'], 'string', 'max' => 20],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'sfzh' => '身份证号',
            'xm' => '姓名',
        ];
    }

    public function validateSearchCriteria(): void
    {
        if ($this->sfzh === '' && $this->xm === '') {
            $this->addError('sfzh', '请输入身份证号或姓名。');
        } elseif ($this->sfzh !== '' && $this->xm !== '') {
            $this->addError('xm', '身份证号和姓名请选择一项查询。');
        }
    }

    /**
     * @return ActiveDataProvider<array<string, mixed>>
     */
    public function search(): ActiveDataProvider
    {
        $query = (new Query())
            ->select(['id', 'sfzh', 'xm'])
            ->from('{{%student}}');

        if ($this->sfzh !== '') {
            $query->where(['sfzh' => $this->sfzh]);
        } else {
            $query->where(['like', 'xm', $this->xm]);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => false,
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findStudent(int $studentId): ?array
    {
        $query = (new Query())
            ->select(['id', 'sfzh', 'xm'])
            ->from('{{%student}}')
            ->where(['id' => $studentId]);

        if ($this->sfzh !== '') {
            $query->andWhere(['sfzh' => $this->sfzh]);
        } else {
            $query->andWhere(['like', 'xm', $this->xm]);
        }

        $student = $query->one();

        return is_array($student) ? $student : null;
    }
}
