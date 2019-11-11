<?php

namespace backend\controllers;

use Yii;
class ExamOnDemandController extends AdminController
{
    public function actionIndex()
    {
        $searchModel = new BlockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionCreate()
    {
        $model = new \backend\models\ExamOnDemandForm;
        if (Yii::$app->request->isPost) {
            
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Entry saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-on-demand/create']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
         return $this->render('create',[
             'model' => $model,
         ]);
    }
}
