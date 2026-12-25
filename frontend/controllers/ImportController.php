<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\User;
use frontend\models\ExamVenueImportForm;
use frontend\models\Grade8BiologyScoreImportForm;
use frontend\models\Grade8BiologyExperimentScoreImportForm;
use frontend\models\Grade8GeographyScoreImportForm;
use frontend\models\Grade8InformationTechnologyScoreImportForm;
use frontend\models\Grade9ExamVenueImportForm;
use frontend\models\Grade9RegistrationImportForm;
use frontend\models\Grade8RegistrationImportForm;
use frontend\models\Grade9ScoreImportForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class ImportController extends Controller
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
                            && (int) Yii::$app->user->identity->status === User::STATUS_MANAGE,
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', ['title' => '数据导入']);
    }

    public function actionZhongkao(string $section = 'grade8-registration'): string|Response
    {
        $sections = [
            'grade8-registration' => '八年级报名库导入',
            'grade8-scores' => '八年级成绩导入',
            'grade9-registration' => '九年级报名库导入',
            'grade9-scores' => '九年级成绩导入',
        ];
        if (!isset($sections[$section])) {
            throw new NotFoundHttpException('中考数据导入栏目不存在。');
        }

        $form = match ($section) {
            'grade8-registration' => new Grade8RegistrationImportForm(),
            'grade9-registration' => new Grade9RegistrationImportForm(),
            default => null,
        };
        $examVenueForm = match ($section) {
            'grade8-registration' => new ExamVenueImportForm(),
            'grade9-registration' => new Grade9ExamVenueImportForm(),
            default => null,
        };
        $biologyScoreForm = $section === 'grade8-scores' ? new Grade8BiologyScoreImportForm() : null;
        $geographyScoreForm = $section === 'grade8-scores' ? new Grade8GeographyScoreImportForm() : null;
        $biologyExperimentScoreForm = $section === 'grade8-scores'
            ? new Grade8BiologyExperimentScoreImportForm()
            : null;
        $informationTechnologyScoreForm = $section === 'grade8-scores'
            ? new Grade8InformationTechnologyScoreImportForm()
            : null;
        $grade9ScoreForm = $section === 'grade9-scores' ? new Grade9ScoreImportForm() : null;
        if (
            $form !== null
            && Yii::$app->request->post('registrationImport') === '1'
        ) {
            $registrationData = Yii::$app->request->post($form->formName());
            $form->bmYear = is_array($registrationData)
                ? ($registrationData['bmYear'] ?? null)
                : null;
            $form->dbfFile = UploadedFile::getInstance($form, 'dbfFile');
            $result = $form->import();
            if ($result !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    sprintf(
                        '导入完成：共导入 %d 条报名记录，新增 %d 名学生。',
                        $result['imported'],
                        $result['created'],
                    ),
                );
                return $this->redirect(['zhongkao', 'section' => $section]);
            }
        }

        if (
            $examVenueForm !== null
            && Yii::$app->request->post('examVenueImport') === '1'
        ) {
            $examVenueData = Yii::$app->request->post($examVenueForm->formName());
            $examVenueForm->bmYear = is_array($examVenueData)
                ? ($examVenueData['bmYear'] ?? null)
                : null;
            $examVenueForm->dbfFile = UploadedFile::getInstance($examVenueForm, 'dbfFile');
            $result = $examVenueForm->import();
            if ($result !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    sprintf(
                        '考场库导入完成：处理 %d 条记录，匹配并更新 %d 条，新增学考记录 %d 条（新增学生 %d 名）。',
                        $result['processed'],
                        $result['matched'],
                        $result['created'],
                        $result['studentsCreated'],
                    ),
                );
                return $this->redirect(['zhongkao', 'section' => $section]);
            }
        }

        foreach ([
            'biologyScoreImport' => $biologyScoreForm,
            'geographyScoreImport' => $geographyScoreForm,
            'biologyExperimentScoreImport' => $biologyExperimentScoreForm,
        ] as $importFlag => $scoreForm) {
            if ($scoreForm === null || Yii::$app->request->post($importFlag) !== '1') {
                continue;
            }

            $scoreData = Yii::$app->request->post($scoreForm->formName());
            $scoreForm->bmYear = is_array($scoreData)
                ? ($scoreData['bmYear'] ?? null)
                : null;
            $scoreForm->dbfFile = UploadedFile::getInstance($scoreForm, 'dbfFile');
            $result = $scoreForm->import();
            if ($result !== null) {
                $scoreLabel = match ($importFlag) {
                    'biologyScoreImport' => '生物',
                    'geographyScoreImport' => '地理',
                    default => '生物实验',
                };
                Yii::$app->session->setFlash(
                    'success',
                    sprintf(
                        $scoreLabel . '成绩导入完成：处理 %d 条记录，匹配并更新 %d 条，未匹配 %d 条。',
                        $result['processed'],
                        $result['matched'],
                        $result['unmatched'],
                    ),
                );
                return $this->redirect(['zhongkao', 'section' => $section]);
            }
        }

        if (
            $informationTechnologyScoreForm !== null
            && Yii::$app->request->post('informationTechnologyScoreImport') === '1'
        ) {
            $scoreData = Yii::$app->request->post($informationTechnologyScoreForm->formName());
            $informationTechnologyScoreForm->bmYear = is_array($scoreData)
                ? ($scoreData['bmYear'] ?? null)
                : null;
            $informationTechnologyScoreForm->excelFile = UploadedFile::getInstance(
                $informationTechnologyScoreForm,
                'excelFile',
            );
            $result = $informationTechnologyScoreForm->import();
            if ($result !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    sprintf(
                        '信息技术成绩导入完成：处理 %d 条记录，匹配并更新 %d 条，未匹配 %d 条，新增学生 %d 名。',
                        $result['processed'],
                        $result['matched'],
                        $result['unmatched'],
                        $result['studentsCreated'],
                    ),
                );
                return $this->redirect(['zhongkao', 'section' => $section]);
            }
        }

        if (
            $grade9ScoreForm !== null
            && Yii::$app->request->post('grade9ScoreImport') === '1'
        ) {
            $scoreData = Yii::$app->request->post($grade9ScoreForm->formName());
            $grade9ScoreForm->bmYear = is_array($scoreData)
                ? ($scoreData['bmYear'] ?? null)
                : null;
            $grade9ScoreForm->excelFile = UploadedFile::getInstance($grade9ScoreForm, 'excelFile');
            $grade9ScoreForm->dbfFile = UploadedFile::getInstance($grade9ScoreForm, 'dbfFile');
            $result = $grade9ScoreForm->import();
            if ($result !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    sprintf(
                        '九年级成绩导入完成：处理 %d 条记录，匹配并更新 %d 条，未匹配 %d 条。',
                        $result['processed'],
                        $result['matched'],
                        $result['unmatched'],
                    ),
                );
                return $this->redirect(['zhongkao', 'section' => $section]);
            }
        }

        return $this->render('zhongkao', [
            'sections' => $sections,
            'activeSection' => $section,
            'form' => $form,
            'examVenueForm' => $examVenueForm,
            'biologyScoreForm' => $biologyScoreForm,
            'geographyScoreForm' => $geographyScoreForm,
            'biologyExperimentScoreForm' => $biologyExperimentScoreForm,
            'informationTechnologyScoreForm' => $informationTechnologyScoreForm,
            'grade9ScoreForm' => $grade9ScoreForm,
        ]);
    }

    public function actionXuekao(): string
    {
        return $this->render('index', ['title' => '学考数据']);
    }

    public function actionGaokao(): string
    {
        return $this->render('index', ['title' => '高考数据']);
    }
}
