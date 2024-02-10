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
    public $medium;
    
    const PAY_STATUS_PAID = 1;
    const PAY_STATUS_UNPAID = 0;
    
    const CENTER_TYPE_STUDY = 'Study_center';
    const CENTER_TYPE_EXAM = 'Exam_center';
    
    const CATEGORY_ACADEMIC = 1;
    const CATEGORY_VOCATIONAL = 2;
    const CATEGORY_OBE = 3;
    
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
    const SCHOOL_LEVEL_ELEMENTARY = 4;
    const SCHOOL_LEVEL_ANY_OTHER = 5;
    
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['api_auth_token', 'password_hash', 'password_reset_token', 'address1', 'address2', 'address3', 'management_address', 'other_board_name', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code', 'application_no', 'reference_code', 'code', 'pincode', 'name', 'principal_name', 'viceprincipal_name', 'coordinator_name', 'management_name', 'email', 'registration_no', 'affiliation_no', 'certificate_enclosed', 'otp_token']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'management_address' => 'cleanEncodeUTF8',
                        'other_board_name' => 'cleanEncodeUTF8',
                        'bank_account_holder_name' => 'cleanEncodeUTF8',
                        'bank_name' => 'cleanEncodeUTF8',
                        'bank_account_number' => 'cleanEncodeUTF8',
                        'ifsc_code' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'reference_code' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'principal_name' => 'cleanEncodeUTF8',
                        'viceprincipal_name' => 'cleanEncodeUTF8',
                        'coordinator_name' => 'cleanEncodeUTF8',
                        'management_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'registration_no' => 'cleanEncodeUTF8',
                        'affiliation_no' => 'cleanEncodeUTF8',
                        'certificate_enclosed' => 'cleanEncodeUTF8',
                        'otp_token' => 'cleanEncodeUTF8',

                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'management_address' => 'cleanEncodeUTF8',
                        'other_board_name' => 'cleanEncodeUTF8',
                        'bank_account_holder_name' => 'cleanEncodeUTF8',
                        'bank_name' => 'cleanEncodeUTF8',
                        'bank_account_number' => 'cleanEncodeUTF8',
                        'ifsc_code' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'reference_code' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'principal_name' => 'cleanEncodeUTF8',
                        'viceprincipal_name' => 'cleanEncodeUTF8',
                        'coordinator_name' => 'cleanEncodeUTF8',
                        'management_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'registration_no' => 'cleanEncodeUTF8',
                        'affiliation_no' => 'cleanEncodeUTF8',
                        'certificate_enclosed' => 'cleanEncodeUTF8',
                        'otp_token' => 'cleanEncodeUTF8',

                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    /**
     * rule
     * @return type
     */
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['medium'], 'required'],
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    public function afterFind()
    {
        parent::afterFind();
        if ($this->hasAttribute("mobile_no")) {
            if(!empty($this->mobile_no)){
                $this->mobile_no = \components\Helper::mobileMasking($this->mobile_no);
            }
        } 
        if ($this->hasAttribute("email")) {
            if(!empty($this->email)){
                $this->email = \components\Helper::emailMasking($this->email);
            }
        } 
    }

    /**
     * after save
     * @param type $insert
     * @param type $changedAttributes
     * @return type
     */
    public function afterSave($insert, $changedAttributes)
    {
        if($insert) {
            $this->generateApplicationNo();
        }
        
        if (!empty($this->medium)) {
            CenterRegistrationCourseTradeMedium::deleteAll(['AND', 'center_registration_id = :centerRegistrationId', ['IS', 'course_code', new \yii\db\Expression('null')], ['IS', 'trade_id', new \yii\db\Expression('null')]], [':centerRegistrationId' => $this->id]);
            foreach ($this->medium as $value) {
                $mediumModel = new CenterRegistrationCourseTradeMedium;
                $mediumModel->center_registration_id = $this->id;
                $mediumModel->medium_code = (int) $value;
                $mediumModel->save();
            }
        }

        return parent::afterSave($insert, $changedAttributes);
    }
    
    /**
     * generate applicatio_no
     */
    public function generateApplicationNo()
    {
        try {
            $prefixStr = '';

            $prefixStr .= date('y', $this->created_on);
            $prefixStr .= date('m', $this->created_on);
            $prefixStr .= (strlen($this->category) < 2) ? '0' . $this->category : $this->category;

            $queryParams = [
                'selectCols' => [
                    new \yii\db\Expression("CONCAT('$prefixStr', LPAD(IFNULL(SUBSTR(MAX(application_no),8, 5), 0)+1, 5, 0)) AS applicationNo")
                ],
                'category' => $this->category
            ];

            $centerRegistration = self::findByParams($queryParams);

            $this->application_no = $centerRegistration['applicationNo'];
            $this->save(true, ['application_no']);
        }
        catch (\Exception $ex) {
            Yii::error('Application Number Error :' . $ex->getMessage());
        }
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
        
        if (isset($params['countryCode'])) {
            $modelAQ->andWhere($tableName . '.country_code =:countryCode', [':countryCode' => $params['countryCode']]);
        }
        
        if (isset($params['stateCode'])) {
            $modelAQ->andWhere($tableName . '.state_code =:stateCode', [':stateCode' => $params['stateCode']]);
        }
        
        if (isset($params['districtCode'])) {
            $modelAQ->andWhere($tableName . '.district_code =:districtCode', [':districtCode' => $params['districtCode']]);
        }
        
        if (isset($params['category'])) {
            $modelAQ->andWhere($tableName . '.category =:category', [':category' => $params['category']]);
        }
        
        if (isset($params['applicationNo'])) {
            $modelAQ->andWhere($tableName . '.application_no =:applicationNo', [':applicationNo' => $params['applicationNo']]);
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
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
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
    
    /**
     * Check Unique country_code, state_code, district_code.
     * @param type $params
     * @return boolean
     */
    public static function checkUniqueAiCenter($params)
    {
        if (empty($params)) {
            return false;
        }

        return self::findByParams(\yii\helpers\ArrayHelper::merge(['existOnly' => true], $params));
    }
    
    public static function registerCenter($centerData)
    {
        if (empty($centerData) || empty($centerData['special_category']) || empty($centerData['country_code']) || empty($centerData['state_code']) || empty($centerData['district_code']) || empty($centerData['name']) || empty($centerData['email']) || empty($centerData['mobile'])) {
            return 0;
        }
        $centerModel = self::findByUsername($centerData['email']);
        if (!empty($centerModel)) {
            return 1;
        }

        /*$result = self::checkUniqueAiCenter([
            'countryCode' => $centerData['country_code'],
            'stateCode' => $centerData['state_code'],
            'districtCode' => $centerData['district_code'],
        ]);

        if ($result === true) {
            return 3;
        }*/

        $centerModel = new CenterRegistration();
        $centerModel->isNewRecord = TRUE;
        $centerModel->email = $centerData['email'];
        $centerModel->mobile_no = $centerData['mobile'];
        $centerModel->category = $centerData['category'];
        $centerModel->medium = $centerData['medium'];
        $centerModel->special_category = $centerData['special_category'];
        $centerModel->school_level = $centerData['school_level'];
        $centerModel->gender = $centerData['gender'];
        $centerModel->is_science = $centerData['is_science'];
        $centerModel->name = $centerData['name'];
        $centerModel->principal_name = $centerData['principal_name'];
        $centerModel->viceprincipal_name = $centerData['viceprincipal_name'];
        $centerModel->coordinator_name = $centerData['coordinator_name'];
        $centerModel->std_code = $centerData['std_code'];
        $centerModel->phone_no = $centerData['phone_no'];
        $centerModel->address1 = $centerData['address1'];
        $centerModel->address2 = $centerData['address2'];
        $centerModel->country_code = $centerData['country_code'];
        $centerModel->state_code = $centerData['state_code'];
        $centerModel->district_code = $centerData['district_code'];
        $centerModel->pincode = $centerData['pincode'];
        $centerModel->lat = $centerData['lat'];
        $centerModel->lng = $centerData['lng'];
        $centerModel->is_email_verified = $centerData['emailVerified'];
        $centerModel->is_mobile_verified = $centerData['mobileVerified'];
        $centerModel->center_type = CenterRegistration::CENTER_TYPE_STUDY;
        $centerModel->pay_status = CenterRegistration::PAY_STATUS_UNPAID;
        $centerModel->setPassword($centerData['mobile']);
        $centerModel->generateAuthKey();

        if ($centerModel->validate() && $centerModel->save()) {
            Yii::$app->email->sendAiRegistrationSuccessEmail($centerModel->id);
            Yii::$app->user->login($centerModel, 3600 * 60 * 60);
            CenterRegistrationActivity::saveApplicationStatus($centerModel->id, CenterRegistrationActivity::APPLICATION_STATUS_PENDING);
        }

        return 2;
    }
    
    /**
     * category array
     * @return type
     */
    public static function getCategory()
    {
        return [
            CenterRegistration::CATEGORY_ACADEMIC => 'Academic Courses(AI)',
            CenterRegistration::CATEGORY_VOCATIONAL => 'Voactional Courses(AVI)',
            CenterRegistration::CATEGORY_OBE => 'Open Basic Education (AA)',
        ];
    }
    
    /**
     * get name
     * @param type $code
     * @return string
     */
    public static function getCategoryName($code)
    {
        $data = self::getCategory($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * Type Array
     * @return type
     */
    public static function getType()
    {
        return [
            CenterRegistration::TYPE_IS_GENERAL => 'General School',
            CenterRegistration::TYPE_IS_SAIED => 'SAIED',
            CenterRegistration::TYPE_IS_NEPIA => 'NEPIA / Army Schools',
            CenterRegistration::TYPE_IS_JAIL => 'JAIL',            
            CenterRegistration::TYPE_IS_MINORITY => 'Bhartiya Gyan Parampra (IKT)',
            CenterRegistration::TYPE_IS_SPQEM => 'SPQEM / Madarsa'
        ];
    }
    
    /**
     * get type-name
     * @param type $code
     * @return string
     */
    public static function getTypeName($code)
    {
        $data = self::getType($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * School level
     * @return type
     */
    public static function getLevelOfSchool()
    {
        return [
            CenterRegistration::SCHOOL_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::SCHOOL_LEVEL_SENIOR_SECONDARY => 'SeniorSecondary',
            CenterRegistration::SCHOOL_LEVEL_BOTH => 'Both',
        ];
    }
    
    /**
     * School level Vocational
     * @return type
     */
    public static function getLevelOfSchoolForVoactional()
    {
        return [
            CenterRegistration::SCHOOL_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::SCHOOL_LEVEL_SENIOR_SECONDARY => 'SeniorSecondary',
            CenterRegistration::SCHOOL_LEVEL_BOTH => 'Both',
            CenterRegistration::SCHOOL_LEVEL_ANY_OTHER => 'Any Other'
        ];
    }
    
    /**
     * School level OBE
     * @return type
     */
    public static function getLevelOfSchoolForOBE()
    {
        return [
            CenterRegistration::SCHOOL_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::SCHOOL_LEVEL_SENIOR_SECONDARY => 'SeniorSecondary',
            CenterRegistration::SCHOOL_LEVEL_BOTH => 'Both',
            CenterRegistration::SCHOOL_LEVEL_ELEMENTARY => 'Upto Elementary'
        ];
    }
    
    /**
     * School level
     * @return type
     */
    public static function getAllLevelOfSchool()
    {
        return [
            CenterRegistration::SCHOOL_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::SCHOOL_LEVEL_SENIOR_SECONDARY => 'SeniorSecondary',
            CenterRegistration::SCHOOL_LEVEL_BOTH => 'Both',
            CenterRegistration::SCHOOL_LEVEL_ANY_OTHER => 'Any Other',
            CenterRegistration::SCHOOL_LEVEL_ELEMENTARY => 'Upto Elementary'
        ];
    }
    
    /**
     * name school level
     * @param type $code
     * @return string
     */
    public static function getLevelOfSchoolName($code)
    {
        $data = self::getAllLevelOfSchool($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * gender array
     * @return type
     */
    public static function getGender()
    {
        return [
            CenterRegistration::GENDER_MALE => 'Male Only',
            CenterRegistration::GENDER_FEMALE => 'Female Only',
            CenterRegistration::GENDER_BOTH => 'Both',
        ];
    }
    
    /**
     * get gender name
     * @param type $code
     * @return string
     */
    public static function getGenderName($code)
    {
        $data = self::getGender($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * select option array
     * @return type
     */    
    public static function getSelectOption($key = null)
    {
        $list =  [
            1 => 'Yes',
            0 => 'No' 
        ];
        if($key !== null) {
           return $list[$key]; 
        }
        return $list;
    }
    
    /**
     * select option name
     * @param type $code
     * @return string
     */
    public static function getSelectOptionName($code)
    {
        $data = self::getSelectOption($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * getCommandId Array
     * @return type
     */
    public static function getCommandId()
    {
        return [
            CenterRegistration::COMMAND_ID_KOLKATA => 'HQ Eastern C Kolkata',
            CenterRegistration::COMMAND_ID_CHANDIGARH => 'HQ Western C Chandigarh',
            CenterRegistration::COMMAND_ID_ALLAHABAD => 'HQCentral C Allahabad',
            CenterRegistration::COMMAND_ID_PUNE => 'HQSouthern C Pune',
            CenterRegistration::COMMAND_ID_CHD => 'HQ Nortern C Chd',
            CenterRegistration::COMMAND_ID_JAIPUR => 'HQ SW C Jaipur',
        ];
    }
    
    /**
     * getCommandIdName 
     * @param type $code
     * @return string
     */
    public static function getCommandIdName($code)
    {
        $data = self::getCommandId($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * getAffiliationLevel
     * @return type
     */
    public static function getAffiliationLevel()
    {
        return [
            CenterRegistration::AFFILIATION_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::AFFILIATION_LEVEL_SENIOR_SECONDARY => 'Senior Secondary'
        ];
    }
    
    /**
     * getAffiliationLevelName
     * @param type $code
     * @return string
     */
    public static function getAffiliationLevelName($code)
    {
        $data = self::getAffiliationLevel($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * getAffiliationType
     * @return type
     */
    public static function getAffiliationType()
    {
        return [
            CenterRegistration::AFFILIATION_TYPE_Permanent => 'Permanent',
            CenterRegistration::AFFILIATION_TYPE_SENIOR_Temporary => 'Temporary'
        ];
    }
    
    /**
     * getAffiliationTypeName
     * @param type $code
     * @return string
     */
    public static function getAffiliationTypeName($code)
    {
        $data = self::getAffiliationType($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
    }
    
    /**
     * get all center data and removed
     * @param type $model
     * @return type
     */
    public static function getAllCenterRelatedData($model = [])
    {
        if (empty($model)) {
            return;
        }
        
        $data['centerData'] = \yii\helpers\ArrayHelper::toArray($model);

        $centerDocumentModels = CenterRegistrationDocument::findByCenterRegistrationId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        
        $data['centerDocument'] = [];
        $data['centerMedia'] = [];
        if (!empty($centerDocumentModels)) {
            $data['centerDocument'] = \yii\helpers\ArrayHelper::toArray($centerDocumentModels);
            
            foreach ($centerDocumentModels as $key => $centerDocumentModels) {
                $mediaModel = \common\models\Media::find()->where('id=:id', [':id' => $centerDocumentModels['media_id']])->one();
                $data['centerMedia'][] = \yii\helpers\ArrayHelper::toArray($mediaModel);
                $centerDoc = CenterRegistrationDocument::deleteAll('id =:id', [':id' => $centerDocumentModels['id']]);
                if ($centerDoc) {
                    if ($model->pay_status == CenterRegistration::PAY_STATUS_UNPAID) {
                        $result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
                    }
                    $mediaModel->delete();
                }
            }
        }

        $centerRegistrationActivity = CenterRegistrationActivity::findByCenterRegistrationId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        $data['center_registration_activity'] = [];
        if (!empty($centerRegistrationActivity)) {
            $data['student_previous_subjects'] = \yii\helpers\ArrayHelper::toArray($centerRegistrationActivity);
            CenterRegistrationActivity::deleteAll('center_registration_id =:centerRegistrationId', [':centerRegistrationId' => $model->id]);
        }


        $centerRegistrationCourseTradeMedium = CenterRegistrationCourseTradeMedium::findByCenterRegistrationId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        $data['center_registration_course_trade_medium'] = [];
        if (!empty($centerRegistrationCourseTradeMedium)) {
            $data['center_registration_course_trade_medium'] = \yii\helpers\ArrayHelper::toArray($centerRegistrationCourseTradeMedium);
            CenterRegistrationCourseTradeMedium::deleteAll('center_registration_id =:centerRegistrationId', [':centerRegistrationId' => $model->id]);
        }

        $centerRegistrationLab = CenterRegistrationLab::findByCenterRegistrationId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        $data['center_registration_lab'] = [];
        if (!empty($centerRegistrationLab)) {
            $data['center_registration_lab'] = \yii\helpers\ArrayHelper::toArray($centerRegistrationLab);
            CenterRegistrationLab::deleteAll('center_registration_id =:centerRegistrationId', [':centerRegistrationId' => $model->id]);
        }
        return $data;
    }
}
