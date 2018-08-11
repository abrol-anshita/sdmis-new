<?php

namespace frontend\modules\admin\controllers;

use Yii;
/**
 * Description of ExistingStudentController
 *
 * @author Pawan Kumar
 */
class ExistingStudentController extends AdminController
{
    public function actionIndex()
    {
        $searchModel = new \common\models\search\ExistingStudentSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($enrollment)
    {
        $model = \common\models\ExistingStudent::findByEnrollmentNo($enrollment);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access student doesn't exists or deleted.");
        }
        
        return $this->render('view', [
                    'student' => $model,
        ]);
    }

}
