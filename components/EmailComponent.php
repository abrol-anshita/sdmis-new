<?php

namespace components;

use Yii;
use common\models\MessageTemplate;
use common\models\caching\ModelCache;

/**
 * Description of EmailComponent
 *
 * @author Ravi 
 */
class EmailComponent extends \yii\base\Component
{
    public function sendRejectAdmissionEmail($studentId, $commentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === FALSE) {
            return FALSE;
        }
        
        $notificationModel = $this->findNotificationModel($commentId);
        if ($notificationModel === FALSE) {
            return FALSE;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                    'service' => MessageTemplate::SERVICE_REGISTRATION_REJECT
        ]);

        if ($templateModel === NULL) {
            return FALSE;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'comment' => !empty($notificationModel->message) ? $notificationModel->message : 'Registration has been cancelled due to criteria mismatch.',
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];
        
        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Your Registration has been rejected!!'
        ];

        return $this->__sendEmail($emailParams);
    }
    
    public  function sendDocumentRejectEmail($studentId, $commentId  = 0)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === FALSE) {
            return FALSE;
        }
 
        $comment = 'Document Rejected.';
        if($commentId > 0) {
            $notificationModel = $this->findNotificationModel($commentId);
            $comment = $notificationModel->message;
        }
        
        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                        'service' => MessageTemplate::SERVICE_DOCUMENT_REQUIRED
        ]);
        
        if(empty($templateModel)){
            return false;
        }
        
        $templateParams = [
            'name' => $studentModel->name,
            'comment' => $comment,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];
        
        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Your Registration has been rejected!'
        ];
        
        return $this->__sendEmail($emailParams);
    }
    
    public  function sendProvisonalApprovedEmail($studentId, $commentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === FALSE) {
            return FALSE;
        }
        
        $notificationModel = $this->findNotificationModel($commentId);
        if ($notificationModel === FALSE) {
            return FALSE;
        }
        
        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                        'service' => MessageTemplate::SERVICE_PROVISIONAL_APPROVE
        ]);
        
        if(empty($templateModel)){
            return false;
        }
        
        $templateParams = [
            'name' => $studentModel->name,
            'comment' => $notificationModel->message,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];
        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Application Provisionally Approved !!'
        ];
        
        return $this->__sendEmail($emailParams);
    }
    
    public function sendConfirmAdmissionEmail($studentId, $commentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === FALSE) {
            return FALSE;
        }

        $notificationModel = $this->findNotificationModel($commentId);
        if ($notificationModel === FALSE) {
            return FALSE;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                    'service' => MessageTemplate::SERVICE_CONFIRM_ADMISSION
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'comment' => $notificationModel->message,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Application  Approved !!'
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendPaymentSuccessEmail($studentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === FALSE) {
            return FALSE;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                    'service' => MessageTemplate::SERVICE_PAYMENT_SUCCESS
        ]);

        if (empty($templateModel)) {
            return FALSE;
        }

        $transaction = \common\models\Transaction::getStudentTransactions($studentId);
        if (empty($transaction)) {
            return FALSE;
        }

        $templateParams = [
            'referenceNo' => $studentModel->reference_no,
            'stream' => \common\models\Stream::getStreamName($studentModel->stream_code),
            'transactionId' => $transaction['transaction_id'],
            'amount' => $transaction['amount'],
            'mode' => $transaction['payment_mode'],
            'date' => date('d-m-Y H:i:s', $transaction['created_on']),
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];

        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Payment Details'
        ];

        return $this->__sendEmail($emailParams);
    }

    private function findStudentModel($studentId)
    {
        if (empty($studentId)) {
            return FALSE;
        }

        $studentModel = \common\models\Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($studentModel == NULL) {
            return FALSE;
        }
        
        return $studentModel;
    }
    
    private function findNotificationModel($commentId)
    {
        if (empty($commentId)) {
            return FALSE;
        }

        $notificationModel = \common\models\Notification::findById($commentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($notificationModel == NULL) {
            return FALSE;
        }
        
        return $notificationModel;
    }

    private function __sendEmail($emailParams)
    {
        try {
            $emailParams['fromName'] = Yii::$app->params['email.fromName'];
            $emailParams['fromEmail'] = Yii::$app->params['email.fromEmail'];
            Yii::$app->sendgrid->sendEmail($emailParams);
        }
        catch (\Exception $ex) {
            \Yii::error('Sending Email Error : ' . $ex->getMessage());
            return FALSE;
        }

        return TRUE;
    }
}
