<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenter as BaseStudyCenter;
use common\models\caching\ModelCache;
use common\models\OtherFee;
use Exception;

/**
 * Description of StudyCenter
 *
 * @author Ravi Sikarwar
 */
class StudyCenter extends BaseStudyCenter {

    public $course_code;
    public $study_medium_code;
    public $seat;
    public $is_user;
    public $sec;
    public $sr_sec;
    public $total_student;
    public $sec_student;
    public $sr_sec_student;
    public $file;
    const IS_NODAL_CENTER_YES = 1; 
    const IS_NODAL_CENTER_NO = 0; 
    const GENDER_FOR_BOY = 1;
    const GENDER_FOR_GIRL = 2;
    const GENDER_FOR_BOTH = 3;
    
    const SCENARIO_LOCATE_AI = 'locate-ai';
    const SCENARIO_ACCREDITATION = 'accreditation';
    const SCENARIO_SAVE_GEO_BLOCK = 'geo-block';
    
    const TYPE_IS_NORMAL = 0;
    const TYPE_IS_JAIL = 1;
    const TYPE_IS_ARMY = 2;
    const TYPE_IS_SPQEM = 3;
    const TYPE_IS_DISABLED = 4;
    const TYPE_IS_ITI = 6;
    const TYPE_SSSLSG = 7;
    const TYPE_IS_SAIED = 5;
    
    const TYPE_OOSC = 8;
    const TYPE_IS_CORRECTIONHOME = 10;
    const TYPE_IKT = 11;
    const TYPE_AGNIVEER_ARMY = 12;
    const TYPE_AGNIVEER_AIRFORCE = 13;
    const TYPE_AGNIVEER_NAVY = 14;
    const TYPE_JAIN_SHWETABER = 18;
    const TYPE_LSC = 23;
    const TYPE_PM_VIKAS = 24;
    const TYPE_GRAM_PANCHAYAT_KARNATAKA = 17;
    const TYPE_SHHEEN_GROUP = 25;

    
    const IS_DISABLED_YES = 1;
    const IS_DISABLED_NO = 0;
    
    const TYPE_1 = '1';
    const TYPE_2 = '2';
    const TYPE_3 = '3';
    
    const CATEGORY_ACADEMIC = 1;
    const CATEGORY_OBE = 2;
    const CATEGORY_VOCATIONAL = 3;
    
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    const STATUS_DISACCREDITED = 2;
    
    const AI_NAME_CHANGE = 1;
    const AI_NAME_CORRECTION = 2;
    const AI_COORDINATOR_NAME_CHANGE = 2;
    const AI_ADD_TRADE = 5;
    const AI_INCREASE_SEATS = 6;
    const AI_CHANGE_COURSE = 8;
    const AI_CHANGE_AFFILIATION = 9;
    const AI_CHANGE_GEO_COORDINATES = 10;
    const AI_ADDRESS_DETAILS = 12;
    const AI_CHANGE_EMAIL = 13;    
    const AI_CHANGE_SCHOOL_NAME = 14;
    const AI_CHANGE_MOBILE_NUMBER = 15;
    const AI_PRINCIPAL_NAME_CORRECTION = 18;
    const AI_VICE_PRINCIPAL_NAME_CORRECTION = 19;
    const AI_PRINCIPAL_NAME_CHANGE = 24;
    const AI_VICE_PRINCIPAL_NAME_CHANGE = 25;
    const AI_COORDINATOR_NAME_CORRECTION = 26;
    const AI_TRUST_DETAILS = 27;
    const AI_ADD_MEDIUM = 28;
    const AI_INCREASE_TRADE_SEATS = 29;
    const AI_ADD_SCIENCE = 30;
    
    const AIRFORCE_STUDY_CENTER = 60188;
    
