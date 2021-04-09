<?php

namespace backend\controllers;

use Yii;
use common\models\MstEvent;
use common\models\caching\ModelCache;
use common\models\search\EventSearch;
use yii\web\UploadedFile;

/**
 * Description of EventController
 *
 * @author Nitish
 */
class EventController extends AdminController
{
    public function actionIndex()
    {
        $searchModel = new EventSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        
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
            $model->load($postParms);
           
            $model->file = UploadedFile::getInstance($model, 'file');
            if(!empty($model->file)){
                $model->media_id = $model->saveMedia();
            }
           
            if(empty($model->media_id)){
                $this->setSuccessMessage('Media Id can not be blank');
            } 
            
            $model->start_date= date('Y-m-d', strtotime($model->start_date));
            $model->end_date= date('Y-m-d', strtotime($model->end_date));

            //print_r($model->start_date);exit();
            if (!empty($model->media_id) && $model->save(false)) {
                $this->setSuccessMessage('Event Data saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['event/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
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
