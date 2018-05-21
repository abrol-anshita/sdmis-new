<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\RegistrationSession;
use common\models\search\RegistrationSessionSearch;
use common\models\caching\ModelCache;

/**
 * RegistrationSessionController implements the CRUD actions for RegistrationSession model.
 */
class RegistrationSessionController extends AdminController
{
    /**
     * Lists all RegistrationSession models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RegistrationSessionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if($guid !== NULL) {
            $model = RegistrationSession::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new RegistrationSession;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Registration Session saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['registration-session/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }
    
    public function actionDelete($guid)
    {
        $model = RegistrationSession::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Academic Year!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Registration Session deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['registration-session/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }
    
    public function actionStatus($guid)
    {
        try {
            $model = RegistrationSession::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Registration Session!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }
}
