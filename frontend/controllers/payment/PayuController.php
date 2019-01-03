<?php

namespace frontend\controllers\payment;

use Yii;

/**
 * Description of PayuController
 *
 * @author Pawan Kumar
 */
class PayuController extends BasePaymentController
{

    protected $payu = true;

    public function actionRecheck()
    {
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }

            $studentModel = Student::findByGuid($postParams['guid'], [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('No student found!!');
            }

            $studentId = $studentModel->id;

            $studentFees = StudentFee::getStudentRecheckFee($studentId);


            if (empty($studentFees) || empty($studentFees['totalFees'])) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }



            $this->_setPayuConfig($postParams['paymentMethod']);
            $existingDataResponse = $this->_checkExistingRecheckFeePayment($studentId);
            if ($existingDataResponse == true) {
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                        . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }

            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_RECHECK_FEE,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-recheck-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-failed']);
            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }

}
