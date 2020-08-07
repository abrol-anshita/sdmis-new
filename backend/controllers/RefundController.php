<?php

namespace backend\controllers;

use Yii;
use common\models\Transaction;
use common\models\TransactionRefund;
use common\models\TransactionRefundActivity;
use common\models\search\TransactionSearch;
use backend\models\refund\ProcessRefundForm;

/**
 * Description of RefundController
 *
 * @author Nitish
 */
class RefundController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new TransactionSearch;
        $searchModel->status = Transaction::TYPE_STATUS_PAID;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        $processRefundForm = new ProcessRefundForm;
        $processRefundForm->scenario = ProcessRefundForm::SCENARIO_INITIATE_REFUND;

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }

    public function actionInitiate()
    {
        $model = new ProcessRefundForm;
        $model->scenario = ProcessRefundForm::SCENARIO_INITIATE_REFUND;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Transaction refund initiated successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }

            $this->setErrorMessage('Transaction refund initiation failed.');
            return $this->redirect(Yii::$app->request->referrer);
        }
    }

    public function actionView($guid)
    {
        $id = Yii::$app->security->validateData($guid, Yii::$app->params['hashKey']);
        $transactionModel = Transaction::findById($id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($transactionModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }
        $transactionRefundModel = TransactionRefund::findByTransactionId($transactionModel->id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        return $this->render('view', [
            'transactionModel' => $transactionModel,
            'transactionRefundModel' => $transactionRefundModel
        ]);
    }

    public function actionSummary()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new TransactionSearch;
        $dataProvider = $searchModel->refundSearch(\Yii::$app->request->queryParams);

        $processRefundForm = new ProcessRefundForm;
        $processRefundForm->setScenario(ProcessRefundForm::SCENARIO_PROCESS_REFUND);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }

    public function actionProcess()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new ProcessRefundForm;
        $model->scenario = ProcessRefundForm::SCENARIO_PROCESS_REFUND;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->processRefund()) {
                $this->setSuccessMessage('Transaction refund processed successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }

            $this->setErrorMessage('Transaction process refund failed.');
            return $this->redirect(Yii::$app->request->referrer);
        }
    }
    
    public function actionViewRefund($guid)
    {
        $transactionRefundModel = TransactionRefund::findByGuid($guid, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if(empty($transactionRefundModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }
        
        return $this->render('view-refund', [
            'transactionRefundModel' => $transactionRefundModel
        ]);
    }
    
    public function actionSchedule($guid)
    {
        $id = Yii::$app->security->validateData($guid, Yii::$app->params['hashKey']);
        $transactionModel = Transaction::findById($id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if(empty($transactionModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }
        
        try{
            $transactionObj = new Transaction();
            $result = $transactionObj->processScheduler($transactionModel->id, $transactionModel->type);
            if($result == true){
                $this->setSuccessMessage('Transaction has been updated successfully');
            }else{
                $this->setErrorMessage($transactionObj->schedulerJobError);
            }
            
            return $this->redirect(Yii::$app->request->referrer);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        
        
    }

}
