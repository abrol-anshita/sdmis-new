<?php

namespace backend\controllers;

use Yii;
use common\models\Student;
//use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;

/**
 * Description of LogStudentResultCorrectionController
 *
 * @author Gaurvi Jain
 */
class LogStudentResultCorrectionController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
     public function actionIndex($guid)
    {
        
    }

    public function findByModel($guid)
    {
        $model = Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student doesn't exist or deleted.");
        }
        return $model;
    }

}
