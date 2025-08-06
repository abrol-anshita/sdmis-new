<?php

namespace common\models;

use Yii;
use yii\web\IdentityInterface;
use common\models\base\Student as BaseStudent;
use common\models\caching\ModelCache;
use common\models\StudentAddress;
use yii\helpers\ArrayHelper;
use DateTime;
use Exception;

/**
 * Description of Student
 *
 * @author Pawan Kumar
 */
class Student extends BaseStudent implements IdentityInterface
{

    public $comment;
    const PAY_STATUS_PAID = 1;
    const PAY_STATUS_UNPAID = 0;
    const APPLICATION_STATUS_PENDING = 0; // 1
    const APPLICATION_STATUS_APPROVED = 1; // 2
    const APPLICATION_STATUS_REJECTED = 2; // 3
    const APPLICATION_STATUS_DOC_REQUIRED = 3; //4
    const APPLICATION_STATUS_VERIFIED = 4; //5
    const APPLICATION_STATUS_PROVISIONAL_APPROVED = 5; //5
    const APPLICATION_PERMANENTLY_REJECTED = 6;
    const IS_NEPIA_YES = 1;
    const IS_NEPIA_NO = 0;
    const IS_JAIL_YES = 1;
    const IS_JAIL_NO = 0;
    const IS_EXISTING_LEARNER_YES = 1;
    const IS_EXISTING_LEARNER_NO = 0;
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const IS_PART_ADMISSION_YES = 1;
    const IS_PART_ADMISSION_NO = 0;
    const IS_PILOT_YES = 1;
    const IS_PILOT_NO = 0;
    const IS_EX_SERVICEMAN_YES = 1;
    const IS_EX_SERVICEMAN_NO = 0;
    const PART_ADMISSION_SUBJECT_COUNT = 4;
    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';
    const GENDER_TRANSGENDER = 'transgender';
    const IS_RESULT_BLOCKED_YES = 1;
    const IS_RESULT_BLOCKED_NO = 0;
    const IS_RESULT_PASS = 2;
    const IS_RESULT_FAIL = 3;
    const IS_RESULT_ATTEMPTED = 4;
    const IS_RESULT_PASS_ATTEMPTED = 5;
    const IS_RESULT_FAIL_ATTEMPTED = 6;
    const IS_RESULT_ONDEMAND_BLOCKED = 7;
    const IS_RESULT_PART_PASS = 8;
    const IS_RESULT_ABSENT = 9;
    
    const EXAM_REGISRTATION = 1;
    const RECHECK_REGISRTATION = 2;
    const TMA_REGISRTATION = 3;
    const PE_RECHECK_REGISRTATION = 4;
    const EXAM_REGISRTATION_FA = 5;
    const TMA_END_DATE = '2019-12-31';

    const SPECIAL_CATEGORY_GENERAL = 0;
    const SPECIAL_CATEGORY_JAIL = 1;
    const SPECIAL_CATEGORY_NEPIA = 2;
    const SPECIAL_CATEGORY_SPQEM = 3;
    const SPECIAL_CATEGORY_ITI = 4;
    const SPECIAL_CATEGORY_OBE = 5;
    const SPECIAL_CATEGORY_ORMAS = 6;
    const SPECIAL_CATEGORY_UN_WOMEN = 7;
    const SPECIAL_CATEGORY_DELHI_GOVT = 8;
    const SPECIAL_CATEGORY_SSSLSG = 10;
    const SPECIAL_CATEGORY_OOSC = 11;
    const SPECIAL_CATEGORY_TEJASVINI = 12;
    const SPECIAL_CATEGORY_JAMAAT_E_ULEMA= 14;
    const SPECIAL_CATEGORY_PLAN_INDIA = 15;
    const SPECIAL_CATEGORY_CORRECTION_HOME = 16;
    const SPECIAL_CATEGORY_KARNATAKA_GRAM_PANCHAYAT_PROJECT = 17;
    const SPECIAL_CATEGORY_AGNIVEER_ID_ARMY = 18;
    const SPECIAL_CATEGORY_AGNIVEER_ID_NAVY = 20;
    const SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE = 19;
    const SPECIAL_CATEGORY_ITI_ODISHA = 21;
    const SPECIAL_CATEGORY_JAIN_SHWETAMBER = 22;

    const SPECIAL_CATEGORY_LSC= 23;
    const SPECIAL_CATEGORY_PM_VIKAS = 24;
    const SPECIAL_CATEGORY_SHAHEEN = 25;

     
    const IS_TOC_YES = 1;
    const IS_TOC_NO = 0;
    const PREVIOS_QUAL_STATUS_PASS = 1;
    const PREV_QUAL_STATUS_PASSED_ITI = 2;
    const PREV_QUAL_STATUS_PERSUING_ITI = 3;
    const PREV_QUAL_STATUS_FAIL_COMP = 0;
    const TELANGANA_REGISTRATION = '2019-05-20';
    const TOC_FEE_DUE = 1;
    const APRIL_EXAM_END_DATE = '03-31';
    const OCTOBER_EXAM_END_DATE = '09-30';
    const APRIL_EXAM_START_DATE = '04-01';
    const OCTOBER_EXAM_START_DATE = '10-01';
    const RESULT_DECLARED = 1;
    const RESULT_NOT_DECLARED = 2;
    const CHANGE_EXAM_CENTER_START_DATE = '2020-03-16';
    const CHANGE_EXAM_CENTER_END_DATE = '2020-04-14';
    const ODE_CONSENT_END_DATE = '2020-09-23 23:59:59';
    const YEAR_GAP = 2;
    
    const TMA_CURRENT_SESSION = 1; 
    const TMA_PREVIOUS_YEAR = 2; 
    const TMA_LATE_FEE = 3; 
    
    const ADMISSION_TYPE_DOMESTIC = 1;
    const ADMISSION_TYPE_FOREIGN = 2;
    
    const MARSHEET_RECEIVED_NO = 0;
    const MARSHEET_RECEIVED_YES = 1;
    
//    const EXAM_FEE_ELIGIBLE = 0;
//    const EXAM_FEE_WO_LATE = 2;
//    const EXAM_FEE_BLOCKED = 1;
//    const EXAM_FEE_RW = 3;
    
    const FORM_STEP_FINAL_SUBMITTED = 7;
    const IS_AI_REGISTER_YES = 1;
    const IS_AI_REGISTER_NO = 0;

    const IS_BOOKS_RECEIVED_YES = 1;
    const IS_BOOKS_RECEIVED_NO = 0;

    const VOS_PAY_STATUS_UNPAID = 0;
    const VOS_PAY_STATUS_PAID = 1;
    
    const IS_APPEAR_YES = 1;
    const IS_APPEAR_NO = 0;
    
    const IDENTITY_TYPE_TEJASVANI = 'tejasvani_no';
    const IDENTITY_TYPE_PM_VIKAS = 'pm_vikas';
    const IDENTITY_TYPE_LSC = 'LSC';
    
    const IDENTITY_TYPE_CCI = 'cci_tracking_id';
    const AGNIVEER_ID_ARMY = 'angiveer_id_army';
    const AGNIVEER_ID_NAVY = 'angiveer_id_navy';
    const AGNIVEER_ID_AIRFORCE = 'angiveer_id_airforce';
    
    const EXAM_FEE_ELIGIBLE = 9;
    const EXAM_FEE_RECENT_PAID = 1;
    const EXAM_FEE_DURATION_EXPIRED = 2;
    const EXAM_FEE_MCASE = 3;
    const EXAM_FEE_RECENT_ADMISSION = 4;
    const EXAM_FEE_NOT_ELIGIBLE = 0;
    const EXAM_FEE_STREAM  = 6;
    const EXAM_FEE_RW = 5;

    const NOT_SAME_AS_PERMANENT_ADDRESS = 0;

    const X_PASSING_MONTH_APRIL = 11;
    const X_PASSING_MONTH_OCTOBER = 12;

    const STUDENT_RE_REGISTER_YEARS_DIFF = 5;
    
    public $jobError;
    public $data = '';

    public $TotStudents;
    public $TotSubjects;
    public $TotAllocatedSubjects;
    public $TotUnAllocatedSubjects;
    public $RCName;
    public $TotEvaluatedSubjects;
    public $TotAllocated_UnEvaluatedSubjects;
    public $subject_code;
    public $subjectName;
    public $mediumName;
    public $tma_medium_code;
    public $password;
    public $prevData = null;
    public $tma_marks;
    public $theory_marks;
    public $practical_marks;
    public $tmaMaxMarks;
    public $theoryMaxMarks;
    public $practMaxMarks;
    public $is_vocational;
    public $is_practical;
    public $studentSubjectId;
    public $awd_status;
    public $awd_comments;

    // for student search model
    public $state_code;
    public $studentDocumentStatus;

    // student profile attributes 
    // for view data show etc 
    public $guardian_name;
    public $disadvantage_group_id;
    public $mother_tongue_id;
    public $nationality_id;
    public $religion_id;
    public $father_edu_qualification_id;
    public $mother_edu_qualification_id;
    public $residence_place_id;
    public $geographical_area_id;
    public $employment_id;
    public $extra_curricular_id;
    public $annual_family_income_id;
    public $economically_backward_class_id;
    public $is_books_sent;
    public $is_books_received;
    public $books_received_response_date;
    public $publisher_download_date;
    public $publishers_comments;
    public $dispatch_date;
    public $book_status;
    public $post_office;
    public $tracking_no;
    public $is_nta;
    public $nta_application_no;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['gender', 'reference_no', 'identity_type','identity_no', 'enrollment_no', 'api_auth_token', 'password_hash', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'other_docname', 'alternate_email', 'aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type', 'mobile_no', 'otp_token', 'ip_address', 'master_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'gender' => 'cleanEncodeUTF8',
                        //'publishers_comments' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'identity_type' => 'cleanEncodeUTF8',
                        'identity_no' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        //'dispatch_date' => 'cleanEncodeUTF8',
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        //'guardian_name' => 'cleanEncodeUTF8',
                        'other_docname' => 'cleanEncodeUTF8',
                        'alternate_email' => 'cleanEncodeUTF8',
                        'aadhaar_number' => 'cleanEncodeUTF8',
                        'previous_roll_number' => 'cleanEncodeUTF8',
                        'x_roll_number' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'otp_token' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'master_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'gender' => 'cleanEncodeUTF8',
                        //'publishers_comments' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'identity_type' => 'cleanEncodeUTF8',
                        'identity_no' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        //'dispatch_date' => 'cleanEncodeUTF8',
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        //'guardian_name' => 'cleanEncodeUTF8',
                        'other_docname' => 'cleanEncodeUTF8',
                        'alternate_email' => 'cleanEncodeUTF8',
                        'aadhaar_number' => 'cleanEncodeUTF8',
                        'previous_roll_number' => 'cleanEncodeUTF8',
                        'x_roll_number' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'otp_token' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'master_name' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        $newStudentDataString = \components\Helper::convertParamsToString([
            'name' => strtolower($this->name),
            'motherName' => strtolower($this->mother_name),
            'fatherName' => strtolower($this->father_name),
            'dob' => date('Y-m-d', strtotime($this->date_of_birth)),
            'gender' => strtolower($this->gender),
        ]);
        if($insert && $this->master_name != $newStudentDataString){
            $this->master_name = $newStudentDataString;
            $this->save(true, ['master_name']);
        }
        return parent::afterSave($insert, $changedAttributes);
    }
    
    
    public function beforeSave($insert)
    {
        if (!$insert) {
            $this->prevData = Student::findById($this->id);
            if($this->prevData['password_hash'] != $this->password_hash){
                $this->old_password3 = $this->old_password2;
                $this->old_password2 = $this->old_password1;
                $this->old_password1 = md5($this->password);
            }
           
        }

        // names to upper
        $this->name = strtoupper($this->name);
        $this->father_name = strtoupper($this->father_name);
        $this->mother_name = strtoupper($this->mother_name);
        //$this->guardian_name = strtoupper($this->guardian_name);

        return parent::beforeSave($insert);
    }
    
