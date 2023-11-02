<?php

namespace backend\controllers;

use Yii;
use common\models\Student;
/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \backend\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }
    
    public function actionGenerateReferenceNo()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $count = 0;
        $students = Student::find()
                ->select('id')
                ->where(['pay_status' => 1, 'existing_learner' => 0])
                ->andWhere('reference_no IS NULL')
                ->andWhere('regional_code is NOT NULL')
                ->asArray()->all();
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
            $count++;
        }
        echo 'Reference No Generated for -'.$count;
        exit;
    }
}
