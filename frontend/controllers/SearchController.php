<?php

namespace frontend\controllers;

use Yii;
use components\Security;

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
        return $this->render('error.php', [
                    'model' => $model
        ]);
    }
    
    public function actionTestCscWallet()
    {
        $dataParams = [
            'paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            'appModule' => \common\models\StudentFee::MODULE_EXAM_FEE
        ];
        $cscObj = new \components\cscwallet\CscWallet($dataParams);
        $result = $cscObj->get_status('ee7a559244e1d6a2b1a5');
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
            'merchant_txn' => 'ae95c7eefd8af016df6a',
            'amount' => '1410.00'
        ];
        $result = $cscObj->refund_log($params);
        pr($result);
    }

}
