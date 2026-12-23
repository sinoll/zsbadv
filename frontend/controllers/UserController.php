<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class UserController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'matchCallback' => static fn (): bool =>
                            Yii::$app->user->identity instanceof User
                            && (int) Yii::$app->user->identity->status === User::STATUS_ADMIN,
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'change-status' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'users' => User::find()->orderBy(['id' => SORT_ASC])->all(),
            'statusLabels' => [
                User::STATUS_DELETED => '已停用',
                User::STATUS_INACTIVE => '待验证',
                User::STATUS_ACTIVE => '启用',
                User::STATUS_MANAGE => '普通管理员',
                User::STATUS_ADMIN => '超级管理员',
            ],
        ]);
    }

    public function actionChangeStatus(int $id): Response
    {
        $user = User::findOne($id);
        if ($user === null) {
            throw new NotFoundHttpException('用户不存在。');
        }

        $postedUser = Yii::$app->request->post('User', []);
        $submittedStatus = is_array($postedUser) ? ($postedUser['status'] ?? null) : null;
        $status = is_int($submittedStatus)
            ? $submittedStatus
            : (is_string($submittedStatus) ? filter_var($submittedStatus, FILTER_VALIDATE_INT) : false);
        if (
            $status === false
            || !in_array($status, [
                User::STATUS_DELETED,
                User::STATUS_INACTIVE,
                User::STATUS_ACTIVE,
                User::STATUS_MANAGE,
                User::STATUS_ADMIN,
            ], true)
        ) {
            Yii::$app->session->setFlash('error', '请选择有效的用户状态。');
            return $this->redirect(['index']);
        }
        $user->status = $status;

        if (!$user->validate(['status'])) {
            Yii::$app->session->setFlash('error', '请选择有效的用户状态。');
            return $this->redirect(['index']);
        }

        if (
            (int) $user->getOldAttribute('id') === (int) Yii::$app->user->id
            && $user->status !== User::STATUS_ADMIN
        ) {
            Yii::$app->session->setFlash('error', '不能调整当前超级管理员自己的状态。');
            return $this->redirect(['index']);
        }

        if (
            (int) $user->getOldAttribute('status') === User::STATUS_ADMIN
            && $user->status !== User::STATUS_ADMIN
            && User::find()->where(['status' => User::STATUS_ADMIN])->count() <= 1
        ) {
            Yii::$app->session->setFlash('error', '至少需要保留一名超级管理员。');
            return $this->redirect(['index']);
        }

        if (!$user->save()) {
            Yii::$app->session->setFlash('error', '用户状态保存失败，请重试。');
            return $this->redirect(['index']);
        }

        Yii::$app->session->setFlash('success', '用户状态已更新。');
        return $this->redirect(['index']);
    }
}
