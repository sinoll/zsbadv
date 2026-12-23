<?php

declare(strict_types=1);

namespace frontend\tests\Functional;

use frontend\tests\Support\FunctionalTester;
use Yii;

final class HomeCest
{
    public function checkOpen(FunctionalTester $I): void
    {
        $I->amOnRoute(Yii::$app->homeUrl);
        $I->see('My Application');
        $I->seeButton('数据导入');
        $I->see('学生信息查询');
        $I->seeElement('input[name="StudentHistorySearchForm[sfzh]"]');
        $I->seeElement('input[name="StudentHistorySearchForm[xm]"]');
        $I->seeLink('About');
        $I->click('About');
        $I->see('This is the About page.');
    }
}
