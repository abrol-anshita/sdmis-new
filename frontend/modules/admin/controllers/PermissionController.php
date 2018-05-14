<?php

namespace frontend\modules\admin\controllers;

/**
 * Description of PermissionController
 *
 * @author Pawan Kumar
 */
class PermissionController extends AdminController
{
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;
    }
    
    public function addPermission() {}
}
