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
    
    public function actionTmaList()
    {
        $this->_checkTMAEntry();
        $searchModel = new \common\models\search\ExistingStudentTmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_PREVIOUS_YEAR);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_PREVIOUS_YEAR
        ]);
    }
    
    private function _checkTMAEntry()
    {
        $entryOpen = true;
        if (Yii::$app->user->hasStudyCenterRole())
        {       
            $entryOpen = \common\models\BlockDate::getAITMAValidity();
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole())
        {
             $entryOpen = \common\models\BlockDate::getRCTMAValidity();
        }
        if(!$entryOpen){
            throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        }
    }
}
