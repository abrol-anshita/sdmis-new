<?php

namespace backend\controllers;

use Yii;
use result\models\LogPlaResultApi;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use components\UllasApi;

/**
 * Description of LogPlaResultApiController
 *
 * @author Jasbeer Singh
 */
class LogPlaResultController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STREAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \result\models\search\LogPlaResultApiSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($id)
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = LogPlaResultApi::findByLearnerId($id, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            // echo '<pre>'; print_r($model);die;
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Log PLA Result!");
            }
            
            return $this->render('view', [
                'model' => $model
            ]);

            // return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            echo $ex->getMessage();die;
            throw new \yii\web\HttpException("Invalid request.");
        }
    }

    public function actionUpdateStatus()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        // print_r($postParams);die;
        $model = LogPlaResultApi::findByLearnerId($postParams['id'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        // print_r($model);die;

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Learner ID!");
        }
            
        try {
            $model->status = $postParams['status'];
            $model->discrepancy_details = $postParams['message'];
            // $model->modified_by = Yii::$app->user->id;
            if ($model->save(TRUE, ['status', 'discrepancy_details'])) {
                if ($postParams['status'] == LogPlaResultApi::STATUS_REJECTED) {
                    $ullasApiObj = new UllasApi();
                    $ullasApiObj->updateDiscrepancyRecords([
                        [
                            "nic_result_id" => $model->nic_result_id,
                            "discrepancy_details" => $postParams['message']
                        ]
                    ]);
                }
            }

            $this->setSuccessMessage('Log Pla Result updated successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['log-pla-result/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = LogPlaResultApi::findByLearnerId($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Stream!");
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
    
    private function findByModel($guid)
    {
        $model = LogPlaResultApi::findByLearnerId($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Stream!");
        }
        return $model;
    }

}
