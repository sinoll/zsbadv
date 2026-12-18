<?php

declare(strict_types=1);

namespace console\controllers;

use common\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 * 后台账号维护命令（站点已关闭自助注册，账号只能由此创建）。
 */
class UserController extends Controller
{
    /**
     * @var bool 是否直接启用账号。置 0 时账号为待验证状态，命令会输出邮箱验证链接。
     */
    public bool $active = true;

    /**
     * {@inheritdoc}
     */
    public function options($actionId): array
    {
        return array_merge(
            parent::options($actionId),
            $actionId === 'create' ? ['active'] : [],
        );
    }

    /**
     * {@inheritdoc}
     */
    public function optionAliases(): array
    {
        return array_merge(parent::optionAliases(), ['a' => 'active']);
    }

    /**
     * 创建用户：php yii user/create <username> <email> <password> [--active=0]
     */
    public function actionCreate(string $username, string $email, string $password): int
    {
        $username = trim($username);
        $email = trim($email);

        $errors = $this->errors($username, $email, $password);

        foreach ($errors as $message) {
            $this->stderr($message . PHP_EOL);
        }

        if ($errors !== []) {
            return ExitCode::DATAERR;
        }

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->status = $this->active ? User::STATUS_ACTIVE : User::STATUS_INACTIVE;
        $user->setPassword($password);
        $user->generateAuthKey();

        if (!$this->active) {
            $user->generateEmailVerificationToken();
        }

        if (!$user->save()) {
            foreach ($user->getFirstErrors() as $attribute => $message) {
                $this->stderr($attribute . ': ' . $message . PHP_EOL);
            }

            return ExitCode::UNPROCESSABLE_ENTITY;
        }

        $this->stdout(
            sprintf('已创建用户 #%d %s（%s）' . PHP_EOL, $user->id, $user->username, $this->active ? '启用' : '待邮箱验证'),
            Console::FG_GREEN,
        );

        if (!$this->active) {
            $link = rtrim((string) Yii::$app->params['frontendUrl'], '/')
                . '/index.php?r=site/verify-email&token=' . rawurlencode((string) $user->verification_token);
            $this->stdout('验证链接: ' . $link . PHP_EOL);
        }

        return ExitCode::OK;
    }

    /**
     * 密码/用户名/邮箱的前置校验，规则与站点原先的注册表单保持一致。
     *
     * @return string[]
     */
    private function errors(string $username, string $email, string $password): array
    {
        $errors = [];
        $minLength = (int) Yii::$app->params['user.passwordMinLength'];

        if ($username === '' || mb_strlen($username) < 2 || mb_strlen($username) > 255) {
            $errors[] = '用户名长度需在 2-255 个字符之间。';
        } elseif (User::find()->where(['username' => $username])->exists()) {
            $errors[] = '该用户名已被占用。';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $errors[] = '邮箱格式不正确。';
        } elseif (User::find()->where(['email' => $email])->exists()) {
            $errors[] = '该邮箱已被占用。';
        }

        if (strlen($password) < $minLength) {
            $errors[] = "密码至少需要 {$minLength} 个字符。";
        }

        return $errors;
    }
}
