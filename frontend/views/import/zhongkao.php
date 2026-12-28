<?php

declare(strict_types=1);

use yii\bootstrap5\Nav;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use frontend\models\ExamVenueImportForm;
use frontend\models\Grade8BiologyScoreImportForm;
use frontend\models\Grade8BiologyExperimentScoreImportForm;
use frontend\models\Grade8GeographyScoreImportForm;
use frontend\models\Grade8InformationTechnologyScoreImportForm;
use frontend\models\Grade9ExamVenueImportForm;
use frontend\models\Grade9RegistrationImportForm;
use frontend\models\Grade8RegistrationImportForm;
use frontend\models\Grade9ScoreImportForm;

/** @var yii\web\View $this */
/** @var array<string, string> $sections */
/** @var string $activeSection */
/** @var Grade8RegistrationImportForm|Grade9RegistrationImportForm|null $form */
/** @var ExamVenueImportForm|Grade9ExamVenueImportForm|null $examVenueForm */
/** @var Grade8BiologyScoreImportForm|null $biologyScoreForm */
/** @var Grade8BiologyExperimentScoreImportForm|null $biologyExperimentScoreForm */
/** @var Grade8GeographyScoreImportForm|null $geographyScoreForm */
/** @var Grade8InformationTechnologyScoreImportForm|null $informationTechnologyScoreForm */
/** @var Grade9ScoreImportForm|null $grade9ScoreForm */

