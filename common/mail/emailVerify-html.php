<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\User $user */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
?>
<div class="verify-email">
    <p>您好，<?= Html::encode($user->username) ?>：</p>

    <p>点击下方链接完成邮箱验证，激活您在「<?= Yii::$app->name ?>」的账号：</p>

    <p><?= Html::a(Html::encode($verifyLink), $verifyLink) ?></p>
</div>
