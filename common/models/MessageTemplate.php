<?php

namespace common\models;

use Yii;
use common\models\base\MessageTemplate as BaseMessageTemplate;

class MessageTemplate extends BaseMessageTemplate
{
    
    const TEMPLATE_EMAIL = 'EMAIL';
    const TEMPLATE_SMS = 'SMS';
    const TEMPLATE_DOC_REASON = 'DOC';
    
    const SERVICE_OTP = 'otp';
    const SERVICE_LOGIN_DETAIL = 'login_detail';
    const SERVICE_RESET_PASSWORD = 'reset_password';
    const SERVICE_PAYMENT_SUCCESS = 'payment_success';
    const SERVICE_ENROLLMENT_GENERATION = 'enrollment_generation';
    const SERVICE_BOOK_SENT = 'book_sent';
    const SERVICE_REGISTRATION_REJECT = 'registration_reject';
    const SERVICE_DOCUMENT_REQUIRED = 'document_required';
    const SERVICE_SHORT_FEE = 'short_fee';
    const SERVICE_PROVISIONAL_APPROVE = 'provisional_approve';
    const SERVICE_CONFIRM_ADMISSION = 'confirm_admission';
    const SERVICE_TRANSACTION_SUCCESS = 'transaction_success';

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
            \components\behaviors\GuidBehavior::className()
        ];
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

}
