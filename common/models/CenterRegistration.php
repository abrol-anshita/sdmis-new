<?php

namespace common\models;
use components\Security;
use common\models\caching\ModelCache;

use Yii;
use yii\web\IdentityInterface;
use common\models\base\CenterRegistration as BaseCenterRegistration;

/**
 * Description of CenterRegistration
 *
 * @author Amit Handa
 */
class CenterRegistration extends BaseCenterRegistration implements IdentityInterface
{
    const PAY_STATUS_PAID = 1;
    const PAY_STATUS_UNPAID = 0;
    
    const CENTER_TYPE_STUDY = 'Study_center';
    const CENTER_TYPE_EXAM = 'Exam_center';
    
    const CATEGORY_ACADEMIC = 1;
    const CATEGORY_VOCATIONAL = 2;
    const CATEGORY_OBC = 3;
    
    const TYPE_IS_JAIL = 1;
    const TYPE_IS_NEPIA = 2;
    const TYPE_IS_SPQEM = 3;
    const TYPE_IS_MINORITY = 4;
    const TYPE_IS_SAIED = 5;
    const TYPE_IS_GENERAL = 6;
    
    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const GENDER_BOTH = 3;
    
    const COMMAND_ID_KOLKATA = 1;
    const COMMAND_ID_CHANDIGARH = 2;
    const COMMAND_ID_ALLAHABAD = 3;
    const COMMAND_ID_PUNE = 4;
    const COMMAND_ID_CHD = 5;
    const COMMAND_ID_JAIPUR = 6;
    
    const SCHOOL_LEVEL_SECONDARY = 1;
    const SCHOOL_LEVEL_SENIOR_SECONDARY = 2;
    const SCHOOL_LEVEL_BOTH = 3;
    
    const AFFILIATION_LEVEL_SECONDARY = 1;
    const AFFILIATION_LEVEL_SENIOR_SECONDARY = 2;
    
    const AFFILIATION_TYPE_Permanent = 1;
    const AFFILIATION_TYPE_SENIOR_Temporary = 2;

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
            $modelAQ->select($tableName.'.*');
        }
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['emailId'])) {
            $modelAQ->andWhere($tableName . '.email =:emailId', [':emailId' => $params['emailId']]);
        }
        
        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName . '.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByUsername($username, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['emailId' => $username], $params));
    }
    
    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }
    
    public static function getStudyCenterRegistrationDropdown($courseCode = NULL, $params =[])
    {
        $queryParams = [
            'selectCols' => [
                'medium.code', 'medium.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all'
        ];
        if(!empty($courseCode)) {
          $queryParams['courseCode'] = $courseCode;
        }
        $mediumModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($mediumModel !== NULL) {
            foreach ($mediumModel as $value) {
                $list[$value['code']] = $value['name'];
            }
        }
       
        return $list;
    }
    
    public static function getName($code, $params = [])
    {
        $data = self::findByCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }
    
    /**
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'is_active' => caching\ModelCache::IS_ACTIVE_YES]);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['api_auth_token' => $token]);
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Finds student by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne(['password_reset_token' => $token, 'is_active' => caching\ModelCache::IS_ACTIVE_YES]);
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }
    
    /**
     * get payment status
     * @param type $status
     * @return string
     */
    public static function getPaymentStatus($status = NULL)
    {
        $paymentStatus = [
            self::PAY_STATUS_PAID => 'Paid',
            self::PAY_STATUS_UNPAID => 'Payment Pending'
        ];
        if ($status !== NULL) {
            return $paymentStatus[$status];
        }
        return $paymentStatus;
    }
    
    
    /**
     * Process center-registration, other_fee, set pay_status and status to 1
     * @param type $params
     * @return boolean
     */
    public static function processAfterRegistrationPayment($params = [])
    {
        $centerRegistrationModel = self::findById($params['centerRegistrationId'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $centerRegistrationModel->pay_status = self::PAY_STATUS_PAID;
        if (!$centerRegistrationModel->save(TRUE, ['pay_status'])) {
            return FALSE;
        }

        $otherFeesModel = OtherFee::findById($params['otherFeeId'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($otherFeesModel)) {
            $otherFeesModel->status = OtherFee::STATUS_PAID;
            $otherFeesModel->save(TRUE, ['status']);
        }

        return TRUE;
    }
}
