<?php

namespace backend\controllers;

use Yii;
use common\models\AccountHead;
use common\models\Transaction;
use common\models\TransactionRefund;
use common\models\TransactionRefundActivity;
use common\models\search\TransactionSearch;
use backend\models\refund\ProcessRefundForm;
use common\models\AuthItem;
/**
 * Description of RefundController
 *
 * @author Nitish
 */
class RefundController extends AdminController
{
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole() && !Yii::$app->user->hasAccountsMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::REFUND_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
    
    public function actionExportTransaction()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_REFUND_TRANSACTIONS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new TransactionSearch;
        $searchModel->status = Transaction::TYPE_STATUS_PAID;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        $transactionModel = $dataProvider->getModels();
        $filename = 'RefundTransaction'.time().'.csv';
        
        $headerFields = [
                0 => 'Date',
                1 => 'Transaction No',
                2 => 'Gateway Id',
                3 => 'Student Name',
                4 => 'Account Head',
                5 => 'Bank Name',
                6 => 'Status',
                7 => 'Is Consumed',
                8 => 'Amount',
            ];

        $output = "";
        for ($f = 0; $f < count($headerFields); $f++) {
            $output .= '"' . $headerFields[$f] . '",';
        }
        $output .= "\r\n";
        if(!empty($transactionModel)){
            $accountHeads = AccountHead::getAccountHeadDropdown();
            foreach ($transactionModel as $trasaction) {
                $output .= '"' . date('d-m-Y H:i:s', $trasaction->created_on) . '",' ; 
                $output .= '"' . (( $trasaction->transaction_id != null ) ? $trasaction->transaction_id : '') . '",' ; 
                $output .= '"' . (( $trasaction->gateway_id != null ) ? $trasaction->gateway_id : '') . '",' ; 
                $output .= '"' . strtoupper($trasaction->student->name) . '",' ; 
                $output .= '"' . (( $accountHeads[$trasaction->studentFees->account_head] != null ) ? $accountHeads[$trasaction->studentFees->account_head] : '') . '",' ; 
                $output .= '"' . $trasaction->type . '",' ; 
                $output .= '"' . $trasaction->status . '",' ; 
                $output .= '"' . (!empty(Transaction::getIsconsumedStatus()[$trasaction->is_consumed]) ? Transaction::getIsconsumedStatus()[$trasaction->is_consumed] : '') . '",' ; 
                $output .= '"' . $trasaction->amount . '",' ; 
                $output .= "\r\n";
            }
            
        }
        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($filename);
        $response->content = $output;
        
    }

    public function actionInitiate()
    {
        if (!Yii::$app->user->can(AuthItem::INITIATE_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::REFUND_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::REFUND_SUMMARY)) {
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
    
    public function actionRefundExport()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_REFUND_TRANSACTIONS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new TransactionSearch;
        $dataProvider = $searchModel->refundSearch(\Yii::$app->request->queryParams);
        $refundModel = $dataProvider->getModels();
        $filename = 'RefundSummary'.time().'.csv';
        
        $headerFields = [
                0 => 'Created On',
                1 => 'Transaction No',
                2 => 'Gateway ID',
                3 => 'Amount',
                4 => 'Student Name',
                5 => 'Refund Reference No',
                6 => 'Refund Date',
                7 => 'Bank Name',
                8 => 'Is Consumed',
                9 => 'Status',
            ];
        
        $output = "";
        for ($f = 0; $f < count($headerFields); $f++) {
            $output .= '"' . $headerFields[$f] . '",';
        }
        $output .= "\r\n";
        if(!empty($refundModel)){
            foreach ($refundModel as $refund) {
                $output .= '"' . date('d-m-Y H:i:s', $refund->created_on) . '",' ; 
                $output .= '"' . $refund->transaction->transaction_id . '",' ; 
                $output .= '"' . $refund->transaction->gateway_id . '",' ; 
                $output .= '"' . $refund->amount . '",' ; 
                $output .= '"' . strtoupper($refund->transaction->student->name) . '",' ; 
                $output .= '"' . $refund->refund_reference_no . '",' ; 
                $output .= '"' . ( !empty($refund->refund_date) ? date('d-m-Y H:i:s', $refund->refund_date) : '' ) . '",' ; 
                $output .= '"' . $refund->transaction->type . '",' ; 
                $output .= '"' . (!empty(Transaction::getIsconsumedStatus()[$refund->transaction->is_consumed]) ? Transaction::getIsconsumedStatus()[$refund->transaction->is_consumed] : '') . '",' ; 
                $output .= '"' . (!empty(TransactionRefund::getStatus()[$refund->status]) ? TransactionRefund::getStatus()[$refund->status] : '') . '",' ; 
                $output .= "\r\n";
            }
            
        }
        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($filename);
        $response->content = $output;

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
        if (!Yii::$app->user->can(AuthItem::REFUND_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::SCHEDULE_TRANSACTIONS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
