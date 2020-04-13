<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\AcademicYear;
use common\models\caching\ModelCache;

class AwardEntryController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\AcademicYearSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionImport()
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
//        ini_set("memory_limit", "-1");
//        set_time_limit(0);
//        $results = [];
//        $model = new \backend\models\ImportForm();
//        if (Yii::$app->request->isPost) {
//            if ($model->upload()) {
//                $studyCenterWorker = new \common\components\workers\StudyCenterWorker($model->file);
//                $results = $studyCenterWorker->import();
//            }
//        }
//        return $this->render('import', [
//                    'model' => $model,
//                    'results' => $results
//        ]);
        return $this->render('import');
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if($guid !== NULL) {
            $model = AcademicYear::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
            $code = $model->code;
            $model->from_date = date('d-m-Y', strtotime($model->from_date));
            $model->to_date = date('d-m-Y', strtotime($model->to_date));
        }
        else {
            $model = new AcademicYear;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['AcademicYear']['code'] = $code;
                $postParms['AcademicYear']['from_date'] = date('Y-m-d', strtotime($postParms['AcademicYear']['from_date']));
                $postParms['AcademicYear']['to_date'] = date('Y-m-d', strtotime($postParms['AcademicYear']['to_date']));
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Academic Year saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['academic-year/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = AcademicYear::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Academic Year!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Academic Year deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['academic-year/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = AcademicYear::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Academic Year!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
