<?php

namespace backend\controllers;

use Yii;
use common\models\ResultCorrection;
use common\models\caching\ModelCache;
use common\models\search\ResultCorrectionSearch;
use common\models\AuthItem;

/**
 * Description of ResultCorrectionmController
 *
 * @author Gaurvi Jain
 */

class ResultCorrectionController extends AdminController
{
    /**
     * 
     * @param type $action
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::RESULT_CORRECTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    /**
     * 
     * @return type
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::RESULT_CORRECTION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $searchModel = new ResultCorrectionSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     */
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::RESULT_CORRECTION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if ($guid !== NULL) {
            $model = $this->findByModel($guid);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new ResultCorrection;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Record saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['result-correction/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::RESULT_CORRECTION_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
            
        try {
            $model->delete();
            $this->setSuccessMessage('Record deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['result-correction/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::RESULT_CORRECTION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findByModel($guid);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function findByModel($guid)
    {
        $model = ResultCorrection::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Record!");
        }
        return $model;
    }
}
