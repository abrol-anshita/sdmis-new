<?php

namespace backend\controllers\traits;

/**
 * Description of StudentActivityTrait
 *
 * @author Pawan Kumar
 */
trait StudentActivityTrait
{

    public function actionActivity($guid)
    {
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
        $searchModel = new \common\models\search\StudentActivitySearch;
        $searchModel->application_type = \common\models\StudentActivity::APPLICATION_TYPE_ADMISSION;
        $records = $searchModel->searchUserActivity(\Yii::$app->request->queryParams);

        return $this->render('activity-report', [
                    'records' => $records,
                    'searchModel' => $searchModel
        ]);
    }

}
