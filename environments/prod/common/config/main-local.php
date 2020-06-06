<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=samis-cluster.cluster-cxxvfg4pfd5f.ap-south-1.rds.amazonaws.com;dbname=sdmis',
            'username' => 'admin',
            'password' => 'NgLuWCx6pc2rRy2wW2fl',
            'charset' => 'utf8',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
        ],
    ],
];
