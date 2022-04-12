<?php

namespace common\models;

use common\models\base\Country;
use Yii;
use common\models\base\LogStudentProfile as BaseLogStudentProfile;
use common\models\caching\ModelCache;
use Exception;

/**
 * @author Jasbeer Singh
 */
class LogStudentProfile extends BaseLogStudentProfile
{
    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    const GENDER_MALE = 'M';
    const GENDER_FEMALE = 'F';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => []
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        // 'request' => 'cleanEncodeUTF8',
                        // 'response' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        // 'request' => 'cleanEncodeUTF8',
                        // 'response' => 'cleanEncodeUTF8',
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

        if (isset($params['statusVal'])) {
            $modelAQ->andWhere($tableName . '.status =:statusVal', [':statusVal' => $params['statusVal']]);
        }

        // echo $modelAQ->createCommand()->getRawSql(); die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function attributeApiMapping()
    {
        return [
            'id' => 'id',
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
            'master_status' => 'masterStatus'
        ];
    }

    public static function getDataTejasvini()
    {
        try {
            $dataStr = file_get_contents('https://uattejaswini.jharkhand.gov.in/api/v1/nios/allApplication', false, stream_context_create(array(
                "ssl" => array(
                    "verify_peer" => false,
                    "verify_peer_name" => false,
                )
            )));
            $dataArr = json_decode($dataStr, true);
            if (empty($dataArr)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid data from  API'));
            }

            // print_r($dataArr);
            foreach ($dataArr as $logStudentData) {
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

    public static function syncData() {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            
            $logStudentProfileModels = self::findByParams([
                'statusVal' => self::STATUS_PENDING,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            // print_r($dataArr);
            foreach ($logStudentProfileModels as $logStudentData) {
                // echo '<pre>';print_r($logStudentData);die;
                $studentModel = new Student();
                $studentModel->name = $logStudentData->student_name;
                $studentModel->father_name = $logStudentData->father_name;
                $studentModel->mother_name = $logStudentData->mother_name;
                $studentModel->email = $logStudentData->email;
                $studentModel->mobile_no = $logStudentData->mobile_no;
                $studentModel->date_of_birth = $logStudentData->date_of_birth;
                $studentModel->aadhaar_number = $logStudentData->aadhar_number;            
                if ($logStudentData->gender == self::GENDER_MALE) {
                    $studentModel->gender = Student::GENDER_MALE;
                } elseif($logStudentData->gender == self::GENDER_FEMALE) {
                    $studentModel->gender = Student::GENDER_MALE;
                } else {
                    $studentModel->gender = Student::GENDER_TRANSGENDER;
                }
                           
                $studentModel->identity_type = $logStudentData->identity_type;
                $studentModel->identity_no = $logStudentData->identity_no;
                $medium_of_study = $logStudentData->medium_of_study;
                $mediumCode = '';
                if (!empty($medium_of_study)) {
                    $mediumCode = Medium::getMediumCodeByName($medium_of_study);
                }
                $studentModel->medium_code = $mediumCode;                
                $nationality = $logStudentData->nationality;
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
                $religious = $logStudentData->religious;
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
                $mother_tongue = $logStudentData->mother_tongue;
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
                $geographical_area = $logStudentData->geographical_area;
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
                $extra_curricular = $logStudentData->extra_curricular;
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
                $economical_backward_class = $logStudentData->economical_backward_class;
                $economically_backward_class_id = null;
                if ($extra_curricular) {
                    $ecoClassModel = ListType::findByListType(ListType::ECONOMICALLY_BACKWORDS, [
                        'name' => $economical_backward_class,
                        'resultCount' => ModelCache::RETURN_ONE
                    ]);
                    if ($ecoClassModel) {
                        $economically_backward_class_id = $extraCarricularModel['id'];
                    }
                }
                $studentModel->economically_backward_class_id = $economically_backward_class_id;
                $previous_qualification = $logStudentData->previous_qualification;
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
                $previous_qualification_status = $logStudentData->previous_qualification_status;
                if ($previous_qualification_status == 'Pass') {
                    $previous_qualification_status = Student::PREVIOS_QUAL_STATUS_PASS;
                } else {
                    $previous_qualification_status = Student::PREV_QUAL_STATUS_FAIL_COMP;
                }
                $studentModel->previous_qualification_status = $previous_qualification_status;
                $part_admission = $logStudentData->part_admission;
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
                $father_educational_qualification = $logStudentData->father_educational_qualification;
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
                $mother_educational_qualification = $logStudentData->mother_educational_qualification;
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
                $family_income_per_year = $logStudentData->family_income_per_year;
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
                $category = $logStudentData->category;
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
                $disability = $logStudentData->disability;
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

                if (!empty($logStudentData->allocated_study_centre)) {
                    $studyCenterModel = StudyCenter::findByCode($logStudentData->allocated_study_centre);
                    if ($studyCenterModel) {
                        $studentModel->study_center_id = $studyCenterModel['id'];
                    }
                }

                $studentModel->master_name = \components\Helper::convertParamsToString([
                    'name' => strtolower($studentModel->name),
                    'motherName' => strtolower($studentModel->mother_name),
                    'fatherName' => strtolower($studentModel->father_name),
                    'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                    'gender' => strtolower($studentModel->gender),
                ]);


                // echo '<pre>'; print_r($studentModel);die;
                // stream code and block for testing
                $studentModel->stream_code = 1;
                $studentModel->block_code = 11;
                // $studentModel->course_code = $logStudentData->course_name;
                $studentModel->course_code = 2;

                if ($studentModel->save()) {
                    // echo $studentModel->id;die;
                    $subjectArr = json_decode($logStudentData->nios_subject);
                    if (is_array($subjectArr) && count($subjectArr) > 0) {
                        foreach($subjectArr as $subjectData) {
                            $studentSubjectModel = new StudentSubject();
                            $studentSubjectModel->student_id = $studentModel->id;
                            $studentSubjectModel->subject_code = $subjectData->subjectCode;
                            $studentSubjectModel->course_group_id = CourseGroupSubject::getCode($subjectData->subjectCode);
                            // echo '<pre>'; print_r($studentSubjectModel);
                            if (!$studentSubjectModel->save()) {
                                // continue;
                                // print_r($studentSubjectModel->errors); die;
                            }
                        }
                    }
                    $logStudentData->student_id = $studentModel->id;
                    // echo '<pre>'; print_r($logStudentProfileModel);die;
                    if ($logStudentData->save(false, ['student_id'])) {
                    //     // continue;
                    }
                } else {
                    throw new \Exception(json_encode($studentModel->getErrors()));
                }              
                
            }

            $transaction->commit();

            return true;

        } catch (\Exception $e) {
            $transaction->rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
