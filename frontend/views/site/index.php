<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = '学生信息查询';
$this->params['meta_description'] = '学生信息查询平台：面向招生与学生管理场景，提供招生政策、录取结果与学生档案检索。';
$this->params['meta_keywords'] = '学生信息查询,招生政策,录取查询,学生档案';

?>
<div class="site-index">

    <!-- Hero banner -->
    <div class="hero-banner text-white rounded-4 p-5 mb-4 position-relative overflow-hidden">
        <?= Html::img(Yii::getAlias('@web/images/brand_white.svg'), [
            'alt' => '',
            'class' => 'd-none d-lg-block position-absolute hero-logo',
        ]) ?>
        <div class="position-relative">
            <h2 class="display-5 fw-bold mb-3"><?= Html::encode(Yii::$app->name) ?></h2>
            <p class="lead opacity-75 mb-4 hero-lead">
                面向招生工作 的 学生信息查询平台，
            </p>
            <p class="lead opacity-75 mb-4 hero-lead">
                数据正在收集整理中……
            </p>
            
        </div>
    </div>

    

</div>
