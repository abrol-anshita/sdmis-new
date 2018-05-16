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
        $this->render('index');
    }

    /**
     * Import proccess
     * @return type
     */
    public function actionImport()
    {
        set_time_limit(-1);
        $results = [];
        $model = new \app\modules\admin\models\ImportForm;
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