    public function rules() {
        $baseRules = parent::rules();
        $myRules = [
            [['code', 'regional_center_code', 'country_code', 'state_code', 'district_code','geo_block_code', 'name', 'is_science',  
                'gender_for','address1',  'pincode', 'type', 'phone_no', 'email'], 'required', 'on' => self::SCENARIO_DEFAULT],
            ['command_id', 'required', 'when' => function($model){
                    return $model->study_center_type == self::TYPE_IS_ARMY;
                },
                'whenClient' => "function (attribute, value) { 
                    return $('#studycenter-study_center_type').val() == '2'; 
                }"
            ],
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif','pdf'], 'maxSize' => 1024 * 1024],
            [['country_code', 'state_code', 'district_code', 'code'], 'required', 'on' => self::SCENARIO_LOCATE_AI],
            [['course_code','study_medium_code'], 'required', 'except' => [self::SCENARIO_ACCREDITATION, self::SCENARIO_SAVE_GEO_BLOCK]],
            [['accreditation_date','accreditation_expiry_date','accreditation_media_id'], 'safe'], // 'renewal_date',
            [['accreditation_media_id'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif','pdf'], 'maxSize' => 1024 * 1024],            
            [['seat'], 'integer'],
            ['email', 'uniqueEmail', 'when' => function($model){
                    return (!isset($model->id) || empty($model->id));
                }],
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }
    
    /**
     * 
     * @param type $attribute
     * @param type $params
     */
    public function uniqueEmail($attribute, $params)
    {
        $emailCount = self::findByEmail($this->email, ['countOnly' => true]);

        if ($emailCount > 0) {
            $this->addError($attribute, 'This email already exist.');
        }
    }

    public function scenarios() 
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_LOCATE_AI] = ['country_code', 'state_code', 'district_code', 'code'];
        $scenarios[self::SCENARIO_ACCREDITATION] = ['accreditation_date', 'file'];
        return $scenarios;
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors() {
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
                'attributes' => ['code', 'nodal_center_code', 'pincode', 'ai_code', 'name', 'town_name', 'temp', 'school', 'address1', 'address2', 'address3', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code', 'phone_no', 'std_code', 'email', 'head_name', 'designation', 'mobile_no'] // ,'renewal_date'
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                        'nodal_center_code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'ai_code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'town_name' => 'cleanEncodeUTF8',
                        'temp' => 'cleanEncodeUTF8',
                        'school' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'bank_account_holder_name' => 'cleanEncodeUTF8',
                        'bank_name' => 'cleanEncodeUTF8',
                        'bank_account_number' => 'cleanEncodeUTF8',
                        'ifsc_code' => 'cleanEncodeUTF8',
                        'phone_no' => 'cleanEncodeUTF8',
                        'std_code' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'accreditation_date' => 'cleanEncodeUTF8',
                        'accreditation_media_id' => 'cleanEncodeUTF8',
                        'accreditation_expiry_date' => 'cleanEncodeUTF8'
                        // 'renewal_date' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                        'nodal_center_code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'ai_code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'town_name' => 'cleanEncodeUTF8',
                        'temp' => 'cleanEncodeUTF8',
                        'school' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'bank_account_holder_name' => 'cleanEncodeUTF8',
                        'bank_name' => 'cleanEncodeUTF8',
                        'bank_account_number' => 'cleanEncodeUTF8',
                        'ifsc_code' => 'cleanEncodeUTF8',
                        'phone_no' => 'cleanEncodeUTF8',
                        'std_code' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'accreditation_date' => 'cleanEncodeUTF8',
                        'accreditation_media_id' => 'cleanEncodeUTF8',
                        'accreditation_expiry_date' => 'cleanEncodeUTF8',
                        // 'renewal_date' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    private static function findByParams($params = []) {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            if (is_array($params['id'])) {
                $modelAQ->andWhere(['IN', self::tableName() . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
            }
        }
        
        if (isset($params['code'])) {
            $modelAQ->andWhere(self::tableName() . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['regionalCenterCode'])) {
            if (is_array($params['regionalCenterCode'])) {
                $modelAQ->andWhere(['IN', self::tableName() . '.regional_center_code', $params['regionalCenterCode']]);
            }
            else {
                $modelAQ->andWhere(self::tableName() . '.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
            }
        }
           
        if (isset($params['joinWithStudyCenterSeat']) && in_array($params['joinWithStudyCenterSeat'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCenterSeat']}('study_center_seat', 'study_center.id = study_center_seat.study_center_id');
        }
        
        if (isset($params['joinWithStudyCenterCourse']) && in_array($params['joinWithStudyCenterCourse'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCenterCourse']}('study_center_course', 'study_center.id = study_center_course.study_center_id');
        }

        if (isset($params['courseCode'])) {
            if (is_array($params['courseCode'])) {
                $modelAQ->andWhere(['IN', 'study_center_course' . '.course_code', $params['courseCode']]);
            }
            else {
                $modelAQ->andWhere('study_center_course' . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
            }
        }
        
        if (isset($params['course'])) {
            $modelAQ->andWhere('study_center_course' . '.course_code =:course', [':course' => $params['course']]);
        }
        
        if (isset($params['joinWithStudyCenterMedium']) && in_array($params['joinWithStudyCenterMedium'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCenterMedium']}('study_center_medium', 'study_center.id = study_center_medium.study_center_id');
        }
        
        if (isset($params['joinWithPcpBatch']) && in_array($params['joinWithPcpBatch'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithPcpBatch']}('pcp_batch', 'study_center.id = pcp_batch.study_center_id');
            
            if (isset($params['joinWithPcpBatchStudent']) && in_array($params['joinWithPcpBatchStudent'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithPcpBatchStudent']}('pcp_batch_student', 'pcp_batch.id = pcp_batch_student.pcp_batch_id');
            }
            
            if (isset($params['joinWithPcpCalender']) && in_array($params['joinWithPcpCalender'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithPcpCalender']}('pcp_calendar', 'pcp_batch.id = pcp_calendar.pcp_batch_id');
            }
            
            if (isset($params['pcpBlockCode'])) {
                $modelAQ->andWhere('pcp_batch' . '.block_code =:pcpBlockCode', [':pcpBlockCode' => $params['pcpBlockCode']]);
            }

            if (isset($params['pcpAcademicYearCode'])) {
                $modelAQ->andWhere('pcp_batch' . '.academic_year_code =:pcpAcademicYearCode', [':pcpAcademicYearCode' => $params['pcpAcademicYearCode']]);
            }
        }
        
        if (isset($params['joinWithSubjectExpert']) && in_array($params['joinWithSubjectExpert'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubjectExpert']}('subject_expert', 'study_center.id = subject_expert.study_center_id');
            
            if (isset($params['joinWithSubjectExpertDetail']) && in_array($params['joinWithSubjectExpertDetail'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithSubjectExpertDetail']}('subject_expert_detail', 'subject_expert.id = subject_expert_detail.subject_expert_id');
            }
            
            if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = subject_expert_detail.subject_code');
            }
            
            if (isset($params['joinWithMedium']) && in_array($params['joinWithMedium'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithMedium']}('medium', 'medium.code = subject_expert_detail.medium_code');
            }
            
            if (isset($params['subjectCode'])) {
                $modelAQ->andWhere('subject' . '.code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
            }
            
            if (isset($params['mediumCode'])) {
                $modelAQ->andWhere('medium' . '.code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
            }
        }
        
        if (isset($params['joinWithRegional']) && in_array($params['joinWithRegional'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithRegional']}('regional', 'regional.code = study_center.regional_center_code');
        }

        if (isset($params['joinWithStudyCentreDistrict']) && in_array($params['joinWithStudyCentreDistrict'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCentreDistrict']}('district', 'district.code = study_center.district_code');
        }

        if (isset($params['joinWithStudyCentreState']) && in_array($params['joinWithStudyCentreState'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCentreState']}('state', 'state.code = study_center.state_code');
        }

        if (isset($params['joinWithStudyCentreDateSheet']) && in_array($params['joinWithStudyCentreDateSheet'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCentreDateSheet']}('study_center_datesheet', 'study_center_datesheet.study_center_id = study_center.id');

            if (isset($params['SCDAcademicYear'])) {
                $modelAQ->andWhere('study_center_datesheet.academic_year_code =:SCDAcademicYear', [':SCDAcademicYear' => $params['SCDAcademicYear']]);
            }

            if (isset($params['SCDStreamCode'])) {
                $modelAQ->andWhere('study_center_datesheet.stream_code =:SCDStreamCode', [':SCDStreamCode' => $params['SCDStreamCode']]);
            }

            if (isset($params['SCDBlockCode'])) {
                $modelAQ->andWhere('study_center_datesheet.block_code =:SCDBlockCode', [':SCDBlockCode' => $params['SCDBlockCode']]);
            }

            if (isset($params['joinWithMedia']) && in_array($params['joinWithMedia'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
                $modelAQ->{$params['joinWithMedia']}('media', 'media.id = study_center_datesheet.media_id');
            }
        }
        
        if (isset($params['medium'])) {
            $modelAQ->andWhere('study_center_medium' . '.study_medium_code =:medium', [':medium' => $params['medium']]);
        }
        
        if (isset($params['districtCode'])) {
            $modelAQ->andWhere(self::tableName() . '.district_code =:districtCode', [':districtCode' => $params['districtCode']]);
        }
        if (isset($params['streamCode'])) {
            $modelAQ->andWhere('study_center_seat.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere('study_center_seat.block_code=:blockCode', [':blockCode' => $params['blockCode']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere('study_center_seat.academic_year_code=:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['countryCode'])) {
            $modelAQ->andWhere(self::tableName() . '.country_code =:countryCode', [':countryCode' => $params['countryCode']]);
        }
        
        if (isset($params['stateCode'])) {
            $modelAQ->andWhere(self::tableName() . '.state_code =:stateCode', [':stateCode' => $params['stateCode']]);
        }
        
        if (isset($params['isActive'])) {
            $modelAQ->andWhere(self::tableName() . '.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
        if (isset($params['isNotActive'])) {
            $modelAQ->andWhere(self::tableName() . '.is_active = 0');
        }
        
        if (isset($params['isDisaccredited'])) {
            $modelAQ->andWhere(self::tableName() . '.is_active = 2');
        }
        
        if (isset($params['isJail'])) {
            $modelAQ->andWhere(self::tableName() . '.jail =:isJail', [':isJail' => $params['isJail']]);
        }
        
        if (isset($params['studyCenterType'])) {
            if(is_array($params['studyCenterType'])){
                $modelAQ->andWhere(['IN', self::tableName() . '.study_center_type', $params['studyCenterType']]);
            }else{
            $modelAQ->andWhere(self::tableName() . '.study_center_type =:studyCenterType', [':studyCenterType' => $params['studyCenterType']]);
            }
        }
        
        if (isset($params['isArmy'])) {
            $modelAQ->andWhere(self::tableName() . '.is_army =:isArmy', [':isArmy' => $params['isArmy']]);
        }
        
        if (isset($params['isDisabled'])) {
            $modelAQ->andWhere(self::tableName() . '.is_disabled =:isDisabled', [':isDisabled' => $params['isDisabled']]);
        }
        
        if (isset($params['isScience'])) {
            $modelAQ->andWhere(self::tableName() . '.is_science =:isScience', [':isScience' => $params['isScience']]);
        }
        
        if (isset($params['genderFor'])) {
            $modelAQ->andWhere(self::tableName() . '.gender_for !=:genderFor', [':genderFor' => $params['genderFor']]);
        }
        
        if (isset($params['commandId'])) {
            $modelAQ->andWhere(self::tableName() . '.command_id =:commandId', [':commandId' => $params['commandId']]);
        }
        
        if (isset($params['emailId'])) {
            $modelAQ->andWhere(self::tableName() . '.email =:emailId', [':emailId' => $params['emailId']]);
        }
        
        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere(self::tableName() . '.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }
        
        if (isset($params['isEmailVerified'])) {
            $modelAQ->andWhere(self::tableName() . '.is_email_verified =:isEmailVerified', [':isEmailVerified' => $params['isEmailVerified']]);
        }
        
        if (isset($params['isMobileVerified'])) {
            $modelAQ->andWhere(self::tableName() . '.is_mobile_verified =:isMobileVerified', [':isMobileVerified' => $params['isMobileVerified']]);
        }
        
        if (isset($params['nodalCenterCode'])) {
            $modelAQ->andWhere(self::tableName() . '.nodal_center_code =:nodalCenterCode', [':nodalCenterCode' => $params['nodalCenterCode']]);
        }

        if (isset($params['isNodalCenter'])) {
            $modelAQ->andWhere(self::tableName() . '.is_nodal =:isNodalCenter', [':isNodalCenter' => $params['isNodalCenter']]);
        }
        
        if (isset($params['studyCenterCategory'])) {
            $modelAQ->andWhere(self::tableName() . '.category =:studyCenterCategory', [':studyCenterCategory' => $params['studyCenterCategory']]);
        }
        
        if (isset($params['isRenewalRequired'])) {
            $modelAQ->andWhere(self::tableName() . '.renewal_required =:isRenewalRequired', [':isRenewalRequired' => $params['isRenewalRequired']]);
        }
        
        if (isset($params['isPracticalCenter'])) {
            $modelAQ->andWhere(self::tableName() . '.is_practical_centre = 1');
        }
        
        if (isset($params['idNotInUserConnection'])) {
            $modelAQ->andWhere(self::tableName() . '.id not in(select study_center_id from user_connection inner join user on user.id = user_connection.user_id where user.role_id = '.Role::ROLE_STUDYCENTER.')');
        }

        if (isset($params['isOoscCenter'])) {
            $modelAQ->andWhere(self::tableName() . '.study_center_type =:isOoscCenter', [':isOoscCenter' => self::TYPE_OOSC]);
        }
           
        if (isset($params['renewalFromDate'])) {
            $modelAQ->andWhere(self::tableName() . '.renewal_date >= :renewalFromDate', [':renewalFromDate' => $params['renewalFromDate']]);
        }

        if (isset($params['renewalToDate'])) {
            $modelAQ->andWhere(self::tableName() . '.renewal_date <= :renewalToDate', [':renewalToDate' => $params['renewalToDate']]);
        }

         if (isset($params['accreditationFromDate'])) {           
            $modelAQ->andWhere(self::tableName() . '.accreditation_date >= :accreditationFromDate', [':accreditationFromDate' => $params['accreditationFromDate']]);
        }

         if (isset($params['accreditationToDate'])) {          
            $modelAQ->andWhere(self::tableName() . '.accreditation_date <= :accreditationToDate', [':accreditationToDate' => $params['accreditationToDate']]);
        }

        if (isset($params['accreditationExpiryDate'])) {
            $modelAQ->andWhere(self::tableName() . '.accreditation_expiry_date =:accreditationExpiryDate', [':accreditationExpiryDate' => $params['accreditationExpiryDate']]);
        }


        if (isset($params['joinOtherFee']) && in_array($params['joinOtherFee'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinOtherFee']}('other_fee', 'other_fee.reference_id = study_center.id');

            if (isset($params['referenceType'])) {
                $modelAQ->andWhere('other_fee.reference_type =:referenceType', [':referenceType' => $params['referenceType']]);
            }

            if (isset($params['module'])) {
                $modelAQ->andWhere('other_fee.module =:module', [':module' => $params['module']]);
            }

            if (isset($params['payStatus'])) {
                $modelAQ->andWhere('other_fee.status =:payStatus', [':payStatus' => $params['payStatus']]);
            }

            if (isset($params['notPayStatus'])) {
                $modelAQ->andWhere('other_fee.status !=:notPayStatus', [':notPayStatus' => $params['notPayStatus']]);
            }
         
        }
        $modelAQ->andWhere(self::tableName() . '.is_deleted =:isDeleted', [':isDeleted' => ModelCache::IS_DELETED_NO]);
      //var_dump($modelAQ->createCommand()->getRawSql());die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCode($code, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
    public static function findByEmail($email, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['emailId' => $email], $params));
    }
    
    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }
    
    public static function findByNodalCenterCode($nodalCenterCode, $params = [])
    {
        $params['resultCount'] = caching\ModelCache::RETURN_ALL;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nodalCenterCode' => $nodalCenterCode], $params));
    }
    
    public static function findByStudyCenterType($studyCenterType, $params = [])
    {
        $params['resultCount'] = caching\ModelCache::RETURN_ALL;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterType' => $studyCenterType], $params));
    }
    
    public static function buildStudyCenterData($params = [])
    {
        $params['forceCache'] = true;
//        $params['status'] = 1;
        if(!empty($params['studyCenterType'])){
            if($params['studyCenterType'] == self::TYPE_IS_DISABLED){
                $params['isDisabled'] = self::IS_DISABLED_YES;
                unset($params['studyCenterType']);
            }
        }
        $data = self::findByParams($params);
        if (empty($data)) {
            return [];
        }
        
        if(!empty($params['stream_code'])){
            $streamCode = $params['stream_code'];
            $activeBlock = Block::getActiveBlock($streamCode);
        }else{
            $streamCode = Stream::STREAM_1CODE;
            $activeBlock = Block::getActiveBlock($streamCode);
        }
       //echo "<pre>";print_r($params);exit;
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($streamCode);
        
        foreach ($data as $key => $value) {
        
//            $seats = \common\models\StudyCenterSeat::findByStudyCenterId($value['id'], [
//                        'forceCache' => TRUE,
//                        'streamCode' => !empty($params['stream_code']) ? $params['stream_code'] : \common\models\Stream::STREAM_1CODE,
//                        'blockCode' => !empty($params['block_code']) ? $params['block_code'] : \common\models\Block::STREAM_1BLOCK_1_CODE
//                        
//            ]);
            //print_r($value);exit;
            if(!empty($value['category']) && $value['category'] == StudyCenter::CATEGORY_OBE){
                $params['stream_code'] = $streamCode = Stream::STREAM_5CODE;
                $params['block_code'] = $activeBlock = Block::STREAM_5BLOCK_1_CODE;
            }
            //print_r($params);exit;
            $seats = \common\models\StudyCenterSeat::findByStudyCenterId($value['id'], [
                        'forceCache' => TRUE,
                        'streamCode' => !empty($params['stream_code']) ? $params['stream_code'] : \common\models\Stream::STREAM_1CODE,
                        'blockCode' => !empty($params['block_code']) ? $params['block_code'] : $activeBlock,
                        'academicYearCode' => $activeAcademicYear
                        
            ]);
            $mediums = \common\models\StudyCenterMedium::findByStudyCenterId($value['id'], [
                        'forceCache' => TRUE,
                        'resultCount' => caching\ModelCache::RETURN_ALL,
                        'mediumName' => true,
                        'selectCols' =>array('study_center_id', 'study_medium_code', 'medium.name')
            ]);

            $courses = \common\models\StudyCenterCourse::findByStudyCenterId($value['id'], [
                        'forceCache' => TRUE,
                        'resultCount' => caching\ModelCache::RETURN_ALL,
                        'courseName' => true,
                        'selectCols' =>array('study_center_id', 'course_code', 'course.name')
            ]);
            $data[$key]['seat']['total'] = 0;
            $data[$key]['seat']['consumed'] = 0;
            $data[$key]['medium'] = '';
            $data[$key]['course'] = '';
            if (!empty($seats)) {
                $data[$key]['seat']['total'] = $seats['seats_available'];
                $data[$key]['seat']['consumed'] = ($seats['seats_consumed']+($seats['preference1'] >= 0 ? $seats['preference1'] : 0));
            }

            if (!empty($mediums)) {
                foreach ($mediums as $medium) {
                    $data[$key]['medium'] .= $medium['name'] . ', ';
                }
            }

            if (!empty($courses)) {
                foreach ($courses as $course) {
                    $data[$key]['course'] .= $course['name'] . ', ';
                }
            }
        }
        return $data;
    }

    public static function findByDistrictCode($districtCode, $params = []) 
    {
        /*$params = [
            'selectCols' => 'study_center.*, study_center_seat.seats_available, study_center_seat.seats_consumed, study_center_seat.preference1',
            'joinWithStudyCenterSeat' => 'leftJoin',
            'joinWithStudyCenterCourse' => 'innerJoin',
            'joinWithStudyCenterMedium' => 'innerJoin',
            'isActive' => 1,
            'isJail' => 'N',
            'isArmy' => 0,
            'isDisabled' => 0,
            'course' => Yii::$app->student->identity->course_code,
            'medium' => Yii::$app->student->identity->medium_code,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'districtCode' => $districtCode,
            'streamCode' => Yii::$app->student->identity->stream_code,
            'blockCode' => Yii::$app->student->identity->block_code,
            'academicYearCode' => Yii::$app->student->identity->academic_year_code,
            'orderBy' => ['study_center.name' => SORT_ASC],
        ];
        
        if(Yii::$app->student->identity->disability_id !== 33 || Yii::$app->student->identity->disadvantage_group_id !== 26){
            unset($params['isDisabled']);
        }
        
        if(Yii::$app->student->identity->is_jail == Student::IS_JAIL_YES){
            $params['isJail'] = 'Y';
        }
        
        if(Yii::$app->student->identity->gender == 'male'){
            $params['genderFor'] = 'GIRL';
        }
        if(Yii::$app->student->identity->gender == 'female' || Yii::$app->student->identity->gender == 'transgender'){
            $params['genderFor'] = 'BOY';
        }
        
        if(\common\models\StudentSubject::checkScienceSubject(Yii::$app->student->identity->id)){
            $params['isScience'] = 'Y';
        }
        
        $data = self::findByParams($params);
        */
       // echo "hh";exit;
        $data = self::getRelatedStudyCenters($districtCode, Yii::$app->student->identity->guid);
        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id, [
                        'studyCenterId' => $value['id'],
            ]);
            if(!empty($studentStudyCenter)){
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }else{
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }
    
    public static function findByCommandId($commandId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'study_center.*, study_center_seat.seats_available, study_center_seat.seats_consumed, study_center_seat.preference1',
            'joinWithStudyCenterSeat' => 'leftJoin',
//            'isActive' => 1,
            'isJail' => 0,
            'studyCenterType' => self::TYPE_IS_ARMY,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'commandId' => $commandId,
            'streamCode' => Yii::$app->student->identity->stream_code,
            'blockCode' => Yii::$app->student->identity->block_code,
            'academicYearCode' => Yii::$app->student->identity->academic_year_code,
            'orderBy' => ['study_center.name' => SORT_ASC],
            'forceCache' => true
        ];

        $data = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));

        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id, [
                        'studyCenterId' => $value['id'],
            ]);
            if (!empty($studentStudyCenter)) {
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }
            else {
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }
    
    public static function getAgniveerType(){
        $types =[
            Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY => self::TYPE_AGNIVEER_ARMY,
            Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE => self::TYPE_AGNIVEER_AIRFORCE,
            Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY => self::TYPE_AGNIVEER_NAVY
        ];
        return $types;
    }
    
    public static function findBySpecialCategory($specialCategory, $params = [])
    {
        $type = self::getAgniveerType()[$specialCategory];
        
        $queryParams = [
            'selectCols' => 'study_center.*, study_center_seat.seats_available, study_center_seat.seats_consumed, study_center_seat.preference1',
            'joinWithStudyCenterSeat' => 'leftJoin',
//            'isActive' => 1,
            'isJail' => 0,
            'studyCenterType' => $type,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
           // 'commandId' => $commandId,
            'streamCode' => Yii::$app->student->identity->stream_code,
            'blockCode' => Yii::$app->student->identity->block_code,
            'academicYearCode' => Yii::$app->student->identity->academic_year_code,
            'orderBy' => ['study_center.name' => SORT_ASC],
            'forceCache' => true
        ];
        $data = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));

        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id, [
                        'studyCenterId' => $value['id'],
            ]);
            if (!empty($studentStudyCenter)) {
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }
            else {
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }

    public static function getName($id)
    {
        $data = self::findById($id);
        if(empty($data)){
            return 'Invalid Id';
        }
        return $data['name'];
    }

    public function afterSave($insert, $changedAttributes) {
        
        if (!empty($this->course_code)) {
            \common\models\StudyCenterCourse::deleteAll('study_center_id =:studyCenterId', [':studyCenterId' => $this->id]);
            foreach ($this->course_code as $value) {
                $studyCenterCourse = new \common\models\StudyCenterCourse;
                $studyCenterCourse->study_center_id = $this->id;
                $studyCenterCourse->course_code = (int) $value;
                $studyCenterCourse->save();
            }
        }

        if (!empty($this->study_medium_code)) {
            \common\models\StudyCenterMedium::deleteAll('study_center_id =:studyCenterId', [':studyCenterId' => $this->id]);
            foreach ($this->study_medium_code as $value) {
                $studyCenterMedium = new \common\models\StudyCenterMedium;
                $studyCenterMedium->study_center_id = $this->id;
                $studyCenterMedium->study_medium_code = (int) $value;
                $studyCenterMedium->save();
            }
        }
        $studyCenterSeatModel = new \common\models\StudyCenterSeat;
        $studyCenterSeatModel->saveStudyCenterSeat($this->id, $this->type, $this->seat, $this->category);
        
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        parent::afterSave($insert, $changedAttributes);
    }
    
    public static function studyCenterTemplate()
    {
        return [
            '0' => 'code',
            '1' => 'regional_center_code',
            '2' => 'country_code',
            '3' => 'state_code',
            '4' => 'district_code',
            '5' => 'name',
            '6' => 'is_science',
            '7' => 'jail',
            '8' => 'type',
            '9' => 'school',
            '10' => 'address1',
            '11' => 'address2',
            '12' => 'address3',
            '13' => 'pincode',
            '14' => 'phone_no',
            '15' => 'std_code',
            '16' => 'email',
            '17' => 'gender_for',
            '18' => 'town_name',
            '19' => 'is_disabled',
            '20' => 'is_army',
            '21' => 'command_id',
            '22' => 'course_code',
            '23' => 'medium_code',
            '24' => 'seat',
            '25' => 'is_active',
            '26' => 'is_deleted'
        ];
    }
    
    public static function checkTemplate($template = [])
    {
        if(empty($template)){
            throw new \components\exceptions\AppException('Invalid Template format');
        }
        
        $modelTemplate = self::studyCenterTemplate();
        foreach($modelTemplate as $key => $value)
        {
            if($modelTemplate[$key] != $template[$key])
            {
                throw new \components\exceptions\AppException('Invalid Template format');
            }
        }
    }
    
    /**
     * get list
     * @param type $params
     * @return type
     */
    public static function getStudyCenterDropdown($params = [], $sendByCode = false)
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("DISTINCT study_center.id "),
                'study_center.name', 
                'study_center.code'
            ],
            'orderBy' => [
                'study_center.code' => SORT_ASC
            ],
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $studyCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($studyCenterModel !== NULL) {
            foreach ($studyCenterModel as $studyCenter) {
                if($sendByCode){
                    $list[$studyCenter['code']] = $studyCenter['code'].'-'.$studyCenter['name'];
                } else {
                    if (isset($params['groupByCode'])) {
                        $list[$studyCenter['id']] = isset($studyCenter['code']) ? $studyCenter['code'] : '';
                    }
                    else {
                        $list[$studyCenter['id']] = $studyCenter['code'].'-'.$studyCenter['name'];
                    }
                }
            }
        }

        return $list;
    }
    
    
      /**
     * get list
     * @param type $params
     * @return type
     */
    public static function getStudyCenterWithAddressDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'study_center.id', 'study_center.name', 'study_center.code',  'study_center.address1','study_center.address2','study_center.address3'
            ],
            'orderBy' => [
                'study_center.code' => SORT_ASC
            ],
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $studyCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($studyCenterModel !== NULL) {
            foreach ($studyCenterModel as $studyCenter) {
                if (isset($params['groupByCode'])) {
                    $list[$studyCenter['id']] = isset($studyCenter['code']) ? $studyCenter['code'] : '';
                }
                else {
                    $list[$studyCenter['id']] = $studyCenter['code'].'-'.$studyCenter['name'].'-'.$studyCenter['address1']. ','.$studyCenter['address2']. ','.$studyCenter['address3'];
                }
            }
        }

        return $list;
    }
    
    public static function getCode($id)
    {
        $data = self::findById($id);
        if(empty($data)){
            return 'Invalid Id';
        }
        return $data['code'];
    }
    
    public static function getGuid($id)
    {
        $data = self::findById($id);
        if(empty($data)){
            return 'Invalid Id';
        }
        return $data['guid'];
    }
    
    public static function getNodalCenterAddress($studentId)
    {
        $studentModel = Student::findById($studentId);
        $studyCenterId;
        $nodalStudyCenter = [];
        if(!empty($studentModel['study_center_id'])){
            $studyCenterId = $studentModel['study_center_id'];
        }else{
            $studentStudyCenterModel = StudentStudyCenter::findByStudentId($studentId, [
                'orderBy' => ['student_study_center.perference' => SORT_ASC]
            ]);
            if(!empty($studentStudyCenterModel)){
                $studyCenterId = $studentStudyCenterModel['study_center_id'];
            }
        }
        if(empty($studyCenterId)){
            return $nodalStudyCenter;
        }
        $studyCenterModel = self::findById($studyCenterId);
        if(!empty($studyCenterModel) && !empty($studyCenterModel['nodal_center_code'])){
            $nodalStudyCenter = self::findByCode($studyCenterModel['nodal_center_code']);
        }
        return $nodalStudyCenter;
    }
    
    public static function getNodalCenters()
    {
        $studyCenterData = self::findByParams([
            'isNodalCenter' => self::IS_NODAL_CENTER_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        if(empty($studyCenterData)){
            return [];
        }
        return \yii\helpers\ArrayHelper::map($studyCenterData, 'nodal_center_code', 'name');
    }
    
    public static function checkStudentStudyCenterExists($id)
    {
        return (StudentStudyCenter::findByStudyCenterId($id, ['existOnly' => TRUE])) ? true : false;
    }

    public static function checkStudentExists($id)
    {
        return ( Student::findByStudyCenter($id, ['existOnly' => TRUE])) ? true : false;
    }

    public static function getRelatedStudyCenters($districtCode, $studentGuid, $params = [])
    {
        $studentParams['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $studentParams['selectCols'] = array('id', 'guid', 'course_code', 'stream_code', 'block_code', 'academic_year_code', 'medium_code',
            'is_jail', 'gender', 'is_nepia', 'disadvantage_group_id',
            'disability_id', 'is_enrolled_in_science', 'is_special_category');
        $studentModel = Student::findByGuid($studentGuid, $studentParams);
        
        $params = [
            'selectCols' => ['study_center.*', 'study_center_seat.seats_available', 'study_center_seat.seats_consumed', 
                new \yii\db\Expression('CASE  WHEN `study_center_seat`.`preference1` < 0 THEN 0 ELSE `study_center_seat`.`preference1` END preference1')],
            'joinWithStudyCenterSeat' => 'leftJoin',
            'joinWithStudyCenterCourse' => 'innerJoin',
            'joinWithStudyCenterMedium' => 'innerJoin',
            'isActive' => 1,
//            'isJail' => 0,
//            'isSpqem' => 0,
//            'isArmy' => $studentModel->is_nepia,
            'studyCenterType' => 0,
            'isDisabled' => 0,
            'studyCenterCategory' => self::CATEGORY_ACADEMIC,
            'course' => $studentModel->course_code,
            'medium' => $studentModel->medium_code,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'districtCode' => $districtCode,
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'orderBy' => ['study_center.name' => SORT_ASC],
        ];

        if($studentModel->disability_id !== ListType::DISABILITY_NOT_APPLICABLE){
            unset($params['isDisabled']);
            $params['studyCenterType'] = [self::TYPE_IS_SAIED, 0];
        }

        if(in_array($studentModel->disadvantage_group_id , ListType::getDisadvantageGroupForSAIED())){
            $params['studyCenterType'] = self::TYPE_IS_NORMAL;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_JAIL){
            $params['studyCenterType'] = self::TYPE_IS_JAIL;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_SPQEM){
            $params['studyCenterType'] = self::TYPE_IS_SPQEM;
        }
        
        if($studentModel->is_nepia == Student::IS_NEPIA_YES){
            $params['studyCenterType'] = self::TYPE_IS_ARMY;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI){
            $params['studyCenterType'] = self::TYPE_IS_ITI;
        }

        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_SSSLSG){
            $params['studyCenterType'] = self::TYPE_SSSLSG;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_CORRECTION_HOME){
            $params['studyCenterType'] = self::TYPE_IS_CORRECTIONHOME;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_OOSC){
            $params['studyCenterType'] = self::TYPE_OOSC;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY){
            $params['studyCenterType'] = self::TYPE_AGNIVEER_ARMY;
            unset($params['districtCode']);
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE){
            $params['studyCenterType'] = self::TYPE_AGNIVEER_AIRFORCE;
            unset($params['districtCode']);
        }
        
         if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY){
            $params['studyCenterType'] = self::TYPE_AGNIVEER_NAVY;
            unset($params['districtCode']);
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_JAIN_SHWETAMBER){
            $params['studyCenterType'] = self::TYPE_JAIN_SHWETABER;
            unset($params['districtCode']);
        }

        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_LSC){
            $params['studyCenterType'] = self::TYPE_LSC;
        }
        

        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_PM_VIKAS){
            $params['studyCenterType'] = self::TYPE_PM_VIKAS;
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_KARNATAKA_GRAM_PANCHAYAT_PROJECT){
            $params['studyCenterType'] = self::TYPE_GRAM_PANCHAYAT;
        }
        
        if($studentModel->stream_code == Stream::STREAM_5CODE){
            $params['studyCenterCategory'] = self::CATEGORY_OBE;
        }
        
        if($studentModel->gender == 'male'){
            $params['genderFor'] = StudyCenter::GENDER_FOR_GIRL;
        }
        if($studentModel->gender == 'female' || $studentModel->gender == 'transgender'){
            $params['genderFor'] = StudyCenter::GENDER_FOR_BOY;
        }

        if(\common\models\StudentSubject::checkScienceSubject($studentModel->id)){
            $params['isScience'] = 1;
        }
        
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
          
        if($studentModel->academic_year_code == ($activeAcademicYear - 1))
        {
            if($activeBlock == Block::STREAM_1BLOCK_2_CODE){
                unset($params['academicYearCode']);
                unset($params['streamCode']);
                unset($params['blockCode']);
                unset($params['joinWithStudyCenterSeat']);
                $params['selectCols']= array('study_center.*');
           
                       
            }
            else if($activeBlock == $studentModel->block_code){
                unset($params['academicYearCode']);
                unset($params['streamCode']);
                unset($params['blockCode']);
                unset($params['joinWithStudyCenterSeat']);
                $params['selectCols']= array('study_center.*');
            }
        }
        if($studentModel->academic_year_code < $activeAcademicYear - 1)
        {
            unset($params['academicYearCode']);
            unset($params['streamCode']);
            unset($params['blockCode']);
            unset($params['joinWithStudyCenterSeat']);
            $params['selectCols']= array('study_center.*');
        }
            
        $data = self::findByParams($params);
        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($studentModel->id, [
                        'studyCenterId' => $value['id'],
            ]);
            if(!empty($studentStudyCenter)){
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }else{
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }
    
    public static function getGenderForList()
    {
        return [
            self::GENDER_FOR_BOTH => 'BOTH',
            self::GENDER_FOR_BOY => 'BOY',
            self::GENDER_FOR_GIRL => 'GIRL',
        ];
    }
    
    public static function getStudyCenterType()
    {
        return [
            self::TYPE_IS_JAIL => 'JAIL',
            self::TYPE_IS_SPQEM => 'Madarsa',
            self::TYPE_IS_ARMY => 'NEPIA',
            self::TYPE_IS_DISABLED => 'JSS',
            self::TYPE_IS_ITI => 'ITI',
            self::TYPE_IS_SAIED => 'SAIED',
            self::TYPE_SSSLSG => 'Sri Sathya Sai Loka Seva Gurukulam',
            self:: TYPE_OOSC => 'Govt Model School for OOSC',
            self::TYPE_IS_CORRECTIONHOME => 'Correction Home',
            self:: TYPE_IKT => 'Indian Knowledge Tradition (IKT)',
            self:: TYPE_AGNIVEER_ARMY => 'Agniveer Army',
            self::TYPE_AGNIVEER_AIRFORCE => 'Agniveer Airforce',
            self::TYPE_AGNIVEER_NAVY => 'Agniveer Navy',
            self::TYPE_JAIN_SHWETABER => 'Jain Shwetaber',
            self::TYPE_LSC => 'LSC',
            self::TYPE_PM_VIKAS => 'PM Vikas',
            self::TYPE_GRAM_PANCHAYAT_KARNATAKA => 'Gram Panchayat Karnataka',
            self::TYPE_SHHEEN_GROUP => 'Shheen Group',
            
        ];
    }
    
    public static function getStudyCenterSeatTypes()
    {
        return [
            self::TYPE_1 => 'Type A',
            self::TYPE_2 => 'Type B',
            self::TYPE_3 => 'Type C',
        ];
    }
    
    public static function getStudyCenterCategories()
    {
        return [
            self::CATEGORY_ACADEMIC => 'Academic',
            self::CATEGORY_OBE => 'OBE',
            self::CATEGORY_VOCATIONAL => 'Vocational',
        ];
    }
    
    public static function getNonFunctionalAI($params = [])
    {
        $queryParams = [
            'orderBy' => 'study_center.code',
            'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'isRenewalRequired' => TRUE,
            'joinOtherFee' => 'leftJoin',
            'referenceType' => OtherFee::STUDY_CENTER_RENEWAL_FEES,
            'module' => OtherFee::MODULE_RENEWAL,
            'notPayStatus' => OtherFee::STATUS_PAID,
            'groupBy' => 'study_center.id'
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    public static function getPaidRenewalFeeAI($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'study_center.*', 'other_fee.created_on as otherCreatedOn', 'other_fee.total_fee'
            ],
            'orderBy' => 'study_center.code',
            'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'isRenewalRequired' => TRUE,
            'joinOtherFee' => 'innerJoin',
            'referenceType' => OtherFee::STUDY_CENTER_RENEWAL_FEES,
            'module' => OtherFee::MODULE_RENEWAL,
            'payStatus' => OtherFee::STATUS_PAID
        ];
        
        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    public static function getStatusDropDown()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
        ];
    }
    
    /**
     * get study-center
     * @param type $params
     * @return type
     */
    public static function getStudyCenterList($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("study_center.regional_center_code RC_code, regional.name Regional_Centre,"
                    . "COUNT(CASE WHEN study_center.category = 1 THEN study_center.id END) total_Academic_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.`is_active` = 1 THEN study_center.id END) total_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.`is_active` = 0 THEN study_center.id END) total_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 0 THEN study_center.id END) general_Academic_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 0 AND study_center.`is_active` = 1 THEN study_center.id END) general_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 0 AND study_center.`is_active` = 0 THEN study_center.id END) general_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 1 THEN study_center.id END) jail_Academic_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 1 AND study_center.`is_active` = 1 THEN study_center.id END) jail_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 1 AND study_center.`is_active` = 0 THEN study_center.id END) jail_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 2 THEN study_center.id END) nepia_Academic_AI,COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 2 AND study_center.`is_active` = 1 THEN study_center.id END) nepia_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 2 AND study_center.`is_active` = 0 THEN study_center.id END) nepia_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 3 THEN study_center.id END) spqem_Academic_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 3 AND study_center.`is_active` = 1 THEN study_center.id END) spqem_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 3 AND study_center.`is_active` = 0 THEN study_center.id END) sqqem_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 6 THEN study_center.id END) ITI_Academic_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 6 AND study_center.`is_active` = 1 THEN study_center.id END) ITI_Academic_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 1 AND study_center.study_center_type = 6 AND study_center.`is_active` = 0 THEN study_center.id END) ITI_Academic_Inactive_AI,"
                    . "COUNT(CASE WHEN study_center.category = 2 THEN study_center.id END) total_OBE_AI,"
                    . "COUNT(CASE WHEN study_center.category = 2 AND study_center.`is_active` = 1 THEN study_center.id END) total_OBE_active_AI,"
                    . "COUNT(CASE WHEN study_center.category = 2 AND study_center.`is_active` = 0 THEN study_center.id END) total_OBE_Inactive_AI ")],
            'joinWithRegional' => 'innerJoin',
            'groupBy' => "study_center.regional_center_code, regional.name",
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    /**
     * get pending users
     * @param type $params
     * @return type
     */
    public static function getPendingUserStudyCenter($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("id, code, name, email")],
            'idNotInUserConnection' => true,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    public static function _updateDetails($code, $params = [])
    {
        try {
            $transaction = Yii::$app->db->beginTransaction();
            
            $studyCenterModel = self::findByCode($code, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT 
            ]);
            
            $saveParams = [];
            $prevData = null;
            // if(in_array($params['eserviceType'], [self::AI_NAME_CHANGE, self::AI_NAME_CORRECTION]) ){
            //     $prevData = $studyCenterModel->principal_name;
            //     $studyCenterModel->principal_name = $params['data'];
            //     $saveParams[] = 'principal_name';
            // }
            if(in_array($params['eserviceType'], [self::AI_COORDINATOR_NAME_CHANGE, self::AI_COORDINATOR_NAME_CORRECTION]) ){
                $prevData = $studyCenterModel->coordinator_name;
                $studyCenterModel->coordinator_name = $params['data'];
                $saveParams[] = 'coordinator_name';
            }

            if($params['eserviceType']==self::AI_CHANGE_EMAIL){
                $prevData = $studyCenterModel->email;
                $studyCenterModel->email = $params['data'];
                $saveParams[] = 'email';
            }

            if($params['eserviceType']==self::AI_ADD_SCIENCE){
                $studyCenterModel->is_science = 1;
                $saveParams[] = 'is_science';
            }

            if($params['eserviceType']==self::AI_CHANGE_MOBILE_NUMBER){
                $prevData = $studyCenterModel->mobile_no;
                $studyCenterModel->mobile_no = $params['data'];
                $saveParams[] = 'mobile_no';
            }

            if($params['eserviceType']==self::AI_INCREASE_SEATS){
                $prevData = $studyCenterModel->type;
                $studyCenterModel->type = $params['data'];
                $saveParams[] = 'type';
            }

            if(in_array($params['eserviceType'], [self::AI_PRINCIPAL_NAME_CHANGE, self::AI_PRINCIPAL_NAME_CORRECTION]) ){
                $prevData = $studyCenterModel->principal_name;
                $studyCenterModel->principal_name = $params['data'];
                $saveParams[] = 'principal_name';
            }

            if(in_array($params['eserviceType'], [self::AI_VICE_PRINCIPAL_NAME_CHANGE, self::AI_VICE_PRINCIPAL_NAME_CORRECTION]) ){
                $prevData = $studyCenterModel->viceprincipal_name;
                $studyCenterModel->viceprincipal_name = $params['data'];
                $saveParams[] = 'viceprincipal_name';
            }

            if($params['eserviceType']==self::AI_CHANGE_SCHOOL_NAME){
                $prevData = $studyCenterModel->school;
                $studyCenterModel->school = $params['data'];
                $saveParams[] = 'school';
            }

            if($params['eserviceType']==self::AI_ADDRESS_DETAILS){
                $prevData = [
                    'address1' => $studyCenterModel->address1,
                    'address2' => $studyCenterModel->address2,
                    'address3' => $studyCenterModel->address3,
                    'pincode' => $studyCenterModel->pincode,
                    'district_code' => $studyCenterModel->district_code,
                    'state_code' => $studyCenterModel->state_code,
                    'country_code' => $studyCenterModel->country_code,
                ];
                $addressData = json_decode($params['data'], true);
                $studyCenterModel->address1 = $addressData['address1'] ?? $studyCenterModel->address1;
                $studyCenterModel->address2 = $addressData['address2'] ?? $studyCenterModel->address2;
                $studyCenterModel->address3 = $addressData['address3'] ?? $studyCenterModel->address3;
                $studyCenterModel->pincode = $addressData['pincode'];
                $studyCenterModel->district_code = $addressData['district_code'];
                $studyCenterModel->state_code = $addressData['state_code'];
                $studyCenterModel->country_code = $addressData['country_code'];
                $saveParams = ['address1', 'address2', 'address3', 'pincode', 'district_code', 'state_code', 'country_code'];
            }
            
            if($params['eserviceType']==self::AI_CHANGE_COURSE){
                // var_dump($params);die;
                $scCourses = \common\models\StudyCenterCourse::getCourseByStudyCenterId($studyCenterModel->id);
                $scCourses[] = $params['data'];
                $scCourses = array_unique($scCourses);
                $scCourseModel = new \common\models\StudyCenterCourse();
                $scCourseModel->saveStudyCenterCode($studyCenterModel->id, $scCourses);
            }           

    // const AI_INCREASE_SEATS = 6;
    // const AI_CHANGE_COURSE = 8;
    // const AI_CHANGE_AFFILIATION = 9;
    // const AI_CHANGE_GEO_COORDINATES = 10;
    // const AI_ADDRESS_DETAILS = 12;
    // const AI_TRUST_DETAILS = 27;
    // const AI_ADD_MEDIUM = 28;
            if (count($saveParams) > 0) {
                $studyCenterModel->save(true, $saveParams);
            }            
            $transaction->commit();
            
            return [
                'prevData' => $prevData,
                'data' => $params['data']
            ];
            
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function createStudyCenterUser() {
        $userConnectionExist = \common\models\UserConnection::find()
            ->where(['study_center_id' => $this->id])
            ->asArray()
            ->one();

        if (!empty($userConnectionExist)) {
            return false;
        }

        $prefix = 'AI';
        if ($this->category == self::CATEGORY_OBE) {
            $prefix = 'AA';
        } else if ($this->category == self::CATEGORY_VOCATIONAL) {
            $prefix = 'AVI';
        }
        $userModel = new \frontend\modules\admin\models\UserForm;
        $userModel->username = $prefix . $this->code;
        $userModel->firstname = (!empty($this->name)) ? $this->name : 'N/A';
        $userModel->lastname = 'N/A';
        $userModel->email = $this->email;
        $userModel->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
        $userModel->password = $prefix . $this->id . '@2019';
        $userModel->verifypassword = $userModel->password;
        $userModel->role_id = \common\models\Role::ROLE_STUDYCENTER;
        $userModel->study_center_id = $this->id;

        if ($userModel->validate() && $userModel->save()) {
            Yii::$app->email->sendStudyCenterRegistrationSuccessEmail($userModel);
            return true;
        }
        // throw new \components\exceptions\AppException(json_encode($userModel->errors));
        return false;
    }

    public function saveMedia()
    {
        try {
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            
            // checking content type
            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
            if (!$fileValidator->validate($this->file, $error)) {
                throw new \components\exceptions\AppException("Invalid file type.");
            }
            
            if ($this->file->saveAs($filePath)) {

                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($filePath)) {
                    @unlink($filePath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
                $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                if (empty($result['media'])) {
                    throw new \components\exceptions\AppException('Something went wrong while uploading file');
                }
                return $result['media']['orig'];
            }
            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
    }
    
    private function saveOnS3($fileName, $extension)
    {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;
        $model = new Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }

    public static function getOBEStudyCenterDatesheetUploadedList($regionalCenterCode, $params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression(
                "study_center.regional_center_code RCCode, 
                regional.name RCName,
                study_center.code AACode, 
                study_center.name AAName, 
                district.name DistName, 
                state.name StateName,
                study_center_datesheet.media_id Media,
                media.cdn_path CdnPath, 
                DATE(FROM_UNIXTIME(study_center_datesheet.created_on)) UploadingDate,
                TIME(FROM_UNIXTIME(study_center_datesheet.created_on)) UploadingTime"
            )],
            'joinWithRegional' => 'innerJoin',
            'joinWithStudyCentreDistrict' => 'innerJoin',
            'joinWithStudyCentreState' => 'innerJoin',
            'joinWithStudyCentreDateSheet' => 'innerJoin',
            'joinWithMedia' => 'innerJoin',
            // 'SCDAcademicYear' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'SCDStreamCode' => '5',
            'SCDBlockCode' => '51',
            'regionalCenterCode' => $regionalCenterCode,
            'orderBy' => [
                'study_center.regional_center_code' => SORT_ASC,
                'study_center.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    

    public static function sendMonthlyRenewalReminders($params = [])
    {
        
        $queryParams = [
            'accreditationExpiryDate' => date('Y-m-d', strtotime('+30 days')),
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        
        $studyCenters = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        if (count($studyCenters) == 0) {
            return false;
        }
        // print_r($studyCenters);die;
        foreach ($studyCenters as $studyCenter) {
            DashboardNotification::saveStudyCenterMonthlyRenewalReminder($studyCenter);
            try {
                \Yii::$app->email->sendStudyCenterRenewalReminderEmail($studyCenter);
            } catch (Exception $ex) {
                \Yii::error('Failed Study Center Renewal Reminder Scheduler Job Error - ' . $ex->getMessage());
            }
            
            $messageTemplate = MessageTemplate::findByType(MessageTemplate::TEMPLATE_SMS, ['service' => MessageTemplate::STUDY_CENTER_RENEWAL_REMINDER_SMS]);
            if($messageTemplate == NULL) {
                \Yii::error('Failed Study Center Renewal Reminder Scheduler Job Error - Sorry! Message template not found.');
            }

            $template = $messageTemplate['template'];
            $templateId = $messageTemplate['template_id'];
            $message = str_replace('{{var}}', date('d-M-Y', '+30 days'), $template);
            try {
                \Yii::$app->sms->sendMessage($studyCenter['mobile_no'], $templateId ,['message' => $message]);
            } catch (Exception $ex) {
                \Yii::error('Failed Study Center Renewal Reminder Scheduler Job Error - ' . $ex->getMessage());
            }
        }
        
    }

    public static function getCentreIdFromRegionalCode($code)
    {
        $studyCentres = [];
        $studyCentresData = self::findByRegionalCenterCode($code, ['selectCols' => 'id', 'resultCount' => caching\ModelCache::RETURN_ALL]);
        if ($studyCentresData != NULL) {
            foreach ($studyCentresData as $key => $data) {
                $studyCentres[$key] = $data['id'];
            }
        }
        return $studyCentres;
    }
    
}
