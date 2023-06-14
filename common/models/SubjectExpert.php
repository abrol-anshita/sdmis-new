<?php

namespace common\models;

use common\models\base\SubjectExpert as BaseSubjectExpert;
use common\models\caching\ModelCache;
use components\Security;
use Yii;
use yii\web\IdentityInterface;

class SubjectExpert extends BaseSubjectExpert implements IdentityInterface
{

    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const TYPE_TMA_EVALUATOR = 1;

    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_VERIFIED = 2;
    const STATUS_REVERIFIED = 4;
    const STATUS_FINAL_VERIFIED = 5;
    const STATUS_REJECTED = 3;

    const APPLICATION_NO_PREFIX = 'SE';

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
                'attributes' => ['name','email','mobile','date_of_birth','designation','experience_year','aadhaar_no',
                    'designation',
                    'date_of_birth',
                    'aadhaar_no',
                ],
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8',
                        'date_of_birth' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'experience_year' => 'cleanEncodeUTF8',
                        'aadhaar_no' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'cores_address1' => 'cleanEncodeUTF8',
                        'cores_address2' => 'cleanEncodeUTF8',
                        'cores_address3' => 'cleanEncodeUTF8',
                        'cores_pincode' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8',
                        'date_of_birth' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'experience_year' => 'cleanEncodeUTF8',
                        'aadhaar_no' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'cores_address1' => 'cleanEncodeUTF8',
                        'cores_address2' => 'cleanEncodeUTF8',
                        'cores_address3' => 'cleanEncodeUTF8',
                        'cores_pincode' => 'cleanEncodeUTF8',
                    ],
                ],
            ],
            \components\behaviors\GuidBehavior::className(),
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (!empty($this->registration_id)) {
            $this->registration_id = date("Y") . date('m') . $this->id;
            $this->save(true, ['registration_id']);
        }
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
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
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['api_auth_token' => $token]);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['email']) || isset($params['mobile'])) {
            $params['joinUserTable'] = true;
        }

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['applicationId'])) {
            $modelAQ->andWhere($tableName . '.application_id =:applicationId', [':applicationId' => $params['applicationId']]);
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere($tableName . '.user_id =:userId', [':userId' => $params['userId']]);
        }

        if (isset($params['joinUserTable'])) {
            $modelAQ->innerJoin('user', 'user.id = ' . $tableName . '.user_id');
        }

        if (isset($params['email'])) {
            $modelAQ->andWhere('user.email =:email', [':email' => $params['email']]);
        }

        if (isset($params['mobile'])) {
            $modelAQ->andWhere('user.mobile =:mobile', [':mobile' => $params['mobile']]);
        }

        if (isset($params['search'])) {
            $modelAQ->andWhere(['or', ['like', 'name', $params['search']], ['like', 'email', $params['search']]]);
        }

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['joinRegional'])) {
            $modelAQ->{$params['joinRegional']}('regional', 'regional.code = subject_expert.regional_code');
        }

        if (isset($params['joinSubjectExpertDetail'])) {
            $modelAQ->{$params['joinSubjectExpertDetail']}('subject_expert_detail', 'subject_expert_detail.subject_expert_id = subject_expert.id');
        
            if (isset($params['joinSubjectBySubjectExpertDetail'])) {
                $modelAQ->{$params['joinSubjectBySubjectExpertDetail']}('subject', 'subject.code = subject_expert_detail.subject_code');

                if (isset($params['subjectCode'])) {
                    $modelAQ->andWhere('subject_expert_detail.subject_code = :subjectCode', [':subjectCode' => $params['subjectCode']]);
                }
            }

            if (isset($params['joinMediumBySubjectExpertDetail'])) {
                $modelAQ->{$params['joinMediumBySubjectExpertDetail']}('medium', 'medium.code = subject_expert_detail.medium_code');

                if (isset($params['mediumCode'])) {
                    $modelAQ->andWhere('subject_expert_detail.medium_code = :mediumCode', [':mediumCode' => $params['mediumCode']]);
                }
            }
        }

        if (isset($params['joinStudyCenter'])) {
            $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.id = subject_expert.study_center_id AND study_center.category = 1');
        
            if (isset($params['studyCenterCode'])) {
                $modelAQ->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
            }

            if (isset($params['isActive'])) {
                $modelAQ->andWhere('study_center.is_active =:isActive', [':isActive' => $params['isActive']]);
            }
            
            if (isset($params['joinStateByStudyCenter'])) {
                $modelAQ->{$params['joinStateByStudyCenter']}('state', 'state.code = study_center.state_code');
            }

            if (isset($params['joinDistrictByStudyCenter'])) {
                $modelAQ->{$params['joinDistrictByStudyCenter']}('district', 'district.code = study_center.district_code');
            }

        }

        // echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByUserId($userId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByUsername($username, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['email' => $username], $params));
    }

    public static function findByNameOrEmail($search, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['search' => $search], $params));
    }

    public static function findByMobile($mobile, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobile' => $mobile], $params));
    }

    public static function getGenderDropdown()
    {
        return [
            self::GENDER_MALE => 'Male',
            self::GENDER_FEMALE => 'Female',
        ];
    }

    public static function getTypeDrodown()
    {
        return [
            self::TYPE_TMA_EVALUATOR => 'TMA Evaluator',
        ];
    }

    public static function getApplicationStatus()
    {
        return [
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_FINAL_VERIFIED => 'Final Verified',
            self::STATUS_PENDING => 'Pending',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_REVERIFIED => 'Re-Verified',
            self::STATUS_VERIFIED => 'Verified',
        ];
    }

    public static function registerSubjectExpert($subjectExpertData, $retModel = false)
    {
        if (empty($subjectExpertData) || empty($subjectExpertData['type']) || empty($subjectExpertData['name']) || empty($subjectExpertData['gender']) || empty($subjectExpertData['email']) || empty($subjectExpertData['mobile']) || empty($subjectExpertData['aadhaar_no']) || empty($subjectExpertData['designation']) || empty($subjectExpertData['experience_year']) || empty($subjectExpertData['date_of_birth'])) {
            return 0;
        }
        $subjectExpertModel = self::findByUsername($subjectExpertData['email']);
        if (!empty($subjectExpertModel)) {
            return 1;
        }

        $userModel = new \common\models\User();
        $userModel->saveUser([
            'role_id' => \common\models\Role::ROLE_SUBJECT_EXPERT,
            'firstname' => $subjectExpertData['name'],
            'lastname' => '',
            'email' => $subjectExpertData['email'],
            'mobile' => $subjectExpertData['mobile'],
            'password' => $subjectExpertData['password'] ?? $subjectExpertData['mobile'],
        ]);

        $subjectExpertModel = new SubjectExpert;
        $subjectExpertModel->user_id = $userModel->id;
        $subjectExpertModel->isNewRecord = true;
        $subjectExpertModel->name = $subjectExpertData['name'];
        // $subjectExpertModel->registration_id = date("Y").date('m').$subjectExpertModel->id;
        $subjectExpertModel->designation = $subjectExpertData['designation'];
        $subjectExpertModel->date_of_birth = $subjectExpertData['date_of_birth'];
        $subjectExpertModel->gender = $subjectExpertData['gender'];
        // $subjectExpertModel->email = $subjectExpertData['email'];
        // $subjectExpertModel->mobile = $subjectExpertData['mobile'];
        $subjectExpertModel->level = $subjectExpertData['level'] ?? 1;
        // if (!empty($subjectExpertData['subject_code'])) {
        //     $subjectExpertModel->subject_code = $subjectExpertData['subject_code'];
        // }
        $subjectExpertModel->aadhaar_no = $subjectExpertData['aadhaar_no'];
        $subjectExpertModel->retirement_date = $subjectExpertData['retirement_date'];
        $subjectExpertModel->experience_year = $subjectExpertData['experience_year'];
        $subjectExpertModel->is_mobile_verified = 1;
        $subjectExpertModel->is_email_verified = 1;
        // $subjectExpertModel->setPassword($subjectExpertData['mobile']);
        // $subjectExpertModel->generateAuthKey();
        // echo "<pre>"; print_r($subjectExpertModel); die;

        if ($subjectExpertModel->save()) {
            if (!empty($subjectExpertData['type'])) {
                $memberTypeModel = SubjectExpertApplication::findBySubjectExpertId($subjectExpertModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($memberTypeModel)) {
                    foreach ($memberTypeModel as $memberType) {
                        $memberType->delete();
                    }
                }

                $subjectExpertTypes = $subjectExpertData['type'];
                foreach ($subjectExpertTypes as $subjectExpertType) {
                    $subjectExpertTypeModel = new SubjectExpertApplication;
                    $subjectExpertTypeModel->subject_expert_id = $subjectExpertModel->id;
                    $subjectExpertTypeModel->type = $subjectExpertType;
                    if (!$subjectExpertTypeModel->save()) {
                        throw new \components\exceptions\AppException("Sorry, SubjectExpert cannot be save -");
                    }
                }
            }
            if ($retModel) {
                return $subjectExpertModel;                
            }
            Yii::$app->email->sendSubjectExpertRegistrationSuccessEmail($userModel);
            Yii::$app->user->login($userModel, 3600 * 60 * 60);
            
        } else {
            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectExpertModel->errors));
        }

        return 2;

    }

    public static function autoLogin($id)
    {
        $user = self::findById($id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        Yii::$app->user->login($user, 3600 * 60 * 60);
    }

    public function createApplicationNo()
    {
        $applicationNo = '';
        while (true) {
            $applicationNo = self::APPLICATION_NO_PREFIX . date('Ymd') . rand(1000, 9999);
            $exists = self::find()->where('application_no = :applicationNo ', [':applicationNo' => $applicationNo])->exists();
            if (!$exists) {
                break;
            }
        }
        return $applicationNo;
    }

    public function saveSubjectExpertYear()
    {
        $activeBlock = Block::getActiveBlockDate(Stream::STREAM_1CODE);
        $activeBlockCode = isset($activeBlock['block_code']) ? $activeBlock['block_code'] : $activeBlock;
        $subjectExpertBlock = ($activeBlockCode == Block::STREAM_1BLOCK_2_CODE) ?  Block::STREAM_1BLOCK_1_CODE : Block::STREAM_1BLOCK_2_CODE;
        $subjectExpertYear = $activeBlock['academic_year_code'];        

        $subjectExpertYearModel = SubjectExpertYear::findBySubjectExpertId($this->id, [
            'subjectExpertYear' => $subjectExpertYear,
            'subjectExpertBlock' => $subjectExpertBlock,
            'resultCount' => ModelCache::RETURN_ALL, 
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if (!$subjectExpertYearModel) {
            $subjectExpertYearModel = new SubjectExpertYear();
            $subjectExpertYearModel->subject_expert_id = $this->id;
            $subjectExpertYearModel->subject_expert_year = $subjectExpertYear;
            $subjectExpertYearModel->subject_expert_block = $subjectExpertBlock;
            $subjectExpertYearModel->application_status = $this->application_status;
            if (!$subjectExpertYearModel->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($subjectExpertYearModel->errors));
            }
        }

        return true;
    }

    public static function getSubjectExpertSubjecAndMediumtWise($studyCenterCode = null, $regionalCenterCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("DISTINCT regional_code, CONCAT(regional_code,' - ',regional.name) RCName"),
                new \yii\db\Expression("CONCAT(study_center.code,' - ',study_center.name) AIName"),
                'study_center.code AICode',
                'district.name DistName',
                'state.name StateName',
                new \yii\db\Expression("CASE WHEN study_center.is_active = 1 THEN 'Active' WHEN study_center.is_active = 0 THEN 'InActive' END AIStatus"),
                new \yii\db\Expression("GROUP_CONCAT(DISTINCT subject.name) Subjects"),
                new \yii\db\Expression("GROUP_CONCAT(DISTINCT medium.name) SubMedium"),
                new \yii\db\Expression("COUNT(DISTINCT subject_expert.id) TotSubExpert")
            ],
            'joinRegional' => 'innerjoin',
            'joinStudyCenter' => 'leftjoin',
            'joinSubjectExpertDetail' => 'innerjoin',
            'joinMediumBySubjectExpertDetail' => 'innerjoin',
            'joinSubjectBySubjectExpertDetail' => 'innerjoin',
            'joinStateByStudyCenter' => 'innerjoin',
            'joinDistrictByStudyCenter' => 'innerjoin',

            // 'printQ' => 1,
            'groupBy' => [
                new \yii\db\Expression("regional_code, CONCAT(regional_code,' - ',regional.name)"), 
                new \yii\db\Expression("CONCAT(study_center.code,' - ',study_center.name)"),
                'district.name', 
                'state.name', 
                new \yii\db\Expression("CASE WHEN study_center.is_active = 1 THEN 'Active' WHEN study_center.is_active = 0 THEN 'InActive' END")
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }
        if(!empty($regionalCenterCode)){
            $queryParams['regionalCode'] = $regionalCenterCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getSubjectExpertNameSubjectWise($studyCenterCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                
                new \yii\db\Expression("CONCAT( study_center.code, ' - ', study_center.name ) AIName"),
                'district.name DistName',
                'state.name StateName',
                'subject_expert.name SubjectExpertName',
                new \yii\db\Expression("GROUP_CONCAT(DISTINCT subject.code, ' - ', subject.name) Subjects"),
                new \yii\db\Expression("GROUP_CONCAT(DISTINCT medium.name) SubjectMediumName"),
                new \yii\db\Expression("CASE WHEN study_center.is_active = 1 THEN 'Active' WHEN study_center.is_active = 0 THEN 'InActive' END AIStatus")
            ],
            'studyCenterCode' => $studyCenterCode,
            'joinRegional' => 'innerjoin',
            'joinStudyCenter' => 'leftjoin',
            'joinSubjectExpertDetail' => 'innerjoin',
            'joinMediumBySubjectExpertDetail' => 'innerjoin',
            'joinSubjectBySubjectExpertDetail' => 'innerjoin',
            'joinStateByStudyCenter' => 'innerjoin',
            'joinDistrictByStudyCenter' => 'innerjoin',

            // 'printQ' => 1,
            'groupBy' => [
                new \yii\db\Expression("SubjectExpertName")
            ],

            'orderBy' => [
                new \yii\db\Expression("SubjectExpertName")
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }
    
}
