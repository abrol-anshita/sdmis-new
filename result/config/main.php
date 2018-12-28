<?php

$params = array_merge(
        require(__DIR__ . '/../../common/config/params.php'),
        require(__DIR__ . '/../../common/config/params-local.php'),
        require(__DIR__ . '/params.php'), 
        require(__DIR__ . '/params-local.php')
);

return [
    'id' => '_nios-result',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'result\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'user' => [
            'class' => 'common\components\User',
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => false,
            'enableSession' => true,
            'loginUrl' => ['auth/login'],
            'identityCookie' => ['name' => 'NIOSUSERSID']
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
        ],
        'amazons3' => [
            'class' => 'components\AmazonS3',
            'key' => 'AKIAIOH3WGARUAXXFU6A',
            'secret' => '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',
            'bucket' => 'nios-result',
            'region' => 'ap-south-1'
        ],
    ],
    'params' => $params,
];
