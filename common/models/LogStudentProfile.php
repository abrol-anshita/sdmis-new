<?php

namespace common\models;

use common\models\base\Country;
use Yii;
use common\models\base\LogStudentProfile as BaseLogStudentProfile;
use common\models\caching\ModelCache;
use components\Helper;
use Exception;

/**
 * @author Jasbeer Singh
 */
class LogStudentProfile extends BaseLogStudentProfile
{
    const STATUS_PENDING = 0;
    const STATUS_ACCEPTED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_APPROVED = 3;
    const STATUS_FAILED = 4;

    const GENDER_MALE = 'M';
    const GENDER_FEMALE = 'F';
    const COURSE_NAME_SECONDARY = 10;
    const COURSE_NAME_SENIOR_SECONDARY = 12;
    const COURSE_NAME_OBE_A = 3;
    const COURSE_NAME_OBE_B = 5;
    const COURSE_NAME_OBE_C = 8;

    // source type
    const SOURCE_TYPE_TEJASVINI = 'tejasvini';    
    const SOURCE_TYPE_PM_VIKAS = 'pm_vikas';    
    const SOURCE_TYPE_LSC = 'lsc';    

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on','modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['source_type','tejasvini_id','iti_roll_no',
                'student_id','application_no','reference_no','enrollment_no',
                'stream_block','course_name','allocated_study_centre','student_name',
                'father_name','mother_name','postal_address','email','pin_code',
                'mobile_no','aadhar_number','permanent_address','pa_pin_code',
                'date_of_birth','gender','category','social_category','disability',
                'disability_description','medium_of_study','nationality','religious',
                'mother_tongue','geographical_area','extra_curricular','identity_no',
                'identity_type','economical_backward_class','previous_qualification',
                'previous_qualification_status','part_admission','dual_enrollment',
                'study_centre_preference_1','study_centre_preference_2','study_centre_preference_3',
                'family_income_per_year','father_educational_qualification',
                'mother_educational_qualification','rural_urban','nios_subject',
                'photo_url','signature_url','dob_proof_url','address_proof_url',
                'error','status','recieved_data','first_step_response','second_step_response']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'source_type' => 'cleanEncodeUTF8',
                        'tejasvini_id' => 'cleanEncodeUTF8',
                        'iti_roll_no' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'stream_block' => 'cleanEncodeUTF8',
                        'course_name' => 'cleanEncodeUTF8',
                        'allocated_study_centre' => 'cleanEncodeUTF8',
                        'student_name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'postal_address' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'pin_code' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'aadhar_number' => 'cleanEncodeUTF8',
                        'permanent_address' => 'cleanEncodeUTF8',
                        'pa_pin_code' => 'cleanEncodeUTF8',
                        'date_of_birth' => 'cleanEncodeUTF8',
                        'gender' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
                        'social_category' => 'cleanEncodeUTF8',
                        'disability' => 'cleanEncodeUTF8',
                        'disability_description' => 'cleanEncodeUTF8',
                        'medium_of_study' => 'cleanEncodeUTF8',
                        'nationality' => 'cleanEncodeUTF8',
                        'religious' => 'cleanEncodeUTF8',
                        'mother_tongue' => 'cleanEncodeUTF8',
                        'geographical_area' => 'cleanEncodeUTF8',
                        'extra_curricular' => 'cleanEncodeUTF8',
                        'identity_no' => 'cleanEncodeUTF8',
                        'identity_type' => 'cleanEncodeUTF8',
                        'economical_backward_class' => 'cleanEncodeUTF8',
                        'previous_qualification' => 'cleanEncodeUTF8',
                        'previous_qualification_status' => 'cleanEncodeUTF8',
                        'part_admission' => 'cleanEncodeUTF8',
                        'dual_enrollment' => 'cleanEncodeUTF8',
                        'study_centre_preference_1' => 'cleanEncodeUTF8',
                        'study_centre_preference_2' => 'cleanEncodeUTF8',
                        'study_centre_preference_3' => 'cleanEncodeUTF8',
                        'family_income_per_year' => 'cleanEncodeUTF8',
                        'father_educational_qualification' => 'cleanEncodeUTF8',
                        'mother_educational_qualification' => 'cleanEncodeUTF8',
                        'rural_urban' => 'cleanEncodeUTF8',
                        'nios_subject' => 'cleanEncodeUTF8',
                        'photo_url' => 'cleanEncodeUTF8',
                        'signature_url' => 'cleanEncodeUTF8',
                        'dob_proof_url' => 'cleanEncodeUTF8',
                        'address_proof_url' => 'cleanEncodeUTF8',
                        'error' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'recieved_data' => 'cleanEncodeUTF8',
                        'first_step_response' => 'cleanEncodeUTF8',
                        'second_step_response' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'source_type' => 'cleanEncodeUTF8',
                        'tejasvini_id' => 'cleanEncodeUTF8',
                        'iti_roll_no' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'stream_block' => 'cleanEncodeUTF8',
                        'course_name' => 'cleanEncodeUTF8',
                        'allocated_study_centre' => 'cleanEncodeUTF8',
                        'student_name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'postal_address' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'pin_code' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'aadhar_number' => 'cleanEncodeUTF8',
                        'permanent_address' => 'cleanEncodeUTF8',
                        'pa_pin_code' => 'cleanEncodeUTF8',
                        'date_of_birth' => 'cleanEncodeUTF8',
                        'gender' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
                        'social_category' => 'cleanEncodeUTF8',
                        'disability' => 'cleanEncodeUTF8',
                        'disability_description' => 'cleanEncodeUTF8',
                        'medium_of_study' => 'cleanEncodeUTF8',
                        'nationality' => 'cleanEncodeUTF8',
                        'religious' => 'cleanEncodeUTF8',
                        'mother_tongue' => 'cleanEncodeUTF8',
                        'geographical_area' => 'cleanEncodeUTF8',
                        'extra_curricular' => 'cleanEncodeUTF8',
                        'identity_no' => 'cleanEncodeUTF8',
                        'identity_type' => 'cleanEncodeUTF8',
                        'economical_backward_class' => 'cleanEncodeUTF8',
                        'previous_qualification' => 'cleanEncodeUTF8',
                        'previous_qualification_status' => 'cleanEncodeUTF8',
                        'part_admission' => 'cleanEncodeUTF8',
                        'dual_enrollment' => 'cleanEncodeUTF8',
                        'study_centre_preference_1' => 'cleanEncodeUTF8',
                        'study_centre_preference_2' => 'cleanEncodeUTF8',
                        'study_centre_preference_3' => 'cleanEncodeUTF8',
                        'family_income_per_year' => 'cleanEncodeUTF8',
                        'father_educational_qualification' => 'cleanEncodeUTF8',
                        'mother_educational_qualification' => 'cleanEncodeUTF8',
                        'rural_urban' => 'cleanEncodeUTF8',
                        'nios_subject' => 'cleanEncodeUTF8',
                        'photo_url' => 'cleanEncodeUTF8',
                        'signature_url' => 'cleanEncodeUTF8',
                        'dob_proof_url' => 'cleanEncodeUTF8',
                        'address_proof_url' => 'cleanEncodeUTF8',
                        'error' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'recieved_data' => 'cleanEncodeUTF8',
                        'first_step_response' => 'cleanEncodeUTF8',
                        'second_step_response' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (!empty($params['tejasviniId'])) {
            $modelAQ->andWhere($tableName . '.tejasvini_id =:tejasviniId', [':tejasviniId' => $params['tejasviniId']]);
        }
        
