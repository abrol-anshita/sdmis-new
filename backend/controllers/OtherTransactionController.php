<?php

namespace backend\controllers;

use Yii;
use common\models\OtherTransaction;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use common\models\OtherFee;
use components\exceptions\AppException;

/**
 * Description of OtherTransactionController
 *
 * @author Anshita
 */
class OtherTransactionController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::OTHER_TRANSACTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::OTHER_TRANSACTION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\OtherTransactionSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCheckStatus()
    {
        if(!Yii::$app->user->can(AuthItem::BULK_TRANSACTION_CHECK_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $template = '';
        $model = $this->findByModel($postParams['id']);

        if ($model->status == OtherTransaction::TYPE_STATUS_PAID) {
            throw new \components\exceptions\AppException('Oops! You have already paid');
        }

        try {
            $payuObj = new \components\PayuMoney(['paymentMethod' => $model->type]);
            $payuObj->verifyPayment($model->transaction_id);
            // print_r($payuObj->response);die('vv');
            
            if (!empty($payuObj->response['transaction_details'][$model->transaction_id])) {
                $this->updateTransaction($payuObj->response['transaction_details'][$model->transaction_id]);
            }
            
            $template = $this->renderAjax('partials/_view-form.php', ['payu' => $payuObj->response]);
        }
        catch (\Exception $ex) {
            echo $ex->getMessage();die;
            throw new \components\exceptions\AppException('Oops! Data you trying to access doesn\'t exist.');
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    private function updateTransaction($gatewayResponse)
    {
        if (empty($gatewayResponse)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        // $transactionId = $session->get($payuSessionKey);
        $transactionId = $gatewayResponse['txnid'] ?? '';
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $status = OtherTransaction::TYPE_STATUS_FAILED;
            if ($gatewayResponse['status'] == OtherTransaction::PAYMENT_SUCCESS) {
                $status = OtherTransaction::TYPE_STATUS_PAID;
            }

            $transactionModel = OtherTransaction::findByTransactionId($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            $transactionModel->response_amount = $gatewayResponse['amt'];
            $transactionModel->status = $status;
            $transactionModel->failed_msg = $gatewayResponse['error_Message'];

            if ($gatewayResponse['status'] == OtherTransaction::PAYMENT_SUCCESS) {
                $transactionModel->is_consumed = OtherTransaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $gatewayResponse['mihpayid'];
            }

            $transactionModel->response = \yii\helpers\Json::encode($gatewayResponse);
            if ($transactionModel->save() && $gatewayResponse['status'] == OtherTransaction::PAYMENT_SUCCESS) {
                OtherFee::processAfterSuccessfullPayment([
                    // 'studyCenterId' => $this->studyCenterId,
                    'studyCenterId' => $transactionModel->reference_id,
                    'otherFeeId' => $transactionModel->other_fees_id,
                ]);
            }
            $transaction->commit();

            // $session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            // $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', [
            'transactionId' => $transactionId,
        ]);
    }

    public function findByModel($id)
    {
        $params = ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT];
        $model = OtherTransaction::findById($id, $params);
        if ($model === null) {
            throw new \components\exceptions\AppException("Oops! You trying to access Other transaction doesn't exist or deleted.");
        }
        return $model;
    }
}
