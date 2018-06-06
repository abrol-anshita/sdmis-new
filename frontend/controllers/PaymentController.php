<?php

namespace frontend\controllers;

use Yii;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController
{

    private $payuObj;
    private $iciciObj;

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = FALSE;

        $this->_setPayuConfig();
        $this->_setIciciConfig();

        $parentAction = parent::beforeAction($action);
        return $parentAction;
    }

    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuProcess()
    {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }

        $postParams = \Yii::$app->request->post();
        $guid = isset($postParams['guid']) ? $postParams['guid'] : '';
        if (empty($guid)) {
            throw new \components\exceptions\AppException("Oops! guid argument(s) missing");
        }
        // check unqid id registration

        $params = [
            'guid' => $guid,
        ];
        $model = ''; // find registration model based on guid 
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! Look like Registration data doesn't exist or deleted.");
        }


        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('PU');

        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $amount,
            'productinfo' => $postParams['productinfo'],
            'firstname' => $postParams['firstname'],
            'email' => $postParams['email'],
            'udf1' => $postParams['udf1'],
            'udf2' => $postParams['udf2'],
            'udf3' => $postParams['udf3'],
            'udf4' => $postParams['udf4'],
            'udf5' => $postParams['udf5'],
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['phone'] = $postParams['phone'];
        $requestedParams['surl'] = $postParams['surl'];
        $requestedParams['furl'] = $postParams['furl'];
        $requestedParams['service_provider'] = $postParams['service_provider'];

        //Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => \common\models\Transaction::TYPE_PAYU,
            'registration_id' => $model->id,
            'module' => \common\models\Transaction::MODULE_REGISTRATION,
            'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $payment['totalAmount'],
            'requested_data' => \yii\helpers\Json::encode($requestedParams)
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
        }

        Yii::$app->session->set($orderId, $transactionId);

        return $this->render('payu-redirect', [
                    'action' => $this->payuObj->api . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }

    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuSuccess()
    {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }

        $postParams = Yii::$app->request->post();

        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            if ($postParams['status'] == 'success') {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId);
            $transactionModel->amount = $postParams['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($postParams);
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuFailed()
    {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }

        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            $transactionModel = \common\models\Transaction::findById($transactionId);
            $transactionModel->amount = $postParams['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($postParams);
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function iciciPayment()
    {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }

        $postParams = \Yii::$app->request->post();
        $guid = isset($postParams['guid']) ? $postParams['guid'] : '';
        if (empty($guid)) {
            throw new \components\exceptions\AppException("Oops! guid argument(s) missing");
        }
        // check unqid id registration
        $params = [
            'guid' => $guid,
        ];
        $model = ''; // find registration model based on guid 
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! Look like Registration data doesn't exist or deleted.");
        }
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('IC');

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $amount = '';
            $userId = \Yii::$app->user->id;
            $mobile = '';
            $mandatory_fields = $orderId . "|" . $this->iciciObj->submerchantKey . "|" . $amount;

            $course = '';
            $optional_fields = "|20|20|20|20|20|20";

            // Start Encrypted Form 
            $enc_ref_no = $this->aes128Encrypt($orderId, ICICI_AESKEY);
            $enc_amount = $this->aes128Encrypt($amount, ICICI_AESKEY);
            $enc_submerchant_id = $this->aes128Encrypt(ICICI_SUB_MERCHANT_KEY, ICICI_AESKEY);
            $enc_return_url = $this->aes128Encrypt(ICICI_RETURN_URL, ICICI_AESKEY);
            $enc_paymode = $this->aes128Encrypt(ICICI_PAYMENT_MODE, ICICI_AESKEY);
            $enc_mandacory_fields = $this->aes128Encrypt($mandatory, ICICI_AESKEY);
            $enc_optional_fields = $this->aes128Encrypt($optional_fields, ICICI_AESKEY);

            $transactionData['amount'] = $amount;
            $transactionData['userId'] = $userId;
            $transactionData['mobile'] = $mobile;
            $transactionData['mandatoryFields'] = $mandatory_fields;
            $postParams['course'] = $course;
            $postParams['optionalFields'] = $optional_fields;
            $postParams['encRefNo'] = $enc_ref_no;
            $postParams['encAmount'] = $enc_amount;
            $postParams['encSubmerchantId'] = $enc_submerchant_id;
            $postParams['encReturnUrl'] = $enc_return_url;
            $postParams['encPaymode'] = $enc_paymode;
            $postParams['encMandatoryFields'] = $enc_mandacory_fields;
            $postParams['encOptionalFields'] = $enc_optional_fields;

            $transactionData = [
                'transaction_id' => $orderId,
                'type' => \common\models\Transaction::TYPE_ICICI,
                'registration_id' => $model->id,
                'module' => \common\models\Transaction::MODULE_REGISTRATION,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $amount,
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            // save into transaction detail
            $transactionDetailModel = new \common\models\base\TransactionDetail();
            $transactionDetailModel->isNewRecord = TRUE;
            $transactionDetailModel->transaction_id = '';
            $transactionDetailModel->type = '';
            $transactionDetailModel->unit_amount = '';
            $transactionDetailModel->no_of_unit = '';
            $transactionDetailModel->total_amount = '';
            $transactionDetailModel->description = '';
            $transactionDetailModel->save();
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'REQUEST';
            $transactionLogModel->log = \yii\helpers\Json::encode($postParams);
            $transactionLogModel->save();

            $transaction->commit();
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            //throw exception 
        }
        \Yii::$app->icici->getPaymentUrl($params);
        $url = \Yii::$app->icici->url;

        //'https://eazypay.icicibank.com/EazyPG?merchantid=166859&mandatory fields=' . $enrt_mandacory_fields1 . '&optional fields=' . $enrt_optional_fieldss . '&returnurl=' . $enrt_return_url . '&Reference No=' . $enrt_ref_nol . '&submerchantid=' . $enr1_sub_merchant_id . '&transaction amount=' . $enrt_amount1 . '&paymode=' . $enrt_paymode;
        $this->redirect($url);
    }

    public function actionIciciResponse()
    {
        if (!\Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Response From Icici.');
        }

        $postParams = Yii::$app->request->post();
        $iciciSessionKey = $params["ReferenceNo"];
        if (!$session->has($iciciSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Icici Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $transactionId = $session->get($iciciSessionKey);
            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by icici due to cancelation or some error. please try again.'
            ];

            if (in_array($postParams['Response_Code'], ['E000', 'E006'])) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId);
            $transactionModel->amount = $postParams['amount'];
            $transactionModel->status = $status;
            $transactionModel->save();

            // update transaction log table also
            $transactionLog = new \common\models\TransactionLog;
            $transactionLog->isNewRecord = TRUE;
            $transactionLog->transaction_id = $transactionId;
            $transactionLog->request_type = \common\models\TransactionLog::TYPE_RESPONSE;
            $transactionLog->log = \yii\helpers\Json::encode($postParams);

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($iciciSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($iciciSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig()
    {
        $mode = Yii::$app->params['enabled.payment.gateway'];
        $payuParams = Yii::$app->params['payment.gateway']['payu'][$mode];
        $this->payuObj = new \components\PayuMoney($payuParams);
    }

    /**
     * Set icici configuration
     */
    private function _setIciciConfig()
    {
        $mode = Yii::$app->params['icici.enabled.payment.gateway'];
        $iciciParams = Yii::$app->params['payment.gateway']['icici'][$mode];
        $this->iciciObj = new \components\Icici($iciciParams);
    }

}
