<?php

declare(strict_types=1);

use common\models\User;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var User[] $users */
/** @var array<int, string> $statusLabels */

$this->title = '用户管理';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">
    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

    <?php foreach (['success', 'error'] as $type): ?>
        <?php if (Yii::$app->session->hasFlash($type)): ?>
            <div class="alert alert-<?= $type === 'success' ? 'success' : 'danger' ?>" role="alert">
                <?= Html::encode(Yii::$app->session->getFlash($type)) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">用户名</th>
                    <th scope="col">邮箱</th>
                    <th scope="col">状态</th>
                    <th scope="col">注册时间</th>
                    <th scope="col">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= Html::encode((string) $user->id) ?></td>
                        <td><?= Html::encode($user->username) ?></td>
                        <td><?= Html::encode($user->email) ?></td>
                        <td><?= Html::encode($statusLabels[(int) $user->status] ?? '未知状态') ?></td>
                        <td><?= Html::encode(Yii::$app->formatter->asDatetime($user->created_at)) ?></td>
                        <td>
                            <?php $form = ActiveForm::begin([
                                'action' => ['change-status', 'id' => $user->id],
                                'method' => 'post',
                                'id' => 'user-status-form-' . $user->id,
                                'options' => ['class' => 'd-flex gap-2'],
                            ]); ?>
                            <?= $form->field($user, 'status', [
                                'options' => ['class' => 'mb-0'],
                            ])->dropDownList($statusLabels, [
                                'id' => 'user-status-' . $user->id,
                                'class' => 'form-select form-select-sm',
                                'aria-label' => $user->username . ' 的状态',
                            ])->label(false) ?>
                            <?= Html::submitButton('更新', ['class' => 'btn btn-sm btn-primary']) ?>
                            <?php ActiveForm::end(); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
