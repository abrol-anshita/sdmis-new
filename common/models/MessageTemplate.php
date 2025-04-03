<?php

namespace common\models;

use Yii;
use common\models\base\MessageTemplate as BaseMessageTemplate;

class MessageTemplate extends BaseMessageTemplate
{
    
    const TEMPLATE_EMAIL = 'EMAIL';
    const TEMPLATE_SMS = 'SMS';
    const TEMPLATE_DOC_REASON = 'DOC';
    const TEMPLATE_DOC_REASON_FOR_ASSIGNER = 'REQUIREDDOC';

    const SERVICE_OTP = 'OTP';
    const SERVICE_LOGIN_DETAIL = 'LOGIN';
    const SERVICE_AI_LOGIN_DETAIL = 'AI_LOGIN';
    const SERVICE_RESET_PASSWORD = 'RESET_PASSWORD';
    const SERVICE_RESET_RANDOM_PASSWORD = 'RESET_RANDOM_PASSWORD';
    const SERVICE_REGISTRATION_REJECT = 'REJECTED';
    const SERVICE_DOCUMENT_REQUIRED = 'DOC_REQUIRED';
    const SERVICE_PROVISIONAL_APPROVE = 'PROVISIONAL_CONFIRMED';
    const SERVICE_CONFIRM_ADMISSION = 'CONFIRMED';
    const SERVICE_SHORT_FEE_TRANSACTION = 'SHORT_FEE_TXN';
    const SERVICE_RE_APPEAR_TRANSACTION = 'RE_APPEAR_TXN';
    const SERVICE_PAYMENT_SUCCESS = 'PAYMENT';
    const SERVICE_ENROLLMENT_GENERATION = 'ENROLLMENT';
    const SERVICE_BOOK_SENT = 'SENT_BOOK';
    const SERVICE_DUPLICATE_DOCUMENT = 'DUPLICATE_DOCUMENT';
    const CORRECTION_CHANGE_PAYMENT = 'CORRECTION_CHANGE_PAYMENT';
    const SERVICE_GENERAL_TEMPLATE = 'GENERAL_TEMPLATE';
    
