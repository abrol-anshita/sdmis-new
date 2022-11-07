<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use backend\controllers\AdminController;
use common\models\Permission;
use common\models\BulkTransaction;
use common\models\search\BulkTransactionSearch;
use common\models\caching\ModelCache;

/**
 * Description of BulkTransactionController
 *
 * @author HP
 */
class BulkTransactionController extends AdminController
{
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasProjectManagerRole() && !Yii::$app->user->hasOoscManagerRole() && !Yii::$app->user->hasStudyCenterRole() &&!Yii::$app->user->hasProjectManagerJEURole()){
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new BulkTransactionSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionScheduler()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }       
        
        $model = $this->findByModel($postParams['id']);

        $process = $model->processScheduler($model->id, $model->bank_type);

        return 1;
    }

    public function actionViewDetails($id)
    {
        $model = $this->findByModel($id);
        return $this->render('view-details', ['model' => $model]);
    }
    
    public function findByModel($id)
    {
        $model = BulkTransaction::findById($id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === null) {
            throw new \components\exceptions\AppException("Oops! You trying to access Bulk transaction doesn't exist or deleted.");
        }
        return $model;
    }

    public function actionCheckStatus()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $template = '';
        $model = $this->findByModel($postParams['id']);

        if ($model->status == BulkTransaction::TYPE_STATUS_PAID) {
            throw new \components\exceptions\AppException('Oops! You have already paid');
        }
        if (strtolower($model->type) !== strtolower(BulkTransaction::PAYU)) {
            throw new \components\exceptions\AppException('Oops! You are not authorised to access this page');
        }

        try {
            $payuObj = new \packages\payment\Payu;
            $payuObj->setCredentials($model->bank_type);
            $payuObj->verifyPayment($model->transaction_id);
            
            if (!empty($payuObj->response['transaction_details'][$model->transaction_id])) {
                $this->updateTransaction($payuObj->response['transaction_details'][$model->transaction_id]);
            }
            
            $template = $this->renderAjax('partials/_view-form.php', ['payu' => $payuObj->response]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException('Oops! Data you trying to access doesn\'t exist.');
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}
