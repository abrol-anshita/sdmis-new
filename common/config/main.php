<?php
$params = array_merge(
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params-local.php')
);
return [
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'timeZone' => 'Asia/Kolkata',
    'on beforeRequest' => function ($event) {
        if (\Yii::$app->maintenance->enable) {
          \Yii::$app->catchAll = [
                'maintenance/index',
            ];  
        }     
    },
    'as hostControl' => [
        'class' => 'yii\filters\HostControl',
        'allowedHosts' =>function()  {
			if(Yii::$app->id != "app-console") {
				return [
                    'sdmisadmin.nios.ac.in',
                    'sdmis.nios.ac.in',
                    'sdmisapi.nios.ac.in',
                    'resultsadmin.nios.ac.in',
				];
			}
		} 
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'student' => [
            'class' => 'yii\web\User',
            'identityClass' => 'common\models\Student',
            'enableAutoLogin' => false,
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSSTUDENTSID'],
        ],
        'libraryUsers' => [
            'class' => 'yii\web\User',
            'identityClass' => 'common\models\LibraryUsers',
            'enableAutoLogin' => false,
            'loginUrl' => ['library-users/login'],
            'identityCookie' => ['name' => 'NIOSSTUDENTSID'],
        ],
        // 'session' => [
        //     'name' => 'advanced-common',
        //     'class' => 'yii\web\Session',
        //     'cookieParams' => ['secure' => false,'httponly' => false, 'lifetime' => 3600 * 24 * 3],
        //     'timeout' => 3600 * 24 * 3,
        //     'useCookies' => true,  
        // ],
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
        'jwt' => [
            'class' => \sizeg\jwt\Jwt::class,
            'key'   => '3khQDzFdwKiVj4PoMGn16yC2xO7RUNsZ',
            // 'key' => 'YlQAJ3oxWmaKZMH6V4eLdjpTcyX50ukF'
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => []
                ],
                'yii\web\YiiAsset' => [
                    'js' => []
                ],
//                'yii\captcha\CaptchaAsset' => [
//                    'js' => []
//                ],
                'yii\grid\GridViewAsset' => [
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
        'digilocker'=> [
            'class' => 'components\DigiLocker',
        ],
        'postalPincode'=> [
            'class' => 'components\PostalPincode',
        ],
        'amazons3' => [
            'class' => 'components\AmazonS3',
            'key' => '',
            'secret' => '',
            'bucket' => '',
            'region' => ''
        ],
        'amazonSqs' => [
            'class' => 'components\amazon\AmazonSqs'
        ],
        'amazonImage' => [
            'class' => 'common\components\AmazonRekognition'
        ],
        'maintenance' => [
            'class' => 'components\Maintenance'
        ],
        'sms' => [
            'class' => 'components\Sms',
            'type' => components\Sms::API_C2C
        ],
        'qrcode' => [
            'class' => '\Da\QrCode\Component\QrCodeComponent'
        ],
        'mobileDetect' => [
            'class' => '\ezze\yii2\mobiledetect\MobileDetect'
        ],
         'webserviceSecure' => [
            'class' => 'common\components\SecurityComponent',
        ],
        'bleapApi' => [
            'class' => 'components\BleapApi',
        ],
        'googleReCaptcha' => [
            'class' => '\common\components\googleReCaptcha\GoogleReCaptcha'
        ],
        'authManager' => [
            'class' => 'common\components\rbac\DbManager',
            // uncomment if you want to cache RBAC items hierarchy
            // 'cache' => 'cache',
        ],
        'authenticator' => [
            'class' => 'components\GoogleAuthenticator'
        ]
    ]
];