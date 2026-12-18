<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = '关于';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = '关于学生信息查询平台：面向招生与学生管理场景的信息检索服务。';
$this->params['meta_keywords'] = '学生信息查询,招生,关于';
?>
<div class="site-about d-flex align-items-center justify-content-center text-center">
    <div class="site-about-content mx-auto">
        <h1 class="display-6 fw-semibold mb-3"><?= Html::encode($this->title) ?></h1>

        <p class="text-body-secondary mb-4">
            这里是「<?= Html::encode(Yii::$app->name) ?>」关于页面，可在下方文件中修改本页内容：
            <?php if (YII_DEBUG): ?>
                <code class="d-block mt-2"><?= __FILE__ ?></code>
            <?php endif; ?>
        </p>

        <?= Html::a(
            '返回首页',
            Yii::$app->homeUrl,
            [
                'class' => 'btn btn-outline-primary btn-lg',
            ],
        ) ?>
    </div>
</div>
