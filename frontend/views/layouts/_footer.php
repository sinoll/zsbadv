<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3 bg-body-tertiary">
    <div class="container">
        <div class="row text-body-secondary align-items-center">
            <div class="col-md-6 text-center text-md-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end">
                <?= Html::img(
                    '@web/images/brand_ink.svg',
                    [
                        'alt' => Html::encode(Yii::$app->name),
                        'class' => 'align-text-bottom footer-logo-light',
                        'height' => '28',
                    ],
                ) ?>
                <?= Html::img(
                    '@web/images/brand_white.svg',
                    [
                        'alt' => Html::encode(Yii::$app->name),
                        'class' => 'align-text-bottom footer-logo-dark',
                        'height' => '28',
                    ],
                ) ?>
            </div>
        </div>
    </div>
</footer>
