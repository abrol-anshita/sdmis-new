<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Student;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;

/**
 * Description of StudentActivityController
 *
 * @author Nitish Mallick
 */
class StudentActivityController extends AdminController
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
