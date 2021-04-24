<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\OdeReport;


class OdeController extends \backend\controllers\AdminController
{
    public function actionAttendance()
    {
        $searchModel = new OdeReport;

        $queryParams = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->searchOdeAttendance($queryParams);
        // echo "<pre>";  print_r($dataProvider); die;
        return $this->render('attendance-report',[
            'model' => $searchModel,
            'reports' => $dataProvider,
        ]);
    }
}