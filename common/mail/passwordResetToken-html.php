<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\User $user */

$resetLink = Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
?>
<div class="password-reset">
    <p>您好，<?= Html::encode($user->username) ?>：</p>

    <p>点击下方链接重置您在「<?= Yii::$app->name ?>」的登录密码。该链接 1 小时内有效，如非本人操作请忽略本邮件。</p>

    <p><?= Html::a(Html::encode($resetLink), $resetLink) ?></p>
</div>
