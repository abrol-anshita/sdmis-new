<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
/**
 * Description of ExistingStudentController
 *
 * @author Pawan Kumar
 */
class ExistingStudentController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::EXISTING_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
         throw new \components\exceptions\AppException("Sorry, Currently this Existing student manager is maintainance mode. please try again later.");
        $searchModel = new \common\models\search\ExistingStudentSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($enrollment)
    {
        $model = $this->findByModel($enrollment);
        return $this->render('view', [
                    'student' => $model,
        ]);
    }

    public function actionUpdate($enrollment)
    {
        $model = $this->findByModel($enrollment, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if ($model->load($postData) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Existing student updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['existing-student/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('update', ['model' => $model]);
    }
    
    private function findByModel($enrollment, $params = [])
    {
        $model = \common\models\ExistingStudent::findByEnrollmentNo($enrollment, $params);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access student doesn't exists or deleted.");
        }
        
        return $model;
    }
    
    public function actionUploadSecondary()
    {
        
        $model = new \backend\models\MultipleUploadForm();
        if (Yii::$app->request->isPost) {
            $model->imageFiles = \yii\web\UploadedFile::getInstances($model, 'imageFiles');
            if ($model->upload()) {
                // file is uploaded successfully
                return;
            }
        }

        return $this->render('upload', ['model' => $model]);
    }

    public function actionUploadSrSecondary()
    {
        
    }
}
