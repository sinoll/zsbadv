<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use common\models\User;

$items = [
    [
        'label' => '首页',
        'url' => ['/site/index'],
        'visible' => !Yii::$app->user->isGuest,
    ],
    [
        'label' => '用户管理',
        'url' => ['/user/index'],
        'visible' => Yii::$app->user->identity instanceof User
            && (int) Yii::$app->user->identity->status === User::STATUS_ADMIN,
    ],
    [
        'label' => '数据导入',
        'visible' => Yii::$app->user->identity instanceof User
            && (int) Yii::$app->user->identity->status === User::STATUS_MANAGE,
        'items' => [
            [
                'label' => '中考数据导入',
                'url' => ['/import/zhongkao'],
            ],
            [
                'label' => '高中学考数据导入',
                'url' => ['/import/xuekao'],
            ],
            [
                'label' => '高考数据导入',
                'url' => ['/import/gaokao'],
            ],
        ],
    ],

    [
        'label' => '登录',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => '退出 (' . Html::encode(Yii::$app->user->identity?->username) . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'screenReaderToggleText' => '展开导航',
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'activateParents' => true,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => '切换到深色模式',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