        public function afterValidate()
    {
       if(!empty($this->id)) {
        $student = Student::findById($this->id);
        //print_r(md5($this->password));die;
        if(!empty($student) && !empty($this->password)) {  
        // echo  md5($this->password) .':'. $student['password_hash1'];die;
            if(!empty($student['old_password1']) &&  md5($this->password)  === $student['old_password1']) {
                $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                return FALSE;
            }
            if(!empty($student['old_password2'])  &&  md5($this->password)  === $student['old_password2']) {
                $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                return FALSE;
            }
            if(!empty($student['old_password3']) &&  md5($this->password)  === $student['old_password3']) {
                $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                return FALSE;
            }
        }
      }
        
        return parent::afterValidate();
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
    
    public function isUserLocked()
    {
        if( (int)$this->failed_timestamp > time()) {
            return TRUE;
        }
        
        return FALSE;
    }

    public static function getAdmissionType($type = null)
    {
        $types = [
            Student::ADMISSION_TYPE_DOMESTIC => 'Domestic',
            Student::ADMISSION_TYPE_FOREIGN => 'Foriegn',
        ];

        if($type !== null){
            return isset($types[ $type ]) ? $types[ $type ] : '-';
        }
        return $types;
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

        if (!empty($params['id'])) {
            if(is_array($params['id'])){
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (!empty($params['emailId'])) {
            $modelAQ->andWhere($tableName . '.email =:emailId', [':emailId' => $params['emailId']]);
        }
        if (!empty($params['mobileNo'])) {
            $modelAQ->andWhere($tableName . '.mobile_no =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }

        if (isset($params['alternateMobile'])) {
            $modelAQ->andWhere($tableName . '.alternate_mobile =:mobileNo', [':mobileNo' => $params['alternateMobile']]);
        }

        if (!empty($params['otpToken'])) {
            $modelAQ->andWhere($tableName . '.otp_token =:otpToken', [':otpToken' => $params['otpToken']]);
        }

        if (!empty($params['enrollmentNumber'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no =:enrollmentNumber', [':enrollmentNumber' => $params['enrollmentNumber']]);
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.pay_status =:payStatus', [':payStatus' => $params['payStatus']]);
        }

        if (isset($params['applicationStatus'])) {
            $modelAQ->andWhere($tableName . '.application_status =:applicationStatus', [':applicationStatus' => $params['applicationStatus']]);
        }

        if (isset($params['inApplicationStatus'])) {
            $modelAQ->andWhere(['IN', 'student.application_status', $params['inApplicationStatus']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['joinStream'])) {
            $modelAQ->{$params['joinStream']}('stream', 'stream.code = student.stream_code');
        }

        if (isset($params['joinBlock'])) {
            $modelAQ->{$params['joinBlock']}('block', 'block.code = student.block_code');
        }

        if (isset($params['inBlockCode'])) {
            $modelAQ->andWhere(['IN', 'student.block_code', $params['inBlockCode']]);
        }

        if (!empty($params['gender'])) {
            $modelAQ->andWhere($tableName . '.gender =:gender', [':gender' => $params['gender']]);
        }

        if (!empty($params['disabilityType'])) {
            $modelAQ->andWhere($tableName . '.disability_id =:disabilityType', [':disabilityType' => $params['disabilityType']]);
        }

        if (!empty($params['socialClass'])) {
            $modelAQ->andWhere($tableName . '.social_class_id =:socialClass', [':socialClass' => $params['socialClass']]);
        }

        if (!empty($params['courseCode'])) {
            if(is_array($params['courseCode'])){
                $modelAQ->andWhere(['IN', $tableName . '.course_code', $params['courseCode']]);
            }else{
                $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);            }

        }

        if (isset($params['isExamFee'])) {
            $modelAQ->andWhere($tableName . '.is_exam_fee = :isExamFee', [':isExamFee' => $params['isExamFee']]);
        }

        if (!empty($params['parentChildId'])) {
            $modelAQ->andWhere($tableName . '.parent_child_id =:parentChildId', [':parentChildId' => $params['parentChildId']]);
        }

        if (isset($params['joinStudentProfile']) && in_array($params['joinStudentProfile'], ['leftJoin', 'innerJoin','rightJoin'])) {
            $modelAQ->{$params['joinStudentProfile']}('student_profile', 'student_profile.student_id = student.id');
        }

        if (isset($params['joinStudentStudyCenter'])) {
            $modelAQ->{$params['joinStudentStudyCenter']}('student_study_center', 'student.id = student_study_center.student_id');

            if (isset($params['studentStudyCenterPerference'])) {
                $modelAQ->andWhere("IFNULL(`student`.`study_center_id`, CASE WHEN student_study_center.perference = {$params['studentStudyCenterPerference']} THEN student_study_center.`study_center_id` END)");
            }
        }

        if (isset($params['academicYearLessThan'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code < :academicYearLessThan', [':academicYearLessThan' => $params['academicYearLessThan']]);
        }

        if (isset($params['joinStudyCenter'])) {
            $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.id = student.study_center_id');

            if (isset($params['studyCenterCode'])) {
                $modelAQ->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
            }

            if (isset($params['studyCenterName'])) {
                $modelAQ->andWhere('study_center.name =:studyCenterName', [':studyCenterName' => $params['studyCenterName']]);
            }
            
            if (isset($params['studyCenterState'])) {
                $modelAQ->andWhere('study_center.state_code =:studyCenterState', [':studyCenterState' => $params['studyCenterState']]);
            }
            
            if (isset($params['studyCenterDistrict'])) {
                $modelAQ->andWhere('study_center.district_code =:studyCenterDistrict', [':studyCenterDistrict' => $params['studyCenterDistrict']]);
            }
            
            if (isset($params['studyCenterNodalCenterCode'])) {
                $modelAQ->andWhere('study_center.nodal_center_code =:studyCenterNodalCenterCode', [':studyCenterNodalCenterCode' => $params['studyCenterNodalCenterCode']]);
            }

            if (isset($params['joinState'])) {
                $modelAQ->{$params['joinState']}('state', 'state.code = study_center.state_code');

                if (isset($params['stateName'])) {
                    $modelAQ->andWhere(['like', 'state.name', $params['stateName']]);
                }
            }
  
            if (isset($params['regionalCenterCode'])) {
                $modelAQ->andWhere(['like', 'study_center.regional_center_code', $params['regionalCenterCode']]);
            }

            if (isset($params['joinDistrict'])) {
                $modelAQ->{$params['joinDistrict']}('district', 'district.code = study_center.district_code');

                
                if (isset($params['districtName'])) {
                    $modelAQ->andWhere(['like', 'district.name', $params['districtName']]);
                }
            }
        }
//        if (!empty($params['regionalCode'])) {
//            if(is_array($params['regionalCode'])){
//                $modelAQ->andWhere(['IN', $tableName . '.regional_code', $params['regionalCode']]);
//            }else{
//                $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);            }
//
//        }
        
        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['regionalCodeStudent'])) {
            $modelAQ->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $params['regionalCodeStudent']]);
        }

        if (isset($params['joinPreviousBoard'])) {
            $modelAQ->{$params['joinPreviousBoard']}('board', 'board.code = student.previous_board');
        }

        if (isset($params['joinCourse'])) {
            $modelAQ->{$params['joinCourse']}('course', 'course.code = student.course_code');
        }

        if (isset($params['joinRegional'])) {
            $modelAQ->{$params['joinRegional']}('regional', 'regional.code = student.regional_code');

            if (isset($params['RCName'])) {
                $modelAQ->andWhere('regional.name =:RCName', [':RCName' => $params['RCName']]);
            }

            if (isset($params['joinStateByRegional'])) {
                $modelAQ->{$params['joinStateByRegional']}('state regionalState', 'regionalState.code = regional.state_code');

                if (isset($params['regionalStateName'])) {
                    $modelAQ->andWhere(['like', 'regionalState.name', $params['regionalStateName']]);
                }
            }

            if (isset($params['joinDistrictByRegional'])) {
                $modelAQ->{$params['joinDistrictByRegional']}('district regionalDistrict', 'regionalDistrict.code = regional.district_code');

                
                if (isset($params['regionalDistrictName'])) {
                    $modelAQ->andWhere(['like', 'regionalDistrict.name', $params['regionalDistrictName']]);
                }
            }
        }

        if (isset($params['joinStudentActivity'])) {
            $modelAQ->{$params['joinStudentActivity']}('student_activity', 'student_activity.student_id = student.id');

            if (isset($params['joinUser'])) {
                $modelAQ->{$params['joinUser']}('user', 'user.id = student_activity.user_by');
                if (isset($params['userNameNotIn'])) {
                    if(is_array($params['userNameNotIn'])){
                        $modelAQ->andWhere(['NOT IN', 'user.username', $params['userNameNotIn']]);
                    }else{
                        $modelAQ->andWhere('user.username !=:userNameNotIn', [':userNameNotIn' => $params['userNameNotIn']]);
                    }
                }

                if (isset($params['studentActivityCreatedOnFromDate'])) {
                    $modelAQ->andWhere('student_activity.created_on >= :studentActivityCreatedOnFromDate', [':studentActivityCreatedOnFromDate' => strtotime(date('Y-m-d H:i:s', strtotime($params['studentActivityCreatedOnFromDate'])))]);
                }

                if (isset($params['studentActivityCreatedOnToDate'])) {
                    $modelAQ->andWhere('student_activity.created_on <= :studentActivityCreatedOnToDate', [':studentActivityCreatedOnToDate' => strtotime(date('Y-m-d H:i:s', strtotime($params['studentActivityCreatedOnToDate'])))]);
                }

                if (isset($params['studentActivityDate'])) {
                    $modelAQ->andWhere('student_activity.created_on >= :studentActivityDateStart AND student_activity.created_on <= :studentActivityDateEnd', [
                        ':studentActivityDateStart' => strtotime(date('Y-m-d 00:00:00', strtotime($params['studentActivityDate']))),
                        ':studentActivityDateEnd' => strtotime(date('Y-m-d 23:59:59', strtotime($params['studentActivityDate'])))
                    ]);
                }

                if (isset($params['studentActivityApplicationStatus'])) {
                    $modelAQ->andWhere('student_activity.application_status <>:studentActivityApplicationStatus', [':studentActivityApplicationStatus' => $params['studentActivityApplicationStatus']]);
                }

                if (isset($params['username'])) {
                    $modelAQ->andWhere(['like', 'user.username', $params['username']]);
                }

                if (isset($params['applicationType'])) {
                    $modelAQ->andWhere('student_activity.application_type =:applicationType', [':applicationType' => $params['applicationType']]);
                }
            }
        }

        if (isset($params['joinStudentFee'])) {
            $modelAQ->{$params['joinStudentFee']}('student_fee', 'student_fee.student_id = student.id');

            if (isset($params['StudentFeeModule'])) {
                $modelAQ->andWhere('student_fee.module =:studentFeeModule', [':studentFeeModule' => $params['StudentFeeModule']]);
            }

            if (isset($params['StudentFeeStatus'])) {
                $modelAQ->andWhere('student_fee.status =:studentFeeStatus', [':studentFeeStatus' => $params['StudentFeeStatus']]);
            }
            
            if (isset($params['studentFeeAcademicYear'])) {
                $modelAQ->andWhere('student_fee.academic_year_code =:studentFeeAcademicYear', [':studentFeeAcademicYear' => $params['studentFeeAcademicYear']]);
            }
            
            if (isset($params['studentFeeAccountSubHead'])) {
                $modelAQ->andWhere('student_fee.account_sub_head =:studentFeeAccountSubHead', [':studentFeeAccountSubHead' => $params['studentFeeAccountSubHead']]);
            }
        }
        
        if (isset($params['joinStudyDocument'])) {
            $modelAQ->{$params['joinStudyDocument']}('student_document', 'student_document.student_id = student.id');
            
            if (isset($params['documentType'])) {
                $modelAQ->andWhere('student_document.type =:documentType', [':documentType' => $params['documentType']]);
            }
            if (isset($params['notDocumentType'])) {
                $modelAQ->andWhere('student_document.type !=:notDocumentType', [':notDocumentType' => $params['notDocumentType']]);
            }
            if (isset($params['joinMedia'])) {
                $modelAQ->{$params['joinMedia']}('media', 'media.id = student_document.media_id');
            }
        }

        if (!empty($params['referenceNo'])) {
            if(is_array($params['referenceNo'])){
                $modelAQ->andWhere(['IN', $tableName . '.reference_no', $params['referenceNo']]);
            }else{
                $modelAQ->andWhere($tableName . '.reference_no =:referenceNo', [':referenceNo' => $params['referenceNo']]);           
            }
        }

        if (!empty($params['dateOfBirth'])) {
            $modelAQ->andWhere($tableName . '.date_of_birth =:dateOfBirth', [':dateOfBirth' => $params['dateOfBirth']]);
        }

        // This Parameter is depricated soon please don't use it.
        if (isset($params['enrolmentNo'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no =:enrolmentNo', [':enrolmentNo' => $params['enrolmentNo']]);
        }

        if (isset($params['inStreamCode'])) {
            $modelAQ->andWhere(['IN', $tableName . '.stream_code', $params['inStreamCode']]);
        }

        if (isset($params['inIds'])) {
            $modelAQ->andWhere(['IN', $tableName . '.id', $params['inIds']]);
        }
        
        if (isset($params['notInIds'])) {
            if(is_array($params['notInIds'])){
                $modelAQ->andWhere(['NOT IN', $tableName . '.id', $params['notInIds']]);
            }else{
                $modelAQ->andWhere($tableName . '.id !=:notInIds', [':notInIds' => $params['notInIds']]);
            }
        }

        if (isset($params['inRegionalCode'])) {
            $modelAQ->andWhere(['IN', $tableName . '.regional_code', $params['inRegionalCode']]);
        }

        if (isset($params['isNullRegional'])) {
            $modelAQ->andWhere($tableName . '.regional_code IS NULL');
        }

        if (isset($params['isNotNullRegional'])) {
            $modelAQ->andWhere($tableName . '.regional_code IS NOT NULL');
        }

        if (isset($params['isNullStudyCenter'])) {
            $modelAQ->andWhere($tableName . '.study_center_id IS NULL');
        }

        if (isset($params['isNullRefNumber'])) {
            $modelAQ->andWhere($tableName . ".reference_no IS NULL OR reference_no = ''");
        }

        if (isset($params['isNotNullRefNumber'])) {
            $modelAQ->andWhere($tableName . '.reference_no IS NOT NULL');
        }

        if (isset($params['isNepia'])) {
            $modelAQ->andWhere($tableName . '.is_nepia = :isNepia', [':isNepia' => $params['isNepia']]);
        }

        if (isset($params['notExistingLearner'])) {
            $modelAQ->andWhere($tableName . '.existing_learner = :isExistingLearner', [':isExistingLearner' => self::IS_EXISTING_LEARNER_NO]);
        }

        if (isset($params['existingLearner'])) {
            $modelAQ->andWhere($tableName . '.existing_learner = :existingLearner', [':existingLearner' => $params['existingLearner']]);
        }

        if (isset($params['isNotNullStudyCenter'])) {
            $modelAQ->andWhere($tableName . '.study_center_id IS NOT NULL');
        }

        if (isset($params['isNotNullEnrollment'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no IS NOT NULL');
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }

        if (isset($params['pcpCentreId'])) {
            $modelAQ->andWhere($tableName . '.pcp_centre_id =:pcpCentreId', [':pcpCentreId' => $params['pcpCentreId']]);
        }

        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName . '.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['inStudyCentreIds'])) {
            $modelAQ->andWhere(['IN', $tableName . '.study_center_id', $params['inStudyCentreIds']]);
        }

        if (isset($params['fromDate'])) {
            $modelAQ->andWhere('student.created_on >= :fromDate', [':fromDate' => strtotime(date('Y-m-d H:i:s', strtotime($params['fromDate'])))]);
        }

        if (isset($params['toDate'])) {
            $modelAQ->andWhere('student.created_on <= :toDate', [':toDate' => strtotime(date('Y-m-d 23:59:59', strtotime($params['toDate'])))]);
        }

        if (isset($params['joinStudentPreviousSubject'])) {
            $modelAQ->innerJoin('student_previous_subject', 'student_previous_subject.student_id = student.id');
            if (isset($params['isToc'])) {
                $modelAQ->andWhere('student_previous_subject.is_transfer_of_credit = :isToc', [':isToc' => $params['isToc']]);
            }
        }

        if (isset($params['joinStudentSubject'])) {
            $modelAQ->{$params['joinStudentSubject']}('student_subject', 'student_subject.student_id = student.id');

            if (isset($params['joinSubjectExpert'])) {
                $modelAQ->{$params['joinSubjectExpert']}('subject_expert', 'subject_expert.id = student_subject.subject_expert_id');

                if (isset($params['joinStudyCenterBySubjectExpert'])) {
                    $modelAQ->{$params['joinStudyCenterBySubjectExpert']}('study_center', 'study_center.id = subject_expert.study_center_id');
        
                }

                if (isset($params['SubjectExpertName'])) {
                    $modelAQ->andWhere(['like', 'subject_expert.name', $params['SubjectExpertName']]);
                }
            }

            if (isset($params['isTransferOfCredit'])) {
                $modelAQ->andWhere('student_subject.is_transfer_of_credit = :isTransferOfCredit', [':isTransferOfCredit' => $params['isTransferOfCredit']]);
            }

            if (isset($params['isGreaterThanSubjectCode'])) {
                $modelAQ->andWhere('student_subject.subject_code > :isGreaterThanSubjectCode', [':isGreaterThanSubjectCode' => $params['isGreaterThanSubjectCode']]);
            }

            if (isset($params['isLessThanSubjectCode'])) {
                $modelAQ->andWhere('student_subject.subject_code < :isLessThanSubjectCode', [':isLessThanSubjectCode' => $params['isLessThanSubjectCode']]);
            }

            if (isset($params['isNotNullTmaUploadDate'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date IS NOT NULL');
            }

            if (isset($params['tmaUploadYear'])) {
                $modelAQ->andWhere(new \yii\db\Expression('YEAR(student_subject.tma_upload_date)').'= :tmaUploadYear', [':tmaUploadYear' => $params['tmaUploadYear']]);
            }

            if (isset($params['tmaReceivingStartDate'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date >= :tmaReceivingStartDate', [':tmaReceivingStartDate' => $params['tmaReceivingStartDate']]);
            }

            if (isset($params['tmaEndDateRc'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date <= :tmaEndDateRc', [':tmaEndDateRc' => $params['tmaEndDateRc']]);
            }

            if (isset($params['tmaUploadDateGreaterThanEqualTo'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date >= :tmaUploadDateGreaterThanEqualTo', [':tmaUploadDateGreaterThanEqualTo' => $params['tmaUploadDateGreaterThanEqualTo']]);
            }

            if (isset($params['tmaUploadDateLessThanEqualTo'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date <= :tmaUploadDateLessThanEqualTo', [':tmaUploadDateLessThanEqualTo' => $params['tmaUploadDateLessThanEqualTo']]);
            }

            if (isset($params['tmaUploadStartFromBlockDate'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date >= :tmaUploadStartFromBlockDate', [':tmaUploadStartFromBlockDate' => $params['tmaUploadStartFromBlockDate']]);
            }

            if (isset($params['tmaUploadEndFromBlockDate'])) {
                $modelAQ->andWhere('student_subject.tma_upload_date <= :tmaUploadEndFromBlockDate', [':tmaUploadEndFromBlockDate' => $params['tmaUploadEndFromBlockDate']]);
            }
            
            if (isset($params['joinStudentSubjectTmaLog'])) {
                $modelAQ->{$params['joinStudentSubjectTmaLog']}('student_subject_tma_log', 'student_subject.subject_code = student_subject_tma_log.subject_code');
                // $modelAQ->andWhere('student_subject_tma_log.student_id = student.id');

                if (isset($params['joinStudentSubjectTmaLogWithStudentId'])) {
                    $modelAQ->{$params['joinStudentSubjectTmaLogWithStudentId']}('student_subject_tma_log studentLogWithId', 'student.id = studentLogWithId.student_id');
        
                }
                if (isset($params['uploadYear'])) {
                    $modelAQ->andWhere('student_subject_tma_log.academic_year_code = :uploadYear', [':uploadYear' => $params['uploadYear']]);
                }

                if (isset($params['uploadBlock'])) {
                     $modelAQ->andWhere('student_subject_tma_log.block_code = :uploadBlock', [':uploadBlock' => $params['uploadBlock']]);
                }
                
                if (isset($params['tmaStatus'])) {
                     $modelAQ->andWhere('student_subject_tma_log.status = :tmaStatus', [':tmaStatus' => $params['tmaStatus']]);
                }
                
            }

            if (isset($params['joinSubject'])) {
                $modelAQ->{$params['joinStudentSubject']}('subject', 'student_subject.subject_code = subject.code');

                if (isset($params['SubName'])) {
                    $modelAQ->andWhere(['like', 'subject.name', $params['SubName']]);
                }

                if (isset($params['isVocational'])) {
                    $modelAQ->andWhere('subject.is_vocational =:isVocational', [':isVocational' => $params['isVocational']]);
                }

                if (isset($params['isPractical'])) {
                    $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
                }
            }

            if (isset($params['joinTmaMedium'])) {
                $modelAQ->{$params['joinTmaMedium']}('medium', 'medium.code = student_subject.tma_medium_code');
            }

            if (isset($params['subjectCode'])) {
                $modelAQ->andWhere('student_subject.subject_code = :subjectCode', [':subjectCode' => $params['subjectCode']]);
            }

            if (isset($params['studentSubjectTmaRecieved']) && !empty($params['studentSubjectTmaRecieved'])) {
                $modelAQ->andWhere('student_subject.tma_received=:studentSubjectTmaRecieved', [':studentSubjectTmaRecieved' => $params['studentSubjectTmaRecieved']]);
            }

            if (isset($params['inStudentSubjectTmaRecieved']) && !empty($params['inStudentSubjectTmaRecieved'])) {
                $modelAQ->andWhere(['IN', 'student_subject.tma_received', $params['inStudentSubjectTmaRecieved']]);
            }
        }
        if (isset($params['joinMedium'])) {
            $modelAQ->{$params['joinMedium']}('medium', 'medium.code = student.medium_code');
        }

        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed = :isProcessed', [':isProcessed' => $params['isProcessed']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['aadharNo'])) {
            $modelAQ->andWhere($tableName . '.aadhaar_number =:aadharNo', [':aadharNo' => $params['aadharNo']]);
        }
        
        if (isset($params['joinWithStudyCenterSeat'])) {
            $modelAQ->{$params['joinWithStudyCenterSeat']}('study_center_seat', 'study_center.id = study_center_seat.study_center_id AND study_center_seat.academic_year_code = student.academic_year_code 
                                                            AND study_center_seat.stream_code = student.stream_code 
                                                            AND study_center_seat.block_code = student.block_code');
        }
        
        
        if (isset($params['joinStudentExamSubject'])) {
            $modelAQ->{$params['joinStudentExamSubject']}('student_exam_subject', 'student_exam_subject.student_id = student.id');

            if (isset($params['studentExamSubjectYear'])) {
                $modelAQ->andWhere('student_exam_subject.academic_year_code =:studentExamSubjectYear', [':studentExamSubjectYear' => $params['studentExamSubjectYear']]);
            }

            if (isset($params['studentExamSubjectBlock'])) {
                $modelAQ->andWhere('student_exam_subject.block_code =:studentExamSubjectBlock', [':studentExamSubjectBlock' => $params['studentExamSubjectBlock']]);
            }
        }
        
        if (isset($params['joinStudentExamSubjectAsSubQuery'])) {

            $subQuery = StudentExamSubject::find()->select('student_exam_subject.student_id')->distinct();

            if (isset($params['studentExamSubjectYear'])) {
                $subQuery->andWhere('student_exam_subject.academic_year_code =:studentExamSubjectYear', [':studentExamSubjectYear' => $params['studentExamSubjectYear']]);
            }

            if (isset($params['studentExamSubjectBlock'])) {
                $subQuery->andWhere('student_exam_subject.block_code =:studentExamSubjectBlock', [':studentExamSubjectBlock' => $params['studentExamSubjectBlock']]);
            }

            $modelAQ->{$params['joinStudentExamSubjectAsSubQuery']}(['ses' => $subQuery], 'ses.student_id = student.id');
        }
        
        if (isset($params['joinStudentExamSubjectArchieveAsSubQuery'])) {

            $subQuery = StudentExamSubjectArchieve::find()->select('student_exam_subject_archieve.student_id')->distinct();

            if (isset($params['studentExamSubjectYear'])) {
                $subQuery->andWhere('student_exam_subject_archieve.academic_year_code =:studentExamSubjectYear', [':studentExamSubjectYear' => $params['studentExamSubjectYear']]);
            }

            if (isset($params['studentExamSubjectBlock'])) {
                $subQuery->andWhere('student_exam_subject_archieve.block_code =:studentExamSubjectBlock', [':studentExamSubjectBlock' => $params['studentExamSubjectBlock']]);
            }

            $modelAQ->{$params['joinStudentExamSubjectArchieveAsSubQuery']}(['ses' => $subQuery], 'ses.student_id = student.id');
        }

        if (isset($params['joinStudentExamSubjectArchieve'])) {
            $modelAQ->{$params['joinStudentExamSubjectArchieve']}('student_exam_subject_archieve', 'student_exam_subject_archieve.student_id = student.id');

            if (isset($params['studentExamSubjectYear'])) {
                $modelAQ->andWhere('student_exam_subject_archieve.academic_year_code =:studentExamSubjectYear', [':studentExamSubjectYear' => $params['studentExamSubjectYear']]);
            }

            if (isset($params['studentExamSubjectBlock'])) {
                $modelAQ->andWhere('student_exam_subject_archieve.block_code =:studentExamSubjectBlock', [':studentExamSubjectBlock' => $params['studentExamSubjectBlock']]);
            }
        }
        
        // if (isset($params['masterName'])) {
        //     $modelAQ->andWhere(['like', $tableName.'.master_name', $params['masterName']]);
        // }
        if (isset($params['masterName'])) {
            $modelAQ->andWhere($tableName . '.master_name =:masterName', [':masterName' => $params['masterName']]);
        }

        if (isset($params['studentName'])) {
            $modelAQ->andWhere(['like', $tableName.'.name', $params['studentName']]);
        }
        
        if (isset($params['verifierId'])) {
            $modelAQ->andWhere($tableName . '.verified_by =:verifierId', [':verifierId' => $params['verifierId']]);
        }
        
        if (isset($params['approverId'])) {
            $modelAQ->andWhere($tableName . '.approved_by =:approverId', [':approverId' => $params['approverId']]);
        }

        if (isset($params['isSpecialCategory'])) {
            if (is_array($params['isSpecialCategory'])) {
                $modelAQ->andWhere(['IN', $tableName . '.is_special_category', $params['isSpecialCategory']]);
            } else {
                $modelAQ->andWhere($tableName . '.is_special_category =:isSpecialCategory', [':isSpecialCategory' => $params['isSpecialCategory']]);
            }
        }
        
        if (isset($params['isreligionId'])) {
            $modelAQ->andWhere($tableName . '.religion_id =:isreligionId', [':isreligionId' => $params['isreligionId']]);
        }
        
        if (isset($params['formStep'])) {
            $modelAQ->andWhere($tableName . '.form_step =:formStep', [':formStep' => $params['formStep']]);
        }
        
        if (isset($params['EnrollORRef'])) {
            // $modelAQ->andWhere(['or', );
            $modelAQ->andWhere(''.$tableName . '.enrollment_no =:enrollmentNo OR '.$tableName . '.reference_no =:referenceNo', [':enrollmentNo' => $params['EnrollORRef'],':referenceNo' => $params['EnrollORRef']]);
            // $modelAQ->orWhere($tableName . '.reference_no =:referenceNo', [':referenceNo' => $params['EnrollORRef']]);
        }

        if (isset($params['IdOrGuid'])) {
            $modelAQ->andWhere(''.$tableName . '.id =:id OR '.$tableName . '.guid =:guid', [':id' => $params['IdOrGuid'],':guid' => $params['IdOrGuid']]);
        }
        
        if (isset($params['authKey'])) {
            $modelAQ->andWhere($tableName.'.auth_key =:authKey', [':authKey' => $params['authKey']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere($tableName . '.is_deleted =:isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        if (isset($params['admissionType'])) {
            $modelAQ->andWhere($tableName . '.admission_type =:admissionType', [':admissionType' => $params['admissionType']]);
        }
        
        if (isset($params['isAiRegister'])) {
            $modelAQ->andWhere($tableName . '.is_ai_register =:isAiRegister', [':isAiRegister' => $params['isAiRegister']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student`.* FROM `student`'){
            throw new \components\exceptions\AppException('Student Model parameter empty case.');
        }
        
        if($rawSql == 'SELECT `student`.* FROM `student` WHERE student.email =0'){
            throw new \components\exceptions\AppException('Student email parameter empty case.');
        }
        
        if($rawSql == "SELECT `student`.* FROM `student` WHERE student.date_of_birth ='1970-01-01'"){
            throw new \components\exceptions\AppException('Student dob parameter empty case.');
        }
        $string = "SELECT `student`.* FROM `student` WHERE (student.date_of_birth ='1970-01-01') AND (student.is_delete";
        if (strpos($rawSql, $string) !== false) {
             throw new \components\exceptions\AppException('Student dob parameter empty case.');
        }
        // print_R($rawSql);die;
        // if (isset($params['printQ'])) {
        //     print_R($rawSql);die;
        // }
       // \components\Helper::track(false); // for testing/debugging
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByParentChildId($parentChildId, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['parentChildId' => $parentChildId], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByUsername($username, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['emailId' => $username], $params));
    }

    public static function findByEnrollment($enrollment, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNumber' => $enrollment], $params));
    }

    public static function findByKeys($params = [])
    {
        return Student::findByParams($params);
    }

    public static function findByMobileNo($mobileNo, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }

    public static function findByAlernateMobile($mobileNo, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['alternateMobile' => $mobileNo], $params));
    }

    public static function findByVerificationToken($authKey, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['authKey' => $authKey], $params));
    }
    
    public static function findByAadharNo($aadharNo, $params = [])
    {
        return Student::findByParams(\yii\helpers\ArrayHelper::merge(['aadharNo' => $aadharNo], $params));
    }
    
    public static function findByMasterName($masterName, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['masterName' => $masterName], $params));
    }
    
    public static function findByVerifierId($verifierId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['verifierId' => $verifierId], $params));
    }
    
    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
    
    public static function findByApproverId($approverId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['approverId' => $approverId], $params));
    }

    public static function findByEnrollOrRef($keyValue, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['EnrollORRef' => $keyValue], $params));
    }

    public static function findByIdOrGuid($keyValue, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['IdOrGuid' => $keyValue], $params));
    }
    
    public function assignEnrollment($status, $preview = FALSE)
    {
        try {
            if ($this->stream_code === Stream::STREAM_1CODE || $this->stream_code === Stream::STREAM_5CODE) {
                $enrollment = new \common\components\enrollment\stream\first\Enrollment;
                $output = $enrollment->init($this->id, $status, $preview);
                return ($preview) ? $output : TRUE;
            }
            elseif ($this->stream_code === Stream::STREAM_2CODE) {
                $enrollment = new \common\components\enrollment\stream\second\Enrollment;
                $output = $enrollment->init($this->id, $status, $preview);
                return ($preview) ? $output : TRUE;
            }
            else {
                $enrollment = new \common\components\enrollment\stream\others\Enrollment;
                $output = $enrollment->init($this->id, $status, $preview);
                return ($preview) ? $output : TRUE;
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

//    public function assignFirstStreamEnrollment($studentId, $perview = FALSE)
//    {
//        $studentModel = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
//        if ($studentModel == NULL) {
//            return FALSE;
//        }
//        
//        $params = [
//            'selectCols' => [
//               'student_study_center.*', 'study_center.code' 
//            ],
//            'joinStudyCenter' => TRUE,
//            'orderBy' => [
//                'student_study_center.perference' => SORT_ASC
//            ],
//            'resultCount' => caching\ModelCache::RETURN_ALL
//        ];
//      
//       $studentStudyCenterModel = StudentStudyCenter::findByStudentId($studentModel->id, $params);
//       if (empty($studentStudyCenterModel)) {
//          throw new \components\exceptions\AppException('Oops! student not filled study center.'); 
//       }
//       
//        $errorMessage = FALSE;
//        foreach ($studentStudyCenterModel as $studentStudyCenter) {
//            $seatsParams = [
//                'streamCode' => $studentModel->stream_code,
//                'blockCode' => $studentModel->block_code,
//                'academicYearCode' => $studentModel->academic_year_code
//            ];
//            $studyCenterSeats = StudyCenterSeat::findByStudyCenterId($studentStudyCenter['study_center_id'], $seatsParams);
//            if($studyCenterSeats === NULL) {
//                continue;
//            }
//            
//            if ($studentStudyCenter['perference'] == 1) {
//                //Calculating sheets dynamic
//                $allocateSheet = Student::findByParams(\yii\helpers\ArrayHelper::merge($seatsParams, [
//                    'studyCenterId' => $studentStudyCenter['study_center_id'],
//                    'isNotNullEnrollment' => TRUE,
//                    'selectCols' => [
//                        new \yii\db\Expression('COUNT(id) AS totalSheet')
//                    ]
//                ]));
//                
//                $isSheetAvailable = $studyCenterSeats['seats_available'] - $allocateSheet['totalSheet'];
//                //$isSheetAvailable = $studyCenterSeats['seats_available'] - $allocateSheet['seats_consumed'];
//                if ($isSheetAvailable <= 0) {
//                    $errorMessage = 'Oops! This study center seats occupied. please choose other study center.';
//                    continue;
//                }
//                return $this->generateFirstStreamEnrollment($studentModel, $studentStudyCenter, TRUE, $perview);
//            }
//            else {
//                
//                $allocateSheet = Student::findByParams(\yii\helpers\ArrayHelper::merge($seatsParams, [
//                    'studyCenterId' => $studentStudyCenter['study_center_id'],
//                    'isNotNullEnrollment' => TRUE,
//                    'selectCols' => [
//                        new \yii\db\Expression('COUNT(id) AS totalSheet')
//                    ]
//                ]));
//                
//                $isSheetAvailable = $studyCenterSeats['seats_available'] - $allocateSheet['totalSheet'];
//                //$isSheetAvailable = $studyCenterSeats['seats_available'] - $studyCenterSeats['seats_consumed'] - $studyCenterSeats['preference1'];
//                if ($isSheetAvailable <= 0) {
//                    $errorMessage = 'Oops! This study center seats occupied. please choose other study center.';
//                    continue;
//                }
//                return $this->generateFirstStreamEnrollment($studentModel, $studentStudyCenter, FALSE, $perview);
//            }
//        }
//        
//        // Re try to those study center they doesn't have maximum 500 sheets
//         foreach ($studentStudyCenterModel as $studentStudyCenter) {
//             
//         }
//        
//        
//        
//        
//        throw new \components\exceptions\AppException($errorMessage);
//    }
//    public function generateFirstStreamEnrollment($studentModel, $studyCenterModel, $isFirstPreference, $preview = FALSE)
//    {
//        $studentCenterCode = $studyCenterModel['code'];
//        $academicYearCode = substr($studentModel->academic_year_code, -2);
//        $courseCode = $studentModel->course_code;
//        $streamCode = $studentModel->stream_code;
//        $blockCode = $studentModel->block_code;
//        
//        if (empty($studentCenterCode) ) {
//            throw new \components\exceptions\AppException("Oops! Student study center details can not be blank. While generating enrollment number.");
//        }
//        
//        if (empty($academicYearCode)) {
//            throw new \components\exceptions\AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
//        }
//
//        if (empty($courseCode)) {
//            throw new \components\exceptions\AppException("Oops! Student course details can not be blank. While generating enrollment number.");
//        }
//        
//        if (empty($streamCode)) {
//            throw new \components\exceptions\AppException("Oops!Student stream details can not be blank. While generating enrollment number.");
//        }
//        
//        if (empty($blockCode)) {
//            throw new \components\exceptions\AppException("Oops! Student block details can not be blank. While generating enrollment number.");
//        }
//              
//        $buildStr = $studentCenterCode . '' . $academicYearCode . '' . $courseCode;
//        $selectParams = [
//            'courseCode' => $courseCode,
//            'studyCenterId' => $studyCenterModel['study_center_id'],
//            'streamCode' => $streamCode,
//            'blockCode' => $blockCode,
//            'academicYearCode' => $studentModel->academic_year_code,
//        ];
//
//        $selectParams['selectCols'] = new \yii\db\Expression("CONCAT('$buildStr', LPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 0)+1, 3, 0)) AS newEnrollment");
//        if ($blockCode == Block::BLOCK_2CODE) {
//            $selectParams['selectCols'] = new \yii\db\Expression("CONCAT('$buildStr', RPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 4)+1, 3, 0)) AS newEnrollment");
//        }
//
//        $newEnrollment = NULL;
//        $student = Student::findByParams($selectParams);
//        if ($blockCode == Block::BLOCK_1CODE && !empty($student['newEnrollment'])) {
//            $lastThreeDigit = substr($student['newEnrollment'], -3);
//            if ($lastThreeDigit > 500) {
//                $selectParams = [
//                    'selectCols' => new \yii\db\Expression('SUBSTRING(enrollment_no, -3) AS enrollment'),
//                    'courseCode' => $courseCode,
//                    'studyCenterId' => $studyCenterModel['study_center_id'],
//                    'streamCode' => $streamCode,
//                    'blockCode' => $blockCode,
//                    'academicYearCode' => $studentModel->academic_year_code,
//                    'isNotNullEnrollment' => TRUE,
//                    'resultCount' => ModelCache::RETURN_ALL
//                ];
//                
//                $studentEnrollmentList = Student::findByParams($selectParams);
//                if (!empty($studentEnrollmentList)) {
//                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
//                    $range = \components\Helper::range(1, 499, 3);
//                    $notUsed = sort(array_diff($range, $enrollmentArr));
//                    if (!empty($notUsed)) {
//                        $newEnrollment = $buildStr . '' . $notUsed[0];
//                    }
//                }
//            }
//        }
//        
//        if ($blockCode == Block::BLOCK_2CODE && !empty($student['newEnrollment'])) {
//            $lastThreeDigit = substr($student['newEnrollment'], -3);
//            if ($lastThreeDigit < 500) {
//
//                $selectParams = [
//                    'selectCols' => new \yii\db\Expression('SUBSTRING(enrollment_no, -3) AS enrollment'),
//                    'courseCode' => $courseCode,
//                    'studyCenterId' => $studyCenterModel['study_center_id'],
//                    'streamCode' => $streamCode,
//                    'blockCode' => $blockCode,
//                    'academicYearCode' => $studentModel->academic_year_code,
//                    'isNotNullEnrollment' => TRUE,
//                    'resultCount' => ModelCache::RETURN_ALL
//                ];
//                
//                $studentEnrollmentList = Student::findByParams($selectParams);
//                if (!empty($studentEnrollmentList)) {
//                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
//                    $range = \components\Helper::range(500, 999);
//                    $notUsed = sort(array_diff($range, $enrollmentArr));
//                    if (!empty($notUsed)) {
//                        $newEnrollment = $buildStr . '' . $notUsed[0];
//                    }
//                }
//            }
//        }
//
//        // Before adding enrollment number check duplication
//        $enrollment = ($newEnrollment !== NULL) ? $newEnrollment : $student['newEnrollment'];
//        while (true) {
//            $validateParams = [
//                'courseCode' => $courseCode,
//                'studyCenterId' => $studyCenterModel['study_center_id'],
//                'streamCode' => $streamCode,
//                'blockCode' => $blockCode,
//                'academicYearCode' => $studentModel->academic_year_code,
//                'enrollmentNumber' => $enrollment,
//                'existOnly' => TRUE
//            ];
//            if (Student::findByParams($validateParams)) {
//                $enrollment = $enrollment + 1;
//            }
//            else {
//                break;
//            }
//        }
//
//        if ($preview) {
//            return [
//                'studyCenterId' => $studyCenterModel['study_center_id'],
//                'enrollment' => $enrollment
//            ];
//        }
//        
//        try {
//            $studentModel->enrollment_no = $enrollment;
//            $studentModel->study_center_id = $studyCenterModel['study_center_id'];
//            if ($studentModel->save(TRUE, ['enrollment_no', 'study_center_id'])) {
//                if ($isFirstPreference) {
//                    StudyCenterSeat::updateAll([
//                        'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
//                        'preference1' => new \yii\db\Expression('preference1-1')
//                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
//                        ':studyCenterId' => $studyCenterModel['study_center_id'],
//                        ':streamCode' => $studentModel->stream_code,
//                        ':blockCode' => $studentModel->block_code,
//                    ]);
//                }
//                else {
//                    StudyCenterSeat::updateAll([
//                        'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
//                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
//                        ':studyCenterId' => $studyCenterModel['study_center_id'],
//                        ':streamCode' => $studentModel->stream_code,
//                        ':blockCode' => $studentModel->block_code,
//                    ]);
//                }
//            }
//        }
//        catch (\yii\db\Exception $e) {
//            throw new \components\exceptions\AppException('Oops! Enrollment duplication issue raised.');
//        }
//        catch (\Exception $ex) {
//            //$transaction->rollBack();
//            throw new \components\exceptions\AppException($ex->getMessage());
//        }
//        return TRUE;
//    }
//    public function assignSecondStreamEnrollment($studentId, $preview = FALSE)
//    {
//        $studentModel = Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
//        if ($studentModel == NULL) {
//            return FALSE;
//        }
//
//        $params = [
//            'selectCols' => [
//                'student_study_center.*', 'study_center.code'
//            ],
//            'joinStudyCenter' => TRUE,
//            'orderBy' => [
//                'student_study_center.perference' => SORT_ASC
//            ],
//            'resultCount' => ModelCache::RETURN_ALL
//        ];
//        $studentStudyCenterModel = StudentStudyCenter::findByStudentId($studentModel->id, $params);
//        if (!empty($studentStudyCenterModel)) {
//            foreach ($studentStudyCenterModel as $studentStudyCenter) {
//                $seatsParams = [
//                    'streamCode' => $studentModel->stream_code,
//                    'blockCode' => $studentModel->block_code,
//                    'academicYearCode' => $studentModel->academic_year_code
//                ];
//                $studyCenterSeats = StudyCenterSeat::findByStudyCenterId($studentStudyCenter['study_center_id'], $seatsParams);
//                if ($studyCenterSeats === NULL) {
//                    continue;
//                }
//                //@we can not consider now seats on stream 2
////                $isSheetAvailable = $studyCenterSeats['seats_available'] - $studyCenterSeats['seats_consumed'] - $studyCenterSeats['preference1'];
////                if ($isSheetAvailable <= 0) {
////                    continue;
////                }
//
//                return $this->generateSecondStreamEnrollment($studentModel, $studentStudyCenter, $preview);
//            }
//        }
//        return FALSE;
//    }
//
//    public function generateSecondStreamEnrollment($studentModel, $studentStudyCenter, $preview = FALSE)
//    {
//        $streamCode = $studentModel->stream_code;
//        $regionalCode = substr($studentModel->regional_code, -2);
//        $academicYearCode = substr($studentModel->academic_year_code, -2);
//        $courseCode = $studentModel->course_code;
//
//        if (empty($streamCode)) {
//            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
//        }
//
//        if (empty($regionalCode)) {
//            throw new \components\exceptions\AppException("Oops! Student regional center details can not be blank. While generating enrollment number.");
//        }
//
//        if (empty($academicYearCode)) {
//            throw new \components\exceptions\AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
//        }
//
//        if (empty($courseCode)) {
//            throw new \components\exceptions\AppException("Oops! Student course details can not be blank. While generating enrollment number.");
//        }
//
//        if (!isset($studentModel->streamCode->enrolment_code) || empty($studentModel->streamCode->enrolment_code)) {
//            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
//        }
//
//        $newEnrollment = NULL;
//        $buildStr = $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
//        
//        $queryParams = [
//            'selectCols' => [
//                new \yii\db\Expression("CONCAT('$buildStr', LPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),0))+1, 5, 0) ) AS newEnrollment")
//            ],
//            'courseCode' => $courseCode,
//            'regionalCode' => $studentModel->regional_code,
//            'streamCode' => $streamCode,
//            'academicYearCode' => $studentModel->academic_year_code,
//            'notExistingLearner' => TRUE,
//            'isNotNullEnrollment' => TRUE,
//        ];
//
//        $student = Student::findByParams($queryParams);
//        if (!empty($student['newEnrollment'])) {
//            
//            $lastFiveDigit = substr($student['newEnrollment'], -5);
//            if ($lastFiveDigit < 50000) {
//                
//                $selectParams = [
//                    'selectCols' => [
//                        new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment")
//                    ],
//                    'courseCode' => $courseCode,
//                    'regionalCode' => $studentModel->regional_code,
//                    'streamCode' => $streamCode,
//                    'academicYearCode' => $studentModel->academic_year_code,
//                    'notExistingLearner' => TRUE,
//                    'isNotNullEnrollment' => TRUE,
//                    'resultCount' => ModelCache::RETURN_ALL
//                ];
//
//                $studentEnrollmentList = Student::findByParams($selectParams);
//                if (!empty($studentEnrollmentList)) {
//                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
//                    $range = \components\Helper::range(1, 49999, 5);
//                    $notUsed = sort(array_diff($range, $enrollmentArr));
//                    if (!empty($notUsed)) {
//                        $newEnrollment = $buildStr . '' . $notUsed[0];
//                    }
//                }
//            }
//        }
//
//        // Before adding enrollment number check duplication
//        $enrollment = ($newEnrollment !== NULL) ? $newEnrollment : $student['newEnrollment'];
//        while (true) {
//
//            $validateParams = [
//                'courseCode' => $courseCode,
//                'regionalCode' => $studentModel->regional_code,
//                'streamCode' => $streamCode,
//                'academicYearCode' => $studentModel->academic_year_code,
//                'notExistingLearner' => TRUE,
//                'isNotNullEnrollment' => TRUE,
//                'enrollmentNumber' => $enrollment,
//                'existOnly' => TRUE
//            ];
//            if (Student::findByParams($validateParams)) {
//                $enrollment = $enrollment + 1;
//            }
//            else {
//                break;
//            }
//        }
//
//        if ($preview) {
//            return [
//                'studyCenterId' => $studentStudyCenter['study_center_id'],
//                'enrollment' => $enrollment
//            ];
//        }
//
//        try {
//
//            $studentModel->enrollment_no = $enrollment;
//            $studentModel->study_center_id = $studentStudyCenter['study_center_id'];
//            if ($studentModel->save(TRUE, ['enrollment_no', 'study_center_id'])) {
//                StudyCenterSeat::updateAll([
//                    'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
//                        ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
//                    ':studyCenterId' => $studentStudyCenter['study_center_id'],
//                    ':streamCode' => $studentModel['stream_code'],
//                    ':blockCode' => $studentModel['block_code'],
//                ]);
//            }
//        }
//        catch (\yii\db\Exception $e) {
//            throw new \components\exceptions\AppException('Oops! Enrollment duplication issue raised.');
//        }
//        catch (\Exception $ex) {
//            throw new \components\exceptions\AppException($ex->getMessage());
//        }
//
//        return TRUE;
//    }

    public function generateOtherStreamEnrollment($studentId, $preview = FALSE)
    {
        $studentModel = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($studentModel == NULL) {
            return FALSE;
        }

        $streamCode = $studentModel->stream_code;
        $regionalCode = substr($studentModel->regional_code, -2);
        $academicYearCode = substr($studentModel->academic_year_code, -2);
        $courseCode = $studentModel->course_code;
        $blockCode = $studentModel->block_code;

        // Regional Code : 100 Then use code 08 for enrollment creation
        if ($studentModel->regional_code == 100) {
            $regionalCode = '08';
        }

        if (!isset($studentModel->streamCode->enrolment_code) || empty($studentModel->streamCode->enrolment_code)) {
            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

        if (empty($streamCode)) {
            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

        if (empty($regionalCode)) {
            throw new \components\exceptions\AppException("Oops! Student regional center details can not be blank. While generating enrollment number.");
        }

        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
        }

        if (empty($courseCode)) {
            throw new \components\exceptions\AppException("Oops! Student course details can not be blank. While generating enrollment number.");
        }

        if (empty($blockCode)) {
            throw new \components\exceptions\AppException("Oops! Student block details can not be blank. While generating enrollment number.");
        }

        $buildStr = $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT('$buildStr', LPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),0))+1, 5, 0) ) AS newEnrollment"),
            ],
            'courseCode' => $courseCode,
            'streamCode' => $streamCode,
            'blockCode' => $blockCode,
            'regionalCode' => $studentModel->regional_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'notExistingLearner' => TRUE,
        ];

        // Regional Code : 100 Then search enrollment  108 for enrollment.
        if ($studentModel->regional_code == 100) {
            unset($queryParams['regionalCode']);
            $queryParams['inRegionalCode'] = [
                $studentModel->regional_code,
                108
            ];
        }

        if ($studentModel->block_code == Block::BLOCK_2CODE) {
            $queryParams['selectCols'] = [
                new \yii\db\Expression("CONCAT('$buildStr', RPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),4))+1, 5, 0) ) AS newEnrollment")
            ];
        }

        $newEnrollment = NULL;
        $student = Student::findByParams($queryParams);
        if ($studentModel->block_code == Block::BLOCK_1CODE && !empty($student['newEnrollment'])) {

            $lastFiveDigit = substr($student['newEnrollment'], -5);
            if ($lastFiveDigit > 50000) {
                $selectParams = [
                    'selectCols' => [
                        new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
                    ],
                    'isNotNullEnrollment' => TRUE,
                    'resultCount' => ModelCache::RETURN_ALL
                ];

                $studentEnrollmentList = Student::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $selectParams));
                if (!empty($studentEnrollmentList)) {
                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
                    $range = \components\Helper::range(1, 49999, 5);
                    $notUsed = sort(array_diff($range, $enrollmentArr));
                    if (!empty($notUsed)) {
                        $newEnrollment = $buildStr . '' . $notUsed[0];
                    }
                }
            }
        }

        if ($studentModel->block_code == Block::BLOCK_2CODE && !empty($student['newEnrollment'])) {
            $lastFiveDigit = substr($student['newEnrollment'], -5);
            if ($lastFiveDigit < 50000) {

                $selectParams = [
                    'selectCols' => [
                        new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
                    ],
                    'isNotNullEnrollment' => TRUE,
                    'resultCount' => ModelCache::RETURN_ALL
                ];

                $studentEnrollmentList = Student::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $selectParams));
                if (!empty($enrollmentList)) {
                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
                    $range = \components\Helper::range(50000, 99999);
                    $notUsed = sort(array_diff($range, $enrollmentArr));
                    if (!empty($notUsed)) {
                        $newEnrollment = $buildStr . '' . $notUsed[0];
                    }
                }
            }
        }

        // Before adding enrollment number check duplication
        $enrollment = ($newEnrollment !== NULL) ? $newEnrollment : $student['newEnrollment'];
        while (true) {

            $validateParams = [
                'selectCols' => ['id'],
                'enrollmentNumber' => $enrollment,
                'isNotNullEnrollment' => TRUE,
                'existOnly' => TRUE
            ];

            if (Student::findByParams(\yii\helpers\ArrayHelper::merge($selectParams, $validateParams))) {
                $enrollment = $enrollment + 1;
            }
            else {
                break;
            }
        }

        if ($preview) {
            return [
                'enrollment' => $enrollment
            ];
        }

        try {

            $studentModel->enrollment_no = $enrollment;
            if ($studentModel->save(TRUE, ['enrollment_no'])) {
                $examOnDemandModel = ExamOnDemand::findByStudentId($studentModel->id, ['resultCount' => ModelCache::RETURN_ALL]);
                if ($examOnDemandModel !== NULL) {
                    foreach ($examOnDemandModel as $examOnDemand) {
                        if ($examOnDemand['confirm_date'] <= date('Y-m-d')) {

                            if ($examOnDemand['confirm_date'] < date('Y-m-d')) {
                                ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                            }
                            else {
                                $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
                                if ($networkCurrentTime > \Yii::$app->params['ondemand.confirm.date.allow']) {
                                    ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                                }
                            }

                            // Exam Center Calendar
                            $examCalParams = [
                                'date' => date('Y-m-d'),
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                            ];
                            $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($examOnDemand['exam_center_code'], $examCalParams);
                            if ($examCenterCalendarModel !== NULL) {
                                $examCenterCalendarModel->seats_consume = new \yii\db\Expression('seats_consume-1');
                                $examCenterCalendarModel->save(TRUE, ['seats_available', 'seats_consume']);
                            }
                        }
                    }
                }
            }
        }
        catch (\yii\db\Exception $e) {
            throw new \components\exceptions\AppException('Oops! Enrollment duplication issue raised.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return TRUE;
    }

    public static function getStatusDropdown()
    {
        return [
            self::APPLICATION_STATUS_APPROVED => 'Approved',
            self::APPLICATION_STATUS_PROVISIONAL_APPROVED => 'Provisional Approved',
            self::APPLICATION_STATUS_VERIFIED => 'Verified',
            self::APPLICATION_STATUS_PENDING => 'Pending',
            self::APPLICATION_STATUS_REJECTED => 'Rejected',
            self::APPLICATION_STATUS_DOC_REQUIRED => 'Document Required',
            self::APPLICATION_PERMANENTLY_REJECTED => 'Permanently Rejected'
        ];
    }

    public static function getOnDemandStatusDropdown()
    {
        return [
            self::APPLICATION_STATUS_PROVISIONAL_APPROVED => 'Provisional Approved',
            self::APPLICATION_STATUS_PENDING => 'Pending',
            self::APPLICATION_STATUS_REJECTED => 'Rejected',
            self::APPLICATION_STATUS_VERIFIED => 'Verified',
            self::APPLICATION_STATUS_DOC_REQUIRED => 'Document Required',
            self::APPLICATION_PERMANENTLY_REJECTED => 'Permanently Rejected'
        ];
    }

    public static function getApplicationStatusNameById($student = [])
    {
        if (!Yii::$app->student->isGuest) {
            $payStatus = Yii::$app->student->identity->pay_status;
            $applicationStatus = Yii::$app->student->identity->application_status;
            $submissionStatus = Yii::$app->student->identity->form_step;
        }
        else {
            $payStatus = $student['pay_status'];
            $applicationStatus = $student['application_status'];
            $submissionStatus =  $student['form_step'] ?? '';
        }
        if ($payStatus == 0 && $submissionStatus != Student::FORM_STEP_FINAL_SUBMITTED) {
            return 'Submission Pending';
        }
        else if ($payStatus == 0 && $submissionStatus == Student::FORM_STEP_FINAL_SUBMITTED) {
            return 'Form Submitted';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_PENDING) {
            return 'Document verification in progress';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_APPROVED) {
            return 'Admission Confirmed';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
            return 'Admission Provisionally Confirmed';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_VERIFIED) {
            return 'Admission Verified';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_REJECTED) {
            return 'Admission Rejected';
        }
        else if ($applicationStatus == self::APPLICATION_STATUS_DOC_REQUIRED) {
            return 'Document Required';
        }
    }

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

    public static function findByRegionalCode($regionalCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode], $params));
    }

    public static function getTotalStudents($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("COUNT(student.id) AS total")]
        ];
        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getStudentGraphData($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("COUNT(student.id) AS total, FROM_UNIXTIME(student.created_on, '%Y-%m-%d') AS createdDate")]
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getStudentGroupByCourse($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("COUNT('id') AS total"), 'pay_status', 'application_status', 'course_code', 'course.name'],
            'joinCourse' => 'innerJoin',
            'groupBy' => 'course_code, pay_status',
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getStudentGroupByRegion($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("regional.code as regionalCode, concat(regional.code,'-',regional.name) as regional, count(id) as total, SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " THEN 1 ELSE 0 END) as paid, SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_APPROVED . " THEN 1 ELSE 0 END) as approved, SUM(CASE WHEN pay_status = " . self::PAY_STATUS_UNPAID . "  THEN 1 ELSE 0 END) as unpaid"
                        . ", SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " and application_status = " . self::APPLICATION_STATUS_REJECTED . " THEN 1 ELSE 0 END) as rejected, SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_VERIFIED . " THEN 1 ELSE 0 END) as verified"
                        . ", round(( SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_APPROVED . " THEN 1 ELSE 0 END)/SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " THEN 1 ELSE 0 END) * 100 ),0) AS approved_percentage, round(( SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_VERIFIED . " THEN 1 ELSE 0 END)/SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " THEN 1 ELSE 0 END) * 100 ),0) AS verified_percentage"
                        . ", SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " and application_status = " . self::APPLICATION_STATUS_DOC_REQUIRED . " THEN 1 ELSE 0 END) as doc_required"
                        . ", SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " and application_status = " . self::APPLICATION_STATUS_PENDING . " THEN 1 ELSE 0 END) as pending"
                        . ", SUM(CASE WHEN pay_status = " . self::PAY_STATUS_PAID . " and application_status = " . self::APPLICATION_STATUS_PROVISIONAL_APPROVED . " THEN 1 ELSE 0 END) as provisional_approved")],
            'joinRegional' => 'innerJoin',
            'groupBy' => 'regional_code',
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    /**
     * Approved Student Group By StudyCentre
     * @param type $params
     * @return type
     */
    public static function getApprovedStudentGroupByStudyCenter($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("study_center.code as ai_code, 
            study_center.name as ai_name, 
            study_center.district_code, 
            study_center.state_code, 
            student.stream_code, 
            student.block_code, 
            student.is_special_category,
            SUM(CASE WHEN student.course_code = " . Course::SECONDARY . " THEN 1 ELSE 0 END) as secondary, 
            SUM(CASE WHEN student.course_code = " . Course::SENIOR_SECONDARY . " THEN 1 ELSE 0 END) as sec_secondary, 
            COUNT(student.id) total,
            stream.name streamName,
            block.name blockName")],
            'joinRegional' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinStream' => 'innerjoin',
            'joinBlock' => 'innerjoin',
            'groupBy' => ["student.academic_year_code", "CONCAT(regional.code,'-',regional.name)", "study_center.code", "study_center.name", "study_center.district_code", "study_center.state_code", "student.stream_code", "student.block_code"],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public function getStudyCentreTypeByCategory(){
        return[
            self::SPECIAL_CATEGORY_JAIL => StudyCenter::TYPE_IS_JAIL,
            self::SPECIAL_CATEGORY_NEPIA => StudyCenter::TYPE_IS_ARMY,
            self::SPECIAL_CATEGORY_SPQEM => StudyCenter::TYPE_IS_SPQEM,
            self::SPECIAL_CATEGORY_ITI => StudyCenter::TYPE_IS_ITI,
           // self::SPECIAL_CATEGORY_DELHI_GOVT = 8;
            self:: SPECIAL_CATEGORY_SSSLSG => StudyCenter:: TYPE_SSSLSG,
            self::SPECIAL_CATEGORY_OOSC=> StudyCenter::TYPE_OOSC ,
            self::SPECIAL_CATEGORY_CORRECTION_HOME => StudyCenter::TYPE_IS_CORRECTIONHOME
        ];
    }

    public static function mappingSpecialCategory($studyCentreType){
        
         // not getting study centre type
            // self::SPECIAL_CATEGORY_OBE => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_ORMAS => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_UN_WOMEN => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_DELHI_GOVT => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_TEJASVINI => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_JAMAAT_E_ULEMA => StudyCenter:: ,
            // self::SPECIAL_CATEGORY_PLAN_INDIA => StudyCenter:: ,
            //self::SPECIAL_CATEGORY_ITI_ODISHA => StudyCenter:: ,
        
        $list = [
            StudyCenter::TYPE_IS_JAIL => self::SPECIAL_CATEGORY_JAIL,
            StudyCenter::TYPE_IS_ARMY => self::SPECIAL_CATEGORY_NEPIA,
            StudyCenter::TYPE_IS_SPQEM => self::SPECIAL_CATEGORY_SPQEM,
            StudyCenter::TYPE_IS_ITI => self::SPECIAL_CATEGORY_ITI,
            StudyCenter::TYPE_SSSLSG => self::SPECIAL_CATEGORY_SSSLSG,
            StudyCenter::TYPE_OOSC => self::SPECIAL_CATEGORY_OOSC,
            StudyCenter::TYPE_IS_CORRECTIONHOME => self::SPECIAL_CATEGORY_CORRECTION_HOME,
            StudyCenter::TYPE_GRAM_PANCHAYAT_KARNATAKA => self::SPECIAL_CATEGORY_KARNATAKA_GRAM_PANCHAYAT_PROJECT,
            StudyCenter::TYPE_AGNIVEER_ARMY => self::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,
            StudyCenter::TYPE_AGNIVEER_AIRFORCE => self::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE,
            StudyCenter::TYPE_AGNIVEER_NAVY => self::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,
            StudyCenter::TYPE_JAIN_SHWETABER => self::SPECIAL_CATEGORY_JAIN_SHWETAMBER,
            StudyCenter::TYPE_LSC => self::SPECIAL_CATEGORY_LSC,
            StudyCenter::TYPE_PM_VIKAS => self::SPECIAL_CATEGORY_PM_VIKAS,
            StudyCenter::TYPE_SHHEEN_GROUP => self::SPECIAL_CATEGORY_SHAHEEN,
        ];

        if(!empty($studyCentreType)){
            return array_key_exists($studyCentreType, $list) ? $list[$studyCentreType] : '';
        }
    }


    
    public static function getStudentFeeGroupByRegion($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("regional.code, CONCAT(regional.code,'-',regional.name) AS regional, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_YES . " THEN student.`id` END) AS old_student, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_NO . " THEN student.`id` END) AS new_student, COUNT(DISTINCT student.`id`) AS total, SUM(student_fee.total_fee) AS total_fee")],
            'joinRegional' => 'innerJoin',
            'joinStudentFee' => 'innerJoin',
            'groupBy' => ["regional.code", "CONCAT(regional.code,'-',regional.name)"],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true,
            'cacheTime' => \common\components\caching\base\Cache::CACHE_FOR_1HR 
        ];

        if (isset($params['type']) && $params['type'] == 'archieve') {
            $queryParams['joinStudentExamSubjectArchieveAsSubQuery'] = 'innerJoin';
        }
        else {
            $queryParams['joinStudentExamSubjectAsSubQuery'] = 'innerJoin';
        }
        
        if(isset($params['regionalCode'])){
            $queryParams['selectCols'] = [new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_YES . " THEN student.`id` END) AS old_student, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_NO . " THEN student.`id` END) AS new_student, COUNT(DISTINCT student.`id`) AS total, SUM(student_fee.total_fee) AS total_fee")];
            $queryParams['joinStudyCenter'] = 'innerJoin';
            $queryParams['groupBy'] = ["study_center.code", "CONCAT(study_center.code,'-',study_center.name)"];
        }

        unset($params['type']);

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    public static function getStudentExamSubjectGroupByRegion($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("regional.code, CONCAT(regional.code,'-',regional.name) AS regional, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_YES . " THEN student.`id` END) AS old_student, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_NO . " THEN student.`id` END) AS new_student, COUNT(DISTINCT student.`id`) AS total")],
            'joinRegional' => 'innerJoin',
            'joinStateByRegional' => 'innerjoin',
            'joinDistrictByRegional' => 'innerjoin',
            'groupBy' => ["regional.code", "CONCAT(regional.code,'-',regional.name)"],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true,
            'cacheTime' => \common\components\caching\base\Cache::CACHE_FOR_1HR 
        ];

        if (isset($params['type']) && $params['type'] == 'archieve') {
            $queryParams['joinStudentExamSubjectArchieveAsSubQuery'] = 'innerJoin';
        }
        else {
            $queryParams['joinStudentExamSubjectAsSubQuery'] = 'innerJoin';
        }
        
        if(isset($params['regionalCode'])){
            $queryParams['selectCols'] = [new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_YES . " THEN student.`id` END) AS old_student, COUNT(DISTINCT CASE WHEN existing_learner = " . self::IS_EXISTING_LEARNER_NO . " THEN student.`id` END) AS new_student, COUNT(DISTINCT student.`id`) AS total")];
            $queryParams['joinStudyCenter'] = 'innerJoin';
            $queryParams['groupBy'] = ["study_center.code", "CONCAT(study_center.code,'-',study_center.name)"];
        }

        unset($params['type']);

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getStudentGroupByStudyCenter($params = [])
    {
        $queryParams = [
            //'selectCols' => [new \yii\db\Expression(" student.regional_code as regional, concat(study_center.code,'-',study_center.name) as study_center, count(student.id) as total, SUM(CASE WHEN pay_status = ".self::PAY_STATUS_PAID." THEN 1 ELSE 0 END) as paid, SUM(CASE WHEN application_status = ".self::APPLICATION_STATUS_APPROVED." THEN 1 ELSE 0 END) as approved, SUM(CASE WHEN pay_status = ".self::PAY_STATUS_UNPAID."  THEN 1 ELSE 0 END) as unpaid, SUM(CASE WHEN pay_status = ".self::PAY_STATUS_PAID." and application_status = ".self::APPLICATION_STATUS_REJECTED." THEN 1 ELSE 0 END) as rejected, SUM(CASE WHEN application_status = ".self::APPLICATION_STATUS_VERIFIED." THEN 1 ELSE 0 END) as verified")],
            'selectCols' => [new \yii\db\Expression(" student.regional_code as regional, concat(study_center.code,'-',study_center.name) as study_center, count(student.id) as total, SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_APPROVED . " THEN 1 ELSE 0 END) as approved, SUM(CASE WHEN application_status = " . self::APPLICATION_STATUS_PROVISIONAL_APPROVED . " THEN 1 ELSE 0 END) as provisionalApproved")],
            'joinStudyCenter' => 'innerJoin',
            'groupBy' => 'study_center_id',
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getStudentStudyCenter($courseCode, $params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("COUNT('id') AS total"), 'pay_status', 'application_status', 'study_center_id', 'study_center.name'],
            'joinStudyCenter' => 'innerJoin',
            'groupBy' => 'study_center_id, pay_status',
            'courseCode' => $courseCode,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function generateReferenceNumber($studentId, $returnRefNo = false)
    {
        $studentModel = Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($studentModel == NULL) {
            return FALSE;
        }

        if (!empty($studentModel->reference_no)) {
            return FALSE;
        }

        $regional = $studentModel->regional_code;
        if (empty($regional)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing regional center.');
        }

        $regionalCode = substr($studentModel->regional_code, -2);
        $stream = Block::getStreamReferenceCode($studentModel->block_code, [
                    'streamCode' => $studentModel->stream_code,
                    'forceCache' => true
        ]);
        if (empty($stream)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing stream.');
        }

        $academicYearCode = substr($studentModel->academic_year_code, -2);
        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing academic year.');
        }

        $courseCode = $studentModel->course_code;
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing course.');
        }
        $blockCode = $studentModel->block_code;
        if (empty($blockCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing block code.');
        }

        $buildStr = $stream . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $queryParams = [
                'courseCode' => $courseCode,
                'regionalCode' => $regional,
                'streamCode' => $studentModel->stream_code,
                'blockCode' => $studentModel->block_code,
                'academicYearCode' => $studentModel->academic_year_code,
                'notExistingLearner' => TRUE,
            ];
            if (in_array($blockCode, [Block::STREAM_3BLOCK_2_CODE, Block::STREAM_4BLOCK_2_CODE])) {
                $queryParams['selectCols'] = [
                    new \yii\db\Expression("CONCAT('$buildStr', RPAD(IFNULL(SUBSTR(MAX(reference_no), 7 , 5), 4)+1, 5, 0)) AS newReferenceNo"),
                ];
            }
            else {
                $queryParams['selectCols'] = [
                    new \yii\db\Expression("CONCAT('$buildStr', LPAD(IFNULL(SUBSTR(MAX(reference_no), 7 , 5), 0)+1, 5, 0)) AS newReferenceNo"),
                ];
            }
            $studentData = self::findByParams($queryParams);
            if (empty($studentData) || empty($studentData['newReferenceNo'])) {
                return;
            }
            $newReferenceNo = $studentData['newReferenceNo'];

            while (true) {
                $isExists = self::findByKeys([
                            'referenceNo' => $newReferenceNo,
                            'existOnly' => true
                ]);
                if (!$isExists) {
                    break;
                }
                $number = (int) substr($newReferenceNo, -5);
                $number += 1;
                $number = sprintf("%05s", $number);
                $newReferenceNo = "$buildStr$number";
            }
            $studentModel->reference_no = $newReferenceNo;
            $studentModel->save(true, ['reference_no']);
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        if ($studentModel->pay_status == Student::PAY_STATUS_PAID && !empty($studentModel->reference_no) && in_array($studentModel->course_code,[\common\models\Course::SECONDARY, \common\models\Course::SENIOR_SECONDARY])) {
            // Yii::$app->bleapApi->registerStudent($studentModel->id);
        }

        if ($returnRefNo) {
            return $studentModel->reference_no;
        }

        return TRUE;
    }
    
    public static function generateMobileNumber($specialCategory)
    {
        $buildStr = '';
        try {
            $series = self::getMobileNoSeries();
            $buildStr = $series[$specialCategory];
            $queryParams = [
                'isSpecialCategory' => $specialCategory,
                'isAiRegister' => 1
            ];
            $queryParams['selectCols'] = [
                    new \yii\db\Expression("CONCAT(IFNULL(max(mobile_no), '$buildStr')+1)  AS newMobileNo"),
            ];
            $studentData = self::findByParams($queryParams);
            if (empty($studentData) || empty($studentData['newMobileNo'])) {
                return;
            }
            $newMobileNo = $studentData['newMobileNo'];

            while (true) {
                $isExists = self::findByKeys([
                            'mobileNo' => $newMobileNo,
                            'existOnly' => true
                ]);
                if (!$isExists) {
                    break;
                }
                $number = (int)$newMobileNo;
                $number += 1;
                $number = sprintf("%05s", $number);
                $newMobileNo = "$number";
            }
          return $newMobileNo;
        }
        catch (\Exception $ex) {
            throw $ex;
        }

        return TRUE;
    }
    
    public static function getMobileNoSeries(){
        return[
            self::SPECIAL_CATEGORY_OOSC => 1111111110,
            self::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY => 8888888880
        ];
    }
    
    public static function generateReferenceNumberCopy($studentId)
    {
        $studentModel = Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        //print_r($studentModel);exit;
        if ($studentModel == NULL) {
            return FALSE;
        }

        if (!empty($studentModel->reference_no)) {
            return FALSE;
        }

        $regional = $studentModel->regional_code;
        if (empty($regional)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing regional center.');
        }

        $regionalCode = substr($studentModel->regional_code, -2);
        $stream = Block::getStreamReferenceCode($studentModel->block_code, [
                    'streamCode' => $studentModel->stream_code,
                    'forceCache' => true
        ]);
        if (empty($stream)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing stream.');
        }

        $academicYearCode = substr($studentModel->academic_year_code, -2);
        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing academic year.');
        }

        $courseCode = $studentModel->course_code;
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing course.');
        }
        $blockCode = $studentModel->block_code;
        if (empty($blockCode)) {
            throw new \components\exceptions\AppException('Sorry, You are unable to generate reference number due to invalid or missing block code.');
        }

        $buildStr = $stream . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;

//        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $queryParams = [
                'courseCode' => $courseCode,
                'regionalCode' => $regional,
                'streamCode' => $studentModel->stream_code,
                'blockCode' => $studentModel->block_code,
                'academicYearCode' => $studentModel->academic_year_code,
                'notExistingLearner' => TRUE,
            ];
            if (in_array($blockCode, [Block::STREAM_3BLOCK_2_CODE, Block::STREAM_4BLOCK_2_CODE])) {
                $queryParams['selectCols'] = [
                    new \yii\db\Expression("CONCAT('$buildStr', RPAD(IFNULL(SUBSTR(MAX(reference_no), 7 , 5), 4)+1, 5, 0)) AS newReferenceNo"),
                ];
            }
            else {
                $queryParams['selectCols'] = [
                    new \yii\db\Expression("CONCAT('$buildStr', LPAD(IFNULL(SUBSTR(MAX(reference_no), 7 , 5), 0)+1, 5, 0)) AS newReferenceNo"),
                ];
            }
            $studentData = self::findByParams($queryParams);
            if (empty($studentData) || empty($studentData['newReferenceNo'])) {
                return;
            }
            $newReferenceNo = $studentData['newReferenceNo'];

            while (true) {
                $isExists = self::findByKeys([
                            'referenceNo' => $newReferenceNo,
                            'existOnly' => true
                ]);
                if (!$isExists) {
                    break;
                }
                $number = (int) substr($newReferenceNo, -5);
                $number += 1;
                $number = sprintf("%05s", $number);
                $newReferenceNo = "$buildStr$number";
            }
               $studentModel->reference_no = $newReferenceNo;
           if(!$studentModel->save(true, ['reference_no'])){
               print_r($studentModel->errors);exit;
           }else{
               echo $newReferenceNo."<br>";
           }
            
//            $transaction->commit();
        }
        catch (\Exception $ex) {
//            $transaction->rollBack();
            throw $ex;
        }

        return TRUE;
    }

    public static function sendDocumentRejectEmail($studentId)
    {
        if (empty($studentId)) {
            return false;
        }

        $student = Student::find()->where('id=:id', [':id' => $studentId])->one();
        if ($student == NULL) {
            return false;
        }

        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
                    'service' => \common\models\MessageTemplate::SERVICE_DOCUMENT_REQUIRED
        ]);
        $comment = \common\models\Notification::findByStudentId($studentId);

        if (empty($templateModel) || empty($comment)) {
            return false;
        }

        $templateParams = [
            'name' => $student->name,
            'comment' => $comment,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template']
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'toName' => $student->name,
            'toEmail' => $student->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Your Registration has been rejected!!'
        ];
        $result = Yii::$app->sendgrid->sendEmail($emailParams);
    }

    public static function getAllStudentRelatedData($model)
    {

        if (empty($model)) {
            return;
        }
        $data = [];

        $data['studentData'] = \yii\helpers\ArrayHelper::toArray($model);

        $studentDocumentModels = \common\models\StudentDocument::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_document'] = [];
        $data['student_notification'] = [];
        $data['student_media'] = [];
        $data['student_document_archive'] = [];
        if (!empty($studentDocumentModels)) {
            $data['student_document'] = \yii\helpers\ArrayHelper::toArray($studentDocumentModels);
            $studentNotificationModels = \common\models\Notification::findByStudentId($model->id, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => 'all'
            ]);
            if (!empty($studentNotificationModels)) {
                $data['student_notification'] = \yii\helpers\ArrayHelper::toArray($studentNotificationModels);
            }
            \common\models\Notification::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
            foreach ($studentDocumentModels as $key => $studentDocumentModel) {
                $mediaModel = \common\models\Media::find()->where('id=:id', [':id' => $studentDocumentModel['media_id']])->one();
                $data['student_media'][] = \yii\helpers\ArrayHelper::toArray($mediaModel);
                $studentDoc = \common\models\StudentDocument::deleteAll('id =:id', [':id' => $studentDocumentModel['id']]);
                if ($studentDoc) {
                    if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
                        $result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
                    }
                    $mediaModel->delete();
                }
            }
            $studentDocumentArchive = \common\models\StudentDocumentArchive::findByStudentId($model->id, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => 'all'
            ]);
            if(!empty($studentDocumentArchive)){
                $data['student_document_archive'] = \yii\helpers\ArrayHelper::toArray($studentDocumentArchive);
                foreach ($studentDocumentArchive as $key => $studentDocumentArchiveModel) {
                    $mediaModel = \common\models\Media::find()->where('id=:id', [':id' => $studentDocumentArchiveModel['media_id']])->one();
                    $data['student_media'][] = \yii\helpers\ArrayHelper::toArray($mediaModel);
                    $studentDocArchive = \common\models\StudentDocumentArchive::deleteAll('id =:id', [':id' => $studentDocumentArchiveModel['id']]);
                    if ($studentDocArchive) {
                        if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
                            $result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
                        }
                        $mediaModel->delete();
                    }
                }
            }
        }

        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_previous_subjects'] = [];
        if (!empty($studentPreviousSubjects)) {
            $data['student_previous_subjects'] = \yii\helpers\ArrayHelper::toArray($studentPreviousSubjects);
            \common\models\StudentPreviousSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }


        $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_study_center'] = [];
        if (!empty($studentStudyCenter)) {
            $data['student_study_center'] = \yii\helpers\ArrayHelper::toArray($studentStudyCenter);
            \common\models\StudentStudyCenter::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_subjects'] = [];
        if (!empty($studentSubjects)) {
            $data['student_subjects'] = \yii\helpers\ArrayHelper::toArray($studentSubjects);
            \common\models\StudentSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentEservice = \common\models\StudentEservice::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_eservice'] = [];
        if (!empty($studentEservice)) {
            $data['student_eservice'] = \yii\helpers\ArrayHelper::toArray($studentEservice);
            \common\models\StudentEservice::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        //Delete Student From Student Profile
        $profileModel = StudentProfile::findByStudentId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        $data['student_profile'] = [];
        if(!empty($profileModel)){
            \common\models\StudentProfile::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentTransactions = \common\models\Transaction::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_transactions'] = [];
        if (!empty($studentTransactions)) {
            $data['student_transactions'] = \yii\helpers\ArrayHelper::toArray($studentTransactions);
            foreach ($studentTransactions as $studentTransaction) {
                $studentTransactionDetails = \common\models\TransactionDetail::findByTransactionId($studentTransaction->id, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'resultCount' => 'all'
                ]);
                if (!empty($studentTransactionDetails)) {
                    foreach ($studentTransactionDetails as $studentTransactionDetail) {
                        $data['student_transaction_details'][] = \yii\helpers\ArrayHelper::toArray($studentTransactionDetail);
                        \common\models\TransactionDetail::deleteAll('transaction_id =:transactionId', [':transactionId' => $studentTransaction->id]);
                    }
                }
            }
            \common\models\Transaction::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentFees = \common\models\StudentFee::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_fees'] = [];
        $data['student_fee_details'] = [];
        if (!empty($studentFees)) {
            $data['student_fees'] = \yii\helpers\ArrayHelper::toArray($studentFees);
            foreach ($studentFees as $studentFee) {
                $studentFeeDetails = \common\models\StudentFeeDetail::findByStudentFeesId($studentFee->id, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'resultCount' => 'all'
                ]);
                if (!empty($studentFeeDetails)) {
                    foreach ($studentFeeDetails as $studentFeeDetail) {
                        $data['student_fee_details'][] = \yii\helpers\ArrayHelper::toArray($studentFeeDetail);
                        \common\models\StudentFeeDetail::deleteAll('student_fees_id =:studentFeesId', [':studentFeesId' => $studentFeeDetail->student_fees_id]);
                    }
                }
            }
            \common\models\StudentFee::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $examsOnDemand = \common\models\ExamOnDemand::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['exam_on_demand'] = [];
        if (!empty($examsOnDemand)) {
            $data['exam_on_demand'] = \yii\helpers\ArrayHelper::toArray($examsOnDemand);
            \common\models\ExamOnDemand::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $data['student_activity'] = [];
        $studentActivityModel = StudentActivity::findByStudentId($model->id, ['resultCount' => 'all']);
        if (!empty($studentActivityModel)) {
            $data['student_activity'] = \yii\helpers\ArrayHelper::toArray($studentActivityModel);
            StudentActivity::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentAddress = \common\models\StudentAddress::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_address'] = [];
        if (!empty($studentAddress)) {
            $data['student_address'] = \yii\helpers\ArrayHelper::toArray($studentAddress);
            \common\models\StudentAddress::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentExamSubjects = \common\models\StudentExamSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);

        $data['student_exam_subject'] = [];
        if (!empty($studentExamSubjects)) {
            $data['student_exam_subject'] = \yii\helpers\ArrayHelper::toArray($studentExamSubjects);
            \common\models\StudentExamSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentRecheckSubjects = \common\models\StudentSubjectRecheck::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_recheck_subject'] = [];
        if (!empty($studentRecheckSubjects)) {
            $data['student_recheck_subject'] = \yii\helpers\ArrayHelper::toArray($studentRecheckSubjects);
            \common\models\StudentSubjectRecheck::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentConnection = \common\models\StudentConnection::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_connection'] = [];
        if (!empty($studentConnection)) {
            $data['student_connection'] = \yii\helpers\ArrayHelper::toArray($studentConnection);
            \common\models\StudentConnection::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }
        
        $studentBookTrack = \common\models\StudentBookTrack::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_book_track'] = [];
        if (!empty($studentBookTrack)) {
            $data['student_book_track'] = \yii\helpers\ArrayHelper::toArray($studentBookTrack);
            \common\models\StudentBookTrack::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }
        
        $studentExamOndemand = \common\models\StudentExamOndemand::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_exam_ondemand'] = [];
        if (!empty($studentExamOndemand)) {
            $data['student_exam_ondemand'] = \yii\helpers\ArrayHelper::toArray($studentExamOndemand);
            \common\models\StudentExamOndemand::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        return $data;
    }

    public static function findByFromDateAndToDate($fromDate, $toDate, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['fromDate' => $fromDate, 'toDate' => $toDate], $params));
    }

    public static function findByStreamCode($streamCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['streamCode' => $streamCode], $params));
    }

    /**
     * Process student, student_fee, set pay_status and status to 1
     * @param type $params
     * @return boolean
     */
    public static function processAfterRegistrationPayment($params = [])
    {
        $studentModel = Student::findById($params['studentId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $studentModel->pay_status = Student::PAY_STATUS_PAID;
        $studentModel->verified_by = User::getVerifier($studentModel->stream_code);
        if (!$studentModel->save(TRUE, ['pay_status', 'verified_by'])) {
            return FALSE;
        }
        
        $studentFeesModel = StudentFee::findById($params['studentFeeId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;
            if(in_array($studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
                $studentExamOnDemandModel = StudentExamOndemand::findByStudentId($params['studentId'], [
                            'resultCount' => caching\ModelCache::RETURN_ALL,
                ]);
                
                if(!empty($studentExamOnDemandModel)){
                    $studentFeesModel->other_details = \yii\helpers\Json::encode($studentExamOnDemandModel);
                }
            }
            $studentFeesModel->save(TRUE, ['status', 'other_details']);
        }

        if (in_array($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            StudyCenterSeat::calculateSeats($studentModel->id, $studentModel->stream_code, $studentModel->block_code, $studentModel->academic_year_code);
        }
        elseif(in_array($studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
            ExamOnDemand::calculateSeats($studentModel->id);
            if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                $studentModel->application_status = Student::APPLICATION_STATUS_APPROVED;
                $studentModel->save(TRUE, ['application_status']);
            }
        }

        return TRUE;
    }

    public static function processAfterVirtualRegistrationPayment($params = [])
    {
        $studentModel = Student::findById($params['studentId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $studentModel->vos_pay_status = Student::VOS_PAY_STATUS_PAID;
        if (!$studentModel->save(TRUE, ['vos_pay_status'])) {
            return FALSE;
        }
        
        $studentFeesModel = StudentFee::findById($params['studentFeeId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;            
            $studentFeesModel->save(TRUE, ['status']);
        }

        return TRUE;
    }

    public static function processAfterShortFeePayment($studentFeeId)
    {
        $studentFeesModel = StudentFee::findById($studentFeeId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;
            if ($studentFeesModel->save(TRUE, ['status'])) {
                if ($studentFeesModel->module == StudentFee::MODULE_EXAM_FEE) {
                    $otherDetails = html_entity_decode($studentFeesModel->other_details, ENT_QUOTES);
                    $otherDetails = json_decode($otherDetails, true);
                    StudentExamSubject::saveData($otherDetails);
                    $studentModel = self::findById($studentFeesModel->student_id, [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    if ($studentModel->is_result == self::IS_RESULT_PASS) {
                        $studentModel->is_result = Student::IS_RESULT_PASS_ATTEMPTED;
                    }
                    else if ($studentModel->is_result == self::IS_RESULT_FAIL) {
                        $studentModel->is_result = Student::IS_RESULT_FAIL_ATTEMPTED;
                    }
                    else {
                        $studentModel->is_result = Student::IS_RESULT_ATTEMPTED;
                    }
                    $studentModel->save(true, ['is_result']);
                }
                if ($studentFeesModel->module == StudentFee::MODULE_TMA_FEE) {
                    StudentSubject::updateTma($studentFeesModel->student_id, ArrayHelper::merge(\yii\helpers\Json::decode($studentFeesModel->other_details), ['tmaLateFees' => true]));
                }
            }
        }

        return TRUE;
    }

    public function createStudentRefGeneratorJob()
    {
        try {

            $params = [
                'payStatus' => Student::PAY_STATUS_PAID,
                'isNullRefNumber' => TRUE,
                'notExistingLearner' => TRUE,
                'isProcessed' => self::IS_NOT_PROCESS,
                'limit' => 1000,
                'resultCount' => caching\ModelCache::RETURN_ALL
            ];

            $studentModel = Student::findByParams($params);
            if (empty($studentModel)) {
                return FALSE;
            }

            $studentData = \yii\helpers\ArrayHelper::getColumn($studentModel, 'id');
            $beanstalkJobId = \common\models\BeanstalkJob::createStudentSchedulerJob(['studentData' => $studentData]);

            Student::updateAll([
                'is_processed' => self::IS_READY_TO_PROCESS,
                'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $studentData) . ')');
        }
        catch (\Exception $ex) {
            \Yii::error('Student Create Ref. Number Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }

    public function processStudentData($studentData)
    {
        if (empty($studentData)) {
            return FALSE;
        }

        $params = [
            'selectCols' => 'id',
            'inIds' => $studentData,
            'payStatus' => Student::PAY_STATUS_PAID,
            'isNullRefNumber' => TRUE,
            'notExistingLearner' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $studentModel = Student::findByParams($params);
        if (empty($studentModel)) {
            return FALSE;
        }

        $studentIds = \yii\helpers\ArrayHelper::getColumn($studentModel, 'id');
        $alreadyGeneratedRefNo = array_diff($studentData, $studentIds);

        if (!empty($alreadyGeneratedRefNo)) {
            Student::updateAll(['is_processed' => self::IS_PROCESSED], 'id IN(' . implode(',', $alreadyGeneratedRefNo) . ')');
        }

        foreach ($studentModel as $student) {
            try {
                $this->generateReferenceNumber($student['id']);
                $this->updateProcessedSqsStudent($student['id']);

                //Generate Payment Email to Student
                (new \components\EmailComponent)->sendPaymentSuccessEmail($student['id']);
            }
            catch (\Exception $ex) {
                $this->jobError = 'Student Ref no sqs error : ' . $ex->getMessage();
                \Yii::error($this->jobError);
                $this->updateFailedSqsStudent($student['id']);
                continue;
            }
        }

        return TRUE;
    }
    
    
    public function createStudentDeleteJob()
    {
        try {

                $query = \common\models\Student::find()->where(['pay_status' => 0]);

                $subQuery = \common\models\Transaction::find()->select(new \yii\db\Expression('1'));

                $subQuery->andWhere("transaction.student_id = student.id");
                
                $subQuery2 = \common\models\BleapStudentLog::find()->select(new \yii\db\Expression('1'));

                $subQuery2->andWhere("bleap_student_log.student_id = student.id");

                $query->select(['id']);
                $query->andWhere(['NOT EXISTS', $subQuery]);
                $query->andWhere(['NOT EXISTS', $subQuery2]);
                $query->andWhere('enrollment_no IS  NULL');
                $query->andWhere('reference_no IS NULL');
                $query ->andWhere(['application_status' => 0]);
               // $query ->andWhere(['is_processed' => self::IS_NOT_PROCESS]);
                $query->andWhere(new \yii\db\Expression("from_unixtime(created_on) < (now() - INTERVAL 180 DAY)")) ;
                $query->limit(500);
                $students =  $query ->asArray()->all();
                if (empty($students)) {
                    return FALSE;
                }
              // print_r($students);exit;
                $studentData = \yii\helpers\ArrayHelper::getColumn($students, 'id');
                $beanstalkJobId = \common\models\BeanstalkJob::createStudentDeleteSchedulerJob(['studentData' => $studentData]);
                Student::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $studentData) . ')');
        }
        catch (\Exception $ex) {
            print_r($ex->getMessage());exit;
            \Yii::error('Student Create Ref. Number Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public function processStudentDelete($studentData)
    {
        if (empty($studentData)) {
            return FALSE;
        }

        foreach ($studentData as $id) {
            try {
                self::deleteSingle($id);
            }
            catch (\Exception $ex) {
                $this->jobError = 'Student Delete sqs error : ' . $ex->getMessage();
                \Yii::error($this->jobError);
                $this->updateFailedSqsStudent($id);
                continue;
            }
        }

        return TRUE;
    }
    
    public static function deleteSingle($id)
    {
        $model = \common\models\Student::findById($id,
                ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                
                $childStudentModel = Student::findByParentChildId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($childStudentModel)){
                    $childStudentModel->parent_child_id = NULL;
                    $childStudentModel->save(true, ['parent_child_id']);
                }

                //Detele student from Student Parent Child
                $parentChildModel = StudentParentChild::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($parentChildModel)){
                    if(!empty($parentChildModel->parent_id) && empty($parentChildModel->child_id)){
                        \common\models\StudentParentChild::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
                    }
                }

                //Detele student from Student Profile
                $profileModel = StudentProfile::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($profileModel)){
                    \common\models\StudentProfile::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
                }
                
                //Detele student from Student Profile
                $apiLog = ApiLog::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($apiLog)){
                    \common\models\ApiLog::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
                }
                
                $dummyData = $model->getAllStudentChildData($model);
                
                if(!empty($dummyData['studentModified'])){
                    $modified = max($dummyData['studentModified']);
                }
                else{
                    $modified = $model->modified_on;
                }
                // save data in deleted_paid_student table
                $deletedStudent = new \common\models\LogStudentDelete;
                $deletedStudent->name = $model->name;
                $deletedStudent->email = $model->email;
                $deletedStudent->mobile_no = $model->mobile_no;
                $deletedStudent->academic_year_code = $model->academic_year_code;
                $deletedStudent->stream_code = $model->stream_code;
                $deletedStudent->block_code =$model->block_code;
                $deletedStudent->course_code = $model->course_code;
                $deletedStudent->master_name = $model->master_name;
                $deletedStudent->data = \yii\helpers\Json::encode($dummyData); // json encode them
                $deletedStudent->created_by = 1; // json encode them
                $deletedStudent->registration_date = date('Y-m-d',$model->created_on);
                $deletedStudent->last_modified_date = date('Y-m-d',$modified);
                $deletedStudent->save();
                if($model->delete()){
                    $transaction->commit();
                }
               
                
            } catch (Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        
    }


    public function updateProcessedSqsStudent($id)
    {
        Student::updateAll(['is_processed' => self::IS_PROCESSED], 'id=:id', [':id' => $id]);
    }

    public function updateFailedSqsStudent($id)
    {
        Student::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id=:id', [':id' => $id]);
    }

    public static function generateReferenceNumberAndSendEmail($studentId)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            return false;
        }

        if ($studentModel->stream_code < Stream::STREAM_3CODE) {
            Student::generateReferenceNumber($studentModel->id);
        }
        else {
            if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_NO) {
                Student::generateReferenceNumber($studentModel->id);
            }
        }

        // Send Confirmation Payment Email
        Yii::$app->email->sendPaymentSuccessEmail($studentModel->id);
        return true;
    }

    /**
     * Validate date of birth of student with the specified parameters.
     * @param type $params
     * @throws \components\exceptions\AppException
     */
    public static function ValidateDateOfBirth($params)
    {
        if (empty($params)) {
            throw new \components\exceptions\AppException('Invalid Parameters');
        }
        if (empty($params['dob'])) {
            throw new \components\exceptions\AppException('Empty DOB');
        }
        if (empty($params['streamCode'])) {
            throw new \components\exceptions\AppException('Stream Code is empty');
        }
        if (empty($params['blockCode'])) {
            throw new \components\exceptions\AppException('Block Code is empty');
        }
        if (empty($params['courseCode'])) {
            throw new \components\exceptions\AppException('Course Code is empty');
        }
        if (empty($params['academicYearCode'])) {
            throw new \components\exceptions\AppException('Academic Year is empty');
        }
        $dob = date('Y-m-d', strtotime($params['dob']));
        
        if($params['streamCode'] < Stream::STREAM_5CODE){
            if($params['courseCode'] == Course::SECONDARY){
                $maxDate = '31-07-'. ($params['academicYearCode'] - 14); 
                if($params['streamCode'] == Stream::STREAM_1CODE && $params['blockCode'] == Block::STREAM_1BLOCK_2_CODE){
                    $maxDate = '31-01-'. ($params['academicYearCode'] - 13);
                }
            }else{
                $maxDate = '31-07-'. ($params['academicYearCode'] - 15);
                if($params['streamCode'] == Stream::STREAM_1CODE && $params['blockCode'] == Block::STREAM_1BLOCK_2_CODE){
                    $maxDate = '31-01-'. ($params['academicYearCode'] - 14);
                }
            }
        }else{
            if($params['courseCode'] == Course::OBE_LEVEL_A){
                $maxDate = '31-03-'. ($params['academicYearCode'] - 7); 
            }elseif($params['courseCode'] == Course::OBE_LEVEL_B){
                $maxDate = '31-03-'. ($params['academicYearCode'] - 9);
            }elseif($params['courseCode'] == Course::OBE_LEVEL_C){
                $maxDate = '31-03-'. ($params['academicYearCode'] - 12);
            }

            //new changes for obe registration
            // if($params['courseCode'] == Course::OBE_LEVEL_A){
            //     $maxDate = '31-03-'. ($params['academicYearCode'] - 14); 
            // }elseif($params['courseCode'] == Course::OBE_LEVEL_B){
            //     $maxDate = '31-03-'. ($params['academicYearCode'] - 14);
            // }elseif($params['courseCode'] == Course::OBE_LEVEL_C){
            //     $maxDate = '31-03-'. ($params['academicYearCode'] - 14);
            // }
        }
        
        $maxDate = date('Y-m-d', strtotime($maxDate));
        
        if ($dob > $maxDate) {
            $maxDate = date('d-m-Y', strtotime($maxDate));
            throw new \components\exceptions\AppException("Date of birth can not be greater than . {$maxDate}", 501);
        }
    }

    /**
     * Register student with specified Data and send Email.
     * @param type $studentData
     * @return int
     */
    public static function registerStudent($studentData)
    {
        if (empty($studentData) || empty($studentData['streamCode']) || empty($studentData['blockCode']) || empty($studentData['courseCode']) || empty($studentData['email']) || empty($studentData['mobile'])) {
            return 0;
        }
        $studentModel = self::findByUsername($studentData['email']);
        if (!empty($studentModel)) {
            return 1;
        }

        // clearing double spaces
        $studentData['name'] = preg_replace('/[ ]{2,}/',' ',$studentData['name']);
        $studentData['fname'] = preg_replace('/[ ]{2,}/',' ',$studentData['fname']);
        $studentData['mname'] = preg_replace('/[ ]{2,}/',' ',$studentData['mname']);
        
        $nameParams = [
            'name' => strtolower($studentData['name']),
            'motherName' => strtolower($studentData['mname']),
            'fatherName' => strtolower($studentData['fname']),
            'dob' => date('Y-m-d', strtotime($studentData['dob'])),
            'gender' => strtolower($studentData['gender']),
        ];
        $result = self::checkUniqueStudent($studentData['courseCode'], $nameParams);
        
        self::ValidateDateOfBirth([
            'dob' => $studentData['dob'],
            'streamCode' => $studentData['streamCode'],
            'blockCode' => $studentData['blockCode'],
            'courseCode' => $studentData['courseCode'],
            'academicYearCode' => $studentData['academicYearCode']
        ]);

        if ($result === true) {
            return 3;
        }

        $studentModel = new Student();
        $studentProfileModel = new StudentProfile();
        $studentModel->stream_code = $studentData['streamCode'];
        $studentModel->block_code = $studentData['blockCode'];
        $studentModel->course_code = $studentData['courseCode'];
        $studentModel->existing_learner = $studentData['existingLearner'];
        $studentModel->enrollment_no = !empty($studentData['enrollmentNo']) ? $studentData['enrollmentNo'] : NULL;
        $studentModel->reference_no = !empty($studentData['referenceNo']) ? $studentData['referenceNo'] : NULL;
        $studentModel->identity_type = $studentData['identityType'];
        $studentModel->identity_no = $studentData['identityNo'];
        $studentModel->is_nepia = !empty($studentData['isNepia']) ? $studentData['isNepia'] : 0;
        $studentModel->is_special_category = !empty($studentData['isSpecialCategory']) ? $studentData['isSpecialCategory'] : 0;
        $studentModel->command_id = !empty($studentData['commandId']) ? $studentData['commandId'] : 0;
        $studentModel->other_docname = !empty($studentData['otherIdentityName']) ? $studentData['otherIdentityName'] : NULL;
        $studentModel->name = $studentData['name'];
        $studentModel->father_name = $studentData['fname'];
        $studentModel->mother_name = $studentData['mname'];
        $studentModel->date_of_birth = date('Y-m-d', strtotime($studentData['dob']));
        $studentModel->gender = $studentData['gender'];
        $studentModel->email = $studentData['email'];
        $studentModel->mobile_no = $studentData['mobile'];
        $studentModel->same_as_permanent_address = !empty($studentData['sameAsPermanentAddress']) ? $studentData['sameAsPermanentAddress'] : 0;
        $studentModel->persuing_pilot_licence = !empty($studentData['persuingPilotLicence']) ? $studentData['persuingPilotLicence'] : 0;
        $studentModel->is_toc = !empty($studentData['isToc']) ? $studentData['isToc'] : 0;
        $studentProfileModel->is_books_sent = !empty($studentData['isBooksSent']) ? $studentData['isBooksSent'] : 0; // moved to student_profile
        $studentModel->is_army_ward = !empty($studentData['isArmyWard']) ? $studentData['isArmyWard'] : 0;
        $studentModel->is_email_verified = !empty($studentData['emailVerified']) ? $studentData['emailVerified'] : 0;
        $studentModel->is_mobile_verified = !empty($studentData['mobileVerified']) ? $studentData['mobileVerified'] : 0;
        $studentModel->is_active = 1;
        $studentModel->is_deleted = 0;
        $studentModel->is_ftl = 1;
        $studentModel->form_step = $studentModel->existing_learner == self::IS_EXISTING_LEARNER_YES ? 5 : 0;
        $password = Yii::$app->security->generateRandomString(8);
        $studentModel->setPassword($password);
        $studentModel->academic_year_code = !empty($studentData['academicYearCode']) ? $studentData['academicYearCode'] : \common\models\AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
        $studentModel->study_center_id = !empty($studentData['studyCenterId']) ? $studentData['studyCenterId'] : NULL;
        $studentModel->regional_code = !empty($studentData['regionalCode']) ? $studentData['regionalCode'] : NULL;
        $studentModel->ip_address = \components\Helper::GetUserIp();
        $studentModel->device_type = \common\models\StudentActivity::getDeviceType();
        $studentModel->pay_status = $studentModel->existing_learner == self::IS_EXISTING_LEARNER_YES ? self::PAY_STATUS_PAID : self::PAY_STATUS_UNPAID;
        $studentModel->application_status = $studentModel->existing_learner == self::IS_EXISTING_LEARNER_YES ? self::APPLICATION_STATUS_APPROVED : self::APPLICATION_STATUS_PENDING;
        $studentModel->master_name = \components\Helper::convertParamsToString($nameParams);
        if ($studentModel->existing_learner == self::IS_EXISTING_LEARNER_YES) {
            $existingStudent = ExistingStudent::findByEnrollmentNo($studentModel->enrollment_no);
            if (!empty($existingStudent)) {
                if ($existingStudent['TOT_RES'] == 'RW') {
                    $studentModel->is_result = self::IS_RESULT_BLOCKED_YES;
                }
                else if ($existingStudent['TOT_RES'] == 'PS') {
                    $studentModel->is_result = self::IS_RESULT_PASS;
                }
                else if ($existingStudent['TOT_RES'] == 'IM') {
                    $studentModel->is_result = self::IS_RESULT_PASS;
                }
                else if ($existingStudent['TOT_RES'] == 'AD') {
                    $studentModel->is_result = self::IS_RESULT_PASS;
                }
                else {
                    $studentModel->is_result = self::IS_RESULT_BLOCKED_NO;
                }
            }
        }
        if(!empty($studentData['stateCode'])){
            $stateModel = location\State::findByCode($studentData['stateCode']);
            if(!empty($stateModel) && $stateModel['country_code'] != location\Country::INDIA_COUNTRY){
                $studentModel->admission_type = self::ADMISSION_TYPE_FOREIGN;
            }
        }

        if ($studentModel->save()) {
            if ($studentModel->existing_learner == self::IS_EXISTING_LEARNER_YES) {
                \frontend\models\RegistrationForm::AddExamSubject($studentModel->enrollment_no);
                \frontend\models\RegistrationForm::AddTocSubject($studentModel->enrollment_no);
                \frontend\models\RegistrationForm::AddTmaSubject($studentModel->enrollment_no);
                \frontend\models\RegistrationForm::AddAddress($studentModel->enrollment_no);
            }
            Yii::$app->email->sendRegistrationSuccessEmail($studentModel->id, $password);
            // Yii::$app->student->login($studentModel, 3600 * 60 * 60);
            $loginModel = new \frontend\models\LoginForm();
            $loginModel->loginWithStudentModel($studentModel);
            StudentAddress::addPermanentAddress($studentModel->id, $studentData['stateCode']);
        }

        return 2;
    }

    /**
     * Check Unique student by Name, Mother's Name, Father's Name, Gender, and Date of birth. 
     * @param type $params
     * @return boolean
     * @throws \components\exceptions\AppException
     */
    public static function checkUniqueStudent($courseCode, $params = [], $studentId = null)
    {
        if (empty($params)) {
            return false;
        }

        $newStudentDataString = \components\Helper::convertParamsToString($params);
        if(empty($studentId)){
            return self::findByMasterName($newStudentDataString, [
            'courseCode' => $courseCode,
            'existOnly' => true,
            'isDeleted' => false,
            ]);
        }else{
            return self::findByMasterName($newStudentDataString, [
            'courseCode' => $courseCode,
            'existOnly' => true,
            'notInIds' => $studentId,
            'isDeleted' => false,
            ]);
        }
    }

    /**
     * Set part_admission flag after payment if no. subject are <= 4
     * @param type $studentId
     * @return boolean
     */
    public static function setPartAdmission($studentId)
    {

        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel) || $studentModel->part_admission == Student::IS_PART_ADMISSION_YES) {
            return FALSE;
        }

        $studentSubjectCount = StudentSubject::findByStudentId($studentId, [
                    'resultCount' => ModelCache::RETURN_ALL,
                    'countOnly' => true
        ]);

        if ($studentSubjectCount > Student::PART_ADMISSION_SUBJECT_COUNT) {
            return FALSE;
        }

        try {

            $studentModel->part_admission = Student::IS_PART_ADMISSION_YES;
            $studentModel->save(true, ['part_admission']);
        }
        catch (\Exception $ex) {
            return FALSE;
        }

        return TRUE;
    }

    public static function checkUnpaidShortFee($studentId)
    {
        $shortFeeStatus = StudentFee::findByStudentId($studentId, [
                    'module' => StudentFee::MODULE_SHORT_FEE,
                    'payStatus' => 0
        ]);

        if (empty($shortFeeStatus)) {
            return true;
        }

        return false;
    }

    public static function getAllTransactions($studentId)
    {
        $StudentPaidFees = Transaction::findByStudentId($studentId, [
                    'resultCount' => ModelCache::RETURN_ALL,
                    'payStatus' => [Transaction::TYPE_STATUS_PAID, Transaction::TYPE_STATUS_FAILED]
        ]);
        return $StudentPaidFees;
    }

    public static function rejectAdmission($studentId, $studentModel = null)
    {
        if(!empty($studentModel) && $studentModel->id == $studentId){
            $model = $studentModel;
        } else {
            $model = self::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        }
        $studyCenterId = $model->study_center_id;

        try {

            $model->enrollment_no = NULL;
            $model->application_status = Student::APPLICATION_PERMANENTLY_REJECTED;
            if (
                $model->stream_code !== Stream::STREAM_1CODE 
                && $model->stream_code !== Stream::STREAM_2CODE 
                && $model->stream_code !== Stream::STREAM_5CODE
            ) {
                $model->study_center_id = NULL;
            }

            if ($model->save(TRUE, ['enrollment_no', 'application_status', ['study_center_id']])) {

                if (
                    $model->stream_code !== Stream::STREAM_1CODE 
                    && $model->stream_code !== Stream::STREAM_2CODE 
                    && $model->stream_code !== Stream::STREAM_5CODE
                ) {
                    self::rejectOnDemandAdmission($model->id);
                } else {

                    $updateAttr['seats_consumed'] = new \yii\db\Expression('seats_consumed-1');
                    $studentStudyCenter = StudentStudyCenter::findByStudentId($model->id, ['studyCenterId' => $studyCenterId]);
                    if ($studentStudyCenter !== NULL && $studentStudyCenter['perference'] == 1) {
                        $updateAttr['preference1'] = new \yii\db\Expression('preference1+1');
                    }

                    StudyCenterSeat::updateAll($updateAttr, 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYearCode', [
                        ':studyCenterId' => $studyCenterId,
                        ':streamCode' => $model->stream_code,
                        ':blockCode' => $model->block_code,
                        ':academicYearCode' => $model->academic_year_code
                    ]);
                }
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }

    public static function rejectOnDemandAdmission($studentId)
    {
        try {

            $examOnDemandModel = ExamOnDemand::findByStudentId($studentId, [
                        'resultCount' => ModelCache::RETURN_ALL,
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($examOnDemandModel !== NULL) {
                foreach ($examOnDemandModel as $examOnDemand) {

                    // Remove Allocated Seat
                    $examCalParams = [
                        'date' => $examOnDemand->confirm_date,
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                    ];
                    $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($examOnDemand->exam_center_code, $examCalParams);
                    if ($examCenterCalendarModel !== NULL) {
                        $examCenterCalendarModel->seats_consume = ($examCenterCalendarModel->seats_consume > 0) ? new \yii\db\Expression('seats_consume-1') : 0;
                        $examCenterCalendarModel->save(TRUE, ['seats_consume']);
                    }

                    $examOnDemand->confirm_date = NULL;
                    $examOnDemand->save(TRUE, ['confirm_date']);
                }
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }

    public static function isOndemandEligible($studentId)
    {
        $studentModel = self::findById($studentId);
        
        // Special Condition for NTA student
        // Remove it after NTA Date bookings are over.
//        if($studentModel['is_nta'] && in_array($studentModel['application_status'], [self::APPLICATION_STATUS_APPROVED, self::APPLICATION_STATUS_PROVISIONAL_APPROVED])){
//            return true;
//        }else{
//            return false;
//        }
        
        // Temporarily added for str1, blk 1 , 2020
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
      //  print_r($activeAcademicYear);exit;
        if($studentModel['stream_code'] == Stream::STREAM_1CODE && $studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] == Block::STREAM_1BLOCK_1_CODE){
            return false;
        }
        
        if($studentModel['stream_code'] == Stream::STREAM_1CODE && $studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] == Block::STREAM_1BLOCK_2_CODE){
            return false;
        }
        // Temporarily added end
        
        if ($studentModel['is_result'] == Student::IS_RESULT_BLOCKED_YES) {
            return false;
        }
        
        if ($studentModel['is_result'] == Student::IS_RESULT_ONDEMAND_BLOCKED) {
            return false;
        }
        if ($studentModel['stream_code']  == Stream::STREAM_5CODE) {
            return false;
        }
        if ($studentModel['application_status'] == self::APPLICATION_PERMANENTLY_REJECTED || $studentModel['application_status'] == self::APPLICATION_STATUS_REJECTED) {
            return false;
        }
        if ($studentModel['existing_learner'] == self::IS_EXISTING_LEARNER_YES) {
            return true;
        }
        if (\yii\helpers\ArrayHelper::isIn($studentModel['stream_code'], [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            return true;
        }
        
        // Temporariy added for RW Result Declared students
//        if ($studentModel['is_exam_fee'] == Student::EXAM_FEE_WO_LATE) {
//            return false;
//        }
        
        elseif (self::isEligibleForExam($studentId)) {
            return true;
        }
        return false;
    }

    public static function isHallTicketEligible($studentId)
    {
        $isExamOnDemand = ExamOnDemand::findByStudentId($studentId, [
                    'resultCount' => ModelCache::RETURN_ALL,
                    'confirmDateIsNotNull' => true,
                    'existOnly' => true
        ]);
        if ($isExamOnDemand) {
            return true;
        }
        return false;
    }

    /**
     * student count for PCP in ai login
     * @param type $params
     * @return type
     */
    public static function getCountForStudyCentre($params = [])
    { 
        $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        $activeBlock = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
        if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
                $blockCode = Block::STREAM_1BLOCK_1_CODE;
        }else{
             $blockCode = Block::STREAM_1BLOCK_2_CODE;
             $academicYearCode = $academicYearCode - 1;
        }
        $queryParams  = [
            'selectCols' => ['count(student.id) AS total'],
            'academicYearCode' => $academicYearCode,
            'blockCode' => $blockCode,
            'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
        ]; 

        $record = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        if(!empty($record)){
            return $record['total'];
        }else{
            return 0;
        }
    }

    public static function getStudentsCountForPcp($params = [])
    {
        $academicYearModel = \common\models\AcademicYear::findOngoingAcademicYear();
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        if($activeBlock == Block::BLOCK_1CODE){
            $academicYearCode = $academicYearModel['code'] - 1;
            $blockCode = Block::BLOCK_2CODE;
        }else{
            $academicYearCode = $academicYearModel['code'];
            $blockCode = Block::BLOCK_1CODE;
        }
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("study_center.id study_center_id, student.academic_year_code, study_center.code study_center_code, student.course_code, student.medium_code, student.block_code, (CASE WHEN student.course_code = " . Course::SECONDARY . " THEN 'Secondary' WHEN student.course_code = " . Course::SENIOR_SECONDARY . " THEN 'Sr Secondary' END) course, subject.code subject_code, subject.name, COUNT(student_subject.student_id) Totalstudents ")],
            'payStatus' => Student::PAY_STATUS_PAID,
            'isNotNullRefNumber' => TRUE,
            'notExistingLearner' => TRUE,
            'blockCode' => $blockCode,
            'academicYearCode' => $academicYearCode,
            'joinMedium' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinStudentSubject' => 'innerJoin',
            'joinSubject' => 'innerJoin',
            'groupBy' => "study_center.code, (CASE WHEN student.course_code = " . Course::SECONDARY . " THEN 'Secondary' WHEN student.course_code = " . Course::SENIOR_SECONDARY . " THEN 'Sr Secondary' END), subject.code, subject.name ",
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'student.course_code' => SORT_ASC,
                'subject.code' => SORT_ASC
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    
     public static function getMappedStudentsCountForPcp($params = [])
    {
        $academicYearModel = \common\models\AcademicYear::findOngoingAcademicYear();
        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        if($activeBlock == Block::BLOCK_1CODE){
            $academicYearCode = $academicYearModel['code'] - 1;
            $blockCode = Block::BLOCK_2CODE;
        }else{
            $academicYearCode = $academicYearModel['code'];
            $blockCode = Block::BLOCK_1CODE;
        }
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("study_center.id study_center_id, "
                    . "student.academic_year_code, study_center.code study_center_code, student.course_code, "
                    . "student.medium_code, student.block_code,"
                    . " (CASE WHEN student.course_code = " . Course::SECONDARY . " THEN 'Secondary' WHEN student.course_code = " . Course::SENIOR_SECONDARY . " THEN 'Sr Secondary' END) course,"
                    . " subject.code subject_code, subject.name, COUNT(student_subject.student_id) Totalstudents ")],
            'payStatus' => Student::PAY_STATUS_PAID,
            'isNotNullRefNumber' => TRUE,
            'notExistingLearner' => TRUE,
            'blockCode' => $blockCode,
            'academicYearCode' => $academicYearCode,
            'joinMedium' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinStudentSubject' => 'innerJoin',
            'joinSubject' => 'innerJoin',
            'groupBy' => "study_center.code, (CASE WHEN student.course_code = " . Course::SECONDARY . " THEN 'Secondary' WHEN student.course_code = " . Course::SENIOR_SECONDARY . " THEN 'Sr Secondary' END), subject.code, subject.name ",
           // 'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'student.course_code' => SORT_ASC,
                'subject.code' => SORT_ASC
            ],
        ];
//        $p = \yii\helpers\ArrayHelper::merge($queryParams, $params);
//        print_r($p);exit;
        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    /**
     * 
     * @param type $params
     * @return type
     */
    public static function getStudentsIdsForPcp($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("distinct student.id, concat(student.enrollment_no,'-',student.name) as name ")],
            'payStatus' => Student::PAY_STATUS_PAID,
            'isNotNullRefNumber' => TRUE,
            'notExistingLearner' => TRUE,
            //'academicYearCode' => AcademicYear::ACADEMIC_YEAR_2018,
            //'streamCode' => Stream::STREAM_1CODE,
            //'inBlockCode' => [Block::BLOCK_1CODE, Block::BLOCK_2CODE],
            //'joinMedium' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinStudentSubject' => 'innerJoin',
            'joinSubject' => 'innerJoin',
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'student.enrollment_no' => SORT_ASC
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function isTmaEligible($studentId)
    {
        $studentModel = self::findById($studentId);
        
        if(in_array($studentModel['stream_code'], [Stream::STREAM_2CODE, Stream::STREAM_3CODE, Stream::STREAM_4CODE, Stream::STREAM_5CODE])){
            return false;
        }
        
        if(!in_array($studentModel['application_status'], [self::APPLICATION_STATUS_APPROVED, self::APPLICATION_STATUS_PROVISIONAL_APPROVED])){
            return false;
        }
        
        if (!self::isEligibleForTma($studentModel['id'])) {
            return false;
        }
        
        if ($studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_YES) {
            $result = substr($studentModel['enrollment_no'], 0, 2);
            if ($result == "92" || $result == "93") {
                return false;
            }
            return true;
        }
        if ($studentModel['stream_code'] == Stream::STREAM_1CODE) {
            return true;
        }
        return false;
    }

    public static function isEligibleForNextCourse($studentId)
    {
        $data = [
            'status' => false,
            'message' => '',
        ];
        
        if(empty($studentId)){
            return $data;
        }
        
        $studentModel = self::findById($studentId,[
            'selectCols' => ['application_status', 'is_result', 'course_code','date_of_birth', 'x_passing_year','x_passing_month']
        ]);

        if($studentModel['course_code'] == Course::SENIOR_SECONDARY){
            $data['message'] = 'You are not allowed to perform this action as you are already registered in Sr. Secondary';
        }
        
//        if($studentModel['course_code'] == Course::SECONDARY && ($studentModel['x_passing_year'] == null || $studentModel['x_passing_year'] == '' || $studentModel['x_passing_month'] == null || $studentModel['x_passing_month'] == '')){
//            $data['message'] = 'You are not allowed to perform this action as your X passing year and month is not updated';
//        }
        
        if (!in_array($studentModel['application_status'], [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                $data['message'] = 'You are not allowed to perform this action. Your application is not approved';
        }
        if (!in_array($studentModel['is_result'], [
                    Student::IS_RESULT_PASS,
                    Student::IS_RESULT_PASS_ATTEMPTED,
                ])) {
            $data['message'] = 'Your are not allowed to perform this action. Your result status is not passed.';
        }
        
        if(!self::checkAgeValidation($studentModel['course_code'],$studentModel['date_of_birth'])){
            $data['message'] = 'Under age for Course Upgradation';
        }
        
        $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentId,[
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'type' => StudentParentChild::TYPE_UPGRADE_STUDENT,
        ]);
        
        if(empty($studentParentChild) && empty($data['message'])){
            $data['status'] = true;
        }
        
        if(!empty($studentParentChild) && !empty($studentParentChild['child_id'])){
            $data['message'] = 'Your are not allowed to perform this action. You are already registered for next course.';
        }
        
        if ($data['status'] == false && empty($data['message'])) {
            $data['status'] = true;
        }
        return $data;
    }
    
    
//    public static function checkNextCourse($studentId){
//         //process to get the last child
//        $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentId,[
//            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
//        ]);
//        
//        if(!empty($studentParentChild) && empty($studentParentChild['child_id'])){
//            return $studentParentChild;
//            
//        }else if(empty($studentParentChild)){
//            return ['isStudentId' => true];
//        }
//        return self::getLastStudentParentChild($studentParentChild['child_id']);
//    }
    
//    public static function isEligibleForSrSecondary($studentId)
//    {
//        if(empty($studentId)){
//            return [
//                'status' => false,
//                'message' => '',
//            ];
//        }
//        
//        $studentModel = self::findById($studentId);
//        $data = [
//            'status' => false,
//            'message' => '',
//        ];
//
//        $lastStudentParentChild = self::getLastStudentParentChild($studentId);
//        
//        if ((isset($lastStudentParentChild['isStudentId']) && $lastStudentParentChild['isStudentId'] == true && $studentModel['course_code'] != \common\models\Course::SECONDARY) 
//        || ($lastStudentParentChild->student->course_code != \common\models\Course::SECONDARY)) {
//            $data['message'] = 'You are not allowed to perform this action. You are already registered in Senior Secondary';
//        }
//
//        //if student doing level change for first time
//        if(isset($lastStudentParentChild['isStudentId']) && ($lastStudentParentChild['isStudentId'] == true) && ($studentModel['course_code'] != \common\models\Course::SECONDARY)){
//            if (!in_array($studentModel['application_status'], [
//                        Student::APPLICATION_STATUS_APPROVED,
//                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
//                $data['message'] = 'You are not allowed to perform this action. Your application is not approved';
//            }
//            if (!in_array($studentModel['is_result'], [
//                        Student::IS_RESULT_PASS,
//                        Student::IS_RESULT_PASS_ATTEMPTED,
//                    ])) {
//                $data['message'] = 'Your are not allowed to perform this action. Your result status is not passed.';
//            }
//        }  
//        else{
//            if (!in_array($lastStudentParentChild->student->application_status, [
//                Student::APPLICATION_STATUS_APPROVED,
//                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
//                $data['message'] = 'You are not allowed to perform this action. Your application is not approved';
//            }
//            if (!in_array($lastStudentParentChild->student->is_result, [
//                        Student::IS_RESULT_PASS,
//                        Student::IS_RESULT_PASS_ATTEMPTED,
//                    ])) {
//                $data['message'] = 'Your are not allowed to perform this action. Your result status is not passed.';
//            }
//        }
//        if ($data['status'] == false && empty($data['message'])) {
//            $data['status'] = true;
//        }
//        return $data;
//    }
//    
//    public static function isEligibleForLevelChange($studentId)
//    {
//        if(empty($studentId)){
//            return [
//                'status' => false,
//                'message' => '',
//            ];
//        }
//        
//        $studentModel = self::findById($studentId);
//        $data = [
//            'status' => false,
//            'message' => '',
//        ];
//
//        //get last child
//        $lastStudentParentChild = self::getLastStudentParentChild($studentId);
//
//        //if student doing level change for first time
//        if(isset($lastStudentParentChild['isStudentId']) && ($lastStudentParentChild['isStudentId'] == true)){
//            
//            if (!in_array($studentModel['application_status'], [
//                Student::APPLICATION_STATUS_APPROVED,
//                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
//                $data['message'] = 'You are not allowed to perform this action. Your application is not approved';
//            }
//            if (!in_array($studentModel['is_result'], [
//                        Student::IS_RESULT_PASS,
//                        Student::IS_RESULT_PASS_ATTEMPTED,
//                    ])) {
//                $data['message'] = 'Your are not allowed to perform this action. Your result status is not passed.';
//            }
//        }else{
//            if (!in_array($lastStudentParentChild->student->application_status, [
//                Student::APPLICATION_STATUS_APPROVED,
//                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
//                $data['message'] = 'You are not allowed to perform this action. Your application is not approved';
//            }
//            if (!in_array($lastStudentParentChild->student->is_result, [
//                        Student::IS_RESULT_PASS,
//                        Student::IS_RESULT_PASS_ATTEMPTED,
//                    ])) {
//                $data['message'] = 'Your are not allowed to perform this action. Your result status is not passed.';
//            }
//        }
//        
//        if ($data['status'] == false && empty($data['message'])) {
//            if(!empty($lastStudentParentChild->student)){
//                $studentModel = $lastStudentParentChild->student;
//            }
//            if(self::checkAgeValidation($studentModel)){
//                $data['status'] = true;
//            }else{
//                $data['message'] = 'Under age for Course Upgradation';
//            }
//        }
//
//        return $data;
//    }

    public static function checkAgeValidation($courseCode, $studentDob)
    {
        $nextCourse = self::getNextCourse()[$courseCode];
        
        $dob = new DateTime($studentDob);

        if($nextCourse == Course::SECONDARY || $nextCourse == Course::SENIOR_SECONDARY){
            $activeBlock = Block::getActiveBlockDate(Stream::STREAM_1CODE);
            if($activeBlock['block_code'] == Block::STREAM_1BLOCK_1_CODE){
                $limit = '31-07-'. date("Y"); 
            }
            if($activeBlock['block_code'] == Block::STREAM_1BLOCK_2_CODE){
                $limit = '31-01-'. date("Y");
            }
        }else{
            $limit = "31-03-". date("Y");
        }

        $now = new DateTime($limit);
        $difference = $now->diff($dob);
        $age = $difference->y;

        if($nextCourse == Course::OBE_LEVEL_B AND $age >= 9){
            return true;
        }
        if($nextCourse == Course::OBE_LEVEL_C AND $age >= 12){
            return true;
        }
        if($nextCourse == Course::SECONDARY &&  $activeBlock['block_code'] == Block::STREAM_1BLOCK_1_CODE && $age >= 14){
            return true;
        }
        if($nextCourse == Course::SECONDARY &&  $activeBlock['block_code'] == Block::STREAM_1BLOCK_2_CODE && $age >= 13){
            return true;
        }
        if($nextCourse == Course::SENIOR_SECONDARY &&  $activeBlock['block_code'] == Block::STREAM_1BLOCK_1_CODE && $age >= 15){
            return true;
        }
        if($nextCourse == Course::SENIOR_SECONDARY &&  $activeBlock['block_code'] == Block::STREAM_1BLOCK_2_CODE && $age >= 14){
            return true;
        }    
        return false;
    }

//    public static function checkForNextLevelCourseName($studentId){
//
//        $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentId,[
//            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
//        ]);
//
//        if(!empty($studentParentChild) && empty($studentParentChild['child_id'])){
//            $courseCode = $studentParentChild->student->courseCode->code;
//            return self::getNextObeCourse($courseCode);
//        }else if(empty($studentParentChild)){
//            $studentModel = self::findById($studentId);
//            $courseCode = $studentModel['course_code'];
//            return self::getNextObeCourse($courseCode);
//        }
//        return self::checkForNextLevelCourseName($studentParentChild['child_id']);
//    }
//    
//    public static function getNextObeCourse($courseCode, $params = [])
//    {
//        if($courseCode == Course::OBE_LEVEL_A){
//            return Course::OBE_LEVEL_B;
//        }elseif($courseCode == Course::OBE_LEVEL_B){
//            return Course::OBE_LEVEL_C;
//        }elseif($courseCode == Course::OBE_LEVEL_C){
//            return Course::SECONDARY;
//        }
//    }
    
    public static function getNextCourse()
    {
       return[
           Course::OBE_LEVEL_A => Course::OBE_LEVEL_B,
           Course::OBE_LEVEL_B => Course::OBE_LEVEL_C,
           Course::OBE_LEVEL_C => Course::SECONDARY,
           Course::SECONDARY => Course::SENIOR_SECONDARY,
       ];
    }

//    public static function getLastStudentParentChild($studentId){
//
//        //process to get the last child
//        $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentId,[
//            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
//        ]);
//        
//        if(!empty($studentParentChild) && empty($studentParentChild['child_id'])){
//            return $studentParentChild;
//            
//        }else if(empty($studentParentChild)){
//            return ['isStudentId' => true];
//        }
//        return self::getLastStudentParentChild($studentParentChild['child_id']);
//    }

    public static function isChangeAllowed($studentId)
    {
        $studentModel = self::findById($studentId);
        $data = [
            'status' => false,
            'message' => '',
        ];
        if ($studentModel['stream_code'] == Stream::STREAM_2CODE) {
            return $data;
        }
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($studentModel['stream_code']);
        $activeBlock = Block::getActiveBlock($studentModel['stream_code']);
        if (empty($activeAcademicYear) || empty($activeBlock)) {
            return $data;
        }
        if ($studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] == $activeBlock) {
            $data['message'] = 'You are not allowed to change block.';
        }
        if ($studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_YES) {
            $data['message'] = 'You are not allowed to change block.';
        }
        if (in_array($studentModel['application_status'], [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_REJECTED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            $data['message'] = 'You are not allowed to change block.';
        }
        if ($data['status'] == false && empty($data['message'])) {
            $data['status'] = true;
        }
        return $data;
    }

    public static function isStreamChangeAllowed($studentId)
    {
        $studentModel = self::findById($studentId);
        $data = [
            'status' => false,
            'message' => '',
        ];
        if ($studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_YES) {
            $data['message'] = 'You are not allowed to change stream.';
        }
        if (!empty($studentModel['enrollment_no'])) {
            $data['message'] = 'You are not allowed to change stream.';
        }
        if (in_array($studentModel['application_status'], [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_REJECTED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            $data['message'] = 'You are not allowed to change stream.';
        }
//        $isAppliedForStreamChange = StudentEservice::findByStudentId($studentId, [
//                    'eserviceId' => Eservice::CHANGE_STREAM,
//                    'existOnly' => true
//        ]);
//        if ($isAppliedForStreamChange) {
//            $data['message'] = 'You are not allowed to change stream.';
//        }
        if ($data['status'] == false && empty($data['message'])) {
            $data['status'] = true;
        }
        return $data;
    }

    public static function changeStudentData($studentId, $params = [])
    {
        $studentModel = self::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($params['eserviceId'] == Eservice::CHANGE_BLOCK) {
            $studentModel->block_code = $params['updatedDetails'];
            $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
            if (!empty($activeAcademicYear) && $activeAcademicYear != $studentModel->academic_year_code) {
                $studentModel->academic_year_code = $activeAcademicYear;
                $studentModel->reference_no = NULL;
            }

            if ($studentModel->pay_status == self::PAY_STATUS_PAID) {
                $studentModel->reference_no = NULL;
            }

            $studentModel->save(true);

            if ($studentModel->pay_status == self::PAY_STATUS_PAID && empty($studentModel->reference_no)) {
                self::generateReferenceNumber($studentId);
            }
            return true;
        }

        if ($params['eserviceId'] == Eservice::CHANGE_STREAM) {
            $streamCode = $studentModel->stream_code;
            $payStatus = $studentModel->pay_status;
            $studentModel->stream_code = $params['updatedDetails'];
            $blockCode = \common\models\Block::getActiveBlock($studentModel->stream_code);
            if (!empty($blockCode)) {
                $studentModel->block_code = $blockCode;
            }
//            if($streamCode == Stream::STREAM_2CODE && $studentModel->stream_code == Stream::STREAM_1CODE){
//                $studentModel->block_code = Block::STREAM_1BLOCK_1_CODE;
//            }
            
            $studentModel->academic_year_code = AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
            if ($studentModel->pay_status == self::PAY_STATUS_PAID) {
                $studentModel->reference_no = NULL;
            }
            //Subject Screen fields
            $studentModel->is_toc = NULL;
            $studentModel->previous_board = NULL;
            $studentModel->previous_year_of_passing = NULL;
            $studentModel->previous_roll_number = NULL;

            //Exam Center Screen fields
            $studentModel->regional_code = NULL;
            $studentModel->exam_center = NULL;
            $studentModel->exam_center_country = NULL;
            $studentModel->exam_center_state = NULL;
            $studentModel->exam_center_district = NULL;

            //Study Center Screen fields
            $studentModel->study_center_country = NULL;
            $studentModel->study_center_state = NULL;
            $studentModel->study_center_district = NULL;

            //Other Fields
            $studentModel->form_step = 0;
            $studentModel->application_status = self::APPLICATION_STATUS_PENDING;
            $studentModel->pay_status = self::PAY_STATUS_UNPAID;
            $studentModel->registration_date = NULL;
            $studentModel->command_id = 0;
            $studentModel->is_army_ward = 0;
            $studentModel->is_special_category = 0;

            //Delete Subjects and Previous Subjects
            StudentSubject::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
            StudentPreviousSubject::deleteAll('student_id =:studentId', [':studentId' => $studentId]);

            //Delete Study Center
            if ($streamCode <= Stream::STREAM_2CODE) {
                StudentStudyCenter::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
            }

            //Delete Exam Center
            if ($streamCode >= Stream::STREAM_3CODE) {
                ExamOnDemand::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
            }
            if ($payStatus == self::PAY_STATUS_PAID) {
                $studentFeeModel = StudentFee::findByStudentId($studentId, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'module' => StudentFee::MODULE_REGISTRATION
                ]);
                if (!empty($studentFeeModel) && $studentFeeModel->status == StudentFee::STATUS_PAID) {
                    $studentFeeModel->status = 0;
                    $studentFeeModel->save(true, ['status']);
                }
            }
            $studentModel->save(true);
            return true;
        }
    }

    public static function getSpecialCategory($studentModel)
    {
        if (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_SPQEM) {
            return 'SPQEM';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_NEPIA) {
            return 'NEPIA';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_JAIL) {
            return 'JAIL';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_ITI) {
            return 'ITI';
        }
        
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_OBE) {
            return 'OBE';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_ORMAS) {
            return 'ORMAS';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_UN_WOMEN) {
            return 'UN Women';
        }
        elseif (!empty($studentModel->is_special_category) && $studentModel->is_special_category == self::SPECIAL_CATEGORY_DELHI_GOVT) {
            return 'Delhi Govt';
        }
        else {
            return 'GENERAL';
        }
    }

    public static function getSpecialCategoryDropDown($apiCategoriesOnly = false)
    {
        $list = [
            self::SPECIAL_CATEGORY_GENERAL => 'GENERAL',
            self::SPECIAL_CATEGORY_JAIL => 'Jail',
            self::SPECIAL_CATEGORY_NEPIA => 'NEPIA',
            self::SPECIAL_CATEGORY_SPQEM => 'SPQEM',
            self::SPECIAL_CATEGORY_ITI => 'ITI', 
            self::SPECIAL_CATEGORY_OBE => 'OBE',
            self::SPECIAL_CATEGORY_ORMAS => 'ORMAS',
            self::SPECIAL_CATEGORY_UN_WOMEN => 'UN Women',
            self::SPECIAL_CATEGORY_DELHI_GOVT => 'Delhi Govt',
            self::SPECIAL_CATEGORY_SSSLSG => 'SSSLSG',
            self::SPECIAL_CATEGORY_OOSC => 'OOSC',
            self::SPECIAL_CATEGORY_TEJASVINI => 'TEJASVINI',
            self::SPECIAL_CATEGORY_JAMAAT_E_ULEMA => 'JAMAAT-E-ULEMA',
            self::SPECIAL_CATEGORY_PLAN_INDIA => 'PLAN INDIA',
            self::SPECIAL_CATEGORY_CORRECTION_HOME => 'CCI',
            self::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY => 'AGNIVEER - ARMY',
            self::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY => 'AGNIVEER - NAVY',
            self::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE => 'AGNIVEER - AIRFORCE',
            self::SPECIAL_CATEGORY_ITI_ODISHA => 'ITI - ODISHA',
            self::SPECIAL_CATEGORY_JAIN_SHWETAMBER => 'JAIN SHWETAMBER',
            self::SPECIAL_CATEGORY_PM_VIKAS => 'PM-Vikas',
            self::SPECIAL_CATEGORY_LSC => 'LSC'
        ];
        $apiCategories = [
            self::SPECIAL_CATEGORY_PM_VIKAS,
            self::SPECIAL_CATEGORY_LSC
        ];
        if($apiCategoriesOnly){
            $list = array_filter($list, function($key) use($apiCategories) { return in_array($key,$apiCategories);},ARRAY_FILTER_USE_KEY);
        }
        return $list;
    }

    public static function getSelectedSpecialCategoryDropDown()
    {
        return [
            self::SPECIAL_CATEGORY_GENERAL => 'GENERAL',
            self::SPECIAL_CATEGORY_ITI => 'ITI',
            self::SPECIAL_CATEGORY_SPQEM => 'SPQEM',
        ];
    }

    public static function getGenderDropDown()
    {
        return [
            self::GENDER_MALE => 'male',
            self::GENDER_FEMALE => 'female',
            self::GENDER_TRANSGENDER => 'transgender',
        ];
    }

    public static function isAppliedForChange($studentId, $params = [])
    {
        $studentModel = self::findById($studentId);

        if (in_array($studentModel['application_status'], [
                    self::APPLICATION_STATUS_APPROVED,
                    self::APPLICATION_STATUS_PROVISIONAL_APPROVED,
                    self::APPLICATION_STATUS_REJECTED
                ])) {
            return false;
        }

        $studentEserviceModels = StudentEservice::findByStudentId($studentId, [
                    'resultCount' => ModelCache::RETURN_ALL
        ]);
        if (empty($studentEserviceModels)) {
            return false;
        }
        foreach ($studentEserviceModels as $key => $studentEserviceModel) {
            if ($studentEserviceModel['eservice_id'] == Eservice::CHANGE_BLOCK) {
                return true;
            }
        }
        return false;
    }

    /**
     * common id-card function
     * @param type $model
     * @return type
     * @throws \components\exceptions\AppException
     */
    public static function idCard($model)
    {

        if (!$model) {
            throw new \components\exceptions\AppException('Sorry, Invalid request.');
        }

        if ($model->pay_status !== self::PAY_STATUS_PAID ||
                !in_array($model->application_status, [self::APPLICATION_STATUS_APPROVED, self::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }

        $data = [];
        $option['type'] = StudentDocument::PHOTO;
        $data['document']['photo'] = StudentDocument::getStudentPhotoForAttendance($model->id, $option);

        $option['type'] = StudentDocument::SIGNATURE;
        $data['document']['signature'] = StudentDocument::getStudentPhotoForAttendance($model->id, $option);

        if (!empty($model->existing_learner)) {
            $studentEserviceModel = StudentEservice::findByStudentId($model->id, [
                        'requestStatus' => StudentEservice::STATUS_APPROVED,
                        'eserviceId' => Eservice::IDENTITY_CARD
            ]);

            if (empty($studentEserviceModel) || ($data['document']['photo'] == \Yii::$app->params['student.default.photo'])) {
                throw new \components\exceptions\AppException('Sorry, Selected student is existing learner.');
            }
        }

        $subjects = StudentSubject::getStudentSubject($model->id, ['notToc' => true]);
        ksort($subjects);
        $data['subjects'] = $subjects;

        return $data;
    }

    /**
     * common hall-ticket for all user
     * @param type $model
     * @return type
     * @throws \components\exceptions\AppException
     */
    public static function hallTicket($model)
    {
        if (!$model) {
            throw new \components\exceptions\AppException('Sorry, Invalid request.');
        }

        if ($model->pay_status !== self::PAY_STATUS_PAID ||
                !in_array($model->application_status, [self::APPLICATION_STATUS_APPROVED, self::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }

        if (!self::isHallTicketEligible($model->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }

        $option['type'] = StudentDocument::PHOTO;
        $photo = StudentDocument::getStudentPhotoForAttendance($model->id, $option, false);
        if (!\components\Helper::isUrlExist($photo)) {
            throw new \components\exceptions\AppException('Hall ticket cannot be printed as no photo found');
        }

        $queryParams = [];
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['joinStudent'] = 'student';
        $queryParams['joinSubject'] = 'subject';
        $queryParams['joinCourse'] = 'course';
        $queryParams['payStatus'] = self::PAY_STATUS_PAID;
        $queryParams['applicationStatus'] = self::APPLICATION_STATUS_APPROVED;
        $queryParams['enrollmentIsNotNull'] = TRUE;
        $queryParams['orderBy'] = ['exam_on_demand.proposed_date' => SORT_ASC];
        //$queryParams['proposedFromDate'] = date('Y-m-d');
        $queryParams['blockCode'] = ($model->course_code == Course::SECONDARY) ? Block::STREAM_3BLOCK_1_CODE : Block::STREAM_4BLOCK_1_CODE;
        $streamCode = $model->stream_code;
        if ($model->stream_code < Stream::STREAM_3CODE) {
            $streamCode = $model->course_code == Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
        }
        $blockCode = Block::getActiveBlock($streamCode);
       
        if (empty($blockCode)) {
            throw new \components\exceptions\AppException('On demand examination is closed now.', 401);
        }
        $queryParams['blockCode'] = $blockCode;
        $examOnDemandModel = ExamOnDemand::findByStudentId($model->id, $queryParams);
        if (empty($examOnDemandModel)) {
            throw new \components\exceptions\AppException('Hall ticket can not be printed as no on-demand exam details found');
        }

        return [
            'photo' => $photo,
            'onDemand' => $examOnDemandModel
        ];
    }

    public static function practicalHallTicket($model)
    {
        if (!$model) {
            throw new \components\exceptions\AppException('Sorry, Invalid request.');
        }

        if ($model->pay_status !== self::PAY_STATUS_PAID ||
                !in_array($model->application_status, [self::APPLICATION_STATUS_APPROVED, self::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }

        if (!self::isHallTicketEligible($model->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }

        $option['type'] = StudentDocument::PHOTO;
        $photo = StudentDocument::getStudentPhotoForAttendance($model->id, $option, false);
        if (!\components\Helper::isUrlExist($photo)) {
            throw new \components\exceptions\AppException('Hall ticket can not be printed as no photo found');
        }
        $streamCode = $model->stream_code;
        if ($model->stream_code < Stream::STREAM_3CODE) {
            $streamCode = $model->course_code == Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
        }

        $activeBlockDate = Block::getActiveBlockDate($streamCode);
        if (empty($activeBlockDate )) {
            throw new \components\exceptions\AppException('On demand examination is closed now.', 401);
        }
        $queryParams = [
            'joinExamCentrePractical' => true,
            'academicYearCode' => $activeBlockDate['academic_year_code'],
            'blockCode' => $activeBlockDate['block_code'],
            'orderBy' => [
                'practical_date' => SORT_ASC,
                'student_id' => SORT_ASC
            ],
            'isPracticalAssign' => true,
            'resultCount' => ModelCache::RETURN_ALL,
        ];
        
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['joinStudent'] = 'student';
        $queryParams['payStatus'] = self::PAY_STATUS_PAID;
        $queryParams['applicationStatus'] = self::APPLICATION_STATUS_APPROVED;
        $queryParams['enrollmentIsNotNull'] = TRUE;
        $queryParams['orderBy'] = ['exam_on_demand.proposed_date' => SORT_ASC];
        $examOnDemandModel = ExamOnDemand::findByStudentId($model->id, $queryParams);
        if (empty($examOnDemandModel)) {
            throw new \components\exceptions\AppException('Hall ticket can not be printed as no on-demand exam details found');
        }

        return [
            'photo' => $photo,
            'onDemand' => $examOnDemandModel
        ];
    }

    public static function getExamAppearedDropdown()
    {
        return [
            self::IS_RESULT_PASS => 'Not Appeared',
            self::IS_RESULT_ATTEMPTED => 'Appeared',
        ];
    }
    
    public static function getResultDropdown()
    {
        return [
            self::RESULT_DECLARED => 'Declared',
            self::RESULT_NOT_DECLARED => 'Not Declared',
        ];
    }

    public static function isEligibleForExam($studentId, $params = [])
    {
        $studentModel = self::findById($studentId);
        $blockDateModel = BlockDate::findByStreamCode($studentModel['stream_code'], [
                    'blockCode' => $studentModel['block_code'],
                    'academicYearCode' => $studentModel['academic_year_code'],
        ]);

        $currentDate = date('Y-m-d');
        if (empty($blockDateModel)) {
            return false;
        }
        // echo '<pre>'; print_r($blockDateModel);die('ssd');
        if(!empty($params) && $params['publicExam'] == true){
            $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
            if(empty($activeExamBlock)){
                return false;
            }
//            $activeExamBlock['academicYearCode'] = 2024;
//            $activeExamBlock['blockCode'] = 11;
            $yearfrom = substr($blockDateModel['exam_valid_from'], 0, 4);
            $dateMonthfrom = substr($blockDateModel['exam_valid_from'], -5);
            $yearUpto = substr($blockDateModel['exam_valid_upto'], 0, 4);
            $dateMonthUpto = substr($blockDateModel['exam_valid_upto'], -5);
            if($activeExamBlock['academicYearCode'] == $yearUpto){
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE 
                        && $dateMonthUpto == self::APRIL_EXAM_END_DATE){
                    return false;
                }
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_2_CODE 
                        && $dateMonthUpto == self::OCTOBER_EXAM_END_DATE){
                    return false;
                }
            }
            if($activeExamBlock['academicYearCode'] == $yearfrom){
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE 
                        && $dateMonthfrom == self::APRIL_EXAM_START_DATE){
                    return true;
                }
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_2_CODE 
                        && $dateMonthfrom == self::OCTOBER_EXAM_START_DATE){
                    return true;
                }
            }
            // Stream 2 Conditions  
            $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            // if($studentModel['stream_code'] == Stream::STREAM_2CODE && $studentModel['academic_year_code'] == $activeAcademicYear){
            //     return false;
            // }
//            if($studentModel['stream_code'] == Stream::STREAM_1CODE && $studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] != $activeExamBlock['blockCode']){
//                return true;
//            }
            if($studentModel['stream_code'] == Stream::STREAM_1CODE && $studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] == Stream::STREAM1_BLOCK1_CODE){
                return false;
            }
            $examValidFrom = date('Y-m-d', strtotime($blockDateModel['exam_valid_from']));
            $examValidUpto = date('Y-m-d', strtotime($blockDateModel['exam_valid_upto']));
            if ($currentDate >= $examValidFrom && $currentDate <= $examValidUpto) {
                return true;
            }
        }
        
        $OnDemandValidFrom = date('Y-m-d', strtotime($blockDateModel['ondemand_start_date']));
        $OnDemandValidUpto = date('Y-m-d', strtotime($blockDateModel['ondemand_end_date']));
        //echo $OnDemandValidFrom; $OnDemandValidUpto; exit;
        if ($currentDate >= $OnDemandValidFrom && $currentDate <= $OnDemandValidUpto) {
            return true;
        }
        return false;
    }

    public static function isEligibleForExamFa($studentId, $params = [])
    {
        $studentYearBlockStatus = false;
        $studentModel = self::findById($studentId);
        $activeYearCode = (int) AcademicYear::getActiveAcademicYearCode($studentModel['stream_code']);
        $activeBlockCode = Block::getActiveBlock($studentModel['stream_code']);
        $studentYearCode = $studentModel['academic_year_code'];
        $studentBlockCode = $studentModel['block_code'];

        //check applied to pay FA fee only if fa marks are not awarded for that subject
        $faElegibleSubjects = self::getFaFeeEligibleSubjects($studentId);

        if(empty($faElegibleSubjects)){
            return false;
        }

        if ($studentYearCode == ($activeYearCode - 1)) {
            if ($activeBlockCode == Block::BLOCK_2CODE || $studentBlockCode == Block::BLOCK_1CODE) {
                $studentYearBlockStatus = true;
            } else {
                return false;
            }
        }
        
        if ($studentYearCode == ($activeYearCode - 5)) {
            if (($activeBlockCode == Block::BLOCK_1CODE && $studentBlockCode == Block::BLOCK_2CODE)) {
                $studentYearBlockStatus = true;
            } else {
                return false;
            }
            
        }
        if ($studentYearCode > ($activeYearCode - 5) && $studentYearCode <= ($activeYearCode - 2)) {
            $studentYearBlockStatus = true;
        }
        if (!$studentYearBlockStatus) {
            return false;
        }
        
        $blockDateModel = BlockDate::findByStreamCode($studentModel['stream_code'], [
                    // 'blockCode' => (($activeBlockCode == Block::BLOCK_2CODE) ? Block::BLOCK_1CODE : Block::BLOCK_2CODE),
                    'blockCode' => $studentBlockCode,
                    'academicYearCode' => $studentYearCode,
        ]);
        
        $currentDate = date('Y-m-d');
        if (empty($blockDateModel)) {
            return false;
        }
        
        $activePublicExam = false;
        if(!empty($params) && $params['publicExam'] == true){
            $activeExamBlock = \common\models\BlockDate::getActiveFAExamBlock(\common\models\Stream::STREAM_1CODE);
            if(empty($activeExamBlock)){
                return false;
            }
            $yearfrom = substr($blockDateModel['exam_valid_from'], 0, 4);
            $dateMonthfrom = substr($blockDateModel['exam_valid_from'], -5);
            $yearUpto = substr($blockDateModel['exam_valid_upto'], 0, 4);
            $dateMonthUpto = substr($blockDateModel['exam_valid_upto'], -5);
            if($activeExamBlock['academicYearCode'] == $yearUpto){
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE 
                        && $dateMonthUpto == self::APRIL_EXAM_END_DATE){
                    return false;
                }
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_2_CODE 
                        && $dateMonthUpto == self::OCTOBER_EXAM_END_DATE){
                    return false;
                }
            }
            if($activeExamBlock['academicYearCode'] == $yearfrom){
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE 
                        && $dateMonthfrom == self::APRIL_EXAM_START_DATE){
                        $activePublicExam = true;
                }
                if($activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_2_CODE 
                        && $dateMonthfrom == self::OCTOBER_EXAM_START_DATE){
                        $activePublicExam = true;
                }
            }
            // $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            
            // if($studentModel['stream_code'] == Stream::STREAM_1CODE && $studentModel['academic_year_code'] == $activeAcademicYear && $studentModel['block_code'] == Stream::STREAM1_BLOCK1_CODE){
            //     return false;
            // }
            $examValidFrom = date('Y-m-d', strtotime($blockDateModel['exam_valid_from']));
            $examValidUpto = date('Y-m-d', strtotime($blockDateModel['exam_valid_upto']));
            if ($currentDate >= $examValidFrom && $currentDate <= $examValidUpto) {
                $activePublicExam = true;
            }
        }
        
        $OnDemandValidFrom = date('Y-m-d', strtotime($blockDateModel['ondemand_start_date']));
        $OnDemandValidUpto = date('Y-m-d', strtotime($blockDateModel['ondemand_end_date']));
        if ($currentDate >= $OnDemandValidFrom && $currentDate <= $OnDemandValidUpto) {
            $activePublicExam = true;
        }

        if ($activePublicExam && $studentYearBlockStatus) {
            return true;
        }

        return false;
    }

    public static function getFaFeeEligibleSubjects($studentId){
        $studentSubjectModel = StudentSubject::findByStudentId($studentId,[
            'resultFormat' => ModelCache::RETURN_ALL,
            'isFormativeFee' => ModelCache::IS_ACTIVE_YES,
            'isFormativeMarksNull' => true,
        ]);
        return $studentSubjectModel;
    }

    public static function isEligibleForTma($studentId, $params = [])
    {
        $studentModel = self::findById($studentId);
        $blockDateModel = BlockDate::findByStreamCode($studentModel['stream_code'], [
                    'blockCode' => $studentModel['block_code'],
                    'academicYearCode' => $studentModel['academic_year_code'],
        ]);
        $currentDate = date('Y-m-d');
        if (empty($blockDateModel)) {
            return false;
        }
      
        $tmaFeeStartDate = date('Y-m-d', strtotime($blockDateModel['tma_fee_start_date']));
        $tmaFeeEndDate = date('Y-m-d', strtotime($blockDateModel['tma_fee_extended_date']));
        if ($currentDate >= $tmaFeeStartDate && $currentDate <= $tmaFeeEndDate) {
            return true;
        }
        return false;
    }
    
    /**
     * processAfterReappearPayment
     * @param type $params
     * @return type
     */
    public static function processAfterReappearPayment($params = [])
    {
        $studentFeesModel = StudentFee::findById($params['studentFeeId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;
            $studentFeesModel->save(TRUE, ['status']);
        }

        ExamOnDemand::addReappearRecord($params['studentId'], $params['onDemandData']);
        Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
        return true;
    }
    
    public static function getPrevQualificationStatus()
    {
        return [
            self::PREVIOS_QUAL_STATUS_PASS=>'Passed',
            self::PREV_QUAL_STATUS_FAIL_COMP =>'Failed/Compartment',
            self::PREV_QUAL_STATUS_PASSED_ITI=>'Passed out from ITI',
            self::PREV_QUAL_STATUS_PERSUING_ITI=>'Purrsuing at ITI',
        ];
    }

    public static function UpdateOnCourseChange($studentId, $params = [])
    {
        $studentModel = self::findById($studentId);
        
        //Delete Subjects and Previous Subjects
        StudentSubject::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
        StudentPreviousSubject::deleteAll('student_id =:studentId', [':studentId' => $studentId]);

        //Delete Study Center
        if (in_array($studentModel['stream_code'], [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            StudentStudyCenter::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
        }

        //Delete Exam Center
        if (in_array($studentModel['stream_code'], [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            ExamOnDemand::deleteAll('student_id =:studentId', [':studentId' => $studentId]);
        }
        
        return true;
    }
    
    public static function deleteSubjectValidation($studentId, $params = [])
    {
        $examOnDemandExists = ExamOnDemand::findByStudentId($studentId, [
            'existOnly' => true
        ]);
        if($examOnDemandExists){
            return false;
        }
        
        $publicExamExists = StudentExamSubject::findByStudentId($studentId, [
            'existOnly' => true
        ]);
        
        if($publicExamExists){
            return false;
        }
        return true;
    }
    
    public static function isEligibleForExamCenterChange($studentId, $params = [])
    {
        $studentModel = self::findById($studentId);
        if(empty($studentModel)){
            throw new \components\exceptions\AppException("Invalid student details");
        }
        $eserviceModel = Eservice::findById(Eservice::CHANGE_EXAM_CENTER);
        if(!$eserviceModel['is_active']){
            return [
                'status' => false,
                'message' => 'Change of exam center is now closed.'
            ];
        }
        $studentEserviceModel = StudentEservice::findByStudentId($studentId, [
            'eserviceId' => Eservice::CHANGE_EXAM_CENTER,
            'createdOn' => strtotime(self::CHANGE_EXAM_CENTER_START_DATE)
        ]);
        if(!empty($studentEserviceModel)){
            return [
                'status' => false,
                'message' => 'You have already applied for change of exam centre.'
            ];
        }
        $subHead = AccountHead::TYPE_PUBLIC_EXAMINATION. '1'. AccountHead::OCTOBER_PUBLIC_EXAM . AccountHead::SUB_REGISTRATION;
        $params = [
            'module' => StudentFee::MODULE_EXAM_FEE,
            'accountHead' => AccountHead::TYPE_PUBLIC_EXAMINATION,
            'accountSubHead' => $subHead,
            'payStatus' => StudentFee::STATUS_PAID
        ];
        $studentFeeModel = StudentFee::findByStudentId($studentId, $params);
        if(empty($studentFeeModel)){
            return [
                'status' => false,
                'message' => 'You have not paid public exam fee for Jan/Feb examination.'
            ];
        }
        
        $hallTicketModel = new \frontend\models\HallTicketForm();
        $hallTicketModel->type = \frontend\models\HallTicketForm::TYPE_THEORY;
        $hallTicketModel->roll_number = $studentModel['enrollment_no'];
        $studentHallTicket = $hallTicketModel->search();
        if(empty($studentHallTicket)){
            return [
                'status' => false,
                'message' => 'Your hall ticket for theory exam is not generated, please contact your regional centre.'
            ];
        }
        
        return [
            'status' => true,
            'message' => NULL
        ];
    }
    
    public static function findStudentsDocument($type, $params =[])
    {
        $params['joinStudyDocument'] = 'innerJoin';
        $params['joinMedia'] = 'innerJoin';
        $params['resultCount'] = ModelCache::RETURN_ALL;
        $params['limit'] = 10;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['documentType' => $type], $params));
    }
    
    public static function findStudentsMissingDocument($type, $params =[])
    {
        $params['joinStudyDocument'] = 'innerJoin';
        $params['resultCount'] = ModelCache::RETURN_ALL;
        $params['limit'] = 10;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['notDocumentType' => $type], $params));
    }
    
    public static function isReRegisterAllowed($studentId)
    {
        $studentModel = self::findById($studentId);
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($studentModel['stream_code']);
        $activeBlock = Block::getActiveBlock($studentModel['stream_code']);
        $data = [
            'status' => false,
            'message' => '',
        ];
        $yearDiff = $activeAcademicYear - $studentModel['academic_year_code'];
        if ($yearDiff < 5) {
            $data['message'] = 'You are not allowed to re-register.';
        }else if ($yearDiff == 5 && $activeBlock == $studentModel['block_code']) {
            $data['message'] = 'You are not allowed to re-register.';
        }
        
        if ($data['status'] == false && empty($data['message'])) {
            $data['status'] = true;
        }
        return $data;
    }

    public static function currencySign($addmissionType) 
    {
        if($addmissionType == self::ADMISSION_TYPE_DOMESTIC){
            return '&#8377;';
        }else{
            return '&#36;';
        }
    }
    
    public static function getMarksheetReceivedDropDropdown()
    {
        return [
                self::MARSHEET_RECEIVED_YES =>'Received',
                self::MARSHEET_RECEIVED_NO => 'Not Received'
        ];
    }

    public function getStudentAndSubjectData($referenceNo)
    {
        $student = Self::findByKeys(['referenceNo' => $referenceNo]);
        
        if(empty($student)){
            return false;
        }

        $studentprofile = \common\models\StudentProfile::findByStudentId($student['id']);

        $list['studentData'] = [
            'name' => $student['name'],
            'fatherName' => $student['father_name'],
            'motherName' => $student['mother_name'],
            'gender' => $student['gender'],
            'enrollmentNo' => $student['enrollment_no'],
            'dob' => date('d-m-Y', strtotime($student['date_of_birth'])),
            'course' => Course::getNameByCode($student['course_code']),
            'isBookSent' => isset($studentprofile['is_books_sent']) ? $studentprofile['is_books_sent'] : '',
            'bookStatus' => isset($studentprofile['book_status'])   ? $studentprofile['book_status']   : '',
            'trackingNo' => isset($studentprofile['tracking_no'])   ? $studentprofile['tracking_no']   : ''
        ];

        $studentSubject = StudentSubject::getStudentSubject($student['id']);

        if(!empty($studentSubject)){
            $list['studentSubjects'] = $studentSubject;
        }

       $this->data = $list;

       return $list;
    }

    public function verifyStudentFromDigiLocker($postParams = []) {
        $config = [
            'txnId' => \components\Helper::GUIDv4(),
            'consentId' => \components\Helper::GUIDv4(),
            'api' => $postParams['api'],
            'format' => (($postParams['format'] == 'xml' || $postParams['format'] == 'result') ? 'xml' : 'pdf'),
            'year' => ($postParams['api'] == 'sscer' ? $postParams['x_passing_year'] : $postParams['previous_year_of_passing']),
            'rollno' => ($postParams['api'] == 'sscer' ? $postParams['x_roll_number'] : $postParams['previous_roll_number']),
            'FullName' => ($postParams['api'] == 'sscer' ? $postParams['x_name'] : $postParams['xii_name']),
            "idType" => $this->identity_type,
            "idNumber" => $this->identity_no,
            "mobile" => $this->	mobile_no,
            "email" => $this->email,
        ];
        Yii::$app->digilocker->init($config);
        return Yii::$app->digilocker->getDigiLockerData();
    }

    public static function updateStudentNearestPostOffice($studentId, $postOffice) 
    {
        $studentModel = self::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        $studentModel->nearest_post_office = $postOffice;
        if (!$studentModel->save(TRUE, ['nearest_post_office'])) {
            return FALSE;
        }

        return TRUE;
    }

    public static function isBooksReceivedDropdown()
    {
        return [
            self::IS_BOOKS_RECEIVED_YES => 'Books Reveived',
            self::IS_BOOKS_RECEIVED_NO => 'Books Not Received',
        ];
    }
    
    public static function getSubjectWiseCount($studyCentreId, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('count(student_subject.subject_code) total_student'),
                new \yii\db\Expression("concat (student_subject.subject_code, '-', subject.name) subject_name"),
            ],
            'studyCenterId' => $studyCentreId,
            'joinStudentSubject' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'blockCode' => Block::STREAM_1BLOCK_1_CODE,
           
            
            'groupBy' => ['student.academic_year_code', 'student.block_code', 'student_subject.subject_code'],
            'orderBy' => ['student_subject.subject_code' => SORT_ASC],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getStudentTmaRcWise($params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.regional_code'),
                'regional.name RCName',
                'regionalDistrict.name DistName', 
                'regionalState.name StateName', 
                new \yii\db\Expression('count(DISTINCT student.enrollment_no) TotStudents'),
                new \yii\db\Expression("count(student_subject.subject_code) TotSubjects"),
                
            ],
            'joinStudentSubject' => 'innerjoin',
            'joinRegional' => 'innerjoin',
            'joinStateByRegional' => 'innerjoin',
            'isNotNullTmaUploadDate' => true,
            //'joinStudentSubjectTmaLog' => 'innerjoin',
            'joinDistrictByRegional' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['student.regional_code', 'regional.name','regionalDistrict.name', 'regionalState.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getStudentTmaScWise($regionalCode, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.regional_code'),
                'regional.name RCName',
                'study_center.code AICode', 
                'study_center.name AIName',
                'district.name DistName', 
                'state.name StateName', 
                new \yii\db\Expression('count(DISTINCT student.enrollment_no) TotStudents'),
                new \yii\db\Expression("count(student_subject.subject_code) TotSubjects"),
            ],
            'regionalCode' => $regionalCode,
            'joinStudentSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinState' => 'innerjoin',
            'joinDistrict' => 'innerjoin',
            'isNotNullTmaUploadDate' => true,
            //'joinStudentSubjectTmaLog' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['student.regional_code', 'regional.name', 'study_center.code', 'study_center.name', 'district.name', 'state.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getTmaStudentWise($studyCenterCode, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.enrollment_no EnrolNo'),
                'student.name StuName',
                'student.regional_code',
                'regional.name RCName',
                'study_center.code AICode', 
                'study_center.name AIName',
                'district.name DistName', 
                'state.name StateName', 
                
                new \yii\db\Expression("count(student_subject.subject_code) TotSubjects"),
                new \yii\db\Expression("group_concat(student_subject.subject_code, '-', subject.name) Subjects"),
            ],
            'studyCenterCode' => $studyCenterCode,
            'joinStudentSubject' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinState' => 'innerjoin',
            'joinDistrict' => 'innerjoin',
            'isNotNullTmaUploadDate' => true,
            //'joinStudentSubjectTmaLog' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['student.enrollment_no', 'student.name','student.regional_code', 'regional.name', 'study_center.code', 'study_center.name', 'district.name', 'state.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getTmaReportSubjectWise($studyCenterCode = null, $regionalCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT regional.code RCCode'),
                'regional.name RCName',
                'study_center.code AICode',
                'study_center.name AIName',
                'student_subject.subject_code',
                'subject.name SubName',
                
                new \yii\db\Expression("count(student_subject.student_id) TotStudents"),
                
            ],
            'joinStudentSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['regional.code', 'study_center.code', 'student_subject.subject_code', 'subject.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }
        if(!empty($regionalCode)){
            $queryParams['regionalCode'] = $regionalCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }
    
    public static function getStudentTmaSubjectWise($subjectCode = null , $regionalCode = null, $studyCenterCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.enrollment_no EnrolNo'),
                'student.name StuName',
                'student_subject.subject_code',
                'subject.name SubName'
              
            ],
            'subjectCode' => $subjectCode,
            'joinStudentSubject' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            // 'printQ' => 1,
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['student.enrollment_no', 'student.name','regional.code', 'study_center.code', 'student_subject.subject_code'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }
        if(!empty($regionalCode)){
            $queryParams['regionalCode'] = $regionalCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }
    
    public static function getSubjectAndSubjectExpertNameStudentWise($regionalCode = null, $studyCenterCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                
                'student.enrollment_no EnrollNo',
                'student_subject.subject_code SubjectCode',
                'subject.name SubjectName',
                'study_center.code AICode',
                'study_center.name AIName',
                'subject_expert.name SubExpertName',
              
            ],
            'joinStudentSubject' => 'leftjoin',
            'joinSubjectExpert' => 'leftjoin',
            'joinStudyCenterBySubjectExpert' => 'leftJoin',
            'joinSubject' => 'leftjoin',
            // 'printQ' => 1,
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['student.enrollment_no','student_subject.subject_code'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }
        if(!empty($regionalCode)){
            $queryParams['regionalCode'] = $regionalCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getTmaAllocationAndEvaluationStatusReport($regionalCode = null, $params = [], $blockData = [])
    {
       
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.regional_code RCCode'),
                'regional.name RCName',
                new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student_subject.tma_received = 4 THEN student.enrollment_no END ) TotStudents_UploadedTMA"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 THEN student_subject.subject_code END ) TotTMA_Uploaded"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) TotAllocatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 0 OR student_subject.tma_allocation_status IS NULL THEN student_subject.student_id END) TotUnAllocatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) TotEvaluatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 0 OR student_subject.tma_evaluation_status IS NULL THEN student_subject.student_id END) TotAllocated_UnEvaluatedSubjects"),
                new \yii\db\Expression("ROUND( 
                    (COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) / 
                    COUNT( student_subject.subject_code )
                    )*100, 2) 
                    PerAllocated"
                ), 
                new \yii\db\Expression("COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) as tmaPreAllocatedCount"),
                new \yii\db\Expression("COUNT( student_subject.subject_code ) as tmaSubjectCount"),
                new \yii\db\Expression('ROUND( 
                    (COUNT(
                        CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) / 
                        COUNT( student_subject.subject_code ))*100, 2
                    ) PerEvaluated'
                ),
                new \yii\db\Expression("COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) as tmaPreEvaluatedCount"),
            ],
            'joinStudentSubject' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
            'tmaUploadDateGreaterThanEqualTo' => '2024-11-10',
            'tmaUploadDateLessThanEqualTo' => '2025-08-30',
            'inStudentSubjectTmaRecieved' => [\common\models\StudentSubject::TMA_FEE_RECEIVED, \common\models\StudentSubject::TMA_UPLOADED_ONLINE, \common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE],
            'groupBy' => ['student.regional_code','regional.name'],
            'orderBy' => [
                           'COUNT( student_subject.subject_code )' => SORT_DESC
                       ],
            'limit' => 100,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($blockData)){
            $queryParams['tmaUploadStartFromBlockDate'] = $blockData['tmaStartDate'];
            $queryParams['tmaUploadEndFromBlockDate'] = $blockData['tmaEndDate'];
        }

        if(!empty($regionalCode)){
            $queryParams['regionalCode'] = $regionalCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getTmaAllocationAndEvaluationStatusReportAiWise($regionalCode = null, $studyCenterCode = null, $params = [], $blockData = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.regional_code RCCode'),
                'regional.name RCName',
                'study_center.code AICode',
                'study_center.name AIName',
                new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student_subject.tma_received = 4 THEN student.enrollment_no END ) TotStudents_UploadedTMA"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 THEN student_subject.subject_code END ) TotTMA_Uploaded"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) TotAllocatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 0 OR student_subject.tma_allocation_status IS NULL THEN student_subject.student_id END) TotUnAllocatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) TotEvaluatedSubjects"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_received = 4 AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 0 OR student_subject.tma_evaluation_status IS NULL THEN student_subject.student_id END) TotAllocated_UnEvaluatedSubjects"),
                new \yii\db\Expression("ROUND( 
                    (COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) / 
                    COUNT( student_subject.subject_code )
                    )*100, 2) 
                    PerAllocated"
                ), 
                new \yii\db\Expression("COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) as tmaPreAllocatedCount"),
                new \yii\db\Expression("COUNT( student_subject.subject_code ) as tmaSubjectCount"),
                new \yii\db\Expression('ROUND( 
                    (COUNT(
                        CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) / 
                        COUNT( student_subject.subject_code ))*100, 2
                    ) PerEvaluated'
                ),
                new \yii\db\Expression("COUNT(CASE WHEN IFNULL(student_subject.tma_received,4) IN (3,4,5) AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) as tmaPreEvaluatedCount"),
                
            ],
            'joinStudentSubject' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'regionalCode' => $regionalCode,
            'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
            'tmaUploadDateGreaterThanEqualTo' => '2024-11-10',
            'tmaUploadDateLessThanEqualTo' => '2025-08-30',
            'inStudentSubjectTmaRecieved' => [\common\models\StudentSubject::TMA_FEE_RECEIVED, \common\models\StudentSubject::TMA_UPLOADED_ONLINE, \common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE],
            
            'groupBy' => ['student.regional_code','regional.name','study_center.code', 'study_center.name'],
            'orderBy' => [
                'COUNT( student_subject.subject_code )' => SORT_DESC
            ],
            'limit' => 100,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        
        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }

        if(!empty($blockData)){
            $queryParams['tmaUploadStartFromBlockDate'] = $blockData['tmaStartDate'];
            $queryParams['tmaUploadEndFromBlockDate'] = $blockData['tmaEndDate'];
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getSubjectExpertWiseTmaAllocationReport($regionalCenterCode = null, $studyCenterCode = null, $params = null)
    {

        $cols = [
            "CONCAT(`student`.`regional_code`, ' - ', `regional`.`name` ) RCName", 
            "CONCAT( `study_center`.`code`, ' - ', `study_center`.`name` ) AIName", 
            "`student`.`enrollment_no` Enrolment", 
            "CONCAT( `student_subject`.`subject_code`, ' - ', `subject`.`name` ) Subjects",
            "`medium`.`name` TMA_Medium",  
            "CONCAT( '( RC: ', `subject_expert`.`regional_code`, ', AI: ', `seai`.`seaicode`, ') - ', `subject_expert`.`name`) SubjectExpert", 
            "CASE WHEN `student_subject`.`tma_allocation_status` = 0 THEN 'UnAllocated Subject'
            WHEN `student_subject`.`tma_allocation_status` = 1 AND `student_subject`.`tma_evaluation_status` = 1 THEN 'Allocated and Evaluated Subject' 
            WHEN `student_subject`.`tma_allocation_status` = 1 AND `student_subject`.`tma_evaluation_status` = 0 THEN 'Allocated but UnEvaluated Subject' END 'STATUS'"
        ];

        $query = (new \yii\db\Query())->select($cols)->distinct();
        $subQuerySubjectExpert = (new \yii\db\Query())->select('subject_expert.id seid, subject_expert.study_center_id seaiid, study_center.code seaicode')
        ->from('subject_expert')
        ->leftJoin('study_center','study_center.id = subject_expert.study_center_id');

        $query->from(['seai' => $subQuerySubjectExpert,'student' => 'student'])
        ->innerJoin('student_subject', 'student_subject.student_id = student.id')
        ->leftJoin('subject', 'subject.code = student_subject.subject_code')
        ->leftJoin('study_center', 'study_center.id = student.study_center_id')
        ->leftJoin('regional', 'regional.code = student.regional_code')
        ->leftJoin('medium', 'medium.code = student_subject.tma_medium_code')
        ->leftJoin('subject_expert', 'subject_expert.id = student_subject.subject_expert_id')
        ->where('tma_received = 4 AND student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 0 AND 
        subject_expert.study_center_id = seai.seaiid');

        if (!empty($regionalCenterCode)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $regionalCenterCode]);
        }

        if (!empty($studyCenterCode)) {
            $query->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $studyCenterCode]);
        }

        $query->orderBy('student.regional_code, study_center.code');
       // echo $query->createCommand()->rawSql;exit;
        return $query->all();
    }
    
    public static function getRcWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode = null, $params = [])
    {
        $cols = [
            "CONCAT(`regional`.`code`, '-', regional.name) region", 
            "study_center_seat.academic_year_code", 
            "study_center_seat.stream_code", 
            "study_center_seat.block_code",
            "COUNT( DISTINCT study_center_seat.study_center_id ) TotAI",
            "SUM(study_center_seat.seats_available) seats_available",
            "SUM(student.Secondary_students) sec_students",
            "SUM(student.Sr_Secondary_students) sr_sec_students"
                    ];
        $query = (new \yii\db\Query())->select($cols)->distinct()
        ->from('study_center_seat')
        ->innerJoin('study_center','study_center.id = study_center_seat.study_center_id')
        ->innerJoin('regional','study_center.regional_center_code = regional.code')
        ->leftJoin('(SELECT student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id,
                        COUNT(CASE WHEN student.course_code = 2 THEN student.id END) AS Secondary_students, 
                        COUNT(CASE WHEN student.course_code = 3 THEN student.id END) AS Sr_Secondary_students
                        FROM student
                        WHERE student.application_status = 1
                        GROUP BY student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id
                    )student','study_center_seat.study_center_id = student.study_center_id '
                . 'AND study_center_seat.academic_year_code = student.academic_year_code '
                . 'AND study_center_seat.stream_code = student.stream_code '
                . 'AND study_center_seat.block_code = student.block_code ')
        ->where('study_center_seat.stream_code IN (1)
                    AND study_center_seat.block_code= 11
                    AND study_center_seat.academic_year_code = 2022')
        ->groupBy('regional.code, 
                    study_center_seat.academic_year_code, 
                    study_center_seat.stream_code, 
                    study_center_seat.block_code 
                    ');
                        
        if (!empty($regionalCenterCode)) {
            $query->andWhere('regional.code =:regionalCode', [':regionalCode' => $regionalCenterCode]);
        }
        
        if (!empty($params['academicYearCode'])) {
            $query->andWhere('study_center_seat.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (!empty($params['StreamCode'])) {
            $query->andWhere('study_center_seat.stream_code =:StreamCode', [':StreamCode' => $params['StreamCode']]);
        }
        
        if (!empty($params['blockCode'])) {
            $query->andWhere('study_center_seat.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
          $query->orderBy('student.academic_year_code');
          //echo $query->createCommand()->rawSql;exit;
          return $query->all();
    }
    
      public static function getDistrictWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode = null, $params = [])
    {
        $cols = [
            "CONCAT(`regional`.`code`, '-', regional.name) region", 
            "study_center_seat.academic_year_code", 
            "study_center_seat.stream_code", 
            "study_center_seat.block_code",
            "state.name StateName",
            "district.name DistName",
            "COUNT( DISTINCT study_center_seat.study_center_id ) TotAI",
            "SUM(study_center_seat.seats_available) seats_available",
            "student.Secondary_students sec_students",
            "student.Sr_Secondary_students sr_sec_students"
                    ];
        $query = (new \yii\db\Query())->select($cols)->distinct()
        ->from('study_center_seat')
        ->innerJoin('study_center','study_center.id = study_center_seat.study_center_id')
        ->innerJoin('regional','study_center.regional_center_code = regional.code')        
        ->innerJoin('state state',' state.code =  study_center.state_code')
        ->innerJoin('district district','district.code =  study_center.district_code AND district.`state_code`= state.`code`')
        ->leftJoin('(SELECT student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id,
                        COUNT(CASE WHEN student.`course_code` = 2 THEN student.id END) AS `Secondary_students`, 
                        COUNT(CASE WHEN student.`course_code` = 3 THEN student.id END) AS `Sr_Secondary_students`   
                        FROM student
                        WHERE student.application_status = 1
                        GROUP BY student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id
                    )student','study_center_seat.study_center_id = student.study_center_id '
                . 'AND study_center_seat.academic_year_code = student.academic_year_code '
                . 'AND study_center_seat.stream_code = student.stream_code '
                . 'AND study_center_seat.block_code = student.block_code ')
        ->groupBy('regional.code, 
                    study_center_seat.academic_year_code, 
                    study_center_seat.stream_code, 
                    study_center_seat.block_code, 
                    district.name, 
                    state.name');
                        
        if (!empty($regionalCenterCode)) {
            $query->andWhere('regional.code =:regionalCode', [':regionalCode' => $regionalCenterCode]);
        }
        
        if (!empty($params['academicYearCode'])) {
            $query->andWhere('study_center_seat.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (!empty($params['streamCode'])) {
            $query->andWhere('study_center_seat.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        
        if (!empty($params['blockCode'])) {
            $query->andWhere('study_center_seat.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (!empty($params['studyCenterState'])) {
            $query->andWhere('state.code =:studyCenterState', [':studyCenterState' => $params['studyCenterState']]);
        }
        
        if (!empty($params['studyCenterDistrict'])) {
            $query->andWhere('district.code =:studyCenterDistrict', [':studyCenterDistrict' => $params['studyCenterDistrict']]);
        }
        
        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }

          $query->orderBy('student.academic_year_code');
          //echo $query->createCommand()->rawSql;exit;
          return $query->all();
    }
    
    public static function getAiWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode = null, $params = [])
    {
        $cols = [
            "CONCAT(`regional`.`code`, '-', regional.name) regional_center_code", 
            "study_center_seat.academic_year_code", 
            "study_center_seat.stream_code", 
            "study_center_seat.block_code",
            "state.name StateName",
            "district.name DistName",
            "study_center.code",
            "study_center.name AIname",
            "study_center_seat.seats_available seats_available",
            "student.Secondary_students",
            "student.Sr_Secondary_students"
                    ];
        $query = (new \yii\db\Query())->select($cols)->distinct()
        ->from('study_center_seat')
        ->innerJoin('study_center','study_center.id = study_center_seat.study_center_id')
        ->innerJoin('regional',' study_center.`regional_center_code` = regional.`code`')
        ->innerJoin('state state',' state.code =  study_center.state_code')
        ->innerJoin('district','district.code =  study_center.district_code AND district.`state_code`= state.`code`')
        ->leftJoin('(SELECT student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id,
                        COUNT(CASE WHEN student.`course_code` = 2 THEN student.id END) AS `Secondary_students`, 
                        COUNT(CASE WHEN student.`course_code` = 3 THEN student.id END) AS `Sr_Secondary_students`   
                        FROM student
                        WHERE student.application_status = 1
                        GROUP BY student.academic_year_code, 
                        student.stream_code, 
                        student.block_code, study_center_id
                    )student','study_center_seat.study_center_id = student.study_center_id '
                . 'AND study_center_seat.academic_year_code = student.academic_year_code '
                . 'AND study_center_seat.stream_code = student.stream_code '
                . 'AND study_center_seat.block_code = student.block_code ')
//        ->where('study_center_seat.stream_code IN (1)
//                    AND study_center_seat.`block_code`= 11
//                    AND study_center_seat.academic_year_code = 2022')
        ->groupBy(`regional`.`code`, 
                    'study_center_seat.academic_year_code', 
                    'study_center_seat.stream_code', 
                    'study_center_seat.block_code', 
                    'district.name', 
                    'state.name', 'study_center.code');
                
        if (!empty($regionalCenterCode)) {
            $query->andWhere('regional.code =:regionalCode', [':regionalCode' => $regionalCenterCode]);
        }
        
        if (!empty($params['academicYearCode'])) {
            $query->andWhere('study_center_seat.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (!empty($params['StreamCode'])) {
            $query->andWhere('study_center_seat.stream_code =:StreamCode', [':StreamCode' => $params['StreamCode']]);
        }
        
        if (!empty($params['blockCode'])) {
            $query->andWhere('study_center_seat.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (!empty($params['studyCenterState'])) {
            $query->andWhere('state.code =:studyCenterState', [':studyCenterState' => $params['studyCenterState']]);
        }
        
        if (!empty($params['studyCenterDistrict'])) {
            $query->andWhere('district.code =:studyCenterDistrict', [':studyCenterDistrict' => $params['studyCenterDistrict']]);
        }
        
        if (!empty($params['studyCenterCode'])) {
            $query->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }
        
        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        $query->orderBy('student.academic_year_code');
        //echo $query->createCommand()->rawSql;exit;
          return $query->all(); 
//       $queryParams = [
//            'selectCols' => [
//                new \yii\db\Expression('DISTINCT study_center.regional_center_code'),
//                'student.academic_year_code', 
//                'regional.name RCName',
//                'student.stream_code',
//                'student.block_code',
//                new \yii\db\Expression('CONCAT(study_center.code)study_center_code, study_center.name AIname'),
//                'district.name DistName',
//                'state.name StateName',
//                'study_center.pincode',        
//                new \yii\db\Expression('CASE WHEN student.course_code = 2 THEN "Secondary" WHEN student.course_code = 3 THEN "Sr Secondary" END course'),                
//                'study_center_seat.seats_available',
//                'study_center_seat.seats_consumed',
//                new \yii\db\Expression('COUNT(student.id) Totalstudents'),               
//            ],
//            'joinStudyCenter' => 'innerJoin',
//           'joinState' => 'innerJoin',
//           'joinDistrict' => 'innerJoin',
//           'joinRegional' => 'innerJoin',       
//           'joinWithStudyCenterSeat' => 'innerJoin',
//           'groupBy' => ['study_center.`regional_center_code`, student.academic_year_code, student.stream_code, student.block_code, 
//                        study_center.code, study_center.name, district.name, state.name, 
//                        (CASE WHEN student.course_code = 2 THEN "Secondary" WHEN student.course_code = 3 THEN "Sr Secondary" END)'],
//           'orderBy' =>[
//                        'study_center.code' => SORT_ASC,
//                        'student.academic_year_code' => SORT_ASC
//                     ],       
//            'resultCount' => caching\ModelCache::RETURN_ALL
//           ];

//                $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
//                
//
//            //echo $query->createCommand()->rawSql;exit;
//             return $records;
    }
    
    public static function getSubjectWiseNumberOfStudentsReport($regionalCenterCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT academic_year_code academicYearCode'),
                'student.stream_code',
                'stream.name streamName',
                'student.block_code',
                'block.name blockName',
                'student_subject.subject_code SubCode',
                'subject.name SubName',
                new \yii\db\Expression("CASE WHEN subject.is_practical = 0 THEN 'No' WHEN subject.is_practical = 1 THEN 'Yes' END IsPractical"),
                new \yii\db\Expression("CASE WHEN subject.is_vocational = 0 THEN 'No' WHEN subject.is_vocational = 1 THEN 'Yes' END IsVocational"),
                new \yii\db\Expression("COUNT(student.id) totstu"),
                
            ],
            'joinStudentSubject' => 'innerJoin',
            'regionalCode' => $regionalCenterCode,
            'joinSubject' => 'innerjoin',
            'joinStream' => 'innerjoin',
            'joinBlock' => 'innerjoin',
            'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
            'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'courseCode' => [2,3],
            'groupBy' => ['academic_year_code','student.stream_code', 'student.block_code', 'stream.name', 'block.name', 'student_subject.subject_code', 'subject.name'],
            'orderBy' => [
                'student.course_code' => SORT_ASC,
                'student_subject.subject_code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if (isset($params['inStreamCode'])) {
            $filters[] = 's.stream_code IN ('.implode(',', $params['inStreamCode']).')';
        }

        if (isset($params['streamCode'])) {
            $filters[] = 's.stream_code = :streamCode';
            $bindings[':streamCode'] = $params['streamCode'];
        }

        if (isset($params['blockCode'])) {
            $filters[] = 's.block_code = :blockCode';
            $bindings[':blockCode'] = $params['blockCode'];
        }

        if (isset($params['courseCode'])) {
            $filters[] = 's.course_code = :courseCode';
            $bindings[':courseCode'] = $params['courseCode'];
        }

        if (isset($params['isSpecialCategory'])) {
            if (is_array($params['isSpecialCategory'])) {
                $filters[] = 's.is_special_category IN ('.implode(',', $params['isSpecialCategory']).')';
                $modelAQ->andWhere(['IN', $tableName . '.is_special_category', $params['isSpecialCategory']]);
        } else {
            $modelAQ->andWhere($tableName . '.is_special_category =:isSpecialCategory', [':isSpecialCategory' => $params['isSpecialCategory']]);
        }
        }
        

        if (isset($params['isSpecialCategory'])) {
            $filters[] = 's.is_pecial_category = :isSpecialCategory';
            $bindings[':isSpecialCategory'] = $params['isSpecialCategory'];
        }

        if (isset($queryParams['isSpecialCategory']) && !empty($queryParams['isSpecialCategory'])) {
            $params['isSpecialCategory'] = $queryParams['isSpecialCategory'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['gender']) && !empty($queryParams['gender'])) {
            $params['gender'] = $queryParams['gender'];
        }

        if (isset($queryParams['disabilityType']) && !empty($queryParams['disabilityType'])) {
            $params['disabilityType'] = $queryParams['disabilityType'];
        }

        if (isset($queryParams['socialClass']) && !empty($queryParams['socialClass'])) {
            $params['socialClass'] = $queryParams['socialClass'];
        }

        if (isset($queryParams['existingLearner']) && !empty($queryParams['existingLearner'])) {
            $params['existingLearner'] = ($queryParams['existingLearner'] == 2) ? \common\models\Student::IS_EXISTING_LEARNER_NO : $queryParams['existingLearner'];
        }

        if (isset($queryParams['column']) && !empty($queryParams['column'])) {
            $params['orderBy'] = $queryParams['column'];
            $params['orderDirection'] = ($queryParams['order'] == 'SORT_ASC') ? SORT_ASC : SORT_DESC;
        } else {
            $params['orderBy'] = ['approved_percentage' => SORT_ASC];
        }

        if ($this->subject_code) {
            $filters[] = 'ss.subject_code = :subject_code';
            $bindings[':subject_code'] = $this->subject_code;
        }

        $where = 's.application_status = 1 AND s.course_code IN (2,3)';
        if ($filters) {
            $where .= ' AND ' . implode(' AND ', $filters);
        }

        $sql = "SELECT 
                agg.academic_year_code AS academicYearCode,
                agg.stream_code,
                str.name AS streamName,
                agg.block_code,
                blk.name AS blockName,
                agg.subject_code AS SubCode,
                sub.name AS SubName,
                CASE WHEN sub.is_practical = 0 THEN 'No' ELSE 'Yes' END AS IsPractical,
                CASE WHEN sub.is_vocational = 0 THEN 'No' ELSE 'Yes' END AS IsVocational,
                agg.totstu
            FROM (
                SELECT 
                    s.academic_year_code,
                    s.stream_code,
                    s.block_code,
                    ss.subject_code,
                    COUNT(*) AS totstu
                FROM student s
                JOIN student_subject ss ON ss.student_id = s.id
                WHERE s.application_status = ".Student::APPLICATION_STATUS_APPROVED."
                AND s.course_code IN (2, 3)
                AND s.regional_center_code = ".$regionalCenterCode."
                AND s.academic_year_code = ".\common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE)."
                GROUP BY s.academic_year_code, s.stream_code, s.block_code, ss.subject_code
            ) agg
            JOIN stream str ON str.code = agg.stream_code
            JOIN block blk ON blk.code = agg.block_code
            JOIN subject sub ON sub.code = agg.subject_code
            ORDER BY agg.subject_code
            LIMIT 100";

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getSubjectExpertWiseAndSubjectWiseNumberOfTmaAllocatedAndEvaluated($params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT CONCAT(regional.code, "-", regional.name) AS regional_center_code'),
                'student.academic_year_code academicCode',
                'student.stream_code streamCode',
                'student.block_code blockCode',
                'study_center.code AICode',
                'study_center.name AS AIname',
                new \yii\db\Expression("CONCAT(subject.code, '-', subject.name) AS subject_code"),
                'subject_expert.name AS subject_expert_name',
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_allocation_status = 1 THEN student_subject.student_id END) Total_TMA_Allocated"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_evaluation_status = 1 THEN student_subject.student_id END) Total_TMA_Evaluated"),
                
            ],
            
            'joinStudentSubject' => 'innerJoin',
            'joinSubject' => 'innerjoin',
            'joinRegional' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinSubjectExpert' => 'innerJoin',
            'groupBy' => [
                new \yii\db\Expression('CONCAT(regional.code, "-", regional.name)'),
                'student.academic_year_code', 
                'student.stream_code', 
                'student.block_code', 
                'study_center.code', 
                'subject.code', 
                'subject_expert.id'
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(isset($params['academicYearCode']) && !empty($params['academicYearCode'])){
            $params['academicYearCode'] = $params['academicYearCode'];
        }else{
            $queryParams['academicYearCode'] = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        }

        if(isset($params['blockCode']) && !empty($params['blockCode'])){
            $params['blockCode'] = $params['blockCode'];
        }else{
            $queryParams['blockCode'] = Block::STREAM_1BLOCK_1_CODE;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getSubjectExpertEvaluatedTmaOfOtherAI($params = [])
    {

        $subCols = [
            "se.id subject_expert_id", 
            "se.name subject_expert_name",
            "CONCAT(`r`.`code`, '-', `r`.`name`) se_rc_code",
            "se.study_center_id",
            "sc.code se_ai_code",
            "sc.name se_ai_name",
            "sed.id sed_id"
        ];
        $subQuerySubjectExpert = (new \yii\db\Query())->select($subCols)
        ->from('subject_expert se')
        ->innerJoin('subject_expert_detail sed', 'sed.subject_expert_id = se.id')
        ->innerJoin('`study_center` sc', 'sc.id = se.study_center_id')
        ->innerJoin('`regional` r', 'sc.`regional_center_code` = r.`code`');

        $cols = [
            "CONCAT(`regional`.`code`, ' - ', `regional`.`name` ) StudentRCName", 
            "`student`.`academic_year_code` academicYear",
            "`student`.`stream_code`", 
            "`student`.`block_code` blockCode", 
            "CONCAT(`subject`.`code`, '-', `subject`.`name`) AS subjectName",
            "CONCAT( `study_center`.`code`, ' - ', `study_center`.`name` ) StudentAIName", 
            "`sed`.`se_rc_code` AS `subject_expert_regional_code`",
            "sed.se_ai_code AS subject_expert_ai_code",
            "sed.se_ai_name AS subject_expert_ai_name", 
            "sed.subject_expert_name AS subject_expert_name",
            "`student`.`enrollment_no` Enrolment", 
            "`student`.`name` student_name",
        ];
        
        $query = (new \yii\db\Query())->select($cols)->distinct()
        ->from('student')
        ->innerJoin('study_center', 'study_center.id = student.study_center_id')
        ->innerJoin('regional', 'study_center.`regional_center_code` = regional.`code`')
        ->innerJoin('student_subject', 'student.id = student_subject.student_id')
        ->innerJoin('subject', 'student_subject.subject_code = subject.code')
        ->innerJoin(['sed' => $subQuerySubjectExpert], 'student_subject.`subject_expert_detail_id` = sed.sed_id')
        ->where(
            'student.`study_center_id` <> sed.`study_center_id` AND 
            student_subject.`tma_evaluation_status` = 1',
        );

        if (isset($params['regionalCode']) && !empty($params['regionalCode'])) {
            $query->andWhere('regional.code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['studyCenterCode']) && !empty($params['studyCenterCode'])) {
            $query->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }

        if (isset($params['subjectCode']) && !empty($params['subjectCode'])) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if(isset($params['academicYearCode']) && !empty($params['academicYearCode'])){
            $query->andWhere('student.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }else{
            $query->andWhere('student.academic_year_code = 2022');
        }

        if(isset($params['blockCode']) && !empty($params['blockCode'])){
            $query->andWhere('student.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }else{
            $query->andWhere('student.block_code = 11');
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }

        return $query->all();
    }
    
    public static function getAllStudentChildData($model)
    {
        if (empty($model)) {
            return;
        }
        $data = [];

        $data['studentData'] = \yii\helpers\ArrayHelper::toArray($model);

        $studentDocumentModels = \common\models\StudentDocument::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_document'] = [];
        $data['student_notification'] = [];
        $data['student_media'] = [];
        $data['student_document_archive'] = [];
        $data['studentModified'] = [];
        
        // DEelying Student Documents , Notifications &  Media
        if (!empty($studentDocumentModels)) {
            $data['student_document'] = \yii\helpers\ArrayHelper::toArray($studentDocumentModels);
            
            //Get Document Modified date
            $tempModified = array_column($data['student_document'], 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            
            $studentNotificationModels = \common\models\Notification::findByStudentId($model->id, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => 'all'
            ]);
            if (!empty($studentNotificationModels)) {
                $data['student_notification'] = \yii\helpers\ArrayHelper::toArray($studentNotificationModels);
            }
           \common\models\Notification::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
           
           // Finding Media and deleting
            foreach ($studentDocumentModels as $key => $studentDocumentModel) {
                $mediaModel = \common\models\Media::find()->where('id=:id', [':id' => $studentDocumentModel['media_id']])->one();
                $data['student_media'][] = \yii\helpers\ArrayHelper::toArray($mediaModel);
                $studentDoc = \common\models\StudentDocument::deleteAll('id =:id', [':id' => $studentDocumentModel['id']]);
//                if ($studentDoc) {
//                 //   if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
//                       // $mediaIds[] = $mediaModel->id;
//                        //$result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
//                  //  }
//                       // $mediaModel->delete();
//                }
            }
            
            // Deleting Student Documents Archive & media
            $studentDocumentArchive = \common\models\StudentDocumentArchive::findByStudentId($model->id, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => 'all'
            ]);
            if(!empty($studentDocumentArchive)){
                $data['student_document_archive'] = \yii\helpers\ArrayHelper::toArray($studentDocumentArchive);
                foreach ($studentDocumentArchive as $key => $studentDocumentArchiveModel) {
                    $mediaModel = \common\models\Media::find()->where('id=:id', [':id' => $studentDocumentArchiveModel['media_id']])->one();
                    $data['student_media'][] = \yii\helpers\ArrayHelper::toArray($mediaModel);
                    $studentDocArchive = \common\models\StudentDocumentArchive::deleteAll('id =:id', [':id' => $studentDocumentArchiveModel['id']]);
//                    if ($studentDocArchive) {
////                        if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
////                          //  $mediaIds[] = $mediaModel->id;
////                            //$result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
////                        }
//                        //$mediaModel->delete();
//                    }
                }
            }
           //$result = Yii::$app->amazons3->deleteFile($mediaModel->cdn_path);
            //$medis = \common\models\Media::deleteAll('id =:id', [':id' => $mediaIds]);
            
        }

        // Deleting Student Previous Subjects
        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_previous_subjects'] = [];
        if (!empty($studentPreviousSubjects)) {
            $data['student_previous_subjects'] = \yii\helpers\ArrayHelper::toArray($studentPreviousSubjects);
            \common\models\StudentPreviousSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        // Deleting Student Connections
        $studentConnections = \common\models\StudentConnection::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_connections'] = [];
        if (!empty($studentConnections)) {
            $data['student_connections'] = \yii\helpers\ArrayHelper::toArray($studentConnections);
            \common\models\StudentConnection::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        //Deleting Student Study Centres
        $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_study_center'] = [];
        if (!empty($studentStudyCenter)) {
            $data['student_study_center'] = \yii\helpers\ArrayHelper::toArray($studentStudyCenter);
            \common\models\StudentStudyCenter::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        // Deleting Student Subjects
        $studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_subjects'] = [];
        if (!empty($studentSubjects)) {
            $data['student_subjects'] = \yii\helpers\ArrayHelper::toArray($studentSubjects);
            $tempModified = array_column( $data['student_subjects'], 'modified_on');
             $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            \common\models\StudentSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

       
        
        
         // Deleting Student Parent Child
        $data['student_parent_child'] = [];
        $data['student_child'] = [];
         
        $studentParent = StudentParentChild::findByStudentId($model->id, ['resultCount' => 'all','resultFormat' => ModelCache::RETURN_TYPE_OBJECT,]);
        //print_r($studentParent);exit;
        if (!empty($studentParent)) {
            $data['student_parent_child'] = \yii\helpers\ArrayHelper::toArray($studentParent);
            StudentParentChild::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }
        
        $studentRelatedParent = StudentParentChild::findByParentId($model->id, ['resultCount' => 'all','resultFormat' => ModelCache::RETURN_TYPE_OBJECT,]);
        if (!empty($studentRelatedParent)) {
            $data['student_related_parent'] = \yii\helpers\ArrayHelper::toArray($studentRelatedParent);
            StudentParentChild::deleteAll('parent_id =:parentId', [':parentId' => $model->id]);
        }
        
        $studentChild = StudentParentChild::findByChildId($model->id, ['resultCount' => 'all','resultFormat' => ModelCache::RETURN_TYPE_OBJECT,]);
        if (!empty($studentChild)) {
            $data['student_child'] = \yii\helpers\ArrayHelper::toArray($studentChild);
            StudentParentChild::deleteAll('child_id =:childId', [':childId' => $model->id]);
        }

         // Deleting Student Eservices
        $studentEservices = \common\models\StudentEservice::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
         $data['student_eservices'] = [];
        if (!empty($studentEservices)) {
            $data['student_eservices'] = \yii\helpers\ArrayHelper::toArray($studentEservices);
            $tempModified = array_column( $data['student_eservices'], 'modified_on');
             $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            \common\models\StudentEservice::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }
        
        // Deleting Transaction & Transaction Details
        $transactions = \common\models\Transaction::findByStudentId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        $data['transaction'] = [];
        $data['transaction_details'] = [];
        if (!empty($transactions)) {
            $data['transaction'] = \yii\helpers\ArrayHelper::toArray($transactions);
            foreach ($transactions as $transaction) {
                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transaction->id, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'resultCount' => 'all'
                ]);
                if (!empty($transactionDetails)) {
                    foreach ($transactionDetails as $transactionDetail) {
                        $data['transaction_details'][] = \yii\helpers\ArrayHelper::toArray($transactionDetail);
                        \common\models\TransactionDetail::deleteAll('transaction_id =:transactionId', [':transactionId' => $transactionDetail->transaction_id]);
                    }
                }
            }
            
            // Transaction Modified Date
            $tempModified = array_column($data['transaction'] , 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            
            \common\models\Transaction::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        // Deleting Student Fees & Fee Details
        $studentFees = \common\models\StudentFee::findByStudentId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => 'all'
        ]);
        $data['student_fees'] = [];
        $data['student_fee_details'] = [];
        if (!empty($studentFees)) {
            $data['student_fees'] = \yii\helpers\ArrayHelper::toArray($studentFees);
            foreach ($studentFees as $studentFee) {
                $studentFeeDetails = \common\models\StudentFeeDetail::findByStudentFeesId($studentFee->id, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'resultCount' => 'all'
                ]);
                if (!empty($studentFeeDetails)) {
                    foreach ($studentFeeDetails as $studentFeeDetail) {
                        $data['student_fee_details'][] = \yii\helpers\ArrayHelper::toArray($studentFeeDetail);
                        \common\models\StudentFeeDetail::deleteAll('student_fees_id =:studentFeesId', [':studentFeesId' => $studentFeeDetail->student_fees_id]);
                    }
                }
            }
            
            // student Fee Modified Date
            $tempModified = array_column($data['student_fees'] , 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            
            \common\models\StudentFee::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

       
        
        // Deleting Exam On Demand
        $examsOnDemand = \common\models\ExamOnDemand::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        
        $data['exam_on_demand'] = [];
        if (!empty($examsOnDemand)) {
            $data['exam_on_demand'] = \yii\helpers\ArrayHelper::toArray($examsOnDemand);
            
            // Getting Exam On demand Modified Date
            $tempModified = array_column( $data['exam_on_demand'], 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            \common\models\ExamOnDemand::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        
        // Deleting Student activity
        $data['student_activity'] = [];
        $studentActivityModel = StudentActivity::findByStudentId($model->id, ['resultCount' => 'all']);
        if (!empty($studentActivityModel)) {
            $data['student_activity'] = \yii\helpers\ArrayHelper::toArray($studentActivityModel);
            StudentActivity::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        // Deleting Student Address
        $studentAddress = \common\models\StudentAddress::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_address'] = [];
        if (!empty($studentAddress)) {
            $data['student_address'] = \yii\helpers\ArrayHelper::toArray($studentAddress);
            
            // Getting Student address modified
            $tempModified = array_column(  $data['student_address'], 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            \common\models\StudentAddress::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        // Deleting Student Exam Subjects
        $studentExamSubjects = \common\models\StudentExamSubject::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);

        $data['student_exam_subject'] = [];
        if (!empty($studentExamSubjects)) {
            $data['student_exam_subject'] = \yii\helpers\ArrayHelper::toArray($studentExamSubjects);
           \common\models\StudentExamSubject::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }

        $studentExamOndemand = \common\models\StudentExamOndemand::findByStudentId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => 'all'
        ]);
        $data['student_exam_ondemand'] = [];
        if (!empty($studentExamOndemand)) {
            $data['student_exam_ondemand'] = \yii\helpers\ArrayHelper::toArray($studentExamOndemand);
            $tempModified = array_column($data['student_exam_ondemand'], 'modified_on');
            $data['studentModified'] = array_merge($data['studentModified'],$tempModified );
            \common\models\StudentExamOndemand::deleteAll('student_id =:studentId', [':studentId' => $model->id]);
        }
        
        
       
       // echo "<pre>";print_r($data);exit;
        return $data;
    }
    
     public static function checkPublicExamEligibilty($studentModel, $returnMsg = false){
        // $msg = 'Not Eligible - ';
        if($studentModel->is_exam_fee == Student::EXAM_FEE_NOT_ELIGIBLE){
            // throw new \components\exceptions\AppException($msg . 'Current admission block 1: You are registered for next admission session');
            $msg = 'Current admission block 1: You are registered for next admission session';
        }
        if($studentModel->is_exam_fee == Student::EXAM_FEE_DURATION_EXPIRED){
            // throw new \components\exceptions\AppException($msg . 'Duration Expired');
            $msg = 'Duration Expired';
        }
//        if($studentModel->is_exam_fee == Student::EXAM_FEE_MCASE){
//            throw new \components\exceptions\AppException($msg . "You don't have minimum 2 years gap between passing 10th and 12th. You can apply only for maximum 4 subjects");
//        }
        if($studentModel->is_exam_fee == Student::EXAM_FEE_STREAM){
            // throw new \components\exceptions\AppException($msg .'Stream 3, 4: You are not registered for Public Exams');
            $msg = 'Stream 3, 4: You are not registered for Public Exams';
        }
        if($studentModel->is_exam_fee == Student::EXAM_FEE_RECENT_PAID){
            // throw new \components\exceptions\AppException($msg . 'You were registered for April 2024 exam. You will be able to pay the exam fee after the declaration of the result');
            $msg = 'You were registered for April 2025 exam. You will be able to pay the exam fee after the declaration of the result';
        }
        if($studentModel->is_exam_fee == Student::EXAM_FEE_RECENT_ADMISSION){
        //  throw new \components\exceptions\AppException($msg .'Current admission block 1: You are registered for next admission session');
            $msg = 'Current admission block 2: You are registered for next admission session';
        }
        if($studentModel->is_exam_fee == Student::EXAM_FEE_RW){
        //  throw new \components\exceptions\AppException($msg .'RW: Result withheld');
            $msg = 'RW: Result withheld';
        }
        if($studentModel->is_exam_fee != Student::EXAM_FEE_ELIGIBLE && $studentModel->is_exam_fee != Student::EXAM_FEE_MCASE ){
        //  throw new \components\exceptions\AppException('You are not allowed to pay Exam Fee');
            $msg = 'You are not allowed to pay Exam Fee';
        }

        //students for academic year 2024 12 block or greater are not allowed to pay exam fee
        if($studentModel->academic_year_code > AcademicYear::ACADEMIC_YEAR_2025 || ($studentModel->academic_year_code == AcademicYear::ACADEMIC_YEAR_2025 && $studentModel->block_code == Block::STREAM_1BLOCK_1_CODE) ){
            $msg = 'You are not allowed to pay Exam Fee';
        }

        //students for academic year less then 2020 or 2020 and block 11 are not eligible to pay exam fee
        if($studentModel->academic_year_code < AcademicYear::ACADEMIC_YEAR_2020 || ($studentModel->academic_year_code == AcademicYear::ACADEMIC_YEAR_2020 && $studentModel->block_code == Block::STREAM_1BLOCK_1_CODE) ){
            $msg = 'You are not allowed to pay Exam Fee';
        }

        //Check for short fee pending or not
        $studentFeeModel = \common\models\StudentFee::findByStudentId($studentModel->id, [
            'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
            'payStatus' => 0
        ]);
        if(!empty($studentFeeModel)){
            $msg = 'You are not allowed to Pay Exam Fee Because you have not paid your short fee';
        }

        if ($returnMsg) {
            if (!empty($msg)) {
                return $studentModel->name . ' Not Eligible - ' . $msg;
            }
            return false;
        } elseif(!empty($msg)) {
            throw new \components\exceptions\AppException('Not Eligible - ' . $msg);
        }
        
    }

    public static function isStudentTransactionPending($studentId) {
        $transaction = Transaction::findByStudentId($studentId, [
            'payStatus' => [Transaction::TYPE_STATUS_FOR_CREATED],
            'greaterCreatedOn' => time() - 6 * 60 * 60
        ]);
        // print_r($transaction);die;
        
        if ($transaction) {
            return true;
        }
        $bulkTransaction = BulkTransactionDetail::findByStudentId($studentId, [
            'joinBulkTransaction' => 'innerJoin',
            'payStatus' => [BulkTransaction::TYPE_STATUS_FOR_CREATED],
            'greaterCreatedOn' => time() - 6 * 60 * 60
        ]);
        
        if ($bulkTransaction) {
            return true;
        }
        return false;
    }

    public static function getSubjectWiseMediumWiseAdmissionsData($params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.academic_year_code'),
                'student.regional_code rcCode',
                'regional.name rcName',
                'stream.name streamName',
                'block.name blockName',
                new \yii\db\Expression('(CASE WHEN student.course_code = 2 THEN "Secondary" WHEN student.course_code = 3 THEN "Sr Secondary" END) course'),
                'subject.code subjectCode',
                'subject.name subjectName',
                'medium.name medium',
                new \yii\db\Expression('COUNT(student_subject.student_id) Totalstudents')
            ],
            'joinStudentSubject' => 'innerJoin',
            'joinSubject' => 'innerJoin',
            'joinMedium' => 'innerJoin',
            'joinRegional' => 'innerJoin',
            'joinBlock' => 'innerJoin',
            'joinStream' => 'innerJoin',
            'payStatus' => Student::PAY_STATUS_PAID,
            'isTransferOfCredit' => StudentSubject::IS_TOC_NO,
            'isGreaterThanSubjectCode' => 200,
            'isLessThanSubjectCode' => Subject::SUBJECT_FABRICATION_MODULING_AND_WELDING,
            'groupBy' => [
                'student.academic_year_code',
                'student.stream_code',
                'student.block_code',
                new \yii\db\Expression('CASE WHEN student.course_code = 2 THEN "Secondary" WHEN student.course_code = 3 THEN "Sr Secondary" END'),
                'subject.code',
                'medium.name',
            ],
            'orderBy' => [
               'student.stream_code' => SORT_ASC,
               'student.block_code' => SORT_ASC,
               'subject.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getUserActivityData($params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT user.username'),
                'student.academic_year_code',
                'student.stream_code',
                'student.block_code',
                'stream.name streamName',
                'block.name blockName',
                'student_activity.application_type',
                new \yii\db\Expression('DATE(FROM_UNIXTIME(student_activity.created_on)) DateofActivity'),
                'student_activity.ip_address',
                new \yii\db\Expression("CASE WHEN student_activity.application_status = 0 THEN 'Pending'
                    WHEN student_activity.application_status = 1 THEN 'Confirmed'
                    WHEN student_activity.application_status = 2 THEN 'Rejected'
                    WHEN student_activity.application_status = 3 THEN 'Document Required'
                    WHEN student_activity.application_status = 4 THEN 'Verified'
                    WHEN student_activity.application_status = 5 THEN 'Provisional Confirmed' END ApplicationStatus"
                ),
                new \yii\db\Expression('COUNT(student.reference_no) TotRecProcessed'),
            ],
            'joinStudentActivity' => 'innerJoin',
            'joinUser' => 'innerJoin',
            'joinBlock' => 'innerJoin',
            'joinStream' => 'innerJoin',
            'payStatus' => Student::PAY_STATUS_PAID,
            'studentActivityApplicationStatus' => 0,
            'userNameNotIn' => ['superadmin','superadmin_hq','subadmin'],
            'groupBy' => [
                'student_activity.user_by',
                'student_activity.application_type',
                new \yii\db\Expression('DATE(FROM_UNIXTIME(student_activity.created_on))'),
                'student_activity.ip_address',
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getUserActivityDataOfStudent($params = [], $dateofActivity =null, $userName =null, $applicationType = null)
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT user.username'),
                'student.academic_year_code',
                'stream.name streamName',
                'block.name blockName',
                'student_activity.application_type',
                'student.name stuName',
                'student.reference_no refNo',
                new \yii\db\Expression('DATE(FROM_UNIXTIME(student_activity.created_on)) DateofActivity'),
                
                new \yii\db\Expression("CASE WHEN student_activity.application_status = 0 THEN 'Pending'
                    WHEN student_activity.application_status = 1 THEN 'Confirmed'
                    WHEN student_activity.application_status = 2 THEN 'Rejected'
                    WHEN student_activity.application_status = 3 THEN 'Document Required'
                    WHEN student_activity.application_status = 4 THEN 'Verified'
                    WHEN student_activity.application_status = 5 THEN 'Provisional Confirmed' END ApplicationStatus"
                ),
                
            ],
            'joinStudentActivity' => 'innerJoin',
            'joinUser' => 'innerJoin',
            'joinBlock' => 'innerJoin',
            'joinStream' => 'innerJoin',
            'payStatus' => Student::PAY_STATUS_PAID,
            'studentActivityApplicationStatus' => 0,
            'studentActivityDate' => $dateofActivity,
            'username' => $userName,
            'applicationType' => $applicationType,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function sourceIdentityType($search = null, $returnType = true)
    {
        $list = [
            self::SPECIAL_CATEGORY_PM_VIKAS => self::IDENTITY_TYPE_PM_VIKAS,
            self::SPECIAL_CATEGORY_LSC => self::IDENTITY_TYPE_LSC
        ];
        if(!empty($search)){
            $list = (!$returnType) ? array_flip($list) : $list;
            return array_key_exists($search, $list) ? $list[$search] : '';
        }
        return $list;
    }

    public static function getResultReportData($params = [])
    {
        //print_r($params);die;
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT student.enrollment_no as enrollNo'),
                'student.academic_year_code',
                'student.stream_code',
                'student.block_code',
                'block.name blockName',
                'student.course_code',
                'student.regional_code rcCode',
                'study_center.code as aiCode',
                'study_center.name as aiName',
                'regional.name as regionalName',
                'course.name as courseName',
            ],
            
            'joinBlock' => 'innerJoin',
            'joinCourse' => 'innerJoin',
            'joinRegional' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'payStatus' => self::PAY_STATUS_PAID,
            'streamCode' => Stream::STREAM_5CODE,
            'applicationStatus' => self::APPLICATION_STATUS_APPROVED,
            'isExamFee' => self::EXAM_FEE_ELIGIBLE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            //'printQ' => 1,
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getFormativeSubjects($enrollmentNo){
        
        $formativeSubjectDataUrl = "https://examsapi.nios.ac.in/v1/student/get-formative-subjects";
        $queryData = self::getAwardSubjectData($formativeSubjectDataUrl, [
            'enrollmentNo' => $enrollmentNo,
        ]);

        if(empty($queryData)){
            return false;
        }
        $queryData = \yii\helpers\Json::decode($queryData);
        return $queryData['data'];
    }

    public static function getSummativeSubjects($enrollmentNo){
        
        $formativeSubjectDataUrl = "https://examsapi.nios.ac.in/v1/student/get-summative-subjects";
        $queryData = self::getAwardSubjectData($formativeSubjectDataUrl, [
            'enrollmentNo' => $enrollmentNo,
        ]);

        if(empty($queryData)){
            return false;
        }
        $queryData = \yii\helpers\Json::decode($queryData);
        return $queryData['data'];
    }

    public static function getAwardSubjectData($url, $params = [])
    {

        $curl = curl_init();
        $data =  array(
            "enrollmentNo"=> $params['enrollmentNo'],
        );
        
        $data = \yii\helpers\Json::encode($data);
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTPHEADER => array("Content-Type: application/json"),
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $data
        ));
        
        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
            if(!empty($response)){
                return $response;
            }
            return false;
        }
    }
}

