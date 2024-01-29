<?php

namespace backend\controllers;

use Yii;
use common\models\Student;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of StudentActivityController
 *
 * @author Nitish Mallick
 */
class StudentActivityController extends AdminController
{

    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ACTIVITY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ACTIVITY_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        
        $searchModel = new StudentActivitySearch;
        $searchModel->student_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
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
