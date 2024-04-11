<?php

namespace frontend\controllers;

use common\models\caching\ModelCache;
use Yii;
use components\Security;
use common\models\Student;
use common\models\StudentDocument;
use common\models\StudentFee;
use components\exceptions\AppException;
use common\models\AcademicYear;
use common\models\Block;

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
        $studentPhoto = '';
        $model = new \frontend\models\HallTicketForm;
        if (!\Yii::$app->student->isGuest) {
            $model->roll_number = \Yii::$app->student->identity->enrollment_no;
            $model->type = \frontend\models\HallTicketForm::TYPE_THEORY;
        }
      
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentHallTicket = $model->search();
                if (empty($studentHallTicket)) {
                    $this->setErrorMessage("Dear learner, your hall ticket will be downloaded only if you have paid exam fee for " . \Yii::$app->params['public.exam.label'] . " public examination. In case your hall ticket is not generated due to missing photo, kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                $studentModel = Student::findByEnrollment($model->roll_number);
                $studentFeeModel = \common\models\StudentFee::findByStudentId($studentModel['id'], [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'module' => StudentFee::MODULE_SHORT_FEE,
                            'payStatus' => StudentFee::STATUS_UNPAID
                ]);
                // Restricting Hall Ticket of the students who have penfing short fee
                if(isset($studentFeeModel) && !empty($studentFeeModel)){
                    throw new \components\exceptions\AppException('Short Fee payment is pending. Please pay to download Hall Ticket.',401);
                }
                // Added temporarily for closng hall ticket of 105
//                if($studentModel['regional_code'] ==105 || $studentModel['district_code'] == 912409 ){
//                    throw new AppException("Hall Ticket is Closed");
//                }
                if (!empty($studentModel)) {
                    $studentPhoto = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                                'type' => StudentDocument::PHOTO
                    ]);
                }
                if (!\components\Helper::isUrlExist($studentPhoto)) {
                    $this->setErrorMessage("Dear learner, your photograph is not available with NIOS, hence your Hall Ticket will not be generated. kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                // $studentPhoto = \frontend\models\HallTicketForm::findStudentPhoto($model->roll_number);
                // if (!$studentPhoto) {
                //     if ($studentHallTicket['course'] == 'Secondary') {
                //         $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sec_photo'] . '/' . strtolower($model->roll_number) . '.jpg';
                //     }
                //     else {
                //         $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sr_sec_photo'] . '/' . strtolower($model->roll_number) . '.jpg';
                //     }
                // }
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
        return $this->render('_hall-ticket-search', [
                    'model' => $model
        ]);
    }

    public function actionFaHallTicket()
    {
        $studentPhoto = '';
        $model = new \frontend\models\HallTicketForm;
        if (!\Yii::$app->student->isGuest) {
            $model->roll_number = \Yii::$app->student->identity->enrollment_no;
            $model->type = \frontend\models\HallTicketForm::TYPE_FA;
        }
      
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentFaHallTicket = $model->faSearch();
                
                if (empty($studentFaHallTicket)) {
                    $this->setErrorMessage("Dear learner, your FA hall ticket is not generated, kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                $studentModel = Student::findByEnrollment($model->roll_number);
                
                if (!empty($studentModel)) {
                    $studentPhoto = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                                'type' => StudentDocument::PHOTO
                    ]);

                    $otherStudentData = [];
                    $otherStudentData = [
                        'motherName' => $studentModel['mother_name'],
                        'XpassingYear' => $studentModel['x_passing_year'],
                        'admissionYear' => $studentModel['academic_year_code'],
                    ];
                }
                if (!\components\Helper::isUrlExist($studentPhoto)) {
                    $this->setErrorMessage("Dear learner, your photograph is not available with NIOS, hence your FA Hall Ticket will not be generated. kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                
                if (!empty($studentFaHallTicket)) {
                    if ($model->type == \frontend\models\HallTicketForm::TYPE_FA) {
                        $this->layout = FALSE;
                        return $this->render('hall-ticket-fa', [
                            'student' => $studentFaHallTicket,
                            'studentPhoto' => $studentPhoto,
                            'otherStudentData' => $otherStudentData
                        ]);
                    }
                }
                else {
                    $this->setErrorMessage("Sorry, This enrollment number record doesn't exist.");
                }
            }
        }
        return $this->render('_hall-ticket-search-fa', [
                    'model' => $model
        ]);
    }

    public function actionPcpHallTicket()
    {
        $model = \common\models\Student::findByGuid(\Yii::$app->student->identity->guid,[
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        
        $data = \common\models\PcpCalendar::hallTicket($model);

        //check for PCP Hall Ticket dates
        if(empty($data['list'])){
           // throw new \components\exceptions\AppException('Dear learner, your PCP-Batch is not generated. Please contact your study centre immediately');
        }
        
        $this->layout = false;
        return $this->render('@common/views/receipt/pcp-hall-ticket', [
                    'modal' => $model,
                    'photo' => $data['photo'],
                    'list' => $data['list'],
                    'qrAction' => '/search/qrcode'
        ]);
    }


    public function actionQrcode($params)
    {
        if (empty($params)) {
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
        //Hall titcket booking is Closed
       //throw new AppException("Hall Ticket is not yet released");

        $model = new \frontend\models\HallTicketForm;
        if (!\Yii::$app->student->isGuest) {
            $model->roll_number = \Yii::$app->student->identity->enrollment_no;
            $model->type = \frontend\models\HallTicketForm::TYPE_PRACTICAL;
        }
//        $studentId = \Yii::$app->student->identity->id;
//        $studentFeeModel = \common\models\StudentFee::findByStudentId($studentId, [
//                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
//                    'module' => StudentFee::MODULE_SHORT_FEE,
//                   // 'payStatus' => StudentFee::STATUS_UNPAID
//        ]);
//        // Restricting Hall Ticket of the students who have penfing short fee
//        if(isset($studentFeeModel) && !empty($studentFeeModel)){
//            throw new \components\exceptions\AppException('Short Fee payment is pending. Please pay to download Hall Ticket.',401);
//        }
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentHallTicket = $model->search();
                if (empty($studentHallTicket)) {
                    $this->setErrorMessage("Dear learner, your hall ticket will be downloaded only if you have paid exam fee for " . \Yii::$app->params['public.exam.label'] . " public examination. In case your hall ticket is not generated due to any reason, kindly contact your Regional Centre immediately.");
                    return $this->refresh();
                }
                if ($studentHallTicket['isActive'] == ModelCache::IS_ACTIVE_NO) {
                    $this->setErrorMessage("Dear Learner, Your Examination Hall Ticket is restricted. Contact your Regional Centre for details.");
                    return $this->refresh();
                }
                $studentPhoto = '';
                $studentModel = Student::findByEnrollment($model->roll_number);
                //print_r($studentModel);exit;
                // Added temporarily for Bhopal & Gandhi Nagar RC
//                if($studentModel['regional_code'] ==105 || $studentModel['study_center_district'] == 912409 ){
//                    throw new AppException("Hall Ticket is Closed");
//                }
                if (!empty($studentModel)) {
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
                        if(!Yii::$app->params['hall.ticket.theory']){
                            throw new \components\exceptions\AppException('Theory Hall Ticket is not yet released');
                        }
                        $this->layout = FALSE;
                        if($model->exam_year <= AcademicYear::ACADEMIC_YEAR_2023){
                            return $this->render('hall-ticket-previous-years', [
                                'student' => $studentHallTicket,
                                'studentPhoto' => $studentPhoto,
                                'passingYear' =>$studentModel['x_passing_year'],
                                'passingMonth' => $studentModel['x_passing_month']
                            ]); 
                        }
                        if($model->exam_year <= AcademicYear::ACADEMIC_YEAR_2024 && $model->block_code <= Block::BLOCK_1CODE){
                            return $this->render('hall-ticket-2024-11', [
                                'student' => $studentHallTicket,
                                'studentPhoto' => $studentPhoto,
                                'passingYear' =>$studentModel['x_passing_year'],
                                'passingMonth' => $studentModel['x_passing_month']
                            ]); 
                        }
                    }
                    else {
                        if(!Yii::$app->params['hall.ticket.practical']){
                            throw new \components\exceptions\AppException('Practical Hall Ticket is not yet released');
                        }
                        $this->layout = FALSE;
                        if($model->exam_year <= AcademicYear::ACADEMIC_YEAR_2023){
                            return $this->render('practical-hall-ticket-previous-years', [
                                        'student' => $studentHallTicket,
                                        'studentPhoto' => $studentPhoto,
                                        'passingYear' =>$studentModel['x_passing_year'],
                                        'passingMonth' => $studentModel['x_passing_month']
                            ]);
                        }
                        if($model->exam_year <= AcademicYear::ACADEMIC_YEAR_2024 && $model->block_code <= Block::BLOCK_1CODE){
                            return $this->render('practical-hall-ticket-2024-11', [
                                        'student' => $studentHallTicket,
                                        'studentPhoto' => $studentPhoto,
                                        'passingYear' =>$studentModel['x_passing_year'],
                                        'passingMonth' => $studentModel['x_passing_month']
                            ]);
                        }
                    }
                }
                else {
                    $this->setErrorMessage("Sorry, This enrollment number record doesn't exist.");
                }
            }
        }
        return $this->render('_hall-ticket-search', [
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
    
    public function actionPhoto()
    {
        $mediaProcessModel = new \common\models\MediaProcess;
        $mediaProcessModel->processImages([580081]);
    }
}
