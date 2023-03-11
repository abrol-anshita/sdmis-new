<?php

namespace backend\controllers;

use Yii;
use common\models\StudentResul;
use common\models\caching\ModelCache;

/**
 * Description of StudentResultController
 *
 * @author Jaspreet Kaur
 */
class StudentResultController extends AdminController
{
    protected $studyCenterId = NULL;

    public function actionStudentResult()
    {
        
        //print_r($this->studyCenterId);die;
        $model = new \common\models\search\StudentResultGradesSearch;
        $model->study_center_id = $this->studyCenterId;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);
        
        return $this->render('student-result', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

}
