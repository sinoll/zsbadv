<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\LoginForm;
use frontend\models\ContactForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResendVerificationEmailForm;
use frontend\models\ResetPasswordForm;
use frontend\models\StudentHistorySearchForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\captcha\CaptchaAction;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\VerbFilter;
use yii\mail\MailerInterface;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     *
     * 登录校验由 frontend/config/main.php 中的应用级 `access` 过滤器统一负责，
     * 此处只声明动词约束，避免两处规则打架。
     */
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $model = new StudentHistorySearchForm();
        $dataProvider = null;
        $students = [];
        $selectedStudent = null;
        $grade8Histories = [];
        $grade9Histories = [];
        $hasSearched = $model->load(Yii::$app->request->get()) && $model->validate();

        if ($hasSearched) {
            $dataProvider = $model->search();
            $students = $dataProvider->getModels();
            $selectedStudentId = Yii::$app->request->get('studentId');
            if ($model->sfzh !== '' && $students !== []) {
                $selectedStudent = $students[0];
            } elseif (is_scalar($selectedStudentId) && ctype_digit((string) $selectedStudentId)) {
                $selectedStudent = $model->findStudent((int) $selectedStudentId);
            }

            if ($selectedStudent !== null) {
                $studentIds = [(int) $selectedStudent['id']];
                $grade8Histories = $this->loadExamHistories(
                    '{{%zk_xuekao}}',
                    $studentIds,
                    ['sw', 'dl', 'swsy', 'xxjs', 'bz'],
                );
                $grade9Histories = $this->loadExamHistories(
                    '{{%zk}}',
                    $studentIds,
                    ['yw', 'sx', 'yy', 'wlcj', 'hxcj', 'ls', 'df', 'tyzf', 'zcj'],
                );
            }
        }

        return $this->render('index', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'students' => $students,
            'selectedStudent' => $selectedStudent,
            'grade8Histories' => $grade8Histories,
            'grade9Histories' => $grade9Histories,
            'hasSearched' => $hasSearched,
        ]);
    }

    /**
     * @param int[] $studentIds
     * @param string[] $fields
     * @return array<int, array<int, array<string, mixed>>>
     */
    private function loadExamHistories(string $table, array $studentIds, array $fields): array
    {
        $select = [
            'x.stu_id',
            'x.bmYear',
            'x.bmh',
            'x.zkzh',
            's.school_name',
        ];
        foreach ($fields as $field) {
            $select[] = 'x.' . $field;
        }

        $rows = (new Query())
            ->select($select)
            ->from(['x' => $table])
            ->leftJoin(['s' => '{{%school}}'], 's.school_code = x.school_code')
            ->where(['in', 'x.stu_id', $studentIds])
            ->orderBy(['x.bmYear' => SORT_DESC, 'x.id' => SORT_DESC])
            ->all();

        $histories = [];
        foreach ($rows as $row) {
            $histories[(int) $row['stu_id']][] = $row;
        }

        return $histories;
    }

    /**
     * Logs in a user.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return string|Response
     */
    public function actionContact(): string|Response
    {
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $sent = $model->sendEmail(
                $this->mailer,
                Yii::$app->params['adminEmail'],
                Yii::$app->params['senderEmail'],
                Yii::$app->params['senderName'],
            );

            if ($sent) {
                Yii::$app->session->setFlash('success', '感谢您的留言，我们会尽快回复。');
            } else {
                Yii::$app->session->setFlash('error', '留言发送失败，请稍后重试。');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    /**
     * Requests password reset.
     *
     * @return string|Response
     */
    public function actionRequestPasswordReset(): string|Response
    {
        $model = new PasswordResetRequestForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $sent = $model->sendEmail(
                $this->mailer,
                Yii::$app->params['supportEmail'],
                Yii::$app->name,
            );

            if ($sent) {
                Yii::$app->session->setFlash('success', '请查收邮件，并按邮件中的提示操作。');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', '该邮箱没有对应的可重置账号，请检查后重试。');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return string|Response
     * @throws BadRequestHttpException
     */
    public function actionResetPassword(string $token): string|Response
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', '新密码已保存。');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmail(string $token): Response
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->verifyEmail()) {
            Yii::$app->session->setFlash('success', '邮箱验证成功，账号已激活。');
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', '验证链接无效，请重新获取验证邮件。');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return string|Response
     */
    public function actionResendVerificationEmail(): string|Response
    {
        $model = new ResendVerificationEmailForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $sent = $model->sendEmail(
                $this->mailer,
                Yii::$app->params['supportEmail'],
                Yii::$app->name,
            );

            if ($sent) {
                Yii::$app->session->setFlash('success', '请查收邮件，并按邮件中的提示操作。');
                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', '该邮箱没有待验证的账号，请检查后重试。');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model,
        ]);
    }
}
