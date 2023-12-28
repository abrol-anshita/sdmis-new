<?php

namespace backend\controllers\traits;
use Yii;
use common\models\AuthItem;
/**
 * Description of StudentActivityTrait
 *
 * @author Pawan Kumar
 */
trait StudentActivityTrait
{

    public function actionActivity($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TRAIT_ACTIVITY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = $this->findByModel($guid);

        $searchModel = new \common\models\search\StudentActivitySearch;
        $searchModel->student_id = $model->id;
        $searchModel->application_type = \common\models\StudentActivity::APPLICATION_TYPE_ADMISSION;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    
    public function actionAllActivity()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TRAIT_ALL_ACTIVITY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\StudentActivitySearch;
        $searchModel->application_type = \common\models\StudentActivity::APPLICATION_TYPE_ADMISSION;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionActivityReport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TRAIT_ACTIVITY_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\StudentActivitySearch;
        $searchModel->application_type = \common\models\StudentActivity::APPLICATION_TYPE_ADMISSION;
        $records = $searchModel->searchUserActivity(\Yii::$app->request->queryParams);

        return $this->render('activity-report', [
                    'records' => $records,
                    'searchModel' => $searchModel
        ]);
    }

}
