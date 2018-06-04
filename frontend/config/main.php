<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => FALSE,
            'enableSession' => TRUE,
            'loginUrl' => ['/admin/auth/login'],
            'identityCookie' => [
                'name' => 'PHPSESSID',
                'secure' =>  FALSE
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'defaultRoute' => 'home/index',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'home/index',
                'auth' => 'auth/login',
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [],
                ],
            ],
        ],
    ],
    'modules' => [
        'admin' => [
            'class' => 'frontend\modules\admin\AdminModule',
            'defaultRoute' => 'home/index',
            'viewPath' => '@frontend/modules/admin/views',
            'layoutPath' => '@frontend/modules/admin/views/layouts',
            'layout' => 'main',
            'controllerMap' => [
                'upload-file' => 'frontend\modules\admin\controllers\common\UploadFileController',
                'loc' => 'frontend\modules\admin\controllers\common\LocationController',
            ],
        ],
    ],
    'params' => $params,
];
