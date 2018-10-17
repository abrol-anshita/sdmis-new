<?php

namespace frontend\modules\admin\controllers\traits;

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
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    
    public function actionAllActivity()
    {
        $searchModel = new \common\models\search\StudentActivitySearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
