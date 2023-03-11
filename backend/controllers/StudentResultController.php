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
    
    public function actionStudentResult()
    {
        $model = new \common\models\search\StudentResultGradesSearch;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);
        return $this->render('student-result', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

}
