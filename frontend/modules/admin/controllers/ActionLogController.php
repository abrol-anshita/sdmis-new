<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\ActionLog;
use common\models\Student;
use common\models\search\ActionLogSearch;
use common\models\caching\ModelCache;

/**
 * Description of ActionLogController
 *
 * @author Nitish Mallick
 */
class ActionLogController extends AdminController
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
        $searchModel = new ActionLogSearch;
        $searchModel->student_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function findByModel($guid)
    {
        $stdParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $model = Student::findByGuid($guid, $stdParams);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return $model;
    }
}