        if (!empty($params['identityNo'])) {
            $modelAQ->andWhere($tableName . '.identity_no =:identityNo', [':identityNo' => $params['identityNo']]);
        }

        if (isset($params['sourceType'])) {
            $modelAQ->andWhere($tableName . '.source_type =:sourceType', [':sourceType' => $params['sourceType']]);
        }

        if (isset($params['statusVal'])) {
            if(is_array($params['statusVal'])){
                $modelAQ->andWhere(['IN', $tableName . '.status', $params['statusVal']]);
            } else {
                $modelAQ->andWhere($tableName . '.status =:statusVal', [':statusVal' => $params['statusVal']]);
            }            
        }

        // echo $modelAQ->createCommand()->getRawSql(); die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByIdentityNo($identityNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['identityNo' => $identityNo], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function getStatusArr()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected'
        ];
    }

    public static function getDataStatus()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_ACCEPTED => 'Successful',
            self::STATUS_FAILED => 'Failed',
        ];
    }

    public static function getStatusName($status)
    {
        $statusArr = self::getStatusArr();
        if (isset($statusArr[$status])) {
            return $statusArr[$status];
        }
        return '';
    }

    public static function getCourseName($course_name)
    {
        if ($course_name == self::COURSE_NAME_SENIOR_SECONDARY) {
            return 'Senior Secodary';
        } elseif ($course_name == self::COURSE_NAME_SECONDARY) {
            return 'Secodary';
        } elseif ($course_name == self::COURSE_NAME_OBE_C) {
            return 'OBE Level C';
        } elseif ($course_name == self::COURSE_NAME_OBE_B) {
            return 'OBE Level B';
        } elseif ($course_name == self::COURSE_NAME_OBE_A) {
            return 'OBE Level A';
        }
    }

    public static function attributeApiMapping()
    {
        return [
            'tejasvini_id' => 'id',
            'application_no' => 'applicationNo',
            'reference_no' => 'referenceNo',
            'enrollment_no' => 'enrollmentNo',
            'stream_block' => 'Stream Block',
            'allocated_study_centre' => 'allocatedStudyCentre',
            'student_name' => 'nameOfCandidate',
            'father_name' => 'nameOfFather',
            'mother_name' => 'nameOfMother',
            'postal_address' => 'postalAddress',
            'pin_code' => 'pinCode',
            'email' => 'email',
            'mobile_no' => 'mobileNo',
            'aadhar_number' => 'aadharNumber',
            'permanent_address' => '',
            'pa_pin_code' => 'Pa Pin Code',
            'date_of_birth' => 'dateOfBirth',
            'gender' => 'gender',
            'category' => 'category',
            'social_category' => 'socialCategory',
            'disability' => 'disability',
            'subject_name' => 'subjectName',
            'disability_description' => 'disabilityDescription',
            'medium_of_study' => 'mediumOfStudy',
            'nationality' => 'nationality',
            'religious' => 'religious',
            'mother_tongue' => 'motherTongue',
            'geographical_area' => 'geographicalArea',
            'extra_curricular' => 'extraCurricular',
            'identity_no' => 'identityNo',
            'identity_type' => 'identityType',
            'economical_backward_class' => 'economicalBackwardClass',
            'previous_qualification' => 'previousQualification',
            'previous_qualification_status' => 'previousQualificationStatus',
            'part_admission' => 'partAdmission',
            'dual_enrollment' => 'dualEnrollment',
            'study_centre_preference_1' => 'studyCentrePreferenceBasis1',
            'study_centre_preference_2' => 'studyCentrePreferenceBasis2',
            'study_centre_preference_3' => 'studyCentrePreferenceBasis3',
            'family_income_per_year' => 'familyIncomePerYear',
            'father_educational_qualification' => 'fatherEducationalQualification',
            'mother_educational_qualification' => 'motherEducationalQualification',
            'rural_urban' => 'ruralUrbanFlag',
            'course_name' => 'courseName',
            'village' => 'village',
            'permanent_address_flag' => 'permanentAddressFlag',
            'disadvantage_group' => 'disadvantageGroup',
            'employement_status' => 'employementStatus',
            'declaration1' => 'declaration1',
            'declaration2' => 'declaration2',
            'declaration3' => 'declaration3',
            'declaration4' => 'declaration4',
            'nios_subject' => 'niosAgywSubjectDetails',
            'district_name' => 'districtName',
            'block_city_name' => 'blockCityName',
            'cluster_name' => 'clusterName',
            'club_name' => 'clubName',
            'niosAgywSubjectDetails' => 'niosAgywSubjectDetails',
            'master_status' => 'masterStatus',
            'photo_url' => 'photoUrl',
            // 'photo_bytes' => 'photoBytes',
            'signature_url' => 'signatureUrl',
            // 'signature_bytes' => 'signatureBytes',
            'dob_proof_url' => 'dobProofUrl',
            // 'dob_proof_bytes' => 'dobProofBytes',
            'address_Proof_url' => 'addressProofUrl',
            // 'address_proof_bytes' => 'addressProofBytes'
        ];
    }

    public static function getDataTejasvini()
    {
        try {            
            $tejasviniApi = new \components\TejasviniApi;
            $tokenResp = $tejasviniApi->init();
            // var_dump($tokenResp);die;
            if (!is_array($tokenResp) && $tokenResp['status'] != 200) {
                throw new Exception($tokenResp['message']);
            }
            $dataArr = $tejasviniApi->getAllStudentData();            
            // // $dataStr = file_get_contents('https://uattejaswini.jharkhand.gov.in/api/v1/nios/allApplication', false, stream_context_create(array(
            // //     "ssl" => array(
            // //         "verify_peer" => false,
            // //         "verify_peer_name" => false,
            // //     )
            // // )));
            // $dataArr = json_decode($dataStr, true);
            if (empty($dataArr)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid data from  API'));
            }

            // echo '<pre>'; print_r($dataArr); die;
            foreach ($dataArr as $logStudentData) {
                // echo '<br>'. $logStudentData['id'].'-'.$logStudentData['applicationNo'];
                if (isset($logStudentData['dateOfBirth'])) {
                    $logStudentData['dateOfBirth'] = date('Y-m-d', strtotime($logStudentData['dateOfBirth']));
                }

                $logStudentProfileModel = self::findById($logStudentData['id'], ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'resultCount' => ModelCache::RETURN_ONE]);
                // print_r($logStudentProfileModel);die;
                if (!$logStudentProfileModel) {
                    $logStudentProfileModel = new LogStudentProfile();
                }

                $attrApiMapping = self::attributeApiMapping();

                foreach ($attrApiMapping as $modelKey => $dataKey) {
                    // echo $modelKey . " " . $dataKey . "<br>";
                    // echo '<pre>'; print_r($logStudentProfileModel->attributes);die;
                    if (array_key_exists($modelKey, $logStudentProfileModel->attributes)) {
                        $dataVal = $logStudentData[$dataKey] ?? null;
                        if (is_array($dataVal)) {
                            $dataVal = json_encode($dataVal);
                        }
                        $logStudentProfileModel->{$modelKey} = $dataVal;
                    }
                }
                $logStudentProfileModel->student_id = null;
                $logStudentProfileModel->source_type = self::SOURCE_TYPE_TEJASVINI;
                $logStudentProfileModel->course_name = (int) $logStudentProfileModel->course_name;
                // $logStudentProfileModel->recieved_data = json_encode($logStudentData);
                $logStudentProfileModel->recieved_data = 'tteee';
                // echo '<pre>'; print_r($logStudentProfileModel);die;
                if ($logStudentProfileModel->save()) {
                    continue;
                }
                throw new \Exception(json_encode($logStudentProfileModel->getErrors()));
            }
            return true;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public static function syncData()
    {

        try {
            $logStudentProfileModels = self::findByParams([
                'statusVal' => [
                    self::STATUS_PENDING, 
                    // self::STATUS_REJECTED
                ],
                'sourceType' => self::SOURCE_TYPE_PM_VIKAS,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            $responseData = [];
            // echo '<pre>'; print_r($logStudentProfileModels);die;
            foreach ($logStudentProfileModels as $lsk=>$logStudentModel) {                
                // echo $logStudentModel->id. '<br>';
                $transaction = Yii::$app->db->beginTransaction();
                // echo '<pre>';print_r($logStudentData);die;
                $email = $logStudentModel->email;
                $existingStudent = Student::findByUsername($email, [
                    'resultCount' => ModelCache::RETURN_ONE
                ]);
                $errorMessage = null;
                $studentId = null;
                $studentGuid = null;
                $logStatus = self::STATUS_PENDING;
                $password = Yii::$app->security->generateRandomString(8);
                if ($existingStudent) {
                    $errorMessage = 'Email: ' . $email . ' already exist';
                } else {
                    $studentModel = new Student();                    
                    $studentModel->setPassword($password);
                    $studentModel->name = $logStudentModel->student_name;
                    $studentModel->father_name = $logStudentModel->father_name;
                    $studentModel->mother_name = $logStudentModel->mother_name;
                    $studentModel->email = $logStudentModel->email;
                    $studentModel->mobile_no = $logStudentModel->mobile_no;
                    $studentModel->date_of_birth = $logStudentModel->date_of_birth;
                    $studentModel->aadhaar_number = $logStudentModel->aadhar_number;
                    if ($logStudentModel->gender == self::GENDER_MALE) {
                        $studentModel->gender = Student::GENDER_MALE;
                    } elseif ($logStudentModel->gender == self::GENDER_FEMALE) {
                        $studentModel->gender = Student::GENDER_MALE;
                    } else {
                        $studentModel->gender = Student::GENDER_TRANSGENDER;
                    }

                    $studentModel->identity_type = $logStudentModel->identity_type;
                    $studentModel->identity_no = $logStudentModel->identity_no;
                    $medium_of_study = $logStudentModel->medium_of_study;
                    $mediumCode = '';
                    if (!empty($medium_of_study)) {
                        $mediumCode = Medium::getMediumCodeByName($medium_of_study);
                    }
                    $studentModel->medium_code = $mediumCode;
                    $nationality = $logStudentModel->nationality;
                    $nationality_id = null;
                    if ($nationality) {
                        $listModel = ListType::findByListType(ListType::NATIONALITY, [
                            'name' => $nationality,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        // echo '<pre>'; print_r($religiousModel);die;
                        if ($listModel) {
                            $nationality_id = $listModel['id'];
                        }
                    }
                    $studentModel->nationality_id = $nationality_id;
                    $religious = $logStudentModel->religious;
                    $religion_id = null;
                    if ($religious) {
                        $religiousModel = ListType::findByListType(ListType::RELIGION, [
                            'name' => $religious,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        // echo '<pre>'; print_r($religiousModel);die;
                        if ($religiousModel) {
                            $religion_id = $religiousModel['id'];
                        }
                    }
                    
                    $studentModel->religion_id = $religion_id;
                    $mother_tongue = $logStudentModel->mother_tongue;
                    $mother_tongue_id = null;
                    if ($mother_tongue) {
                        $motherTongueModel = ListType::findByListType(ListType::MOTHER_TONUGE, [
                            'name' => $mother_tongue,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($motherTongueModel) {
                            $mother_tongue_id = $motherTongueModel['id'];
                        }
                    }
                    
                    $studentModel->mother_tongue_id = $mother_tongue_id;
                    $geographical_area = $logStudentModel->geographical_area;
                    $geographical_area_id = null;
                    if ($geographical_area) {
                        $geoAreaModel = ListType::findByListType(ListType::GEOGRAPHICAL_AREA, [
                            'name' => $geographical_area,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($geoAreaModel) {
                            $geographical_area_id = $geoAreaModel['id'];
                        }
                    }
                    $studentModel->geographical_area_id = $geographical_area_id;
                    $extra_curricular = $logStudentModel->extra_curricular;
                    $extra_curricular_id = null;
                    if ($extra_curricular) {
                        $extraCarricularModel = ListType::findByListType(ListType::CURRICULAR, [
                            'name' => $extra_curricular,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($extraCarricularModel) {
                            $extra_curricular_id = $extraCarricularModel['id'];
                        }
                    }
                    $studentModel->extra_curricular_id = $extra_curricular_id;
                    $economical_backward_class = $logStudentModel->economical_backward_class;
                    $economically_backward_class_id = null;
                    if ($extra_curricular) {
                        $ecoClassModel = ListType::findByListType(ListType::ECONOMICALLY_BACKWORDS, [
                            'name' => $economical_backward_class,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($ecoClassModel) {
                            $economically_backward_class_id = $ecoClassModel['id'];
                        }
                    }
                    $studentModel->economically_backward_class_id = $economically_backward_class_id;
                    $previous_qualification = $logStudentModel->previous_qualification;
                    $previous_qualification_id = null;
                    if ($previous_qualification) {
                        $preQualModel = ListType::findByListType(ListType::PREVIOUS_QUAL, [
                            'name' => $previous_qualification,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($preQualModel) {
                            $previous_qualification_id = $preQualModel['id'];
                        }
                    }                    
                    $studentModel->previous_qualification_id = $previous_qualification_id;
                    $previous_qualification_status = $logStudentModel->previous_qualification_status;
                    if ($previous_qualification_status == 'Pass') {
                        $previous_qualification_status = Student::PREVIOS_QUAL_STATUS_PASS;
                    } else {
                        $previous_qualification_status = Student::PREV_QUAL_STATUS_FAIL_COMP;
                    }
                    $studentModel->previous_qualification_status = $previous_qualification_status;
                    $part_admission = $logStudentModel->part_admission;
                    $part_admission_id = null;
                    if ($part_admission) {
                        $partAdmModel = ListType::findByListType(ListType::PART_ADMISSION, [
                            'name' => $part_admission,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($partAdmModel) {
                            $previous_qualification_id = $partAdmModel['id'];
                        }
                    }
                    $studentModel->part_admission = $part_admission_id;
                    $father_educational_qualification = $logStudentModel->father_educational_qualification;
                    $father_educational_qualification_id = null;
                    if ($part_admission) {
                        $qualModel = ListType::findByListType(ListType::EDUCATIONAL_QUALIFICATION, [
                            'name' => $father_educational_qualification,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($qualModel) {
                            $father_educational_qualification_id = $qualModel['id'];
                        }
                    }
                    $studentModel->father_educational_qualification_id = $father_educational_qualification_id;
                    $mother_educational_qualification = $logStudentModel->mother_educational_qualification;
                    $mother_educational_qualification_id = null;
                    if ($part_admission) {
                        $qualModel = ListType::findByListType(ListType::EDUCATIONAL_QUALIFICATION, [
                            'name' => $mother_educational_qualification,
                            'resultCount' => ModelCache::RETURN_ONE

                        ]);
                        if ($qualModel) {
                            $mother_educational_qualification_id = $qualModel['id'];
                        }
                    }
                    $studentModel->mother_educational_qualification_id = $mother_educational_qualification_id;
                    $family_income_per_year = $logStudentModel->family_income_per_year;
                    $family_income_per_year_id = null;
                    if ($family_income_per_year) {
                        $incomeModel = ListType::findByListType(ListType::ANNUAL_FAMILY_INCOME, [
                            'name' => $family_income_per_year,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($incomeModel) {
                            $family_income_per_year_id = $incomeModel['id'];
                        }
                    }
                    $studentModel->annual_family_income_id = $family_income_per_year_id;
                    $category = $logStudentModel->category;
                    $category_id = null;
                    if ($category) {
                        $catModel = ListType::findByListType(ListType::CATEGORY, [
                            'name' => $category,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($catModel) {
                            $category_id = $catModel['id'];
                        }
                    }
                    $studentModel->social_class_id = $category_id;
                    $disability = $logStudentModel->disability;
                    $disability_id = null;
                    if ($disability) {
                        $disModel = ListType::findByListType(ListType::DISABILITY, [
                            'name' => $disability,
                            'resultCount' => ModelCache::RETURN_ONE
                        ]);
                        if ($disModel) {
                            $disability_id = $disModel['id'];
                        }
                    }
                    $studentModel->disability_id = $disability_id;

                    if (!empty($logStudentModel->allocated_study_centre)) {
                        $studyCenterModel = StudyCenter::findByCode($logStudentModel->allocated_study_centre);
                        if ($studyCenterModel) {
                            $studentModel->study_center_id = $studyCenterModel['id'];
                        }
                    }

                    $studentModel->master_name = \components\Helper::convertParamsToString([
                        'name' => strtolower($studentModel->name),
                        'motherName' => strtolower($studentModel->mother_name),
                        'fatherName' => strtolower($studentModel->father_name),
                        'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                        'gender' => strtolower($studentModel->gender)
                    ]);

                    // echo '<pre>'; print_r($studentModel);die;
                    // stream code and block for testing
                    $studentModel->regional_code = \common\models\Regional::REGION_CODE_RANCHI;
                    $studentModel->academic_year_code = \common\models\AcademicYear::ACADEMIC_YEAR_2022;
                    if ($logStudentModel->course_name == self::COURSE_NAME_SENIOR_SECONDARY) {
                        $studentModel->stream_code = Stream::STREAM_1CODE;
                        $studentModel->block_code = Block::BLOCK_1CODE;
                        $studentModel->course_code = Course::SENIOR_SECONDARY;
                    } elseif ($logStudentModel->course_name == self::COURSE_NAME_SECONDARY) {
                        $studentModel->stream_code = Stream::STREAM_1CODE;
                        $studentModel->block_code = Block::BLOCK_1CODE;
                        $studentModel->course_code = Course::SECONDARY;
                    } elseif ($logStudentModel->course_name == self::COURSE_NAME_OBE_C) {
                        $studentModel->stream_code = Stream::STREAM_5CODE;
                        $studentModel->block_code = Block::BLOCK_1CODE;
                        $studentModel->course_code = Course::OBE_LEVEL_C;
                    } elseif ($logStudentModel->course_name == self::COURSE_NAME_OBE_B) {
                        $studentModel->stream_code = Stream::STREAM_5CODE;
                        $studentModel->block_code = Block::BLOCK_1CODE;
                        $studentModel->course_code = Course::OBE_LEVEL_B;
                    } elseif ($logStudentModel->course_name == self::COURSE_NAME_OBE_A) {
                        $studentModel->stream_code = Stream::STREAM_5CODE;
                        $studentModel->block_code = Block::BLOCK_1CODE;
                        $studentModel->course_code = Course::OBE_LEVEL_A;
                    }
                    $nameParams = [
                        'name' => strtolower($studentModel->name),
                        'motherName' => strtolower($studentModel->mother_name),
                        'fatherName' => strtolower($studentModel->father_name),
                        'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                        'gender' => strtolower($studentModel->gender),
                    ];
                    $result = Student::checkUniqueStudent($studentModel->course_code, $nameParams);

                    if ($result === true) {
                        throw new Exception('Student details already exist');
                    }
                    
                    Student::ValidateDateOfBirth([
                        'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                        'streamCode' => $studentModel->stream_code,
                        'blockCode' => $studentModel->block_code,
                        'courseCode' => $studentModel->course_code,
                        'academicYearCode' => $studentModel->academic_year_code
                    ]);
                    $responseData[0] = [
                        "tejasvini_id" => $logStudentModel->application_no,
                        "nios_student_id" => null,
                        "nios_status" => "Pending",
                        "error" => "",
                        "reference_no" => "",
                        "enrollment_no" => null,
                        "study_center" => "",
                        "stream" => $studentModel->stream_code,
                        "block" => $studentModel->block_code,
                        "payment_status" => "Payment Pending"
                    ];
                    // $studentModel->course_code = $logStudentModel->course_name;                    
                    if ($studentModel->save()) {
                        // echo $studentModel->id;die;
                        $studentId = $studentModel->id;
                        $studentGuid = $studentModel->guid;
                        $subjectArr = json_decode($logStudentModel->nios_subject);
                        if (is_array($subjectArr) && count($subjectArr) > 0) {
                            foreach ($subjectArr as $subjectData) {                                
                                $studentSubjectModel = new StudentSubject();
                                $studentSubjectModel->student_id = $studentModel->id;
                                $studentSubjectModel->subject_code = $subjectData->niosClassSubjectMaster->subjectCode;
                                $studentSubjectModel->course_group_id = CourseGroupSubject::getCode($subjectData->niosClassSubjectMaster->subjectCode);
                                // echo '<pre>'; print_r($studentSubjectModel);
                                if (!$studentSubjectModel->save()) {
                                    $errorMessage = Helper::convertModelErrorsToString($studentSubjectModel->getErrors());
                                    // continue;
                                    $studentId = null;
                                    $studentGuid = null;
                                    $logStatus = self::STATUS_REJECTED;
                                    $transaction->rollBack();
                                    break;
                                }
                            }
                        }
                    } else {
                        $logStatus = self::STATUS_REJECTED;
                        // print_r(Helper::convertModelErrorsToString($studentModel->getErrors()));die;
                        $errorMessage = Helper::convertModelErrorsToString($studentModel->getErrors());
                        $transaction->rollBack();
                        // throw new \Exception();
                    }
                }

                if ($errorMessage === null) {
                    $transaction->commit();
                    Yii::$app->email->sendRegistrationSuccessEmail($studentId, $password);
                    $logStatus = self::STATUS_ACCEPTED;
                    $referenceNo = Student::generateReferenceNumber($studentId, true);
                    if ($referenceNo) {
                        $responseData[0]['reference_no'] = $referenceNo;
                    }
                    $responseData[0]['nios_status'] = 'Accepted';
                    $responseData[0]['nios_student_id'] = $studentGuid;
                }
                $responseData[0]['error'] = $errorMessage;
                $tejasviniApi = new \components\TejasviniApi;

                $apiResp = $tejasviniApi->postStudentData($responseData);
                
                $logStudentModel->student_id = $studentId;
                $logStudentModel->error = $errorMessage;
                $logStudentModel->status = $logStatus;
                $logStudentModel->first_step_reponse = json_encode([
                    'request' => $responseData,
                    'response' => $apiResp
                ]);
                $logStudentModel->save(false, ['student_id', 'error', 'status', 'first_step_reponse']);
            }           
            return true;
        } catch (\Exception $e) {
            $responseData[0]['error'] = $e->getMessage();
            $tejasviniApi->postStudentData($responseData);
            // echo $e->getMessage();die;
            throw new \Exception($e->getMessage());
        }
    }

    public static function attributeMappingPmVikas()
    {
        // mapping
        return [
            'identity_no' => 'identityNo',
            'student_name' => 'nameOfStudent',
            'father_name' => 'fatherName',
            'mother_name' => 'motherName',
            'aadhar_number' => 'aadhaarNumber',
            'email' => 'email',
            'mobile_no' => 'mobileNo',
            'date_of_birth' => 'dob',
            'gender' => 'gender',
            'course_name' => 'courseCode',
            'study_centre_preference_1' => 'studyCenterCode',
        ];

        // sample data & keys
        // "identityNo": "CAN_20808609", // CandidateId for PM Vikas
        // "nameOfStudent": "Shailendra Kumar Patel",
        // "fatherName": "S.D. Patel",
        // "motherName": "MAYA Patel",
        // "aadhaarNumber": "422183946048",
        // "email": "shailendracs2011@gmail.com",
        // "mobileNo": 8076227430,
        // "dob": "2016-01-17",
        // "gender": "male", // 'male','female','transgender'
        // "courseCode": 2, // 2,
        // "studyCenterCode" : 82919
    }

    public static function genderOptions($gender = null, $flip = false)
    {
        $list = [
            'male' => 'm',
            'female' => 'f',
            'transgender' => 'o',
        ];
        $list = $flip ? array_flip($list) : $list;
        if(!empty($gender)){
            return array_key_exists($gender,$list) ? $list[$gender] : '';
        }
        return $list;
    }

    public static function saveStudentApiData($sourceId, $dataArr)
    {
        try {            

            if (empty($dataArr)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Data is empty'));
            }

            $dataIds = $dataFailedIds = [];
            $sourceType = self::sourceTypeIds($sourceId);
            foreach ($dataArr as $logStudentData) {
                $identityNo = $logStudentData['identityNo'];
                $dataIds[] = $identityNo;

                // checking if already present 
                $logStudentProfileModel = self::findByIdentityNo($identityNo, [
                    'sourceType' => $sourceType,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
                    'resultCount' => ModelCache::RETURN_ONE
                ]);
                if (!empty($logStudentProfileModel)) {
                    $dataFailedIds[$identityNo] = 'Entry for Identity No('.$identityNo.') already exists.';
                    continue ;
                }
                
                $logStudentProfileModel = new LogStudentProfile();
                $logStudentProfileModel->student_id = null;
                $logStudentProfileModel->source_type = $sourceType;
                
                $attrApiMapping = self::attributeMappingPmVikas();
                $saveAttributes = [
                    'student_id',
                    'source_type'
                ];
                foreach ($attrApiMapping as $modelKey => $dataKey) {
                    if (array_key_exists($modelKey, $logStudentProfileModel->attributes)) {
                        $dataVal = $logStudentData[$dataKey] ?? null;
                        if ($dataKey == 'dob') {
                            $dataVal = date('Y-m-d', strtotime($logStudentData[ $dataKey ]));
                        }
                        if ($dataKey == 'gender') {
                            $dataVal = self::genderOptions($logStudentData[ $dataKey ]);
                        }
                        if (is_array($dataVal)) {
                            $dataVal = json_encode($dataVal);
                        }
                        $logStudentProfileModel->{$modelKey} = $dataVal;
                        $saveAttributes[] = $modelKey;
                    }
                }

                if ($logStudentProfileModel->save(false,$saveAttributes)) {
                    continue;
                }
                $dataFailedIds[$identityNo] = $logStudentProfileModel->getErrors();
                // throw new \Exception(json_encode($logStudentProfileModel->getErrors()));
            }
            return [
                'success' => $dataIds,
                'failed' => $dataFailedIds
            ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public static function syncStudentApiData($sourceType, $options = [])
    {
        try {
            $skipException = false; 
            if(!empty($options['skipException'])){
                $skipException = true; // using it to continue processing other source ids on a cron job 
            }

            $sourceId = self::sourceTypeIds($sourceType, false);
            if(empty($sourceId) && !$skipException){
                if($skipException) return [];
                throw new Exception('Source Type Missing or Invalid');
            }

            $entityStatus = [
                self::STATUS_PENDING,
            ];
            if(!empty($options['addedStatus'])){
                $entityStatus = array_merge($entityStatus,$options['addedStatus']);
            }
            $logStudentProfileModels = self::findByParams([
                'statusVal' => $entityStatus,
                'sourceType' => $sourceType,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            if(empty($logStudentProfileModels) && !$skipException){
                if($skipException) return [];
                throw new Exception('No Pending Data Found.');
            }
            $responseData = $studyCentersCodeIds = [];
            foreach ($logStudentProfileModels as $lsk => $logStudentModel) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $email = $logStudentModel->email;
                    $existingStudent = Student::findByUsername($email, [
                        'resultCount' => ModelCache::RETURN_ONE
                    ]);

                    $errorMessage = null;
                    $logStatus = self::STATUS_PENDING;
                    // $password = Yii::$app->security->generateRandomString(8); // uncomment if required

                    if ($existingStudent) {
                        $errorMessage = 'Email: ' . $email . ' already exist';
                    } else {
                        $studentModel = new Student();
                        // $studentModel->setPassword($password); // uncomment 
                        $studentModel->name = $logStudentModel->student_name;
                        $studentModel->father_name = $logStudentModel->father_name;
                        $studentModel->mother_name = $logStudentModel->mother_name;
                        $studentModel->email = $logStudentModel->email;
                        $studentModel->mobile_no = $logStudentModel->mobile_no;
                        $studentModel->date_of_birth = date('Y-m-d',strtotime($logStudentModel->date_of_birth));
                        $studentModel->aadhaar_number = $logStudentModel->aadhar_number;
                        $studentModel->gender = self::genderOptions($logStudentModel->gender,true);

                        $studentModel->is_special_category = $sourceId;

                        $identityType = \common\models\Student::sourceIdentityType($sourceId);
                        $studentModel->identity_type = $identityType;
                        $studentModel->identity_no = $logStudentModel->identity_no; // identity_no id stores sources's candidate/student id
          
                        $studyCenterCode = $logStudentModel->study_centre_preference_1;
                        if(!array_key_exists($studyCenterCode, $studyCentersCodeIds)){
                            $studyCenter = \common\models\StudyCenter::findByCode($studyCenterCode,[
                                'selectCols' => ['id'],
                                'resultCount' => ModelCache::RETURN_ONE
                            ]);
                            if(empty($studyCenter)){
                                throw new Exception('Study Center( '.$studyCenterCode.' ) does not exist');
                            }
                            $studyCentersCodeIds[ $studyCenterCode ] = $studyCenter['id'];
                        }
                        $studyCenterId = $studyCentersCodeIds[ $studyCenterCode ];
                        
                        $studentModel->study_center_id = $studyCenterId;
                        $studentModel->master_name = \components\Helper::convertParamsToString([
                            'name' => strtolower($studentModel->name),
                            'motherName' => strtolower($studentModel->mother_name),
                            'fatherName' => strtolower($studentModel->father_name),
                            'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                            'gender' => strtolower($studentModel->gender)
                        ]);
    
                        // stream code and block for testing
                        $studentModel->stream_code = Stream::STREAM_1CODE;
                        $studentModel->block_code = Block::getActiveBlock($studentModel->stream_code);
                        $studentModel->course_code = $logStudentModel->course_name;
                        $studentModel->academic_year_code = AcademicYear::getActiveAcademicYearCode( $studentModel->stream_code);

                        $nameParams = [
                            'name' => strtolower($studentModel->name),
                            'motherName' => strtolower($studentModel->mother_name),
                            'fatherName' => strtolower($studentModel->father_name),
                            'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                            'gender' => strtolower($studentModel->gender),
                        ];
                        $result = Student::checkUniqueStudent($studentModel->course_code, $nameParams);
    
                        if ($result === true) {
                            throw new Exception('Student details already exist');
                        }
    
                        Student::ValidateDateOfBirth([
                            'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                            'streamCode' => $studentModel->stream_code,
                            'blockCode' => $studentModel->block_code,
                            'courseCode' => $studentModel->course_code,
                            'academicYearCode' => $studentModel->academic_year_code
                        ]);
        
                        if ($studentModel->save()) {
                            $logStudentModel->student_id = $studentModel->id;
                            // Creating entry for student study center
                            $studentStudyCenter = new \common\models\StudentStudyCenter();
                            $studentStudyCenter->student_id = $studentModel->id;
                            $studentStudyCenter->study_center_id = $studentModel->study_center_id;
                            $studentStudyCenter->perference = \common\models\StudentStudyCenter::PREFERENCE_1;
                            if(!$studentStudyCenter->save()){
                                $logStatus = self::STATUS_FAILED;
                                $errorMessage = Helper::convertModelErrorsToString($studentStudyCenter->getErrors());
                            }
                        } else {
                            $logStatus = self::STATUS_FAILED;
                            $errorMessage = Helper::convertModelErrorsToString($studentModel->getErrors());
                        }
                    }
    
                    if ($errorMessage === null) {
                        // Yii::$app->email->sendRegistrationSuccessEmail($studentId, $password);
                        $logStatus = self::STATUS_ACCEPTED;
                    } else {
                        $responseData['error'][ $logStudentModel->identity_no ] = $errorMessage;
                    }

                    $logStudentModel->error = $errorMessage;
                    $logStudentModel->status = $logStatus;
                    $logStudentModel->save(false, ['student_id', 'error', 'status']);

                    $transaction->commit();
                } catch (\Exception $ex) {          
                    $transaction->rollBack();
                    // saving the failed status 
                    $logStudentModel->error = $ex->getMessage();
                    $logStudentModel->status = self::STATUS_FAILED;
                    $logStudentModel->save(false,['error','status']);

                    $responseData['error'][ $logStudentModel->identity_no ] = $logStudentModel->error;
                }
            }
            return $responseData;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Processes all saved pending student api data by source id
     */
    public static function processStudentApiData()
    {
        $sourceIds = !empty(Yii::$app->params['studentDataApiCronProcessSourceIds']) ? Yii::$app->params['studentDataApiCronProcessSourceIds'] : [];
        $sourceTypes = array_flip(LogStudentProfile::sourceTypeIds());
        foreach($sourceIds as $sourceId){
            if(!empty($sourceTypes[ $sourceId ])){
                $sourceType = $sourceTypes[ $sourceId ];
                LogStudentProfile::syncStudentApiData($sourceType,['skipException' => true]);
            }
        }
    }

    public static function sourceTypeIds($search = null, $returnType = true)
    {
        $list = [
            self::SOURCE_TYPE_PM_VIKAS => \common\models\Student::SPECIAL_CATEGORY_PM_VIKAS,
            self::SOURCE_TYPE_LSC => \common\models\Student::SPECIAL_CATEGORY_LSC
        ];
        if(!empty($search)){
            $list = $returnType ? array_flip($list) : $list;
            return array_key_exists($search, $list) ? $list[$search] : '';
        }
        return $list;
    }    

    public static function sourceTypesList(){
        $list = [
            self::SOURCE_TYPE_PM_VIKAS => 'PM Vikas',
            self::SOURCE_TYPE_LSC => 'LSC'
        ];
        return $list;
    }
    
}