    const SERVICE_PHOTO_GUIDLINES = 'PHOTO_GUIDLINES';
    const SERVICE_SIGNATURE_GUIDLINES = 'SIGNATURE_GUIDLINES';
    const SERVICE_IDENTITY_DOCUMENT_GUIDLINES = 'IDENTITY_DOCUMENT_GUIDLINES';
    const SERVICE_BIRTH_CERTIFICATE_GUIDLINES = 'BIRTH_CERTIFICATE_GUIDLINES';
    const SERVICE_PREV_CERTIFICATE_GUIDLINES = 'PREV_CERTIFICATE_GUIDLINES';
    const SERVICE_PREVIOUS_QUAL_CERTIFICATE_GUIDLINES = 'PREVIOUS_QUAL_CERTIFICATE_GUIDLINES';
    const SERVICE_CORRESPONDENCE_CERTIFICATE_GUIDLINES = 'CORRESPONDENCE_CERTIFICATE_GUIDLINES';
    const SERVICE_CATEGORY_CERTIFICATE_GUIDLINES = 'CATEGORY_CERTIFICATE_GUIDLINES';
    const SERVICE_DISABILITY_CERTIFICATE_GUIDLINES = 'DISABILITY_CERTIFICATE_GUIDLINES';
    const SERVICE_EX_SERVICEMAN_CERTIFICATE_GUIDLINES = 'EX_SERVICEMAN_CERTIFICATE_GUIDLINES';
    const SERVICE_OTHER_CERTIFICATE_GUIDLINES = 'OTHER_CERTIFICATE_GUIDLINES';
    const SERVICE_X_CERTIFICATE_GUIDLINES = 'X_CERTIFICATE_GUIDLINES';
    const STUDENT_SUMMARY_BULK = 'STUDENT_SUMMARY_BULK';
    const SERVICE_APPROVAL_LETTER_FROM_FORCE_GUIDLINES = 'APPROVAL_LETTER_FROM_FORCE';
    const STUDY_CENTER_RENEWAL_REMINDER_SMS = 'STUDY_CENTER_RENEWAL_REMINDER_SMS';
    const STUDY_CENTER_RENEWAL_REMINDER_EMAIL = 'STUDY_CENTER_RENEWAL_REMINDER_EMAIL';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['title', 'service', 'bcc_email']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'service' => 'cleanEncodeUTF8',
                        'bcc_email' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'service' => 'cleanEncodeUTF8',
                        'bcc_email' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
    }
    
    public static function getServiceName($key = '')
    {
        $services = [
            self::SERVICE_OTP => 'Otp',
            self::SERVICE_LOGIN_DETAIL => 'Login',
            self::SERVICE_AI_LOGIN_DETAIL => 'Accreditation Login',
            self::SERVICE_RESET_PASSWORD => 'Reset Password',
            self::SERVICE_RESET_RANDOM_PASSWORD => 'Reset Random Password',
            self::SERVICE_PAYMENT_SUCCESS => 'Payment',
            self::SERVICE_ENROLLMENT_GENERATION => 'Enrollment',
            self::SERVICE_BOOK_SENT => 'Sent Book',
            self::SERVICE_REGISTRATION_REJECT => 'Rejected Admission',
            self::SERVICE_DOCUMENT_REQUIRED => 'Required Document',
            self::SERVICE_PROVISIONAL_APPROVE => 'Provisional Confirmed',
            self::SERVICE_CONFIRM_ADMISSION => 'Confirmed Admission',
            self::SERVICE_RE_APPEAR_TRANSACTION => 'Re appear Transaction',
            self::SERVICE_SHORT_FEE_TRANSACTION => 'Short Fee Transaction',
            self::SERVICE_DUPLICATE_DOCUMENT => 'Duplicate Document',
            self::CORRECTION_CHANGE_PAYMENT => 'Correction Change Payment',
            self::SERVICE_GENERAL_TEMPLATE => 'Student Summary Send Email Template', 
            self::SERVICE_PHOTO_GUIDLINES => 'Photo guidelines', 
            self::SERVICE_SIGNATURE_GUIDLINES => 'Signature guidelines', 
            self::SERVICE_IDENTITY_DOCUMENT_GUIDLINES => 'Identity Document guidelines', 
            self::SERVICE_BIRTH_CERTIFICATE_GUIDLINES => 'Birth Certificate guidelines', 
            self::SERVICE_PREV_CERTIFICATE_GUIDLINES => 'Failed Marksheet guidelines', 
            self::SERVICE_PREVIOUS_QUAL_CERTIFICATE_GUIDLINES => 'Previous Qualification Certificate guidelines', 
            self::SERVICE_CORRESPONDENCE_CERTIFICATE_GUIDLINES => 'Address Proof guidelines', 
            self::SERVICE_CATEGORY_CERTIFICATE_GUIDLINES => 'Category Certificate guidelines', 
            self::SERVICE_DISABILITY_CERTIFICATE_GUIDLINES => 'Disability Certificate guidelines', 
            self::SERVICE_EX_SERVICEMAN_CERTIFICATE_GUIDLINES => 'Ex-Serviceman Certificate guidelines', 
            self::SERVICE_OTHER_CERTIFICATE_GUIDLINES => 'Any Other Certificate guidelines', 
            self::SERVICE_X_CERTIFICATE_GUIDLINES => 'Xth passsing Certificate guidelines', 
            self::STUDY_CENTER_RENEWAL_REMINDER_EMAIL => 'Study Center Renewal Reminder Email'
        ];

        return !empty($key) ? $services[$key] : $services;
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }
        if (isset($params['service'])) {
            $modelAQ->andWhere($tableName . '.service =:service', [':service' => $params['service']]);
        }

        // echo $modelAQ->createCommand()->rawSql; die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }
    
    
    public static function getDocumentGuidLines($service, $params = [])
    {
        $guidlines = self::findByType(self::TEMPLATE_DOC_REASON, [
            'service' => $service
        ]);
        if(empty($guidlines)){
            return [];
        }
        return $guidlines;
    }
    
}
