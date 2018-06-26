<?php

namespace frontend\modules\admin\controllers\common;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \frontend\modules\admin\controllers\AdminController
{
    public function actionIndex()
    {
        $model = new \common\models\search\StudentSearch;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

}
