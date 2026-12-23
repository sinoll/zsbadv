<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = '登录账号';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = '登录学生信息查询平台，查询招生政策、录取结果与学生信息。';
$this->params['meta_keywords'] = '学生信息查询,招生,录取,登录,账号';
?>
<div class="site-login">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <h1 class="text-center"><?= Html::encode($this->title) ?></h1>
            <p class="text-center text-body-secondary">请输入您的账号与密码以登录。</p>

            <div class="site-login-form">
                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'username', [
                    'inputOptions' => [
                        'autofocus' => true,
                        'autocomplete' => 'username',
                        'placeholder' => '请输入账号',
                    ],
                ])->textInput()->label('账号') ?>

                <?= $form->field($model, 'password', [
                    'inputOptions' => [
                        'autocomplete' => 'current-password',
                        'placeholder' => '请输入密码',
                    ],
                ])->passwordInput()->label('密码') ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="d-grid">
                    <?= Html::submitButton('登录', [
                        'class' => 'btn btn-primary',
                        'name' => 'login-button',
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="text-center mt-3">
                    <?= Html::a('忘记密码？', ['site/request-password-reset']) ?>
                    <span class="mx-1 text-body-secondary">&middot;</span>
                    <?= Html::a('重发验证邮件', ['site/resend-verification-email']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