$this->title = '中考数据';
$this->params['breadcrumbs'][] = ['label' => '数据导入', 'url' => ['/import/index']];
$this->params['breadcrumbs'][] = $this->title;
$activeTitle = $sections[$activeSection];
$gradePrefix = str_starts_with($activeSection, 'grade8') ? 'grade8' : 'grade9';
$navItems = [];
foreach ($sections as $section => $label) {
    $navItems[] = [
        'label' => $label,
        'url' => ['/import/zhongkao', 'section' => $section],
        'active' => $section === $activeSection,
    ];
}
?>
<div class="import-zhongkao">
    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row g-4">
        <aside class="col-12 col-md-4 col-lg-3" aria-label="中考数据导入导航">
            <?= Nav::widget([
                'options' => ['class' => 'nav nav-pills flex-column gap-1'],
                'items' => $navItems,
            ]) ?>
        </aside>

        <section class="col-12 col-md-8 col-lg-9" aria-labelledby="import-section-title">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 id="import-section-title" class="h5 mb-3">
                        <?= Html::encode($activeTitle) ?>
                    </h2>
                    <?php if (Yii::$app->session->hasFlash('success')): ?>
                        <div class="alert alert-success" role="status">
                            <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (
                        in_array($activeSection, ['grade8-registration', 'grade9-registration'], true)
                        && $form !== null
                        && $examVenueForm !== null
                    ): ?>
                        <h3 class="h6 mb-2">报名库导入</h3>
                        <p class="text-body-secondary">
                            上传包含 <code>sfzh</code>、<code>xm</code>、<code>bmh</code>、
                            <code>byxxdm</code> 字段的 DBF 文件，并选择报名年份；
                            导入时将 <code>byxxdm</code> 写入本网站的 <code>school_code</code>。
                            已存在的学生将复用学生记录，每条有效记录都会新增一条
                            <?= $activeSection === 'grade8-registration' ? '学考' : '中考' ?> 报名数据。
                        </p>

                        <?php $uploadForm = ActiveForm::begin([
                            'id' => $gradePrefix . '-registration-import-form',
                            'options' => ['enctype' => 'multipart/form-data'],
                        ]); ?>

                        <?= Html::hiddenInput('registrationImport', '1') ?>
                        <?= $uploadForm->field($form, 'dbfFile')->fileInput([
                            'accept' => '.dbf',
                        ])->label('DBF 文件') ?>

                        <?= $uploadForm->field($form, 'bmYear')->dropDownList(
                            array_combine(range(2019, 2026), range(2019, 2026)),
                            ['prompt' => '请选择报名年份'],
                        )->label('报名年份') ?>

                        <?= Html::submitButton('开始导入', ['class' => 'btn btn-primary']) ?>

                        <?php ActiveForm::end(); ?>

                        <hr class="my-4">
                        <div class="border rounded p-3">
                            <h3 class="h6 mb-2">考场库导入</h3>
                            <p class="text-body-secondary">
                                上传包含 <code>bmh</code>、<code>zkzh</code><?= $activeSection === 'grade8-registration' ? '、<code>bkkm</code>' : '' ?> 字段的 DBF 文件；
                                系统优先按报名号和所选报名年份匹配 <?= $activeSection === 'grade8-registration' ? '学考' : '中考' ?> 报名数据并导入准考证号。
                                若文件包含 <code>sfzh/shzh</code>、<code>xm</code> 和 <code>byxxdm</code> 字段，未匹配到报名号时可按身份证号复用或新建学生并新增报名记录；
                                若文件中没有身份证号字段，则仅根据报名号和报名年份匹配已有记录，不新增报名记录。
                            </p>
                            <?php $examVenueUploadForm = ActiveForm::begin([
                                'id' => $gradePrefix . '-exam-venue-import-form',
                                'options' => ['enctype' => 'multipart/form-data'],
                            ]); ?>
                            <?= Html::hiddenInput('examVenueImport', '1') ?>
                            <?= $examVenueUploadForm->field($examVenueForm, 'dbfFile')->fileInput([
                                'accept' => '.dbf',
                            ])->label('DBF 文件') ?>
                            <?= $examVenueUploadForm->field($examVenueForm, 'bmYear')->dropDownList(
                                array_combine(range(2019, 2026), range(2019, 2026)),
                                ['prompt' => '请选择报名年份'],
                            )->label('报名年份') ?>
                            <?= Html::submitButton('开始导入', ['class' => 'btn btn-primary']) ?>
                            <?php ActiveForm::end(); ?>
                        </div>
                    <?php elseif ($activeSection === 'grade8-scores'): ?>
                        <p class="text-body-secondary">
                            生物成绩文件至少包含 <code>sw/swcj</code> 字段；
                            地理成绩文件至少包含 <code>dl/dlcj</code> 字段；
                            系统优先按 <code>sfzh/shzh</code> 匹配学生，再按所选考试年份的 <code>bmYear</code> 和 <code>bmh/bmxh</code> 匹配记录；未提供身份证号和报名号时，则按 <code>zkzh</code> 与 <code>bmYear</code> 同时匹配记录并写入成绩；
                            如 DBF 包含 <code>zkzh</code>，且本地记录的准考证号为空，将同步补充准考证号；可选的 <code>bz</code> 内容会追加到本地备注，不会覆盖原备注。
                            生物实验成绩文件至少包含 <code>swsy</code> 字段；
                            信息技术成绩使用 Excel 文件，包含 <code>证件号</code>、<code>考生姓名</code>、
                            <code>成绩</code>、<code>省级成绩</code> 列；成绩为 <code>-1</code> 且省级成绩为“缺考”时，
                            将 <code>xxjs</code> 记为 0 并追加“信息技术缺考”备注。
                            系统按证件号复用或新建学生，再按所选年份查找学考记录并写入信息技术成绩。
                        </p>

                        <div class="row g-3">
                            <?php
                            $scoreForms = [
                                'sw' => $biologyScoreForm,
                                'dl' => $geographyScoreForm,
                                'swsy' => $biologyExperimentScoreForm,
                                'xxjs' => $informationTechnologyScoreForm,
                            ];
                            $scoreImportFlags = [
                                'sw' => 'biologyScoreImport',
                                'dl' => 'geographyScoreImport',
                                'swsy' => 'biologyExperimentScoreImport',
                                'xxjs' => 'informationTechnologyScoreImport',
                            ];
                            ?>
                            <?php foreach (
                            [
                                'sw' => '生物成绩导入',
                                'dl' => '地理成绩导入',
                                'swsy' => '生物实验成绩导入',
                                'xxjs' => '信息技术成绩导入',
                            ] as $score => $label
): ?>
                                <div class="col-12 col-lg-6">
                                    <div class="border rounded p-3 h-100">
                                        <h3 class="h6 mb-3"><?= Html::encode($label) ?></h3>
                                        <?php
                                        $scoreForm = $scoreForms[$score] ?? null;
                                        if ($scoreForm !== null):
                                            $scoreImportFlag = $scoreImportFlags[$score];
                                            $scoreUploadForm = ActiveForm::begin([
                                                'id' => 'grade8-' . $score . '-import-form',
                                                'options' => ['enctype' => 'multipart/form-data'],
                                            ]); ?>
                                            <?= Html::hiddenInput($scoreImportFlag, '1') ?>
                                            <?= $scoreUploadForm->field($scoreForm, 'bmYear')->dropDownList(
                                                array_combine(range(2019, 2026), range(2019, 2026)),
                                                ['prompt' => '请选择考试年份'],
                                            )->label('考试年份') ?>
                                            <?php if ($score === 'xxjs'): ?>
                                                <?= $scoreUploadForm->field($scoreForm, 'excelFile')->fileInput([
                                                    'accept' => '.xlsx',
                                                ])->label('Excel 文件') ?>
                                            <?php else: ?>
                                            <?= $scoreUploadForm->field($scoreForm, 'dbfFile')->fileInput([
                                                'accept' => '.dbf',
                                            ])->label('DBF 文件') ?>
                                            <?php endif; ?>
                                            <?= Html::submitButton('开始导入', ['class' => 'btn btn-primary']) ?>
                                            <?php ActiveForm::end(); ?>
                                        <?php else: ?>
                                        <?= Html::beginForm('', 'post', [
                                            'id' => 'grade8-' . $score . '-import-form',
                                            'enctype' => 'multipart/form-data',
                                        ]) ?>
                                        <?= Html::label('DBF 文件', 'grade8-' . $score . '-file', [
                                            'class' => 'form-label',
                                        ]) ?>
                                        <?= Html::fileInput('scoreFile', null, [
                                            'id' => 'grade8-' . $score . '-file',
                                            'class' => 'form-control mb-3',
                                            'accept' => '.dbf',
                                        ]) ?>
                                        <?= Html::label('考试年份', 'grade8-' . $score . '-year', [
                                            'class' => 'form-label',
                                        ]) ?>
                                        <?= Html::dropDownList(
                                            'scoreYear[' . $score . ']',
                                            null,
                                            array_combine(range(2019, 2026), range(2019, 2026)),
                                            [
                                                'id' => 'grade8-' . $score . '-year',
                                                'class' => 'form-select mb-3',
                                                'prompt' => '请选择考试年份',
                                            ],
                                        ) ?>
                                        <?= Html::button('开始导入（功能开发中）', [
                                            'class' => 'btn btn-primary',
                                            'disabled' => true,
                                        ]) ?>
                                        <?= Html::endForm() ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($activeSection === 'grade9-scores' && $grade9ScoreForm !== null): ?>
                        <p class="text-body-secondary">
                            可上传 Excel 或 DBF 文件；成绩字段应包含 <code>yw</code>、<code>sx</code>、<code>yy</code>、
                            <code>wlcj</code>、<code>hxcj</code>、<code>ls</code>、<code>df</code>、
                            <code>tyzf</code>、<code>zcj</code>。
                            DBF 可使用 <code>sfzh/shzh</code>、<code>bmh/bmxh</code> 或 <code>zkzh</code> 匹配；物理、化学、道法、体育成绩兼容 <code>wlcj/wl</code>、<code>hxcj/hx</code>、<code>df/ddfz</code>、<code>tyzf/ty</code> 字段；
                            若文件包含 <code>bmYear/bmyear</code> 字段则优先使用文件年份，否则使用页面选择的考试年份。
                            匹配顺序依次为身份证号、报名号、准考证号，匹配成功后更新成绩字段；如果本地准考证号为空且文件中提供了 <code>zkzh</code>，则同步补充准考证号。
                        </p>
                        <?php $grade9ScoreUploadForm = ActiveForm::begin([
                            'id' => 'grade9-score-import-form',
                            'options' => ['enctype' => 'multipart/form-data'],
                        ]); ?>
                        <?= Html::hiddenInput('grade9ScoreImport', '1') ?>
                        <?= $grade9ScoreUploadForm->field($grade9ScoreForm, 'bmYear')->dropDownList(
                            array_combine(range(2019, 2026), range(2019, 2026)),
                            ['prompt' => '请选择考试年份'],
                        )->label('考试年份') ?>
                        <?= $grade9ScoreUploadForm->field($grade9ScoreForm, 'excelFile')->fileInput([
                            'accept' => '.xlsx',
                        ])->label('Excel 文件（兼容旧格式）') ?>
                        <?= $grade9ScoreUploadForm->field($grade9ScoreForm, 'dbfFile')->fileInput([
                            'accept' => '.dbf',
                        ])->label('DBF 文件') ?>
                        <?= Html::submitButton('开始导入', ['class' => 'btn btn-primary']) ?>
                        <?php ActiveForm::end(); ?>
                    <?php else: ?>
                        <p class="text-body-secondary mb-0">
                            <?= Html::encode($activeTitle) ?>功能正在准备中。
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
</div>
