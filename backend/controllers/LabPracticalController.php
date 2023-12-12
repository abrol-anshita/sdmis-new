<?php
namespace backend\controllers;

use Yii;
use common\models\LabPractical;
use common\models\caching\ModelCache;
use common\models\search\LabPracticalSearch;
use yii\web\UploadedFile;
use common\models\AuthItem;

class LabPracticalController extends AdminController
{
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()&& !Yii::$app->user->hasOnDemandMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::LAB_PRACTICAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::LAB_PRACTICAL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new LabPracticalSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::LAB_PRACTICAL_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        if($guid !== NULL) {
            $model = LabPractical::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new LabPractical;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            $model->load($postParms);
            $model->file = UploadedFile::getInstance($model, 'file');
            if(!empty($model->file)){
                $model->media_id = $model->saveMedia();
            }
            if(empty($model->media_id)){
                $this->setSuccessMessage('Media Id can not be blank');
            }
            if (!empty($model->media_id) && $model->save(false)) {
                $this->setSuccessMessage('Lab Practical saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['lab-practical/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }
    
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LAB_PRACTICAL_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        $model = LabPractical::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Academic Year!");
        }
            
        try {
            $model->delete();
            $this->setSuccessMessage('Lab Practical deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['lab-practical/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LAB_PRACTICAL_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        try {
            $model = LabPractical::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid details!");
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


