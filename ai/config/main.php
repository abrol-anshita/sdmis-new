<?php

$params = array_merge(
        require(__DIR__ . '/../../common/config/params.php'),
        require(__DIR__ . '/../../common/config/params-local.php'),
        require(__DIR__ . '/params.php'), 
        require(__DIR__ . '/params-local.php')
);

return [
    'id' => '_nios-ai',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'ai\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'on beforeRequest' => function ($event) {
        if (YII_ENV == "prod" && isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'http') {
            $redirectUrl = preg_replace('/^http:/i', 'https:', Yii::$app->request->getAbsoluteUrl());
            \Yii::$app->response->redirect($redirectUrl, 301)->send();
            \Yii::$app->end();
        }
    },
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'user' => [
            'class' => 'yii\web\User',
            'identityClass' => 'common\models\CenterRegistration',
            'enableAutoLogin' => false, 
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSSTUDENTSID'],
        ],
        'errorHandler' => [
            'errorAction' => 'app/error',
        ],
        'defaultRoute' => 'home/index',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                '' => 'home/index',
            ],
        ]
    ],
     'controllerMap' => [
         'upload-file' => 'ai\controllers\common\UploadFileController',
    ],
    'params' => $params,
];
