<?php

namespace frontend\modules\admin\controllers\common;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \frontend\modules\admin\controllers\AdminController
{
    public function actionIndex($type=NULL)
    {
        
        if (isset($type) && !empty($type) && !in_array($type, [\common\models\Student::TYPE_PAID, \common\models\Student::TYPE_UNPAID])) {
            throw new \components\exceptions\AppException('Invalid type');
        }
        try {
            $model = new \common\models\search\StudentSearch;
            $model->type = $type;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);

            return $this->render('index', [
                        'type' => $type,
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    
    }
    
    public function actionDashboard()
    {
        $model = new \common\models\search\StudentSearch;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);

        return $this->render('dashboard', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

   

}
