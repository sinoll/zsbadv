<?php

declare(strict_types=1);

namespace frontend\tests\Functional;

use common\fixtures\UserFixture;
use frontend\tests\Support\FunctionalTester;

final class LoginCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function _before(FunctionalTester $I): void
    {
        $I->amOnRoute('site/login');
    }

    protected function formParams(string $login, string $password): array
    {
        return [
            'LoginForm[username]' => $login,
            'LoginForm[password]' => $password,
        ];
    }

    public function checkEmpty(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('', ''));
        $I->seeValidationError('Username cannot be blank.');
        $I->seeValidationError('Password cannot be blank.');
    }

    public function checkWrongPassword(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('admin', 'wrong'));
        $I->seeValidationError('Incorrect username or password.');
    }

    public function checkInactiveAccount(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('test.test', 'Test1234'));
        $I->seeValidationError('Incorrect username or password');
    }

    public function checkValidLogin(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('erau', 'password_0'));
        $I->seeLink('Logout (erau)');
        $I->dontSeeLink('Login');
        $I->dontSeeLink('Signup');
    }

    public function checkSuperAdminCanManageUsers(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('admin', 'password_0'));
        $I->seeLink('用户管理');

        $I->amOnRoute('user/index');
        $I->see('用户管理');
        $I->see('erau');
        $I->see('admin@example.com');
    }

    public function checkRegularUserCannotManageUsers(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('erau', 'password_0'));
        $I->amOnRoute('user/index');
        $I->seeResponseCodeIs(403);
    }

    public function checkSuperAdminCanChangeUserStatus(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('admin', 'password_0'));
        $I->submitForm('form[action*="change-status"]', ['User[status]' => '0']);

        $I->see('用户状态已更新。');
        $I->see('已停用');
    }

    public function checkManageUserCanOpenImport(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('import.manager', 'password_0'));
        $I->seeLink('数据导入');
        $I->seeLink('中考数据');
        $I->seeLink('学考数据');
        $I->seeLink('高考数据');

        $I->amOnRoute('import/zhongkao');
        $I->see('八年级基础数据导入');
        $I->see('八年级成绩导入');
        $I->see('九年级基础数据导入');
        $I->see('九年级成绩导入');
        $I->see('byxxdm');
        $I->see('school_code');
        $I->seeElement('input[type="file"][name="Grade8RegistrationImportForm[dbfFile]"]');
        $I->seeElement('select[name="Grade8RegistrationImportForm[bmYear]"]');
        $I->see('2019');
        $I->see('2026');
        $I->see('考场库导入');
        $I->seeElement('#grade8-exam-venue-import-form input[type="file"][accept=".dbf"]');
        $I->seeElement('#grade8-exam-venue-import-form input[name="examVenueImport"][value="1"]');
        $I->seeElement('select[name="ExamVenueImportForm[bmYear]"]');
        $I->seeElement('select[name="ExamVenueImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="ExamVenueImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade8-exam-venue-import-form button[type="submit"]');
        $I->click('九年级基础数据导入');
        $I->seeElement('#grade9-registration-import-form input[type="file"][name="Grade9RegistrationImportForm[dbfFile]"]');
        $I->seeElement('select[name="Grade9RegistrationImportForm[bmYear]"]');
        $I->seeElement('#grade9-exam-venue-import-form input[type="file"][accept=".dbf"]');
        $I->seeElement('#grade9-exam-venue-import-form input[name="examVenueImport"][value="1"]');
        $I->seeElement('select[name="Grade9ExamVenueImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade9ExamVenueImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade9-exam-venue-import-form button[type="submit"]');
        $I->click('九年级成绩导入');
        $I->see('所选考试年份匹配九年级记录');
        $I->seeElement('#grade9-score-import-form input[name="grade9ScoreImport"][value="1"]');
        $I->seeElement('#grade9-score-import-form input[type="file"][accept=".xlsx"]');
        $I->seeElement('select[name="Grade9ScoreImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade9ScoreImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade9-score-import-form button[type="submit"]');
        $I->click('八年级成绩导入');
        $I->see('生物成绩导入');
        $I->see('地理成绩导入');
        $I->see('生物实验成绩导入');
        $I->see('信息技术成绩导入');
        $I->seeElement('#grade8-sw-import-form input[type="file"][accept=".dbf"]');
        $I->seeElement('#grade8-sw-import-form input[name="biologyScoreImport"][value="1"]');
        $I->seeElement('#grade8-sw-import-form input[type="file"][name="Grade8BiologyScoreImportForm[dbfFile]"]');
        $I->seeElement('select[name="Grade8BiologyScoreImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade8BiologyScoreImportForm[bmYear]"] option[value="2026"]');
        $I->see('可选的');
        $I->seeElement('#grade8-dl-import-form input[name="geographyScoreImport"][value="1"]');
        $I->seeElement('#grade8-dl-import-form input[type="file"][name="Grade8GeographyScoreImportForm[dbfFile]"]');
        $I->seeElement('select[name="Grade8GeographyScoreImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade8GeographyScoreImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade8-dl-import-form button[type="submit"]');
        $I->seeElement('#grade8-swsy-import-form input[name="biologyExperimentScoreImport"][value="1"]');
        $I->seeElement('#grade8-swsy-import-form input[type="file"][name="Grade8BiologyExperimentScoreImportForm[dbfFile]"]');
        $I->seeElement('select[name="Grade8BiologyExperimentScoreImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade8BiologyExperimentScoreImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade8-swsy-import-form button[type="submit"]');
        $I->seeElement('#grade8-xxjs-import-form input[name="informationTechnologyScoreImport"][value="1"]');
        $I->seeElement('#grade8-xxjs-import-form input[type="file"][accept=".xlsx"]');
        $I->seeElement('#grade8-xxjs-import-form input[type="file"][name="Grade8InformationTechnologyScoreImportForm[excelFile]"]');
        $I->seeElement('select[name="Grade8InformationTechnologyScoreImportForm[bmYear]"] option[value="2019"]');
        $I->seeElement('select[name="Grade8InformationTechnologyScoreImportForm[bmYear]"] option[value="2026"]');
        $I->seeElement('#grade8-xxjs-import-form button[type="submit"]');
        $I->seeElement('button[disabled]');
        $I->amOnRoute('import/xuekao');
        $I->see('学考数据导入功能正在准备中');
        $I->amOnRoute('import/gaokao');
        $I->see('高考数据导入功能正在准备中');
    }

    public function checkOtherStatusesCannotOpenImport(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('erau', 'password_0'));
        $I->dontSeeLink('数据导入');
        $I->amOnRoute('import/index');
        $I->seeResponseCodeIs(403);
    }
}
