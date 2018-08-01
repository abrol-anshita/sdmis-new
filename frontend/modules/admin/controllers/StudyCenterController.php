<?php

namespace frontend\modules\admin\controllers;

use Yii;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of RegionalCenterController
 *
 * @author Ravi Sikarwar
 */
class StudyCenterController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\StudyCenterSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
       
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Import proccess
     * @return type
     */
    public function actionImport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $results = [];
        $model = new \frontend\modules\admin\models\ImportForm();
        if (Yii::$app->request->isPost) {
            if ($model->upload()) {
                $studyCenterWorker = new \common\components\workers\StudyCenterWorker($model->file);
                $results = $studyCenterWorker->import();
            }
        }
        return $this->render('import', [
                    'model' => $model,
                    'results' => $results
        ]);
    }

}
