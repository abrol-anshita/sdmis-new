<?php

namespace frontend\modules\admin;

use Yii;
/**
 * AdminModule module definition class
 * 
 * @author Pawan Kumar
 */
class AdminModule extends \yii\base\Module
{
    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'frontend\modules\admin\controllers';
    
    public function init()
    {
        parent::init();
        
        Yii::$app->errorHandler->errorAction = '/admin/error/error';
        Yii::$app->user->loginUrl = '/admin/auth/login';
        Yii::$app->defaultRoute = '/admin/home/index';
        Yii::$app->homeUrl = '/admin/home/index';
        
    }
}
