<?php

namespace backend\controllers;

use Yii;
use common\models\MstEvent;
use common\models\Permission;
use common\models\caching\ModelCache;
use common\models\search\EventSearch;
use common\models\AuthItem;
use yii\web\UploadedFile;

/**
 * Description of EventController
 *
 * @author Nitish
 */
class EventController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::EVENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::EVENT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new EventSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::EVENT_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if($guid !== NULL) {
            $model = MstEvent::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new MstEvent;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            $postParms["MstEvent"]["start_date"] = date("Y-m-d", strtotime($postParms["MstEvent"]["start_date"]));
            $postParms["MstEvent"]["end_date"] = date("Y-m-d" , strtotime($postParms["MstEvent"]["end_date"]));
            $model->load($postParms);
            $model->file = UploadedFile::getInstance($model, 'file');
            if(!empty($model->file)){
                $model->media_id = $model->saveMedia();
            }
            // if(empty($model->media_id)){
            //     $this->setSuccessMessage('Media Id can not be blank');
            // }
            if ($model->save(false)) {
                $this->setSuccessMessage('Event Data saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['event/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::EVENT_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = MstEvent::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Academic Year!");
        }
            
        try {
            $model->delete();
            $this->setSuccessMessage('Event deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['event/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::EVENT_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = MstEvent::findByGuid($guid, [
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
