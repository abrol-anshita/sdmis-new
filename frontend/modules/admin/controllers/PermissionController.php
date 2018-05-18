<?php

namespace frontend\modules\admin\controllers;

use Yii;
/**
 * Description of PermissionController
 *
 * @author Pawan Kumar
 */
class PermissionController extends AdminController
{
    public function actionIndex()
    {
        $this->_createCorePermission();
    }
    


    public function _createCorePermission()
    {
        //http://developers-club.com/posts/235485/
        
        $dbSchema  = Yii::$app->db->schema;
        $tables = $dbSchema->getTableSchemas();
        print "<pre>";
        print_r($tables);die;
        
        

//        $login = $authManager->createPermission('login');
//        $logout = $authManager->createPermission('logout');
//        $error = $authManager->createPermission('error');
//        $signUp = $authManager->createPermission('sign-up');
//        $index = $authManager->createPermission('index');
//        $view = $authManager->createPermission('view');
//        $update = $authManager->createPermission('update');
//        $delete = $authManager->createPermission('delete');
    }
    
    public function getAllModules()
    {
        $list = [
            'academicYear', 'board', 'course', 'courseGroup', 'courseGroupSubject', 'location', 'role',
            'stream', 'studyCenter', 'studyMedium', 'subject', 'user', 'permission', 'listType'
        ];
    }

}
