<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\User $user */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
?>
您好，<?= $user->username ?>：

点击下方链接完成邮箱验证，激活您在「<?= Yii::$app->name ?>」的账号：

<?= $verifyLink ?>
