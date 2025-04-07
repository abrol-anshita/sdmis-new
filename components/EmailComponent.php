<?php

namespace components;

use common\models\caching\ModelCache;
use common\models\MessageTemplate;
use Yii;

/**
 * Description of EmailComponent
 *
 * @author Ravi
 */
class EmailComponent extends \yii\base\Component

{
    private $fromName = 'NIOS TEAM';
    private $fromEmail = 'admin@nios.ac.in';
    private $apiKey = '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';
    private $staticPath = 'https://sdmis.nios.ac.in/static';

    const EMAIL_SENDGRID_API = 'sendGrid';
    const EMAIL_AWS_SES_API = 'awsSes';

    private $_studentModel;
    private $_templateModel;
    private $_messageLogModel;

    public function sendWelcomeStudentEmail($studentId, $password)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_LOGIN_DETAIL,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'username' => $studentModel->email,
            'password' => $password,
            'staticPath' => $this->staticPath,
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'], //'Login Details'
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function resetPasswordEmail($studentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_RESET_PASSWORD,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $resetPasswordLink = Yii::$app->urlManager->createAbsoluteUrl(['/auth/reset-password', 'token' => $studentModel->password_reset_token]);
        $templateParams = [
            'name' => $studentModel->name,
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
            'resetLink' => $resetPasswordLink,
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function resetAdminPasswordEmail($userId)
    {
        $userModel = $this->findUserModel($userId);
        if ($userModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_RESET_PASSWORD,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $resetPasswordLink = Yii::$app->urlManager->createAbsoluteUrl(['/auth/reset-password', 'token' => $userModel->password_reset_token]);
        $templateParams = [
            'name' => $userModel->firstname,
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
            'resetLink' => $resetPasswordLink,
        ];

        $emailParams = [
            'toName' => $userModel->firstname,
            'toEmail' => $userModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function resetSubjectExpertPasswordEmail($email, $username, $password)
    {
        
        if (empty($email || $username || $password)) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_RESET_RANDOM_PASSWORD,
        ]);

        if ($templateModel === null) {
            return false;
        }

        
        $templateParams = [
            'name' => $username,
            'password' => $password,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template'],
            
        ];

        $emailParams = [
            'toName' => $username,
            'toEmail' => $email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendRegistrationOtpEmail($email, $studentName, $otp)
    {
        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_OTP,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $templateParams = [
            'name' => $studentName,
            'otp' => $otp,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentName,
            'toEmail' => $email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'], //'OTP for verification'
            'bccEmail' => $templateModel['bcc_email'],
        ];

        $this->__sendEmail($emailParams);
    }

    public function sendRejectAdmissionEmail($studentId, $commentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }

        $notificationModel = $this->findNotificationModel($commentId);
        if ($notificationModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_REGISTRATION_REJECT,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'comment' => !empty($notificationModel->message) ? $notificationModel->message : 'Registration has been cancelled due to criteria mismatch.',
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendDocumentRejectEmail($studentId, $commentId = 0)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }

        $comment = 'Document Rejected.';
        if ($commentId > 0) {
            $notificationModel = $this->findNotificationModel($commentId);
            $comment = $notificationModel->message;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_DOCUMENT_REQUIRED,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'comment' => $comment,
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendProvisonalApprovedEmail($studentId, $commentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }

        $notificationModel = $this->findNotificationModel($commentId);
        if ($notificationModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_PROVISIONAL_APPROVE,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'enrollmentNo' => $studentModel->enrollment_no,
            'comment' => $notificationModel->message,
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];
        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendConfirmAdmissionEmail($studentId)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }
        $studentStream = \common\models\Stream::getStreamName($studentModel->stream_code);
        $studentBlock = \common\models\Block::getNameByCode($studentModel->block_code);
        
        if (($studentStream == 'Stream 1') && ($studentBlock == 'Block 1')) {
            $welcomeLetter = Null;
            $welcomeLetter = Yii::$app->params['staticHttpPath'] . '/dist/pdf/Welcome_Letter_Academic_Common_01042025.pdf';
        }else{
            $welcomeLetter = '';
        }
        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_CONFIRM_ADMISSION,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'enrollmentNo' => $studentModel->enrollment_no,
            'staticPath' => $this->staticPath,
            'welcomeLetter' => $welcomeLetter,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendPaymentSuccessEmail($studentId)
    {
        
      $studentModel =  $this->findStudentModel($studentId);
      $studentSubject = \common\models\StudentSubject::getStudentSubject($studentId);
      $values = array_values($studentSubject);
      $subjects = implode(', ', $values);
      $studentStream = \common\models\Stream::getStreamName($studentModel->stream_code);
      $studentBlock = \common\models\Block::getNameByCode($studentModel->block_code);
      
      if (($studentStream == 'Stream 1') && ($studentBlock == 'Block 1')) {
        $welcomeLetter = Null;
        $welcomeLetter = Yii::$app->params['staticHttpPath'] . '/dist/pdf/Welcome_Letter_Academic_Common_01042025.pdf';
        }else{
            $welcomeLetter = '';
        }
    
      if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_PAYMENT_SUCCESS,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $transParams = [
            'joinStudentFee' => 'innerJoin',
            'module' => \common\models\StudentFee::MODULE_REGISTRATION,
            'orderBy' => [
                'transaction.is_consumed' => SORT_DESC,
            ],
            'limit' => 1,
        ];
        $transactionModel = \common\models\Transaction::findByStudentId($studentId, $transParams);
        if (empty($transactionModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'referenceNo' => $studentModel->reference_no,
            'stream' => \common\models\Stream::getStreamName($studentModel->stream_code),
            'block' => \common\models\Block::getNameByCode($studentModel->block_code),
            'course' => \common\models\Course::getNameByCode($studentModel->course_code),
            'subjects' => $subjects,
            'transactionId' => $transactionModel['transaction_id'],
            'amount' => $transactionModel['amount'],
            'date' => date('d-m-Y H:i:s', $transactionModel['created_on']),
            'ipAddress' => $studentModel->ip_address,
            'staticPath' => $this->staticPath,
            'welcomeLetter' => $welcomeLetter,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendTransactionSuccessEmail($transactionId)
    {
        $model = \common\models\Transaction::findById($transactionId);
        if ($model === false) {
            return false;
        }

        if ($model['status'] != \common\models\Transaction::TYPE_STATUS_PAID) {
            return false;
        }

        $studentModel = $this->findStudentModel($model['student_id']);
        if ($studentModel === false) {
            return false;
        }

        $studentFeeModel = \common\models\StudentFee::findById($model['student_fees_id']);
        if ($studentFeeModel === false) {
            return false;
        }

        $service = '';
        if ($studentFeeModel['module'] == \common\models\StudentFee::MODULE_SHORT_FEE) {
            $service = MessageTemplate::SERVICE_SHORT_FEE_TRANSACTION;
        }

        if ($studentFeeModel['module'] == \common\models\StudentFee::MODULE_EXAM_FEE) {
            $service = MessageTemplate::SERVICE_SHORT_FEE_TRANSACTION;
        }

        if ($studentFeeModel['module'] == \common\models\StudentFee::MODULE_RE_APPEAR) {
            $service = MessageTemplate::SERVICE_RE_APPEAR_TRANSACTION;
        }

        if (empty($service)) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => $service,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'transactionId' => $model['transaction_id'],
            'amount' => $model['amount'],
            'date' => date('d-m-Y H:i:s', $model['created_on']),
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
        ];

        return $this->__sendEmail($emailParams);
    }

    private function findStudentModel($studentId)
    {
        if (empty($studentId)) {
            return false;
        }

        $studentModel = \common\models\Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($studentModel == null) {
            return false;
        }

        return $studentModel;
    }

    private function findUserModel($userId)
    {
        if (empty($userId)) {
            return false;
        }

        $userModel = \common\models\User::findById($userId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($userModel == null) {
            return false;
        }

        return $userModel;
    }

    private function findNotificationModel($commentId)
    {
        if (empty($commentId)) {
            return false;
        }

        $notificationModel = \common\models\Notification::findById($commentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($notificationModel == null) {
            return false;
        }

        return $notificationModel;
    }

    public function _buildTemplate($params = [])
    {
        $pattern = '{{%s}}';
        foreach ($params as $key => $val) {
            $varMap[sprintf($pattern, $key)] = $val;
        }
        return strtr($params['content'], $varMap);
    }

    public function __sendEmail($emailParams)
    {
        try {
            $emailParams['fromName'] = $this->fromName;
            $emailParams['fromEmail'] = $this->fromEmail;
            if (Yii::$app->params['enabled.email.api'] == self::EMAIL_AWS_SES_API) {
                $this->_sendSesEmail($emailParams);
            } else {
                $this->_sendGridEmail($emailParams);
            }
        } catch (\Exception$ex) {
            \Yii::error('Email Client Error : ' . $ex->getMessage());
            return false;
        }

        return true;
    }

    public function _sendSesEmail($params)
    {
        try {
            $this->initConfig();
            $emailAQ = Yii::$app->mailer->compose()
                ->setFrom([$params['fromEmail'] => $params['fromName']])
                ->setTo($params['toEmail'])
                ->setHtmlBody($params['template'])
                ->setSubject($params['subject']);

            if (isset($params['cc']) && !empty($params['cc'])) {
                $emailAQ->setCc($params['cc']);
            }
            if (isset($params['bccEmail']) && !empty($params['bccEmail'])) {
                $emailAQ->setBcc($params['bccEmail']);
            }

            return $emailAQ->send();
        } catch (\Exception$ex) {
            \Yii::error($ex->getMessage());
        }
        return false;
    }

    private function _sendGridEmail($params)
    {
        $options = [
            'turn_off_ssl_verification' => true,
        ];

        $sendgrid = new \SendGrid($this->apiKey, $options);

        try {
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom($params['fromEmail'], $params['fromName']);
            $email->setSubject($params['subject']);
            if (isset($params['bccEmail']) && !empty($params['bccEmail'])) {
                $email->addBcc($params['bccEmail']);
            }
            if (is_array($params['toEmail']) && count($params['toEmail']) > 0) {
                $email->addTos($params['toEmail']);
                $email->addContent("text/html", $params['template']);
            } else {
                $email->addTo($params['toEmail'], $params['toName']);
                $email->addContent("text/html", $params['template']);
            }
            return $sendgrid->send($email);
        } catch (\SendGrid\Exception$e) {
            throw new exceptions\AppException($e->getMessage());
        } catch (\Exception$e) {
            throw new exceptions\AppException($e->getMessage());
        }

        return false;
    }

    public function sendRegistrationSuccessEmail($studentId, $password)
    {
        $studentModel = $this->findStudentModel($studentId);
        if ($studentModel === false) {
            return false;
        }
        $studentStream = \common\models\Stream::getStreamName($studentModel->stream_code);
        $studentBlock = \common\models\Block::getNameByCode($studentModel->block_code);
        
        if (($studentStream == 'Stream 1') && ($studentBlock == 'Block 1')) {
            $welcomeLetter = Null;
            $welcomeLetter = Yii::$app->params['staticHttpPath'] . '/dist/pdf/Welcome_Letter_Academic_Common_01042025.pdf';
        }else{
            $welcomeLetter = '';
        }
        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
            'service' => \common\models\MessageTemplate::SERVICE_LOGIN_DETAIL,
        ]);

        if ($templateModel === false) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'username' => $studentModel->email,
            'password' => $password,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'welcomeLetter' => $welcomeLetter,
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'toName' => $studentModel['name'],
            'toEmail' => $studentModel['email'],
            'template' => !empty($templateModel['template']) ? Yii::$app->template->GenerateTemplate($templateParams) : Yii::$app->template->LoginDetailsMail($studentModel->name, $studentModel->email, $password),
            'subject' => 'Login Details',
        ];
        return $this->__sendEmail($emailParams);
    }

    public function sendDuplicateDocumentSuccessEmail($studentEserviceId)
    {
        $eserviceDetail = \common\models\StudentEservice::findById($studentEserviceId);
        $studentModel = $this->findStudentModel($eserviceDetail['student_id']);
        if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_DUPLICATE_DOCUMENT,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $transParams = [
            'joinStudentFee' => 'innerJoin',
            'module' => \common\models\StudentFee::MODULE_E_SERVICES,
            'orderBy' => [
                'transaction.is_consumed' => SORT_DESC,
            ],
            'limit' => 1,
        ];
        $transactionModel = \common\models\Transaction::findByStudentFeeId($eserviceDetail['student_fees_id'], $transParams);
        if (empty($transactionModel)) {
            return false;
        }

        $documentTypes = \common\models\Eservice::getDuplicateDocuments();
        $deliveryTypes = \common\models\Eservice::getDeliveryType();
        $templateParams = [
            'name' => $studentModel->name,
            'referenceNo' => $studentModel->reference_no,
            'stream' => \common\models\Stream::getStreamName($studentModel->stream_code),
            'transactionId' => $transactionModel['transaction_id'],
            'amount' => $transactionModel['amount'],
            'date' => date('d-m-Y H:i:s', $transactionModel['created_on']),
            'delivery_type' => isset($eserviceDetail['delivery_mode']) ? $deliveryTypes[$eserviceDetail['delivery_mode']] : '',
            'document_type' => $documentTypes[$eserviceDetail['document']],
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function sendCorrectionChangeSuccessEmail($studentEserviceId)
    {
        $params['joinEservice'] = true;
        $params['selectCols'] = array('student_id', 'eservice_id', 'eservice.title', 'previous_details', 'updated_details', 'request_id', 'student_fees_id');
        $eserviceDetail = \common\models\StudentEservice::findById($studentEserviceId, $params);
        $studentModel = $this->findStudentModel($eserviceDetail['student_id']);
        if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::CORRECTION_CHANGE_PAYMENT,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $transParams = [
            'joinStudentFee' => 'innerJoin',
            'module' => \common\models\StudentFee::MODULE_E_SERVICES,
            'orderBy' => [
                'transaction.is_consumed' => SORT_DESC,
            ],
            'limit' => 1,
        ];
        $transactionModel = \common\models\Transaction::findByStudentFeeId($eserviceDetail['student_fees_id'], $transParams);
        if (empty($transactionModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'referenceNo' => $studentModel->reference_no,
            'stream' => \common\models\Stream::getStreamName($studentModel->stream_code),
            'transactionId' => $transactionModel['transaction_id'],
            'amount' => $transactionModel['amount'],
            'date' => date('d-m-Y H:i:s', $transactionModel['created_on']),
            'eservice_type' => $eserviceDetail['title'],
            'request_id' => $eserviceDetail['request_id'],
            'previous_details' => isset($eserviceDetail['previous_details']) ? $eserviceDetail['previous_details'] : '',
            'new_details' => isset($eserviceDetail['updated_details']) ? $eserviceDetail['updated_details'] : '',
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];

        if (in_array($eserviceDetail['eservice_id'], array(
            \common\models\Eservice::RELIGION_CHANGE,
            \common\models\Eservice::PREV_QUALIFICATION_CHANGE,
            \common\models\Eservice::SOCIAL_CATEGORY_CHANGE,
            \common\models\Eservice::DISABILITY_CHANGE))) {
            $templateParams['previous_details'] = \common\models\ListType::getListTypeName($eserviceDetail['previous_details']);
            $templateParams['new_details'] = \common\models\ListType::getListTypeName($eserviceDetail['updated_details']);
        }

        if ($eserviceDetail['eservice_id'] == \common\models\Eservice::STUDY_MEDIUM_CHANGE) {
            $templateParams['previous_details'] = \common\models\Medium::getName($eserviceDetail['previous_details']);
            $templateParams['new_details'] = \common\models\Medium::getName($eserviceDetail['updated_details']);
        }

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];
        return $this->__sendEmail($emailParams);
    }
    
    public function sendResultCorrectionChangeSuccessEmail($studentResultCorrectionId)
    {
        $params['joinResultCorrection'] = true;
        $params['selectCols'] = array('student_id', 'result_correction_id', 'result_correction.title', 'previous_details', 'updated_details', 'request_id', 'student_fee_id');
        $details = \common\models\StudentResultCorrection::findById($studentResultCorrectionId, $params);
        $studentModel = $this->findStudentModel($details['student_id']);
        if ($studentModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::CORRECTION_CHANGE_PAYMENT,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $transParams = [
            'joinStudentFee' => 'innerJoin',
            'module' => \common\models\StudentFee::MODULE_RESULT_CORRECTION,
            'orderBy' => [
                'transaction.is_consumed' => SORT_DESC,
            ],
            'limit' => 1,
        ];
        $transactionModel = \common\models\Transaction::findByStudentFeeId($details['student_fee_id'], $transParams);
        if (empty($transactionModel)) {
            return false;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'referenceNo' => $studentModel->reference_no,
            'stream' => \common\models\Stream::getStreamName($studentModel->stream_code),
            'transactionId' => $transactionModel['transaction_id'],
            'amount' => $transactionModel['amount'],
            'date' => date('d-m-Y H:i:s', $transactionModel['created_on']),
            'eservice_type' => $details['title'],
            'request_id' => $details['request_id'],
            'previous_details' => isset($details['previous_details']) ? $details['previous_details'] : '',
            'new_details' => isset($details['updated_details']) ? $details['updated_details'] : '',
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
        ];


        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];
        return $this->__sendEmail($emailParams);
    }

    public function sendStudentEmail($studentId, $messageLogId)
    {
        if(!empty($this->_studentModel) && $this->_studentModel->id == $studentId){
            $studentModel = $this->_studentModel;
        } else {
            $studentModel = $this->findStudentModel($studentId);
            if ($studentModel === false) {
                return false;
            }
            $this->_studentModel = $studentModel;
        }

        if(!empty($this->_templateModel) && $this->_templateModel['service'] == MessageTemplate::SERVICE_GENERAL_TEMPLATE && $this->_templateModel['type'] == MessageTemplate::TEMPLATE_EMAIL ){
            $templateModel = $this->_templateModel;
        } else {
            $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
                'service' => MessageTemplate::SERVICE_GENERAL_TEMPLATE,
            ]);

            if (empty($templateModel)) {
                return false;
            }
            $this->_templateModel = $templateModel;
        }

        if(!empty($this->_messageLogModel) && $this->_messageLogModel['id'] == $messageLogId ){
            $messageLogModel = $this->_messageLogModel;
        } else {
            $messageLogModel = \common\models\MessageLog::findById($messageLogId);
            if (empty($messageLogModel)) {
                return false;
            }
            $this->_messageLogModel = $messageLogModel;
        }

        $templateParams = [
            'name' => $studentModel->name,
            'staticPath' => $this->staticPath,
            'emailBody' => $messageLogModel['message'],
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $studentModel->name,
            'toEmail' => $studentModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $messageLogModel['subject'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    public function setStudentModel($studentModel)
    {
        $this->_studentModel = $studentModel;
    }

    public function setMessageLogModel($messageLogModel)
    {
        $this->_messageLogModel = $messageLogModel;
    }

    private function initConfig()
    {
//        if(isset(Yii::$app->params['applicationEnv']) &&  Yii::$app->params['applicationEnv'] !== 'PROD') {
//            return false;
//        }
//          \Yii::$app->set('mailer', [
//            'class' => 'yii\swiftmailer\Mailer',
//            'viewPath' => '@common/mail',
//            'useFileTransport' => false,
//            'transport' => [
//                'class' => 'Swift_SmtpTransport',
//                'host' => 'email-smtp.us-east-1.amazonaws.com', // amazon smtp host
//                'username' => 'AKIAJ4AP5I7TI5DZGUKQ', // ses user username
//                'password' => 'BI25Lkb7+hYyCHY3F+TUgV9a5qJj7tLEMthX+ie7Dw30', // ses user password
//                'port' => '587',
//                'encryption' => 'tls',
//            ]
//        ]);

        \Yii::$app->set('mailer', [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'email-smtp.ap-south-1.amazonaws.com', // amazon smtp host
                'username' => 'AKIAYRB2UWTK6Y2FAANH', // ses user username
                'password' => 'BPcxeMycC4iyLdPaahYFbfi01yYRVYm83UIQClpxE6J8', // ses user password
                'port' => '587',
                'encryption' => 'tls',
            ],
        ]);
    }

    public function sendTocApprovalEmail($email, $name, $message)
    {
        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_GENERAL_TEMPLATE,
        ]);

        if (empty($templateModel)) {
            return false;
        }

        $templateParams = [
            'name' => $name,
            'staticPath' => $this->staticPath,
            'emailBody' => $message,
            'content' => $templateModel['template'],
        ];

        $emailParams = [
            'toName' => $name,
            'toEmail' => $email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => 'Add TOC Approved',
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    /**
     * AI-Registration
     * @param type $centerRegistrationId
     * @param type $password
     * @return boolean
     */
    public function sendAiRegistrationSuccessEmail($centerRegistrationId)
    {
        $centerRegistrationModel = $this->findCenterRegistrationModel($centerRegistrationId);
        if ($centerRegistrationModel === false) {
            return false;
        }

        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
            'service' => \common\models\MessageTemplate::SERVICE_AI_LOGIN_DETAIL,
        ]);

        if ($templateModel === false) {
            return false;
        }

        $templateParams = [
            'name' => $centerRegistrationModel->principal_name,
            'username' => $centerRegistrationModel->email,
            'password' => $centerRegistrationModel->mobile_no,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'toName' => $centerRegistrationModel->principal_name,
            'toEmail' => $centerRegistrationModel->email,
            'bccEmail' => (isset($templateModel['bcc_email']) && !empty($templateModel['bcc_email'])) ? $templateModel['bcc_email'] : 'sap.nios@gmail.com',
            'template' => !empty($templateModel['template']) ? Yii::$app->template->GenerateTemplate($templateParams) : Yii::$app->template->LoginDetailsMail($centerRegistrationModel->principal_name, $centerRegistrationModel->email, $centerRegistrationModel->mobile_no),
            'subject' => 'Login Details',
        ];
        return $this->__sendEmail($emailParams);
    }

    /**
     * get modal
     * @param type $centerRegistrationId
     * @return boolean
     */
    private function findCenterRegistrationModel($centerRegistrationId)
    {
        if (empty($centerRegistrationId)) {
            return false;
        }

        $centerRegistrationModel = \common\models\CenterRegistration::findById($centerRegistrationId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($centerRegistrationModel == null) {
            return false;
        }

        return $centerRegistrationModel;
    }

    /**
     * centerRegistrationResetPasswordEmail
     * @param type $centerRegistrationId
     * @return boolean
     */
    public function centerRegistrationResetPasswordEmail($centerRegistrationId)
    {
        $centerRegistrationModel = $this->findCenterRegistrationModel($centerRegistrationId);
        if ($centerRegistrationModel === false) {
            return false;
        }

        $templateModel = MessageTemplate::findByType(MessageTemplate::TEMPLATE_EMAIL, [
            'service' => MessageTemplate::SERVICE_RESET_PASSWORD,
        ]);

        if ($templateModel === null) {
            return false;
        }

        $resetPasswordLink = Yii::$app->urlManager->createAbsoluteUrl(['/auth/reset-password', 'token' => $centerRegistrationModel->password_reset_token]);
        $templateParams = [
            'name' => $centerRegistrationModel->principal_name,
            'staticPath' => $this->staticPath,
            'content' => $templateModel['template'],
            'resetLink' => $resetPasswordLink,
        ];

        $emailParams = [
            'toName' => $centerRegistrationModel->principal_name,
            'toEmail' => $centerRegistrationModel->email,
            'template' => $this->_buildTemplate($templateParams),
            'subject' => $templateModel['title'],
            'bccEmail' => $templateModel['bcc_email'],
        ];

        return $this->__sendEmail($emailParams);
    }

    /**
     * AI-Registration
     * @param type $studyCenterId
     * @param type $password
     * @return boolean
     */
    public function sendStudyCenterRegistrationSuccessEmail($userModel)
    {
        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
            'service' => \common\models\MessageTemplate::SERVICE_LOGIN_DETAIL,
        ]);

        if ($templateModel === false) {
            return false;
        }

        $templateParams = [
            'name' => $userModel->firstname,
            'username' => $userModel->username,
            'password' => $userModel->password,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'bccEmail' => 'mr.nbhatia@gmail.com',
            'toName' => $userModel->firstname,
            'toEmail' => $userModel->email,
            'template' => !empty($templateModel['template']) ? Yii::$app->template->GenerateTemplate($templateParams) : Yii::$app->template->LoginDetailsMail($userModel->firstname, $userModel->username, $userModel->password),
            'subject' => 'Login Details',
        ];
        return $this->__sendEmail($emailParams);
    }

    public function sendSubjectExpertRegistrationSuccessEmail($userModel)
    {
        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
            'service' => \common\models\MessageTemplate::SERVICE_LOGIN_DETAIL,
        ]);

        if ($templateModel === false) {
            return false;
        }

        $templateParams = [
            'name' => $userModel->firstname,
            'username' => $userModel->username,
            'password' => $userModel->password,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'bccEmail' => 'mr.nbhatia@gmail.com',
            'toName' => $userModel->firstname,
            'toEmail' => $userModel->email,
            'template' => !empty($templateModel['template']) ? Yii::$app->template->GenerateTemplate($templateParams) : Yii::$app->template->LoginDetailsMail($userModel->firstname, $userModel->username, $userModel->password),
            'subject' => 'Login Details',
        ];
        return $this->__sendEmail($emailParams);
    }

    public function sendStudyCenterRenewalReminderEmail($studyCenterModel)
    {
        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
            'service' => \common\models\MessageTemplate::STUDY_CENTER_RENEWAL_REMINDER_EMAIL,
        ]);
        
        if ($templateModel === false) {
            return false;
        }

        $templateParams = [
            'date' => date('d-M-Y', strtotime('+30 days')),
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'siteUrl' => \yii\helpers\Url::base(true),
            'content' => $templateModel['template'],
        ];
        
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'bccEmail' => 'mr.nbhatia@gmail.com',
            'toName' => $studyCenterModel['name'],
            'toEmail' => $studyCenterModel['email'],
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Renewal Reminder',
        ];
        
        return $this->__sendEmail($emailParams);
    }
}
