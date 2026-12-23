<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

$this->title = '学生信息查询';
$this->params['meta_description'] = '学生信息查询平台：面向招生与学生管理场景，提供招生政策、录取结果与学生档案检索。';
$this->params['meta_keywords'] = '学生信息查询,招生政策,录取查询,学生档案';

/** @var frontend\models\StudentHistorySearchForm $model */
/** @var yii\data\ActiveDataProvider|null $dataProvider */
/** @var array<int, array<string, mixed>> $students */
/** @var array<string, mixed>|null $selectedStudent */
/** @var array<int, array<int, array<string, mixed>>> $grade8Histories */
/** @var array<int, array<int, array<string, mixed>>> $grade9Histories */
/** @var bool $hasSearched */
$grade8Fields = [
    'sw' => '生物',
    'dl' => '地理',
    'swsy' => '生物实验',
    'xxjs' => '信息技术',
    'bz' => '备注',
];
$grade9Fields = [
    'yw' => '语文',
    'sx' => '数学',
    'yy' => '英语',
    'wlcj' => '物理',
    'hxcj' => '化学',
    'ls' => '历史',
    'df' => '道法',
    'tyzf' => '体育总分',
    'zcj' => '总成绩',
];

?>
<div class="site-index">

    <section class="card shadow-sm mb-4" aria-labelledby="student-search-heading">
        <div class="card-body p-4">
            <h1 class="h3 card-title mb-3" id="student-search-heading">学生信息查询</h1>
            <p class="text-body-secondary">身份证号精确匹配；姓名支持模糊匹配。两项请选择一项填写。</p>
            <?php $form = ActiveForm::begin([
                'method' => 'get',
                'action' => ['site/index'],
                'options' => ['class' => 'row g-3 align-items-start'],
            ]) ?>
                <div class="col-md-5">
                    <?= $form->field($model, 'sfzh')
                        ->textInput([
                            'placeholder' => '请输入完整身份证号',
                            'autocomplete' => 'off',
                            'maxlength' => 18,
                            'aria-label' => '身份证号',
                        ])
                        ->label('身份证号') ?>
                </div>
                <div class="col-md-5">
                    <?= $form->field($model, 'xm')
                        ->textInput([
                            'placeholder' => '请输入姓名或姓名的一部分',
                            'autocomplete' => 'off',
                            'maxlength' => 20,
                            'aria-label' => '姓名',
                        ])
                        ->label('姓名') ?>
                </div>
                <div class="col-md-2">
                    <?= Html::submitButton('查询', ['class' => 'btn btn-primary w-100']) ?>
                </div>
            <?php ActiveForm::end() ?>
        </div>
    </section>

    <?php if ($hasSearched): ?>
        <?php if ($students === []): ?>
            <div class="alert alert-info" role="status">没有找到符合条件的学生。</div>
        <?php else: ?>
            <p class="text-body-secondary">
                找到 <?= Html::encode((string) $dataProvider->getTotalCount()) ?> 位学生。
            </p>
            <?php if ($model->xm !== ''): ?>
                <div class="list-group mb-4" aria-label="姓名匹配结果">
                    <?php foreach ($students as $student): ?>
                        <?php
                        $studentId = (int) $student['id'];
                        $isSelected = $selectedStudent !== null
                            && $studentId === (int) $selectedStudent['id'];
                        $maskedSfzh = substr((string) $student['sfzh'], 0, 3)
                            . '***********'
                            . substr((string) $student['sfzh'], -4);
                        ?>
                        <?= Html::a(
                            Html::encode((string) $student['xm']) . ' · ' . Html::encode($maskedSfzh),
                            ['site/index', 'StudentHistorySearchForm' => ['xm' => $model->xm], 'studentId' => $studentId],
                            ['class' => 'list-group-item list-group-item-action' . ($isSelected ? ' active' : '')],
                        ) ?>
                    <?php endforeach; ?>
                </div>
                <?= LinkPager::widget([
                    'pagination' => $dataProvider->getPagination(),
                ]) ?>
            <?php endif; ?>

            <?php if ($selectedStudent !== null): ?>
                <?php
                $studentId = (int) $selectedStudent['id'];
                $studentGrade8Histories = $grade8Histories[$studentId] ?? [];
                $studentGrade9Histories = $grade9Histories[$studentId] ?? [];
                ?>
                <article class="card shadow-sm mb-4">
                    <div class="card-header bg-body-tertiary text-center fw-bold">
                        <h2 class="h5 mb-1 fw-bold"><?= Html::encode((string) $selectedStudent['xm']) ?></h2>
                        <div class="text-body-secondary small fw-bold">
                            身份证号：<?= Html::encode((string) $selectedStudent['sfzh']) ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="h5 fw-bold">初中考试经历</h3>

                        <h4 class="h6 mt-3">八年级学业考试</h4>
                        <?php if ($studentGrade8Histories === []): ?>
                            <p class="text-body-secondary">暂无八年级学业考试记录。</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col">考试年份</th>
                                            <th scope="col">学校</th>
                                            <th scope="col">报名号</th>
                                            <th scope="col">准考证号</th>
                                            <?php foreach ($grade8Fields as $label): ?>
                                                <th scope="col"><?= Html::encode($label) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($studentGrade8Histories as $history): ?>
                                            <tr>
                                                <td><?= Html::encode((string) $history['bmYear']) ?></td>
                                                <td><?= Html::encode((string) ($history['school_name'] ?? '')) ?></td>
                                                <td><?= Html::encode((string) $history['bmh']) ?></td>
                                                <td><?= Html::encode((string) ($history['zkzh'] ?? '')) ?></td>
                                                <?php foreach ($grade8Fields as $field => $label): ?>
                                                    <?php $value = $history[$field] ?? null; ?>
                                                    <td><?= Html::encode($value === null || $value === '' ? '—' : (string) $value) ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                        <h4 class="h6 mt-4">九年级中考</h4>
                        <?php if ($studentGrade9Histories === []): ?>
                            <p class="text-body-secondary">暂无九年级中考记录。</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col">考试年份</th>
                                            <th scope="col">学校</th>
                                            <th scope="col">报名号</th>
                                            <th scope="col">准考证号</th>
                                            <?php foreach ($grade9Fields as $label): ?>
                                                <th scope="col"><?= Html::encode($label) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($studentGrade9Histories as $history): ?>
                                            <tr>
                                                <td><?= Html::encode((string) $history['bmYear']) ?></td>
                                                <td><?= Html::encode((string) ($history['school_name'] ?? '')) ?></td>
                                                <td><?= Html::encode((string) $history['bmh']) ?></td>
                                                <td><?= Html::encode((string) ($history['zkzh'] ?? '')) ?></td>
                                                <?php foreach ($grade9Fields as $field => $label): ?>
                                                    <?php $value = $history[$field] ?? null; ?>
                                                    <td><?= Html::encode($value === null || $value === '' ? '—' : (string) $value) ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
                <section class="card shadow-sm mb-4" aria-labelledby="high-school-history-heading">
                    <div class="card-body">
                        <h3 class="h5 fw-bold mb-0" id="high-school-history-heading">高中考试经历</h3>
                        <p class="text-body-secondary mb-0 mt-2">暂无数据。</p>
                    </div>
                </section>
            <?php elseif ($model->sfzh !== ''): ?>
                <div class="alert alert-info" role="status">没有找到符合条件的学生。</div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>

</div>
