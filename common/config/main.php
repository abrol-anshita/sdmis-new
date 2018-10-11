<?php
$params = array_merge(
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params-local.php')
);
return [
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'timeZone' => 'Asia/Kolkata',
    'on afterRequest' => function ($event) {
        \Yii::error('SERVER ::'. json_encode($_SERVER));
    },
    'components' => [
        'cache' => [
            'class' => 'yii\redis\Connection',
             'hostname' => 'localhost',
                'port' => 6379,
                'database' => 0,
        ],
        'user' => [
            'class' => 'common\components\User',
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => false,
            'loginUrl' => ['admin/auth/login'],
            'identityCookie' => ['name' => 'NIOSUSERSID']
        ],
        'student' => [
            'class' => 'yii\web\User',
            'identityClass' => 'common\models\Student',
            'enableAutoLogin' => false,
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSSTUDENTSID'],
        ],
        'session' => [
            'class' => 'yii\web\Session',
            'cookieParams' => ['httponly' => true, 'lifetime' => 3600 * 24 * 3],
            'timeout' => 3600 * 24 * 3,
            'useCookies' => true,  
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => true,
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
            //to be defined in each area (front or back)
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => []
                ],
                'yii\web\YiiAsset' => [
                    'js' => []
                ],
                'yii\widgets\ActiveFormAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => []
                ],
                'yii\validators\ValidationAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [],
                ],
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                'db' => [
                    'class' => 'yii\log\DbTarget',
                    'levels' => ['error'],
                    'logVars' => ['_GET', '_POST'],
                ],
            ],
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@common/messages',
                    'sourceLanguage' => 'en',
                    'fileMap' => [
                        'app' => 'app.php'
                    ],
                ],
            ],
        ],
        'sendgrid' => [
            'class' => 'components\SendGridComponent'
        ],
        'template' => [
            'class' => 'components\TemplateComponent'
        ],
        'email' => [
            'class' => 'components\EmailComponent',
        ],
        'amazons3' => [
            'class' => 'components\AmazonS3'
        ],
        'amazonSqs' => [
            'class' => 'components\amazon\AmazonSqs'
        ],
        'qrcode' => [
            'class' => '\Da\QrCode\Component\QrCodeComponent'
        ],
        'mobileDetect' => [
            'class' => '\ezze\yii2\mobiledetect\MobileDetect'
        ]
    ]
];