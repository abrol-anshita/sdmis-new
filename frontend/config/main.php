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
    'on beforeRequest' => function ($event) {
        if (YII_ENV == "prod" && isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'http') {
            $redirectUrl = preg_replace('/^http:/i', 'https:', Yii::$app->request->getAbsoluteUrl());
            \Yii::$app->response->redirect($redirectUrl, 301)->send();
            \Yii::$app->end();
        }
        if (\Yii::$app->maintenance->enable) {
          \Yii::$app->catchAll = [
                'maintenance/index',
            ];  
        }   
        (new \components\behaviors\LoginBehavior())->validateUserSession();
    },
    'components' => [
         'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'csrfCookie' => [
                //'path' => $domain,
                'httpOnly' => true,
                'secure' => (YII_ENV == "prod") ? true : false,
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
        'student' => [
            'class' => 'yii\web\User',
            'identityClass' => 'common\models\Student',
            'enableAutoLogin' => false,
            'enableSession' => true,
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSSTUDENTSID'],
        ],
        'session' => [
            'name' => 'sdmis-frontend',
            'class' => 'yii\redis\Session',
            'cookieParams' => ['secure' => false,'httponly' => false, 'lifetime' => 3600 * 24 * 3],
            'timeout' => 3600 * 24 * 3,
            'useCookies' => true,  
        ],
        'errorHandler' => [
            'errorAction' => 'app/error',
        ],
        'defaultRoute' => 'registration/home',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'registration/home',
                'auth' => 'auth/login',
                'api/get-post-office/<pincode:\d+>' => 'api/get-post-office',
            ],
        ]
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
                'message-template' => 'frontend\modules\admin\controllers\common\MessageController',
            ],
        ],
    ],
    'params' => $params,
];
