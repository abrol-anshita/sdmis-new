<?php

namespace frontend\controllers;

use Yii;
use common\models\ResultCorrection;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;
use common\models\caching\ModelCache;
use common\models\StudentResultCorrection;
use common\models\Student;
use common\models\OtpLogs;
use common\models\Course;
use components\Security;

/**
 * Description of ResultCorrectionController
 *
 * @author Anshita
 */
class ResultCorrectionController extends AppController
{

    private $studentId = NULL;
    private $_studentModel = NULL;
    public $attempts = 5; // allowed 5 attempts

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == 0 && !in_array($action->id, ['index'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }
    
    /**
     * 
     * @return type
     */
    public function actionIndex(){
        
//         \common\models\StudentResultCorrection::processAfterResultCorrectionPayment([
//                    'studentId' => 842321,
//                    'studentFeeId' => 8849467,
//                ]);exit;
      //  throw new \components\exceptions\AppException('Result Correction is closed now');
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        
        $payStatus = Yii::$app->student->identity->pay_status;
       
        $model = new \frontend\models\ResultCorrectionForm();
       
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $subjectCode = $postParams['ResultCorrectionForm']['subject'];
            $correction = $postParams['ResultCorrectionForm']['result_correction'];
            
          
            if (empty($postParams['paymentMethod'])) {
                $this->setErrorMessage('Before payment please select a payment method.');
                return $this->redirect(\yii\helpers\Url::toRoute(['index']));
            }
           
            $noOfUnits = 1;
            $fees = ResultCorrection::calculateResultCorrectionFees( [
                        'studentModel' => $this->_studentModel
                    ]);
            
            // Save Student Fee & Student Fee Detail
            $feesData = array();
            $feesData['totalFees'] = $fees['totalFees'];
            $feesData['resultCorrectionId'] = $correction;
            //$feesData[\common\models\FeeDetail::RESULT_CORRECTION_FEE] = $eserviceFees['eservice_fee'];
            // Saving in EserviceDetails in Session
            
            $arr = array();
            
            $arr['student_id'] = $this->studentId;
            $arr['subject_code'] = $subjectCode;
            $arr['result_correction_id'] = $correction;
            $studentDetails[] = $arr;
            
            $feesData['otherDetails'] = json_encode($studentDetails);
            $studentFeeId = \common\models\StudentFee::addResultCorrectionFees($feesData);
            $params['student_fee_id'] = $studentFeeId;
            $params['no_of_units'] = $noOfUnits;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $fees['totalFees'];
            if (!Yii::$app->session->getIsActive()) {
                Yii::$app->session->open();
            }
            Yii::$app->session['resultCorrectionParams'] = $params;
            Yii::$app->session->close();
            if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                $this->redirect('/payment/icici/result-correction');
            }else{
                $this->redirect('/payment/payu/result-correction');
            }
        }
        return $this->render('index', [
                    'model' => $model,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'studentId' =>$this->studentId
        ]);
    }
    
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionSendOtp()
    {
        try {
            $params['name'] = Yii::$app->student->identity->name;
            if(isset($_POST['mobile']) && !empty($_POST['mobile'])){
                 $params['mobile'] = $_POST['mobile'];
                 $message = 'Otp Send successfully to Mobile: ' . Yii::$app->student->identity->mobile_no;
            }
            elseif(isset($_POST['email']) && !empty($_POST['email'])){
                $params['email'] = $_POST['email'];
                 $message = 'Otp Send successfully to email: ' . Yii::$app->student->identity->email;
            }else{
                if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC){
                    $params['mobile'] = Yii::$app->student->identity->mobile_no;
                     $message = 'Otp Send successfully to Mobile: ' . Yii::$app->student->identity->mobile_no;
                }else{
                    $params['email'] = Yii::$app->student->identity->email;
                    
                    $message = 'Otp Send successfully to email: ' . Yii::$app->student->identity->email;
               }
                
            }
             $sendOtp = $this->generateAndSendOtp($params);
            
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'modal' => $this->renderAjax('partials/_otp_modal'),
                    'mobileOtpId' => isset($sendOtp['mobileOtpId'])? $sendOtp['mobileOtpId']: '',
                    'emailOtpId' => isset($sendOtp['emailOtpId'])? $sendOtp['emailOtpId']: '',    
                    'message' => $message
        ]);
    }

    /**
     * 
     * @param type $params
     * @return type
     */
    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $otpLogModel = \common\models\OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);
            \Yii::$app->session->remove('bruteForce');
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
            \Yii::$app->session->remove('bruteForce');
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? base64_encode($otpLogModel->id) : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? base64_encode($mobileOtpModel->id) : 0
        ];
    }

    /**
     * 
     * @return int
     * @throws \components\exceptions\AppException
     */
    public function actionValidateOtp()
    {
        if (Yii::$app->request->isAjax) {
            if($this->bruteForceCheck()) {
                throw new \components\exceptions\AppException('Oops! You have exceeded the limit to perform this action.');
            }
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $data = [];
            if (!empty($postData['emailOtp'])) {
                $emailOtpId = Security::cryptoAesDecrypt($postData['emailOtpId'],Yii::$app->params['hashKey']);
                $params = [
                    'id' => base64_decode($emailOtpId),
                    'otp' => Security::cryptoAesDecrypt($postData['emailOtp'],Yii::$app->params['hashKey']),
                    'type' => \common\models\OtpLogs::EMAIL_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    Yii::$app->session->set('email_otp_validate', base64_decode($emailOtpId));
                    $data['emailValidated'] = 1;
                }
                else {
                    $data['emailValidated'] = 0;
                }
            }

            if (!empty($postData['mobileOtp'])) {
                $mobileOtpId = Security::cryptoAesDecrypt($postData['mobileOtpId'],Yii::$app->params['hashKey']);
                $params = [
                    'id' => base64_decode($mobileOtpId),
                    'otp' => Security::cryptoAesDecrypt($postData['mobileOtp'],Yii::$app->params['hashKey']),
                    'type' => \common\models\OtpLogs::MOBILE_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    Yii::$app->session->set('mobile_otp_validate', base64_decode($mobileOtpId));
                    $data['mobileValidated'] = 1;
                }
                else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }
    
    /**
     * 
     * @param type $receipt
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionResultCorrectionPaymentReceipt($receipt){
       $paymentDetails = \common\models\StudentResultCorrection::getTransactionDetails($receipt);
       
       if(empty($paymentDetails)){
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if(!empty($responseMode['mode'])){
            $paymentDetails['payment_mode'] = \common\models\Transaction::getPaymentModeName($responseMode['mode']);
        }else{
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        
       return $this->renderPartial('@common/views/receipt/result-correction-payment-receipt', [
           'paymentDetails' => $paymentDetails,
           'studentModel' => $this->_studentModel
        ]);
    }

    private function bruteForceCheck()
    {           
        return Yii::$app->session->get('bruteForce') >= $this->attempts;
    }
    
}