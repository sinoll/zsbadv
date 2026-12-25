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

    <div class="row g-4">
        <aside class="col-12 col-lg-4" aria-label="学生查询与备选列表">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h1 class="h4 card-title mb-3" id="student-search-heading">学生信息查询</h1>
                    <p class="text-body-secondary small">身份证号精确匹配；姓名支持模糊匹配。两项请选择一项填写。</p>
                    <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['site/index'],
                        'options' => ['class' => 'row g-3'],
                    ]) ?>
                        <div class="col-12">
                            <?= $form->field($model, 'sfzh')
                                ->textInput([
                                    'placeholder' => '请输入完整身份证号',
                                    'autocomplete' => 'off',
                                    'maxlength' => 18,
                                    'aria-label' => '身份证号',
                                ])
                                ->label('身份证号') ?>
                        </div>
                        <div class="col-12">
                            <?= $form->field($model, 'xm')
                                ->textInput([
                                    'placeholder' => '请输入姓名或姓名的一部分',
                                    'autocomplete' => 'off',
                                    'maxlength' => 20,
                                    'aria-label' => '姓名',
                                ])
                                ->label('姓名') ?>
                        </div>
                        <div class="col-12">
                            <?= Html::submitButton('查询', ['class' => 'btn btn-primary w-100']) ?>
                        </div>
                    <?php ActiveForm::end() ?>
                </div>
            </div>

            <?php if ($hasSearched && $students !== []): ?>
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        备选列表（<?= Html::encode((string) $dataProvider->getTotalCount()) ?>）
                    </div>
                    <div class="list-group list-group-flush" aria-label="学生备选列表">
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
                                Html::encode((string) $student['xm']) . '<br><span class="small opacity-75">'
                                    . Html::encode($maskedSfzh) . '</span>',
                                ['site/index', 'StudentHistorySearchForm' => ['sfzh' => $model->sfzh, 'xm' => $model->xm], 'studentId' => $studentId],
                                ['class' => 'list-group-item list-group-item-action' . ($isSelected ? ' active' : ''), 'encode' => false],
                            ) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?= LinkPager::widget(['pagination' => $dataProvider->getPagination(), 'options' => ['class' => 'pagination pagination-sm mt-3 justify-content-center']]) ?>
            <?php endif; ?>
        </aside>

        <section class="col-12 col-lg-8" aria-label="查询结果">

    <?php if ($hasSearched): ?>
        <?php if ($students === []): ?>
            <div class="alert alert-info" role="status">没有找到符合条件的学生。</div>
        <?php else: ?>
            <?php if ($model->xm === '' && $model->sfzh === ''): ?>
                <p class="text-body-secondary">请选择查询条件。</p>
            <?php endif; ?>

            <?php if ($selectedStudent !== null): ?>
                <?php
                $studentId = (int) $selectedStudent['id'];
                $timeline = [];
                foreach ($grade8Histories[$studentId] ?? [] as $history) {
                    $timeline[] = ['stage' => '八年级学业考试', 'kind' => 'g8', 'history' => $history];
                }
                foreach ($grade9Histories[$studentId] ?? [] as $history) {
                    $timeline[] = ['stage' => '九年级中考', 'kind' => 'g9', 'history' => $history];
                }
                usort($timeline, static function (array $a, array $b): int {
                    $stageComparison = strcmp((string) $a['kind'], (string) $b['kind']);
                    if ($stageComparison !== 0) {
                        return $stageComparison;
                    }
                    $yearComparison = (int) $a['history']['bmYear'] <=> (int) $b['history']['bmYear'];
                    return $yearComparison !== 0
                        ? $yearComparison
                        : strcmp((string) $a['history']['bmh'], (string) $b['history']['bmh']);
                });
                ?>
                <article class="card shadow-sm mb-4">
                    <div class="card-header bg-body-tertiary">
                        <h2 class="h5 mb-1 fw-bold"><?= Html::encode((string) $selectedStudent['xm']) ?></h2>
                        <div class="text-body-secondary small">身份证号：<?= Html::encode((string) $selectedStudent['sfzh']) ?></div>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($timeline === []): ?>
                            <p class="text-body-secondary mb-0">暂无考试经历记录。</p>
                        <?php else: ?>
                            <h3 class="h6 text-body-secondary mb-3">初中考试时间线</h3>
                            <div aria-label="初中考试时间线">
                                <?php foreach ($timeline as $index => $item): ?>
                                    <?php
                                    $history = $item['history'];
                                    $fields = $item['kind'] === 'g8' ? $grade8Fields : $grade9Fields;
                                    ?>
                                    <div class="position-relative ps-4 pb-4 <?= $index === count($timeline) - 1 ? '' : 'border-start border-2 border-primary-subtle' ?>">
                                        <span class="position-absolute top-0 start-0 translate-middle rounded-circle bg-primary" style="width:.75rem;height:.75rem;"></span>
                                        <div class="card card-body border-0 bg-body-tertiary">
                                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                                <div>
                                                    <div class="fw-bold"><?= Html::encode((string) $item['stage']) ?></div>
                                                    <div class="small text-body-secondary mt-1">
                                                        <?= Html::encode((string) ($history['school_name'] ?? '')) ?>
                                                    </div>
                                                </div>
                                                <span class="badge text-bg-primary fs-6"><?= Html::encode((string) $history['bmYear']) ?>年</span>
                                            </div>
                                            <dl class="row mb-0 small">
                                                <dt class="col-sm-3 col-4">报名号</dt>
                                                <dd class="col-sm-3 col-8 mb-2"><?= Html::encode((string) $history['bmh']) ?></dd>
                                                <dt class="col-sm-3 col-4">准考证号</dt>
                                                <dd class="col-sm-3 col-8 mb-2"><?= Html::encode((string) ($history['zkzh'] ?? '—')) ?></dd>
                                                <?php foreach ($fields as $field => $label): ?>
                                                    <?php $value = $history[$field] ?? null; ?>
                                                    <dt class="col-sm-3 col-4"><?= Html::encode($label) ?></dt>
                                                    <dd class="col-sm-3 col-8 mb-2"><?= Html::encode($value === null || $value === '' ? '—' : (string) $value) ?></dd>
                                                <?php endforeach; ?>
                                            </dl>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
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

        </section>
    </div>

</div>
