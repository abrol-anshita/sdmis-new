<?php

$params = array_merge(
        require(__DIR__ . '/../../common/config/params.php'),
        require(__DIR__ . '/../../common/config/params-local.php'),
        require(__DIR__ . '/params.php'), 
        require(__DIR__ . '/params-local.php')
);

return [
    'id' => '_nios-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'on beforeRequest' => function ($event) {
       if (\Yii::$app->maintenance->enable) {
          \Yii::$app->catchAll = [
                'maintenance/index',
            ];  
       }   
        if (YII_ENV == "prod" && isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'http') {
            $redirectUrl = preg_replace('/^http:/i', 'https:', Yii::$app->request->getAbsoluteUrl());
            \Yii::$app->response->redirect($redirectUrl, 301)->send();
            \Yii::$app->end();
        }
       
    },
    'modules' => [],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
         'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'csrfCookie' => [
                //'path' => $domain,
                'httpOnly' => true,
                'secure' => (YII_ENV == "prod") ? true : false,
            ],
        ],
        'user' => [
            'class' => 'common\components\User',
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => false,
            'enableSession' => true,
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSUSERSID']
        ],
        'session' => [
            'name' => 'sdmis-backend',
            'class' => 'yii\redis\Session',
            'cookieParams' => ['secure' => false,'httponly' => false, 'lifetime' => 3600 * 24 * 3],
            'timeout' => 3600 * 24 * 3,
            'useCookies' => true,  
        ],
        'errorHandler' => [
            'errorAction' => 'error/error',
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
        'api' => 'backend\controllers\common\ApiController',
        'loc' => 'backend\controllers\common\LocationController',
    ],
    'params' => $params,
];
