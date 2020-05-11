<?php

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Permission;
use backend\models\TocForm;
/**
 * Description of TocaManager
 *
 * @author HP
 */
class TocManagerController extends AdminController
{
    public function actionImport()
    {
        $model = new TocForm;
        
        if(Yii::$app->request->isPost){
            if ($model->load(Yii::$app->request->post())) {
                $tocUpdate =  $model->save();
                $message = 'success -'.$tocUpdate['success'].' and failed - '.$tocUpdate['failed'];
                $this->setSuccessMessage($message);
                return $this->refresh();
            }
        }
        return $this->render('import',[
            'model' => $model
        ]);
    }
    
    public function actionExport()
    {
        $model = new TocForm();
        $requestParams = \Yii::$app->request->queryParams;
        if(!empty($requestParams)){
            $params = [
                'academicYearCode' => $model->academic_year_code,
                'stream' => $model->stream_code,
                'course' => $mdoel->course,
                'tocStatus' => $model->toc_status
            ];
            $data = $model->getExportData($params);
        }
        print_r($data);
        die;
        return $this->render('export',[
            'model' => $model
        ]);
        
    }
}
