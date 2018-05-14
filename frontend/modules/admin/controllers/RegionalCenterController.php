<?php

namespace frontend\modules\admin\controllers;

use Yii;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of RegionalCenterController
 *
 * @author Ravi Sikarwar
 */
class RegionalCenterController extends AdminController
{

    public function actionIndex()
    {
        $this->render('index');
    }

    public function actionImport()
    {
        set_time_limit(-1);
        $results = [];
        $model = new \app\modules\admin\models\ImportForm;
        if (Yii::$app->request->isPost) {
            if ($model->upload()) {
                $regionalCenterWorker = new \common\components\workers\RegionalCenterWorker($model->file); // new \common\components\workers\StudentWorker($model->response['cdnPath']);
                $results = $regionalCenterWorker->import();
            }
        }
        return $this->render('import', [
                    'model' => $model,
                    'results' => $results
        ]);
    }

}
