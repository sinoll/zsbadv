<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $title */

$this->title = $title;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="import-index">
    <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
    <p class="text-body-secondary mb-0"><?= Html::encode($this->title) ?>导入功能正在准备中。</p>
</div>
