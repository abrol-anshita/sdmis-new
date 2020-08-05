<?php

namespace frontend\controllers;

use Yii;
use components\Security;
use common\models\Student;
use common\models\StudentDocument;

/**
 * Description of SearchController
 *
 * @author Pawan Kumar
 */
class SearchController extends AppController
{
    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        return $this->redirect(['hall-ticket']);
        
        $model = new \frontend\models\HallTicketForm;
        if(!\Yii::$app->student->isGuest){
            $model->roll_number = \Yii::$app->student->identity->enrollment_no;
            $model->type = \frontend\models\HallTicketForm::TYPE_PRACTICAL;
        }
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentHallTicket = $model->search();
                if(empty($studentHallTicket)){
                    $this->setErrorMessage("Dear learner, your hall ticket will be downloaded only if you have paid exam fee for ".\Yii::$app->params['public.exam.label']." public examination. In case your hall ticket is not generated due to missing photo, kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                $studentPhoto = \frontend\models\HallTicketForm::findStudentPhoto($model->roll_number);
                if(!$studentPhoto) {
                    if($studentHallTicket['course'] == 'Secondary') {
                       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sec_photo'].'/'. strtolower($model->roll_number).'.jpg'; 
                    }
                    else {
                       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.strtolower($model->roll_number).'.jpg'; 
                    }
                }
                if (!\components\Helper::isUrlExist($studentPhoto)) {
                    $this->setErrorMessage("Dear learner, your photograph is not available with NIOS, hence your Hall Ticket will not be generated. kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                if (!empty($studentHallTicket)) {
                    if ($model->type == \frontend\models\HallTicketForm::TYPE_THEORY) {
                        $this->layout = FALSE;
                        return $this->render('hall-ticket', [
                                    'student' => $studentHallTicket,
                                    'studentPhoto' => $studentPhoto
                        ]);
                    }
                    else {
                        $this->layout = FALSE;
                        return $this->render('practical-hall-ticket', [
                                    'student' => $studentHallTicket,
                                    'studentPhoto' => $studentPhoto
                        ]);
                    }
                } 
                else {
                    $this->setErrorMessage("Sorry, This enrollment number record doesn't exist.");
                }
            }
        }
        return $this->render('index', [
                    'model' => $model
        ]);
    }
    
    public function actionQrcode($params)
    {
        if(empty($params)){
            return;
        }
        $text = "";
        $decrypt = Security::decrypt(Yii::$app->params['hashKey'], $params);
        $params = $decrypt->getData();
        $getParams = unserialize($params);
        
        foreach ($getParams as $key => $value) {
            $text .= "{$key}={$value}|";
        }
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $text);
        $text = $encrypt->getData();
        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());

        return $qrcode
            ->setText($text)
            ->setSize(130)
            ->setMargin(5)
            ->writeString();
    }
    
    public function actionHallTicket()
    {
        $model = new \frontend\models\HallTicketForm;
        if(!\Yii::$app->student->isGuest){
            $model->roll_number = \Yii::$app->student->identity->enrollment_no;
            $model->type = \frontend\models\HallTicketForm::TYPE_PRACTICAL;
        }
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentHallTicket = $model->search();
                if(empty($studentHallTicket)){
                    $this->setErrorMessage("Dear learner, your hall ticket will be downloaded only if you have paid exam fee for ".\Yii::$app->params['public.exam.label']." public examination. In case your hall ticket is not generated due to missing photo, kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                $studentPhoto = '';
                $studentModel = Student::findByEnrollment($model->roll_number);
                if(!empty($studentModel)){
                    $studentPhoto = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                        'type' => StudentDocument::PHOTO
                    ]);
                }
                if (!\components\Helper::isUrlExist($studentPhoto)) {
                    $this->setErrorMessage("Dear learner, your photograph is not available with NIOS, hence your Hall Ticket will not be generated. kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                if (!empty($studentHallTicket)) {
                    if ($model->type == \frontend\models\HallTicketForm::TYPE_THEORY) {
                        $this->layout = FALSE;
                        return $this->render('hall-ticket', [
                                    'student' => $studentHallTicket,
                                    'studentPhoto' => $studentPhoto
                        ]);
                    }
                    else {
                        $this->layout = FALSE;
                        return $this->render('practical-hall-ticket', [
                                    'student' => $studentHallTicket,
                                    'studentPhoto' => $studentPhoto
                        ]);
                    }
                } 
                else {
                    $this->setErrorMessage("Sorry, This enrollment number record doesn't exist.");
                }
            }
        }
        return $this->render('error.php', [
                    'model' => $model
        ]);
    }
    
    public function actionTestCscWallet()
    {
        $dataParams = [
            'paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            'appModule' => \common\models\StudentFee::MODULE_REGISTRATION
        ];
        $cscObj = new \components\cscwallet\CscWallet($dataParams);
        $result = $cscObj->get_status('de4b3b0992c3776604e7');
        pr($result);
    }
    
    public function actionTestIcici()
    {
        $cscObj = new \components\Icici(['paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_ICICI]);
        $result = $cscObj->retrieveTransactionDetail('51d4b969351cabf53720');
        pr($result);
    }
    
    public function actionWalletRefund()
    {
        $dataParams = [
            'paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
        ];
        $cscObj = new \components\cscwallet\CscWallet($dataParams);
        
        $params = [
            'csc_txn' => '9331180924487882',
            'merchant_txn' => '96a532b5c63ff0381b8e',
            'amount' => '1410.00'
        ];
        $result = $cscObj->refund_log($params);
        pr($result);
    }
    
    public function actionReconLog()
    {
        $dataParams = [
            'paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
        ];
        $cscObj = new \components\cscwallet\CscWallet($dataParams);
        
        $params = [
            'merchant_id' => '99203',
            'product_id' => '9920326969',
            'csc_id' => '114987600012',
            'merchant_txn' => 'de4b3b0992c3776604e7',
            'merchant_txn_datetime' => '2020-05-07 17:36:45',
            'txn_amount' => '1.00',
            'csc_txn' => '0128173620300097',
            'merchant_receipt_no' => 'de4b3b0992c3776604e7',
            'merchant_txn_status' => 'S'
        ];
        $result = $cscObj->recon_log($params);
        pr($result);
    }
    
    public function actionCheckRefund()
    {
        $payuObj = new \components\PayuMoney(['paymentMethod' => 'UBI']);
        $payuObj->refundPayment('8811939913', '2c4c3e31d1efd18e43011', '1.00');
        pr($payuObj->response);
    }
    
    public function actionProcessOdeRecheck()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $records = \common\models\StudentFee::find()->select(['student.enrollment_no','student_fee.*'])
                ->innerJoin('student', 'student.id = student_fee.student_id')
                ->where(['account_head' => 14, 'status' => 1])
                ->andWhere(['like', 'other_details', '"examYear":null'])
                ->all();

        foreach ($records as $key => $record) {
            $result = \common\models\StudentRecheckSubject::getResult($record->enrollment_no, false, true);
            $result = $result['data'];
            if(empty($result) || empty($result['account_sub_head']) || empty($result['year'])){
                continue;
            }
            
            if($record->account_sub_head == $result['account_sub_head']){
                $recheckData = \yii\helpers\Json::decode($record->other_details);
                if(empty($recheckData['examYear'])){
                    $recheckData['examYear'] = $result['year'];
                    $record->other_details = \yii\helpers\Json::encode($recheckData);
                    $record->save(true, ['other_details']);
                }
            }            
        };
    }

}
