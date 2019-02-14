<?php

namespace frontend\models;

use Yii;
use common\models\location\State;
use common\models\Stream;
use common\models\Block;
use common\models\Student;
use common\models\caching\ModelCache;
use common\models\StudentAddress;
use common\models\ExistingStudent;

/**
 * Description of RegistrationForm
 *
 * @author Pawan Kumar
 */
class RegistrationForm extends \yii\base\Model {

    //Step 1
    public $stream_code;
    public $block_code;
    public $state_code;
    public $identity_type;
    public $identity_no;
    public $course_code;
    public $existing_learner;
    public $enrolment_no;
    // Step 2
    public $name;
    public $father_name;
    public $mother_name;
    public $date_of_birth;
    public $gender;
    public $aadhaar_no;
    public $mobile_no;
    public $email;
    public $permanent_house_no;
    public $permanent_street;
    public $permanent_village;
    public $permanent_state;
    public $permanent_district;
    public $permanent_pin_code;
    public $permanent_telephone_code;
    public $permanent_telephone_no;
    public $same_as_permanent_address;
    public $correspondence_house_no;
    public $correspondence_street;
    public $correspondence_village;
    public $correspondence_state;
    public $correspondence_district;
    public $correspondence_pin_code;
    public $correspondence_telephone_code;
    public $correspondence_telephone_no;
    public $category;
    public $category_certificate;
    public $disability;
    public $disability_certificate;
    public $ex_serviceman;
    public $ex_serviceman_certificate;
    public $orphan;
    public $guardian_name;
    public $study_medium;
    public $previous_qualification;
    public $part_admission;
    public $photo;
    public $identity_document;
    public $signature;
    public $birth_certificate;
    public $previous_qualification_certificate;
    public $correspondence_certificate;
    public $other_certificate;
    public $email_verified;
    public $mobile_verified;
    public $pursuing_pilot_licence;
    public $x_passing_year;
    public $x_roll_number;
    public $x_board;
    public $x_certificate;
    //Step 3
    public $disadvanteged_group;
    public $mother_tongue;
    public $nationality;
    public $religion;
    public $father_qualification;
    public $mother_qualification;
    public $residence_place;
    public $geographical_area;
    public $employment;
    public $extra_curricular;
    public $family_income;
    public $economically_backward;
    // Step 4
    public $previous_board;
    public $previous_passing_year;
    public $previous_roll_number;
    public $previous_subject1;
    public $previous_other_subject1;
    public $previous_toc1;
    public $previous_theory1;
    public $previous_practical1;
    public $previous_subject2;
    public $previous_other_subject2;
    public $previous_toc2;
    public $previous_theory2;
    public $previous_practical2;
    public $previous_subject3;
    public $previous_other_subject3;
    public $previous_toc3;
    public $previous_theory3;
    public $previous_practical3;
    public $previous_subject4;
    public $previous_other_subject4;
    public $previous_toc4;
    public $previous_theory4;
    public $previous_practical4;
    public $previous_subject5;
    public $previous_other_subject5;
    public $previous_toc5;
    public $previous_theory5;
    public $previous_practical5;
    public $previous_subject6;
    public $previous_other_subject6;
    public $previous_toc6;
    public $previous_theory6;
    public $previous_practical6;
    public $previous_subject7;
    public $previous_other_subject7;
    public $previous_toc7;
    public $previous_theory7;
    public $previous_practical7;
    public $previous_marksheet;
    public $previous_group_aa;
    public $previous_group_ab;
    public $previous_group_b;
    public $ss_group_aa;
    public $ss_group_ab;
    public $ss_group_b;
    public $ss_group_c;
    public $ss_group_d;
    public $ss_group_e;
    public $ss_group_f;
    public $ss_pilot;
    public $ondemand_subject;
    // Fifth Step
    public $exam_center;
    public $exam_center_country;
    public $exam_center_state;
    public $exam_center_district;
    // Sixth Step
    public $study_center_country;
    public $study_center_state;
    public $study_center_district;
    
    public $isCategoryUpload;
    public $isDisabilityUpload;
    public $isExServicemanUpload;
    public $isPhotoUpload;
    public $isIdentityUpload;
    public $isSignatureUpload;
    public $isBirthCertificateUpload;
    public $isPreviousQualUpload;
    public $isCorrespondenceCertiUpload;
    public $isOtherCertiUpload;
    public $isXCertiUpload;
    public $isPrevMarksheetUpload;
    public $reference_no;
    public $is_nepia;
    public $is_jail;
    public $is_army_ward;
    public $command_id;
    public $regional_code;
    public $other_identity_name;
    
    public $is_toc;
    public $is_self_certificate;
    public $not_stream_one;
    public $academic_year;
    public $study_center_id;
    public $is_special_category;

    const SCENARIO_FIRST_STEP = 'firstStep';
    const SCENARIO_SECOND_STEP = 'secondStep';
    const SCENARIO_EXISTING_LEARNER = 'existingLearner';
    const SCENARIO_THIRD_STEP = 'thirdStep';
    const SCENARIO_FOURTH_STEP = 'fourthStep';
    const SCENARIO_FIFTH_STEP = 'fifthStep';
    const SCENARIO_SIXTH_STEP = 'sixthStep';
    const SCENARIO_DOCUMENT_UPLOAD = 'documentUpload';
    const SCENARIO_EXAM_REGISTRATION = 'examRegistration';

    public function rules() {
        return [
            [['state_code', 'course_code', 'identity_type', 'stream_code', 'identity_no'], 'required', 'on' => self::SCENARIO_FIRST_STEP],
//            ['identity_no', 'required', 'when' => function ($model) {
//                    return $model->identity_type !== 'aadhar';
//                }, 'whenClient' => "function (attribute, value) {
//                return $('#registrationform-identity_type').val() !== 'aadhar';
//                }", 'on' => self::SCENARIO_FIRST_STEP
//            ],
            ['existing_learner', 'required', 'when' => function ($model) {
                    return $model->stream_code == '3';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-stream_code').val() == '3';
                }"
                , 'on' => self::SCENARIO_FIRST_STEP
            ],
            ['other_identity_name', 'required', 'when' => function ($model) {
                    return $model->identity_type == 'other_govt_identity';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-identity_type').val() == 'other_govt_identity';
                }"
                , 'on' => self::SCENARIO_FIRST_STEP
            ],
            ['command_id', 'required', 'when' => function ($model) {
                    return $model->is_nepia == '1';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-is_nepia').val() == '1';
                }"
                , 'on' => self::SCENARIO_FIRST_STEP
            ],
            ['enrolment_no', 'required', 'when' => function ($model) {
                    return $model->existing_learner == '1';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-existing_learner').val() == '1';
                }"
                , 'on' => self::SCENARIO_FIRST_STEP
            ],
//          // Adhar enrollment validation  
//            [['identity_no'], 'match', 'pattern' => '/^\d{4}\s\d{5}\s\d{5}$/', 'when' => function($model) {
//                    return $model->identity_type === 'aadhar_enrollment';
//                }, 'whenClient' => "function (attribute, value) {
//                  return $('#registrationform-identity_type').val() === 'aadhar_enrollment';
//              }"],
//          
//          //Passport validation
            [['identity_no'], 'match', 'pattern' => '/^[A-PR-WYa-pr-wy][0-9]\d\s?\d{4}[1-9]$/', 'when' => function($model) {
                    return $model->identity_type == 'passport';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'passport';
                }"],
            [['identity_no'], 'match', 'pattern' => '/^[2-9]\d{11}$/', 'when' => function($model) {
                    return $model->identity_type == 'aadhar';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'aadhar';
                }"],
            // Second Step validation 'permanent_house_no', 'permanent_street', 'correspondence_house_no', 'correspondence_street', 
            [['name', 'father_name', 'mother_name', 'date_of_birth', 'email', 'mobile_no', 'gender',
            'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code',
            'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code'], 'required', 'on' => self::SCENARIO_SECOND_STEP],
            ['is_self_certificate', 'required', 'when' => function ($model) {
                    return $model->previous_qualification == 122;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_qualification').val() == '122';
                }"
                , 'on' => self::SCENARIO_SECOND_STEP
            ],
            [['name', 'father_name', 'mother_name', 'date_of_birth', 'email', 'mobile_no', 'gender'], 'required', 'on' => self::SCENARIO_EXISTING_LEARNER],
            [['email'], 'email'],
            [['study_center_id'], 'integer'],
            [['mobile_no'], 'string', 'max' => 10],
            [['aadhaar_no', 'enrollment_no'], 'string', 'max' => 12],
            [['reference_no'], 'string'],
            [['date_of_birth'], 'date', 'format' => 'php:d-m-Y'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'guardian_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Guardian\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            [['mobile_no'], 'match', 'pattern' => '/[6789][0-9]{9}/'],
            [['aadhaar_no'], 'match', 'pattern' => '/^[2-9]\d{11}$/'],
            [['name', 'father_name', 'mother_name'], 'match', 'pattern' => '/^[^-\s][a-zA-Z_\s-]+$/'],
            [['permanent_house_no', 'permanent_street', 'permanent_village', 'correspondence_house_no', 'correspondence_street', 'correspondence_village'], 'string', 'max' => 255],
            [['permanent_state', 'permanent_district', 'correspondence_state', 'correspondence_district', 'permanent_telephone_code', 'permanent_telephone_no', 'correspondence_telephone_code', 'correspondence_telephone_no'], 'integer'],
            [['permanent_telephone_code', 'correspondence_telephone_code'], 'match', 'pattern' => '/^\d{3,6}$/'],
            [['permanent_pin_code', 'correspondence_pin_code',], 'string', 'length' => [6, 6]],
            [['permanent_pin_code', 'correspondence_pin_code',], 'match', 'pattern' => '/^[1-9][0-9]*$/'],
            [['permanent_telephone_no', 'correspondence_telephone_no'], 'match', 'pattern' => '/^\d{5,8}$/'],
            [['category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'part_admission', 
                'email_verified', 'mobile_verified'], 'required', 'on' => self::SCENARIO_SECOND_STEP],
            
//            [['photo', 'identity_document', 'signature', 'x_certificate'], 'required', 'on' => self::SCENARIO_DOCUMENT_UPLOAD],
            
            [['category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'part_admission'], 'integer'],
            [['category_certificate', 'disability_certificate', 'ex_serviceman_certificate', 'photo', 'identity_document',
            'signature', 'birth_certificate', 'previous_qualification_certificate', 'correspondence_certificate', 'other_certificate', 'x_certificate'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            
            [['isCategoryUpload', 'isDisabilityUpload', 'isExServicemanUpload', 'isPhotoUpload', 'isIdentityUpload', 
                'isSignatureUpload', 'isBirthCertificateUpload', 'isPreviousQualUpload', 'isCorrespondenceCertiUpload', 
                'isOtherCertiUpload', 'isXCertiUpload', 'isPrevMarksheetUpload'], 'integer'],
                        
            ['category_certificate', 'required', 'when' => function ($model) {
                    return $model->isCategoryUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-iscategoryupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['disability_certificate', 'required', 'when' => function ($model) {
                    return $model->isDisabilityUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isdisabilityupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['ex_serviceman_certificate', 'required', 'when' => function ($model) {
                    return $model->isExServicemanUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isexservicemanupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['photo', 'required', 'when' => function ($model) {
                    return $model->isPhotoUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isphotoupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['identity_document', 'required', 'when' => function ($model) {
                    return $model->isIdentityUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isidentityupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['signature', 'required', 'when' => function ($model) {
                    return $model->isSignatureUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-issignatureupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['x_certificate', 'required', 'when' => function ($model) {
                    return $model->isXCertiUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isxcertiupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['previous_marksheet', 'required', 'when' => function ($model) {
                    return $model->isPrevMarksheetUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isprevmarksheetupload').val() === '0';
                }"
                , 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            ['guardian_name', 'required', 'when' => function ($model) {
                    return $model->orphan != 117;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-orphan').val() != '117';
                }"
                , 'on' => self::SCENARIO_SECOND_STEP
            ],
            [['x_passing_year', 'x_roll_number'], 'string'],
            [['pursuing_pilot_licence', 'x_board'], 'integer'],
            [['x_passing_year', 'x_roll_number', 'x_board'], 'required', 'when' => function ($model) {
                    return $model->course_code == \common\models\Course::SENIOR_SECONDARY;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-course_code').val() == '3';
                }"
                , 'on' => self::SCENARIO_SECOND_STEP
            ],
            //Third Step Validations
            [['disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification'
            , 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
            'family_income', 'economically_backward'], 'integer'],
            [['disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification'
            , 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
            'family_income', 'economically_backward'], 'required', 'on' => self::SCENARIO_THIRD_STEP],
            //Fourth Step Validations
            [['previous_board', 'previous_subject1', 'previous_subject2', 'previous_subject3', 'previous_subject4', 'previous_subject5',
            'previous_subject6', 'previous_subject7', 'previous_toc1', 'previous_toc2', 'previous_toc3', 'previous_toc4', 'previous_toc5',
            'previous_toc6', 'previous_toc7'], 'integer'],
            [['previous_passing_year', 'previous_roll_number', 'previous_other_subject1', 'previous_other_subject2', 'previous_other_subject3',
            'previous_other_subject4', 'previous_other_subject5', 'previous_other_subject6', 'previous_other_subject7'
            , 'previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5', 'previous_theory6', 'previous_theory7',
            'previous_practical1', 'previous_practical2', 'previous_practical3', 'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7'], 'string'],
            [['previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5',
            'previous_theory5', 'previous_theory7', 'previous_practical1', 'previous_practical2', 'previous_practical3',
            'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7'], 'number'],
            [['is_toc', 'not_stream_one'], 'integer'],            
            [['previous_board', 'previous_passing_year', 'previous_roll_number'], 'required','when' => function ($model) {
                    return $model->is_toc == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-is_toc').val() == '1';
                }"
                ,  'on' => self::SCENARIO_FOURTH_STEP],
            [['previous_board', 'previous_passing_year', 'previous_roll_number'], 'required','when' => function ($model) {
                    return $model->not_stream_one == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-not_stream_one').val() == '1';
                }"
                ,  'on' => self::SCENARIO_FOURTH_STEP],
            [['previous_marksheet'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            ['previous_theory1', 'required', 'when' => function ($model) {
                    return $model->previous_toc1 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc1').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory2', 'required', 'when' => function ($model) {
                    return $model->previous_toc2 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc2').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory3', 'required', 'when' => function ($model) {
                    return $model->previous_toc3 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc3').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory4', 'required', 'when' => function ($model) {
                    return $model->previous_toc4 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc4').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory5', 'required', 'when' => function ($model) {
                    return $model->previous_toc5 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc5').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory6', 'required', 'when' => function ($model) {
                    return $model->previous_toc6 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc6').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
            ['previous_theory7', 'required', 'when' => function ($model) {
                    return $model->previous_toc7 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc7').val() == '1';
                }"
                , 'on' => self::SCENARIO_FOURTH_STEP
            ],
//            [['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'], 'required', 'on' => self::SCENARIO_FIFTH_STEP],
            [['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'], 'integer'],
            [['study_center_country', 'study_center_state', 'study_center_district'], 'integer'],
            [['study_center_country', 'study_center_state', 'study_center_district'], 'required', 'on' => self::SCENARIO_SIXTH_STEP],
            [['enrolment_no'], 'required', 'on' => self::SCENARIO_EXAM_REGISTRATION],
            [['enrolment_no'], 'string', 'min' => 12, 'max' => 12, 'on' => self::SCENARIO_EXAM_REGISTRATION],
        ];
    }
    
    public function scenarios() {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_FIRST_STEP] = ['state_code', 'course_code', 'identity_type', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'is_nepia', 'command_id', 'other_identity_name', 'is_jail', 'is_special_category'];

        $scenarios[self::SCENARIO_SECOND_STEP] = ['state_code', 'course_code', 'identity_type', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no', 'permanent_house_no', 'permanent_street', 'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code', 'permanent_telephone_code', 'permanent_telephone_no',
            'correspondence_house_no', 'correspondence_street', 'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code', 'correspondence_telephone_code', 'correspondence_telephone_no',
            'category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'part_admission', 'email_verified', 'mobile_verified', 'same_as_permanent_address',
            'x_passing_year', 'x_roll_number', 'x_board', 'pursuing_pilot_licence', 'is_army_ward', 'guardian_name', 'is_self_certificate', 'enrolment_no'];
        $scenarios[self::SCENARIO_EXISTING_LEARNER] = ['state_code', 'course_code', 'identity_type', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no', 'permanent_house_no', 'permanent_street', 'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code', 'permanent_telephone_code', 'permanent_telephone_no',
            'correspondence_house_no', 'correspondence_street', 'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code', 'correspondence_telephone_code', 'correspondence_telephone_no',
            'category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'part_admission', 'email_verified', 'mobile_verified', 'same_as_permanent_address',
            'x_passing_year', 'x_roll_number', 'x_board', 'pursuing_pilot_licence', 'reference_no', 'regional_code', 'academic_year', 'study_center_id'];

        $scenarios[self::SCENARIO_THIRD_STEP] = ['disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification'
            , 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
            'family_income', 'economically_backward'];

        $scenarios[self::SCENARIO_FOURTH_STEP] = ['is_toc', 'not_stream_one', 'course_code', 'previous_board', 'previous_subject1', 'previous_subject2', 'previous_subject3', 'previous_subject4', 'previous_subject5',
            'previous_subject6', 'previous_subject7', 'previous_toc1', 'previous_toc2', 'previous_toc3', 'previous_toc4', 'previous_toc5',
            'previous_toc6', 'previous_toc7', 'previous_group_aa', 'previous_group_ab', 'previous_group_b', 'previous_passing_year', 'previous_roll_number', 'previous_other_subject1', 'previous_other_subject2', 'previous_other_subject3',
            'previous_other_subject4', 'previous_other_subject5', 'previous_other_subject6', 'previous_other_subject7'
            , 'previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5', 'previous_theory6', 'previous_theory7',
            'previous_practical1', 'previous_practical2', 'previous_practical3', 'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7',
            'ss_group_aa', 'ss_group_ab', 'ss_group_b', 'ss_group_c', 'ss_group_d', 'ss_group_e', 'ss_group_f', 'ss_pilot', 'ondemand_subject'];

        $scenarios[self::SCENARIO_FIFTH_STEP] = ['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'];

        $scenarios[self::SCENARIO_SIXTH_STEP] = ['study_center_country', 'study_center_state', 'study_center_district'];
        
        $scenarios[self::SCENARIO_DOCUMENT_UPLOAD] = ['category_certificate', 'isCategoryUpload', 'disability_certificate', 'ex_serviceman_certificate', 'photo', 'identity_document',
            'signature', 'birth_certificate', 'previous_qualification_certificate', 'correspondence_certificate', 'other_certificate', 'x_certificate', 'previous_marksheet',
            'isCategoryUpload', 'isDisabilityUpload', 'isExServicemanUpload', 'isPhotoUpload', 'isIdentityUpload', 
                'isSignatureUpload', 'isBirthCertificateUpload', 'isPreviousQualUpload', 'isCorrespondenceCertiUpload', 
                'isOtherCertiUpload', 'isXCertiUpload', 'isPrevMarksheetUpload'];
        
        $scenarios[self::SCENARIO_EXAM_REGISTRATION] = ['enrolment_no'];

        return $scenarios;
    }

    public static function getIdentityType() {
        return [
            'aadhar' => 'Aadhaar',
            'aadhar_enrollment' => 'Aadhaar Enrollment',
            'passport' => 'Passport',
            'ration_card' => 'Ration Card',
            'bank_account' => 'Bank Account',
            'birth_certificate' => 'Birth Certificate',
            'other_govt_identity' => 'Other Valid Identity'
        ];
    }

    public static function getGender() {
        return [
            'male' => 'Male',
            'female' => 'Female',
            'transgender' => 'Transgender'
        ];
    }

    public static function getYesNO() {
        return [
            0 => 'No',
            1 => 'Yes'
        ];
    }
    
    public static function getCommandCenter()
    {
        return [
           1 => 'HQ Eastern C Kolkata',  
           2 => 'HQ Western C Chandigarh',  
           3 => 'HQCentral C Allahabad',  
           4 => 'HQSouthern C Pune',  
           5 => 'HQ Nortern C Chd',  
           6 => 'HQ SW C Jaipur',  
        ];
    }

    public function resetStateData() 
    {
        Yii::$app->session->remove('state_code');
        Yii::$app->session->remove('identity_type');
        Yii::$app->session->remove('identity_no');
        Yii::$app->session->remove('course_code');
        Yii::$app->session->remove('existing_learner');
        Yii::$app->session->remove('enrolment_no');
    }

    public function loadBasicDetails($guid = NULL) 
    {
        $studentModel = \common\models\Student::findByGuid(Yii::$app->student->identity->guid);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }
        $this->state_code = $studentModel['state_code'];
        $this->stream_code = $studentModel['stream_code'];
        $this->block_code = $studentModel['block_code'];
        $this->course_code = $studentModel['course_code'];
        $this->name = $studentModel['name'];
        $this->father_name = $studentModel['father_name'];
        $this->mother_name = $studentModel['mother_name'];
        $this->date_of_birth = date('d-m-Y', strtotime($studentModel['date_of_birth']));
        $this->gender = $studentModel['gender'];
        $this->aadhaar_no = $studentModel['aadhaar_number'];
        $this->mobile_no = $studentModel['mobile_no'];
        $this->email = $studentModel['email'];
        $this->category = $studentModel['social_class_id'];
        $this->ex_serviceman = $studentModel['is_exserviceman'];
        $this->disability = $studentModel['disability_id'];
        $this->orphan = $studentModel['orphan_id'];
        $this->guardian_name = $studentModel['guardian_name'];
        $this->identity_type = $studentModel['identity_type'];
        $this->identity_no = $studentModel['identity_no'];
        $this->existing_learner = $studentModel['existing_learner'];
        $this->enrolment_no = $studentModel['enrollment_no'];
        $this->study_medium = $studentModel['medium_code'];
        $this->part_admission = $studentModel['part_admission'];
        $this->same_as_permanent_address = $studentModel['same_as_permanent_address'];
        $this->email_verified = $studentModel['is_email_verified'];
        $this->mobile_verified = $studentModel['is_mobile_verified'];
        $this->x_passing_year = $studentModel['x_passing_year'];
        $this->x_roll_number = $studentModel['x_roll_number'];
        $this->x_board = $studentModel['x_board'];
        $this->pursuing_pilot_licence = $studentModel['persuing_pilot_licence'];
        $this->previous_qualification = $studentModel['previous_qualification_id'];
        $this->reference_no = $studentModel['reference_no'];
        $this->regional_code = $studentModel['regional_code'];
        $this->is_jail = $studentModel['is_jail'];
        $this->is_nepia = $studentModel['is_nepia'];
        $this->is_special_category = $studentModel['is_special_category'];
        $this->command_id = $studentModel['command_id'];
        $this->is_army_ward = $studentModel['is_army_ward'];
        $this->other_identity_name = $studentModel['other_docname'];
        $this->is_self_certificate = $studentModel['is_self_certificate'];
        $this->academic_year = $studentModel['academic_year_code'];
        $this->study_center_id = $studentModel['study_center_id'];
    }
    
    public function loadAddressDetails($studentId)
    {
        $permanentAddress = StudentAddress::findByStudentId($studentId, [
            'addressType' => StudentAddress::TYPE_PERMANENT
        ]);
        
        if(!empty($permanentAddress)){
            $this->permanent_house_no = $permanentAddress['house_number'];
            $this->permanent_street = $permanentAddress['street'];
            $this->permanent_village = $permanentAddress['village'];
            $this->permanent_state = $permanentAddress['state_code'];
            $this->state_code = $permanentAddress['state_code'];
            $this->permanent_district = $permanentAddress['district_code'];
            $this->permanent_telephone_code = $permanentAddress['std_code'];
            $this->permanent_telephone_no = $permanentAddress['telephone'];
            $this->permanent_pin_code = $permanentAddress['pincode'];
            
            if($this->same_as_permanent_address){
                $this->correspondence_house_no = $permanentAddress['house_number'];
                $this->correspondence_street = $permanentAddress['street'];
                $this->correspondence_village = $permanentAddress['village'];
                $this->correspondence_state = $permanentAddress['state_code'];
                $this->correspondence_district = $permanentAddress['district_code'];
                $this->correspondence_telephone_code = $permanentAddress['std_code'];
                $this->correspondence_telephone_no = $permanentAddress['telephone'];
                $this->correspondence_pin_code = $permanentAddress['pincode'];
            }else{
                $correspondenceAddress = StudentAddress::findByStudentId($studentId, [
                    'addressType' => StudentAddress::TYPE_CORRESPONDENCE
                ]);
                $this->correspondence_house_no = $correspondenceAddress['house_number'];
                $this->correspondence_street = $correspondenceAddress['street'];
                $this->correspondence_village = $correspondenceAddress['village'];
                $this->correspondence_state = $correspondenceAddress['state_code'];
                $this->correspondence_district = $correspondenceAddress['district_code'];
                $this->correspondence_telephone_code = $correspondenceAddress['std_code'];
                $this->correspondence_telephone_no = $correspondenceAddress['telephone'];
                $this->correspondence_pin_code = $correspondenceAddress['pincode'];
            }
        }
    }
    
    public function loadExistingData()
    {
        $student = \common\models\ExistingStudent::checkValidity([
            'enrollmentNo' => $this->enrolment_no,
            'courseCode' => $this->course_code
        ]);
        
        if($student == 0){
            throw new \components\exceptions\AppException('Invalid Enrollment Number !!');
        }
        
        if($student == 2){
            throw new \components\exceptions\AppException('You have already registered with this enrollment number, Please login and complete your application !!');
        }
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($this->enrolment_no);
        $this->loadExistingStudentData($studentData);
    }
    
    public function loadExistingExamData($enrollmentNo, $type = null)
    {
        if($type == 'eservice')
        {
            $result = \common\models\ExistingStudent::checkValidityEservice([
            'enrollmentNo' => $enrollmentNo
            ]);
        }
        else
        {
            $result = \common\models\ExistingStudent::checkValidityExam([
            'enrollmentNo' => $enrollmentNo
            ]);
        }
        
        if(empty($result['student'])){
            throw new \components\exceptions\AppException('No existing learner record found!!');
        }
        $studentData = $result['student'];
        $this->loadExistingStudentData($studentData);
    }
    
    public function loadExistingStudentData($studentData)
    {
        $bdate = date('d-m-Y', strtotime($studentData['BDATE']));
        $this->name = $studentData['NAME'];
        $this->father_name = $studentData['FNAME'];
        $this->mother_name = $studentData['MNAME'];
        $this->date_of_birth = $bdate;
        $this->enrolment_no = $studentData['ENROL_N'];
        if($studentData['SEX'] == 1){
            $this->gender = 'male';
        }elseif ($studentData['SEX'] == 2) {
            $this->gender = 'female';
        }elseif ($studentData['SEX'] == 3) {
            $this->gender = 'transgender';
        }
        if(strlen($studentData['ENROL']) != 11){
            $this->reference_no = substr($this->enrolment_no, -11);
        }else{
            $this->reference_no = $studentData['ENROL'];
        }
        $isExistReferenceNo = Student::findByKeys([
            'referenceNo' => $this->reference_no,
            'existOnly' => true
        ]);
        if($isExistReferenceNo){
            $this->reference_no = substr($this->enrolment_no, -11);
        }
        if($studentData['COURSE'] == 1){
            $this->course_code = \common\models\Course::SECONDARY;
        }else if($studentData['COURSE'] == 2){
            $this->course_code = \common\models\Course::SENIOR_SECONDARY;
        }
        if(!empty($studentData['YR_PASS_X'])){
            $this->x_passing_year = $studentData['YR_PASS_X'];
        }
        $this->aadhaar_no = $studentData['AADHAAR'];
        $this->regional_code = '1'.substr($studentData['REGION'], -2);
        $result1 = substr($this->enrolment_no, 0,2);
        if($result1 == '92'){
            $this->stream_code = Stream::STREAM_2CODE;
            $this->block_code = \common\models\Block::STREAM_2_BLOCK;
        }elseif ($result1 == '93') {
            $this->stream_code = Stream::STREAM_3CODE;
            if($this->course_code == \common\models\Course::SECONDARY){
                $this->stream_code = Stream::STREAM_3CODE;
            }
            if($this->course_code == \common\models\Course::SENIOR_SECONDARY){
                $this->stream_code = Stream::STREAM_4CODE;
            }
            $result2 = substr($this->enrolment_no,-3);
            if($this->stream_code == Stream::STREAM_3CODE){
                if($result2 <= 500){
                    $this->block_code = \common\models\Block::STREAM_3BLOCK_1_CODE;
                }else{
                    $this->block_code = \common\models\Block::STREAM_3BLOCK_2_CODE;
                }
            }
            if($this->stream_code == Stream::STREAM_4CODE){
                if($result2 <= 500){
                    $this->block_code = \common\models\Block::STREAM_4BLOCK_1_CODE;
                }else{
                    $this->block_code = \common\models\Block::STREAM_4BLOCK_2_CODE;
                }
            }
        }else{
            $this->stream_code = Stream::STREAM_1CODE;
            $result3 = substr($this->enrolment_no,-3);
            if($result3 <= 500){
                $this->block_code = \common\models\Block::STREAM_1BLOCK_1_CODE;
            }else{
                $this->block_code = \common\models\Block::STREAM_1BLOCK_2_CODE;
            }
        }
        $this->academic_year = $studentData['YEAR'];
        if(!empty($studentData['AINO_N'])){
            $studyCenterModel = \common\models\StudyCenter::findByCode($studentData['AINO_N']);
            $this->study_center_id = !empty($studyCenterModel) && in_array($this->stream_code, [
                                        Stream::STREAM_1CODE, Stream::STREAM_2CODE
                                    ]) ? $studyCenterModel['id'] : NULL;
        }
    }

    public function validateBasicDetail() 
    {
        $student = \common\models\Student::findByUsername($this->email);
        if (Yii::$app->student->isGuest && !empty($student)) {
            throw new \components\exceptions\AppException('This email is alteady registered. Please register from a different email', 501);
        }
        
        $studentCount = Student::findByMobileNo($this->mobile_no, [
                    'countOnly' => 1,
                    'resultCount' => 'all'
        ]);
        if(Yii::$app->student->isGuest && $studentCount >= 3){
            throw new \components\exceptions\AppException('You can register only 3 time with a single mobile No.!!', 501);
        }
        Student::ValidateDateOfBirth([
            'dob' => $this->date_of_birth,
            'streamCode' => $this->stream_code,
            'blockCode' => $this->block_code,
            'courseCode' => $this->course_code
        ]);
        
//        if(Yii::$app->student->isGuest){
//            $result = Student::checkUniqueStudent([
//                'name' => strtolower($this->name),
//                'fatherName' => strtolower($this->father_name),
//                'motherName' => strtolower($this->mother_name),
//                'gender' => strtolower($this->gender),
//                'dob' => date('Y-m-d', strtotime($this->date_of_birth)),
//            ]);
//            if($result === true){
//                throw new \components\exceptions\AppException("Student already exist with Name={$this->name} Father's Name = {$this->father_name} Mother's Name= {$this->mother_name} Gender= {$this->gender} and Date of Birth= {$this->date_of_birth}");
//            }
//        }
        

        return true;
    }

    public function postBasicDetails() {
        if (!Yii::$app->student->isGuest && !empty(Yii::$app->student->identity->guid)) {
            $student = \common\models\Student::findByGuid(Yii::$app->student->identity->guid, [
                        'resultFormat' => 'object'
            ]);
        } else {
            $student = new \common\models\Student;
            $student->isNewRecord = TRUE;
        }
        $student->stream_code = $this->stream_code;
        $student->block_code = $this->block_code;
        $student->course_code = $this->course_code;
        if (empty($student->guid)) {
            $student->name = $this->name;
            $student->father_name = $this->father_name;
            $student->mother_name = $this->mother_name;
            $student->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
            $student->gender = $this->gender;
            $student->aadhaar_number = $this->aadhaar_no;
            $student->mobile_no = $this->mobile_no;
            $student->email = $this->email;
        } else {
            $student->name = Yii::$app->student->identity->name;
            $student->father_name = Yii::$app->student->identity->father_name;
            $student->mother_name = Yii::$app->student->identity->mother_name;
            $student->date_of_birth = date('Y-m-d', strtotime(Yii::$app->student->identity->date_of_birth));
            $student->gender = Yii::$app->student->identity->gender;
            $student->aadhaar_number = Yii::$app->student->identity->aadhaar_number;
            $student->mobile_no = Yii::$app->student->identity->mobile_no;
            $student->email = Yii::$app->student->identity->email;
        }
        $student->social_class_id = $this->category;
        $student->is_exserviceman = $this->ex_serviceman;
        $student->disability_id = $this->disability;
        $student->orphan_id = $this->orphan;
        $student->guardian_name = $this->guardian_name;
        $student->identity_type = $this->identity_type;
        $student->identity_no = $this->identity_no;
        $student->existing_learner = $this->existing_learner;
        $student->enrollment_no = $this->enrolment_no;
        $student->medium_code = $this->study_medium;
        $student->part_admission = $this->part_admission;
        $student->same_as_permanent_address = $this->same_as_permanent_address;
        $student->is_email_verified = $this->email_verified;
        $student->is_mobile_verified = $this->mobile_verified;
        $student->x_passing_year = $this->x_passing_year;
        $student->x_roll_number = $this->x_roll_number;
        $student->x_board = $this->x_board;
        $student->persuing_pilot_licence = $this->pursuing_pilot_licence;
        $student->previous_qualification_id = $this->previous_qualification;
        $student->reference_no = $this->reference_no;
        $student->regional_code = $this->regional_code;
        $student->is_jail = $this->is_jail;
        $student->is_nepia = $this->is_nepia;
        $student->is_special_category = $this->is_special_category;
        $student->command_id = $this->command_id;
        $student->is_army_ward = $this->is_army_ward;
        $student->other_docname = $this->other_identity_name;
        $student->is_self_certificate = $this->is_self_certificate;
        $student->academic_year_code = $this->academic_year;
        $student->study_center_id = $this->study_center_id;
        if(empty($student->other_docname)){
            $student->other_docname = NULL;
        }
        if(empty($student->enrollment_no)){
            $student->enrollment_no = NULL;
        }
        if(empty($student->reference_no)){
            $student->reference_no = NULL;
        }
        if(empty($student->regional_code)){
            $student->regional_code = NULL;
        }
        
        if(empty($student->is_nepia)){
            $student->is_nepia = 0;
        }
        if(empty($student->is_jail)){
            $student->is_jail = 0;
        }
        if(empty($student->is_special_category)){
            $student->is_special_category = 0;
        }
        
        if(empty($student->is_self_certificate)){
            $student->is_self_certificate = 0;
        }
        
        if(empty($student->is_army_ward)){
            $student->is_army_ward = 0;
        }
        
        if(empty($student->same_as_permanent_address)){
            $student->same_as_permanent_address = 0;
        }
        
        if(empty($student->persuing_pilot_licence)){
            $student->persuing_pilot_licence = 0;
        }
        
        if(empty($student->aadhaar_number)){
            $student->aadhaar_number = NULL;
        }
        
        if(empty($student->is_exserviceman)){
            $student->is_exserviceman = 0;
        }
        
        if (empty($student->guid)) {
            $student->is_ftl = 1;
            if($student->existing_learner == Student::IS_EXISTING_LEARNER_YES){
                $student->form_step = 2;
            }else{
                $student->form_step = 1;
            }
            $password = Yii::$app->security->generateRandomString(8);
            $student->setPassword($password);
            if($this->existing_learner != Student::IS_EXISTING_LEARNER_YES){
                $student->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode(); //Yii::$app->security->generateRandomString(6)
            }
        }
        if($student->form_step < 1){
            if($student->existing_learner == Student::IS_EXISTING_LEARNER_YES){
                $student->form_step = 3;
            }else{
                $student->form_step = 1;
            }
        }
        
        if(date('Y-m-d H:i:s') < Stream::STREAM1_BLOCK1_ENDTIME_KERALA
                && $student->state_code == State::KERALA_STATE 
                && $student->cros_state_code == State::KERALA_STATE 
                && $student->stream_code == Stream::STREAM_1CODE
                && $student->block_code == 2){
            $student->block_code = 1;
        }
        
        $result = $student->save();
        if($result){
            $this->postAddressDetails($student->id);
        }
        if ($result && Yii::$app->student->isGuest) {
            if($student->existing_learner == Student::IS_EXISTING_LEARNER_YES){
                self::AddExamSubject($student);
            }
            Yii::$app->email->sendRegistrationSuccessEmail($student->id, $password);
            return Yii::$app->student->login($student, 3600 * 60 * 60);
        }
        return true;
    }
    
    public function postBasicDetailsExam() 
    {
        $student = new \common\models\Student;
        $student->isNewRecord = TRUE;
        $student->stream_code = $this->stream_code;
        $student->block_code = $this->block_code;
        $student->course_code = $this->course_code;
        $student->name = $this->name;
        $student->father_name = $this->father_name;
        $student->mother_name = $this->mother_name;
        $student->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
        $student->gender = $this->gender;
        $student->aadhaar_number = $this->aadhaar_no;
        $student->mobile_no = $this->mobile_no;
        $student->email = $this->email;
        $student->existing_learner = $this->existing_learner;
        $student->enrollment_no = $this->enrolment_no;
        $student->is_email_verified = $this->email_verified;
        $student->is_mobile_verified = $this->mobile_verified;
        $student->x_passing_year = $this->x_passing_year;
        $student->reference_no = $this->reference_no;
        $student->regional_code = $this->regional_code;
        $student->academic_year_code = $this->academic_year;
        $student->study_center_id = $this->study_center_id;
        $student->pay_status = Student::PAY_STATUS_PAID;
        $student->application_status = Student::APPLICATION_STATUS_APPROVED;
        $student->ip_address = \components\Helper::GetUserIp();
        $student->device_type = \common\models\StudentActivity::getDeviceType();
        $student->form_step = 5;
        if(empty($student->other_docname)){
            $student->other_docname = NULL;
        }
        if(empty($student->enrollment_no)){
            $student->enrollment_no = NULL;
        }
        if(empty($student->reference_no)){
            $student->reference_no = NULL;
        }
        if(empty($student->regional_code)){
            $student->regional_code = NULL;
        }
        
        if(empty($student->is_nepia)){
            $student->is_nepia = 0;
        }
        if(empty($student->is_jail)){
            $student->is_jail = 0;
        }
        if(empty($student->is_special_category)){
            $student->is_special_category = 0;
        }
        
        if(empty($student->is_self_certificate)){
            $student->is_self_certificate = 0;
        }
        
        if(empty($student->is_army_ward)){
            $student->is_army_ward = 0;
        }
        
        if(empty($student->same_as_permanent_address)){
            $student->same_as_permanent_address = 0;
        }
        
        if(empty($student->persuing_pilot_licence)){
            $student->persuing_pilot_licence = 0;
        }
        
        if(empty($student->aadhaar_number)){
            $student->aadhaar_number = NULL;
        }
        
        if(empty($student->is_exserviceman)){
            $student->is_exserviceman = 0;
        }
        
        if($student->existing_learner == Student::IS_EXISTING_LEARNER_YES){
            $existingStudent = ExistingStudent::findByEnrollmentNo($this->enrolment_no);
            if(!empty($existingStudent)){
                if($existingStudent['TOT_RES'] == 'RW'){
                    $student->is_result = Student::IS_RESULT_BLOCKED_YES;
                }else if($existingStudent['TOT_RES'] == 'PS'){
                    $student->is_result = Student::IS_RESULT_PASS;
                }else if($existingStudent['TOT_RES'] == 'IM'){
                    $student->is_result = Student::IS_RESULT_PASS;
                }else if($existingStudent['TOT_RES'] == 'AD'){
                    $student->is_result = Student::IS_RESULT_PASS;
                }else{
                    $student->is_result = Student::IS_RESULT_BLOCKED_NO;
                }
            }
        }
        
        if (empty($student->guid)) {
            $student->is_ftl = 1;
            $password = Yii::$app->security->generateRandomString(8);
            $student->setPassword($password);            
        }
        $result = $student->save();
        if ($result && Yii::$app->student->isGuest) {
            self::AddExamSubject($student);
            self::AddTocSubject($student->enrollment_no);
            Yii::$app->email->sendRegistrationSuccessEmail($student->id, $password);
            return Yii::$app->student->login($student, 3600 * 60 * 60);
        }
        return true;
    }
    
    public static function AddExamSubject($studentModel)
    {
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($studentModel->enrollment_no);
        if(empty($studentData)){
            throw new \components\exceptions\AppException('No existing learner recored found!!');
        }
        $subjects = [];
        if(!empty($studentData['SUBJECT1'])){
            $subjects[$studentData['SUBJECT1']] = $studentData['EXT_STAT_1'];
        }
        if(!empty($studentData['SUBJECT2'])){
            $subjects[$studentData['SUBJECT2']] = $studentData['EXT_STAT_2'];
        }
        if(!empty($studentData['SUBJECT3'])){
            $subjects[$studentData['SUBJECT3']] = $studentData['EXT_STAT_3'];
        }
        if(!empty($studentData['SUBJECT4'])){
            $subjects[$studentData['SUBJECT4']] = $studentData['EXT_STAT_4'];
        }
        if(!empty($studentData['SUBJECT5'])){
            $subjects[$studentData['SUBJECT5']] = $studentData['EXT_STAT_5'];
        }
        if(!empty($studentData['ADDSUB1'])){
            $subjects[$studentData['ADDSUB1']] = $studentData['EXT_STAT_6'];
        }
        if(!empty($studentData['ADDSUB2'])){
            $subjects[$studentData['ADDSUB2']] = $studentData['EXT_STAT_7'];
        }
        if(!empty($subjects)){
            foreach($subjects as $subjectCode => $subjectResultStatus){
                $studentSubjectModel = new \common\models\StudentSubject;
                $studentSubjectModel->student_id = $studentModel->id;
                $studentSubjectModel->subject_code = $subjectCode;
                if($subjectResultStatus == 'P'){
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_RESULT_PASS;
                }else if($subjectResultStatus == 'FT'){
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_FAILED;
                }else{
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE;
                }
                $studentSubjectModel->course_group_id = \common\models\CourseGroupSubject::getCode($subjectCode);
                $studentSubjectModel->created_on = time();
                $studentSubjectModel->modified_on = time();
                $studentSubjectModel->created_by = $studentModel->id;
                $studentSubjectModel->modified_by = $studentModel->id;
                $studentSubjectModel->save(true);
            }
        }
    }
    
    public static function AddTocSubject($enrollmentNo)
    {
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
        $studentModel = Student::findByEnrollment($enrollmentNo);
        if(empty($studentData) || empty($studentModel)){
            return;
        }
        if(empty($studentData)){
            throw new \components\exceptions\AppException('No existing learner recored found!!');
        }
        
        $tocSubjects = [];
        if(!empty($studentData['OLSUB1'])){
            $tocSubjects[$studentData['OLSUB1']]['Theory'] = !empty($studentData['OLMR11']) ? (int)$studentData['OLMR11']: 0;
            $tocSubjects[$studentData['OLSUB1']]['Practical'] = !empty($studentData['OLMR31']) ? (int)$studentData['OLMR31']: 0;
        }
        if(!empty($studentData['OLSUB2'])){
            $tocSubjects[$studentData['OLSUB2']]['Theory'] = !empty($studentData['OLMR12']) ? (int)$studentData['OLMR12']: 0;
            $tocSubjects[$studentData['OLSUB2']]['Practical'] = !empty($studentData['OLMR32']) ? (int)$studentData['OLMR32']: 0;
        }
        if(!empty($studentData['OLSUB3'])){
            $tocSubjects[$studentData['OLSUB3']]['Theory'] = !empty($studentData['OLMR13']) ? (int)$studentData['OLMR13']: 0;
            $tocSubjects[$studentData['OLSUB3']]['Practical'] = !empty($studentData['OLMR33']) ? (int)$studentData['OLMR33']: 0;
        }
        if(!empty($studentData['OLSUB4'])){
            $tocSubjects[$studentData['OLSUB4']]['Theory'] = !empty($studentData['OLMR14']) ? (int)$studentData['OLMR14']: 0;
            $tocSubjects[$studentData['OLSUB4']]['Practical'] = !empty($studentData['OLMR34']) ? (int)$studentData['OLMR34']: 0;
        }
        if(!empty($tocSubjects)){
            foreach($tocSubjects as $subjectCode => $subject){
                $studentPreviousSubjectModel = new \common\models\StudentPreviousSubject;
                $studentPreviousSubjectModel->student_id = $studentModel['id'];
                $studentPreviousSubjectModel->subject_code = $subjectCode;
                $studentPreviousSubjectModel->subject_name = \common\models\Subject::getName($subjectCode);
                $studentPreviousSubjectModel->is_transfer_of_credit = \common\models\StudentPreviousSubject::IS_TOC_YES;
                $studentPreviousSubjectModel->transfer_of_credit_thory_mark = $subject['Theory'];
                $studentPreviousSubjectModel->transfer_of_credit_practical_mark = $subject['Practical'];
                $studentPreviousSubjectModel->transfer_of_credit_status = \common\models\StudentPreviousSubject::TOC_STATUS_APPROVED;
                $studentPreviousSubjectModel->modified_by = $studentModel['id'];
                $studentPreviousSubjectModel->created_by = $studentModel['id'];
                $studentPreviousSubjectModel->save(true);
                
                $studentSubjectExist = \common\models\StudentSubject::findByStudentId($studentModel['id'], [
                    'subjectCode' => $subjectCode,
                    'existOnly' => true,
                ]);
                if(empty($studentSubjectExist)){
                    $studentSubjectModel = new \common\models\StudentSubject;
                    $studentSubjectModel->student_id = $studentModel['id'];
                    $studentSubjectModel->subject_code = $subjectCode;
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE;
                    $studentSubjectModel->course_group_id = \common\models\CourseGroupSubject::getCode($subjectCode);
                    $studentSubjectModel->created_on = time();
                    $studentSubjectModel->modified_on = time();
                    $studentSubjectModel->created_by = $studentModel->id;
                    $studentSubjectModel->modified_by = $studentModel->id;
                    $studentSubjectModel->is_transfer_of_credit = \common\models\StudentPreviousSubject::IS_TOC_YES;
                    $studentSubjectModel->transfer_of_credit_theory_mark = $subject['Theory'];
                    $studentSubjectModel->transfer_of_credit_practical_mark = $subject['Practical'];
                    $studentSubjectModel->transfer_of_credit_status = \common\models\StudentPreviousSubject::TOC_STATUS_APPROVED;
                    $studentSubjectModel->save(true);
                }
            }
        }
    }

    public function postAddressDetails($studentId)
    {
        $permanentAddress = StudentAddress::findByStudentId($studentId, [
            'addressType' => StudentAddress::TYPE_PERMANENT,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        $params1 = [
            'student_id' => $studentId,
            'house_number' => $this->permanent_house_no,
            'street' => $this->permanent_street,
            'village' => $this->permanent_village,
            'district_code' => $this->permanent_district,
            'state_code' => $this->permanent_state,
            'pincode' => $this->permanent_pin_code,
            'std_code' => $this->permanent_telephone_code,
            'telephone' => $this->permanent_telephone_no,
            'address_type' => StudentAddress::TYPE_PERMANENT,
        ];
        if(empty($permanentAddress)){
            $permanentAddress = new StudentAddress;
        }
        
        $permanentAddress->setAttributes($params1);
        $permanentAddress->save();
        
        if(!$this->same_as_permanent_address){
            $correspondenceAddress = StudentAddress::findByStudentId($studentId, [
                'addressType' => StudentAddress::TYPE_CORRESPONDENCE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            $params2 = [
                'student_id' => $studentId,
                'house_number' => $this->correspondence_house_no,
                'street' => $this->correspondence_street,
                'village' => $this->correspondence_village,
                'district_code' => $this->correspondence_district,
                'state_code' => $this->correspondence_state,
                'pincode' => $this->correspondence_pin_code,
                'std_code' => $this->correspondence_telephone_code,
                'telephone' => $this->correspondence_telephone_no,
                'address_type' => StudentAddress::TYPE_CORRESPONDENCE,
            ];
            if(empty($correspondenceAddress)){
                $correspondenceAddress = new StudentAddress;
            }
            
            $correspondenceAddress->setAttributes($params2);
            $correspondenceAddress->save();
        }else{
            $correspondenceAddress = StudentAddress::findByStudentId($studentId, [
                'addressType' => StudentAddress::TYPE_CORRESPONDENCE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(!empty($correspondenceAddress)){
                $correspondenceAddress->delete();
            }
        }
    }

    public function postOptionalDetail() {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            throw new \components\exceptions\AppException('previous data not filled');
        }

        $student = \common\models\Student::findByGuid($StudentGuid, [
                    'resultFormat' => 'object'
        ]);

        $student->disadvantage_group_id = $this->disadvanteged_group;
        $student->mother_tongue_id = $this->mother_tongue;
        $student->nationality_id = $this->nationality;
        $student->religion_id = $this->religion;
        $student->father_educational_qualification_id = $this->father_qualification;
        $student->mother_educational_qualification_id = $this->father_qualification;
        $student->residence_place_id = $this->residence_place;
        $student->geographical_area_id = $this->geographical_area;
        $student->employment_id = $this->employment;
        $student->extra_curricular_id = $this->extra_curricular;
        $student->annual_family_income_id = $this->family_income;
        $student->economically_backward_class_id = $this->economically_backward;
        if (Yii::$app->student->identity->form_step < 2) {
            $student->form_step = 2;
        }
        $student->save();
    }

    public function loadOptionalDetail($guid = NULL) {
        $student = \common\models\Student::findByGuid($guid);
        if (empty($student)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }

        $this->disadvanteged_group = $student['disadvantage_group_id'];
        $this->mother_tongue = $student['mother_tongue_id'];
        $this->nationality = $student['nationality_id'];
        $this->religion = $student['religion_id'];
        $this->father_qualification = $student['father_educational_qualification_id'];
        $this->mother_qualification = $student['mother_educational_qualification_id'];
        $this->residence_place = $student['residence_place_id'];
        $this->geographical_area = $student['geographical_area_id'];
        $this->employment = $student['employment_id'];
        $this->extra_curricular = $student['extra_curricular_id'];
        $this->family_income = $student['annual_family_income_id'];
        $this->economically_backward = $student['economically_backward_class_id'];
    }

    public function loadSubjectDetail($guid = NULL) {
        $student = \common\models\Student::findByGuid($guid);
        if (empty($student)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }
        $this->previous_board = $student['previous_board'];
        $this->previous_passing_year = $student['previous_year_of_passing'];
        $this->previous_roll_number = $student['previous_roll_number'];
        $this->is_toc = $student['is_toc'];

        $params = [
            'resultCount' => 'all'
        ];
        $previousSubjects = \common\models\StudentPreviousSubject::findByStudentId($student['id'], $params);
        if (!empty($previousSubjects)) {
            foreach ($previousSubjects as $key => $value) {
                $key = $key + 1;
                if ($key == 1) {
                    $this->previous_subject1 = $value['subject_code'];
                    $this->previous_toc1 = $value['is_transfer_of_credit'];
                    $this->previous_theory1 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical1 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 2) {
                    $this->previous_subject2 = $value['subject_code'];
                    $this->previous_toc2 = $value['is_transfer_of_credit'];
                    $this->previous_theory2 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical2 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 3) {
                    $this->previous_subject3 = $value['subject_code'];
                    $this->previous_toc3 = $value['is_transfer_of_credit'];
                    $this->previous_theory3 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical3 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 4) {
                    $this->previous_subject4 = $value['subject_code'];
                    $this->previous_toc4 = $value['is_transfer_of_credit'];
                    $this->previous_theory4 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical4 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 5) {
                    $this->previous_subject5 = $value['subject_code'];
                    $this->previous_toc5 = $value['is_transfer_of_credit'];
                    $this->previous_theory5 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical5 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 6) {
                    $this->previous_subject6 = $value['subject_code'];
                    $this->previous_toc6 = $value['is_transfer_of_credit'];
                    $this->previous_theory6 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical6 = $value['transfer_of_credit_practical_mark'];
                }
                if ($key == 7) {
                    $this->previous_subject7 = $value['subject_code'];
                    $this->previous_toc7 = $value['is_transfer_of_credit'];
                    $this->previous_theory7 = $value['transfer_of_credit_thory_mark'];
                    $this->previous_practical7 = $value['transfer_of_credit_practical_mark'];
                }
            }
        }

        $postParams = [
            'resultCount' => 'all',
        ];
        $data = [];
        $studentSubjects = \common\models\StudentSubject::findByStudentId($student['id'], $postParams);
        
        if (!empty($studentSubjects)) {
            foreach ($studentSubjects as $keyVal => $subject) {
                if($subject['is_transfer_of_credit'] == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    unset($studentSubjects[$keyVal]);
                }
            }
            
            foreach ($studentSubjects as $key => $value) {
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AA) {
                    $data['sCourseAA'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AB) {
                    $data['sCourseAB'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_B) {
                    $data['sCourseB'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AA) {
                    $data['ssCourseAA'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AB) {
                    $data['ssCourseAB'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B) {
                    $data['ssCourseB'][] = $value['subject_code'];
                    if ($value['subject_code'] == 311) {
                        $data['ssCoursePilot'][] = $value['subject_code'];
                    }
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C) {
                    $data['ssCourseC'][] = $value['subject_code'];
                    if ($value['subject_code'] == 312) {
                        $data['ssCoursePilot'][] = $value['subject_code'];
                    }
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_D) {
                    $data['ssCourseD'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_E) {
                    $data['ssCourseE'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_F) {
                    $data['ssCourseF'][] = $value['subject_code'];
                }
                if ($value['course_group_id'] == 0) {
                    $data['ondemand_subject'][] = $value['subject_code'];
                }
            }
        }
        if (!empty($data['sCourseAA'])) {
            $this->previous_group_aa = $data['sCourseAA'];
        }
        if (!empty($data['sCourseAB'])) {
            $this->previous_group_ab = $data['sCourseAB'][0];
        }
        if (!empty($data['sCourseB'])) {
            $this->previous_group_b = $data['sCourseB'];
        }
        if (!empty($data['ssCourseAA'])) {
            $this->ss_group_aa = $data['ssCourseAA'];
        }
        if (!empty($data['ssCourseAB'])) {
            $this->ss_group_ab = $data['ssCourseAB'][0];
        }
        if (!empty($data['ssCourseB'])) {
            $this->ss_group_b = $data['ssCourseB'];
        }
        if (!empty($data['ssCourseC'])) {
            $this->ss_group_c = $data['ssCourseC'][0];
        }
        if (!empty($data['ssCourseD'])) {
            $this->ss_group_d = $data['ssCourseD'][0];
        }
        if (!empty($data['ssCourseE'])) {
            $this->ss_group_e = $data['ssCourseE'][0];
        }
        if (!empty($data['ssCourseF'])) {
            $this->ss_group_f = $data['ssCourseF'][0];
        }
        if(!empty(Yii::$app->student->identity->persuing_pilot_licence)){
            if (!empty($data['ssCoursePilot'])) {
                $this->ss_pilot = $data['ssCoursePilot'];
            }
        }
        
        if (!empty($data['ondemand_subject'])) {
            $this->ondemand_subject = $data['ondemand_subject'];
        }
    }

    public function postSubjectDetail() {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            throw new \components\exceptions\AppException('previous data not filled');
        }

        $student = \common\models\Student::findByGuid($StudentGuid, [
                    'resultFormat' => 'object'
        ]);

        $student->previous_board = $this->previous_board;
        $student->previous_year_of_passing = $this->previous_passing_year;
        $student->previous_roll_number = $this->previous_roll_number;
        $student->is_toc = $this->is_toc;
        
        if (Yii::$app->student->identity->form_step < 3) {
            $student->form_step = 3;
        }
        if ($student->save()) {
            $params = [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $tocSubjects = [];
            $previousSubject = \common\models\StudentPreviousSubject::findByStudentId($student->id, $params);
            foreach ($previousSubject as  $value) {
                $value->delete();
            }
            if (!empty($this->previous_subject1)) {
                $previousSubject1 = new \common\models\StudentPreviousSubject;
                $previousSubject1->student_id = $student->id;
                $previousSubject1->subject_code = $this->previous_subject1;
                $previousSubject1->subject_name = \common\models\Subject::getName($this->previous_subject1);
                $previousSubject1->is_transfer_of_credit = $this->previous_toc1;
                $previousSubject1->transfer_of_credit_thory_mark = $this->previous_theory1;
                $previousSubject1->transfer_of_credit_practical_mark = $this->previous_practical1;
                $previousSubject1->save();
                if($this->previous_toc1 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject1]['theory'] = $this->previous_theory1;
                    $tocSubjects[$this->previous_subject1]['practical'] = $this->previous_practical1;
                }
                
            }

            if (!empty($this->previous_subject2)) {
                $previousSubject2 = new \common\models\StudentPreviousSubject;
                $previousSubject2->student_id = $student->id;
                $previousSubject2->subject_code = $this->previous_subject2;
                $previousSubject2->subject_name = \common\models\Subject::getName($this->previous_subject2);
                $previousSubject2->is_transfer_of_credit = $this->previous_toc2;
                $previousSubject2->transfer_of_credit_thory_mark = $this->previous_theory2;
                $previousSubject2->transfer_of_credit_practical_mark = $this->previous_practical2;
                $previousSubject2->save();
                if($this->previous_toc2 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject2]['theory'] = $this->previous_theory2;
                    $tocSubjects[$this->previous_subject2]['practical'] = $this->previous_practical2;
                }
            }

            if (!empty($this->previous_subject3)) {
                $previousSubject3 = new \common\models\StudentPreviousSubject;
                $previousSubject3->student_id = $student->id;
                $previousSubject3->subject_code = $this->previous_subject3;
                $previousSubject3->subject_name = \common\models\Subject::getName($this->previous_subject3);
                $previousSubject3->is_transfer_of_credit = $this->previous_toc3;
                $previousSubject3->transfer_of_credit_thory_mark = $this->previous_theory3;
                $previousSubject3->transfer_of_credit_practical_mark = $this->previous_practical3;
                $previousSubject3->save();
                if($this->previous_toc3 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject3]['theory'] = $this->previous_theory3;
                    $tocSubjects[$this->previous_subject3]['practical'] = $this->previous_practical3;
                }
            }

            if (!empty($this->previous_subject4)) {
                $previousSubject4 = new \common\models\StudentPreviousSubject;
                $previousSubject4->student_id = $student->id;
                $previousSubject4->subject_code = $this->previous_subject4;
                $previousSubject4->subject_name = \common\models\Subject::getName($this->previous_subject4);
                $previousSubject4->is_transfer_of_credit = $this->previous_toc4;
                $previousSubject4->transfer_of_credit_thory_mark = $this->previous_theory4;
                $previousSubject4->transfer_of_credit_practical_mark = $this->previous_practical4;
                $previousSubject4->save();
                if($this->previous_toc4 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject4]['theory'] = $this->previous_theory4;
                    $tocSubjects[$this->previous_subject4]['practical'] = $this->previous_practical4;
                }
            }

            if (!empty($this->previous_subject5)) {
                $previousSubject5 = new \common\models\StudentPreviousSubject;
                $previousSubject5->student_id = $student->id;
                $previousSubject5->subject_code = $this->previous_subject5;
                $previousSubject5->subject_name = \common\models\Subject::getName($this->previous_subject5);
                $previousSubject5->is_transfer_of_credit = $this->previous_toc5;
                $previousSubject5->transfer_of_credit_thory_mark = $this->previous_theory5;
                $previousSubject5->transfer_of_credit_practical_mark = $this->previous_practical5;
                $previousSubject5->save();
                if($this->previous_toc5 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject5]['theory'] = $this->previous_theory5;
                    $tocSubjects[$this->previous_subject5]['practical'] = $this->previous_practical5;
                }
            }

            if (!empty($this->previous_subject6)) {
                $previousSubject6 = new \common\models\StudentPreviousSubject;
                $previousSubject6->student_id = $student->id;
                $previousSubject6->subject_code = $this->previous_subject6;
                $previousSubject6->subject_name = \common\models\Subject::getName($this->previous_subject6);
                $previousSubject6->is_transfer_of_credit = $this->previous_toc6;
                $previousSubject6->transfer_of_credit_thory_mark = $this->previous_theory6;
                $previousSubject6->transfer_of_credit_practical_mark = $this->previous_practical6;
                $previousSubject6->save();
                if($this->previous_toc6 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject6]['theory'] = $this->previous_theory6;
                    $tocSubjects[$this->previous_subject6]['practical'] = $this->previous_practical6;
                }
            }

            if (!empty($this->previous_subject7)) {
                $previousSubject7 = new \common\models\StudentPreviousSubject;
                $previousSubject7->student_id = $student->id;
                $previousSubject7->subject_code = $this->previous_subject7;
                $previousSubject7->subject_name = \common\models\Subject::getName($this->previous_subject7);
                $previousSubject7->is_transfer_of_credit = $this->previous_toc7;
                $previousSubject7->transfer_of_credit_thory_mark = $this->previous_theory7;
                $previousSubject7->transfer_of_credit_practical_mark = $this->previous_practical7;
                $previousSubject7->save();
                if($this->previous_toc7 == \common\models\StudentPreviousSubject::IS_TOC_YES){
                    $tocSubjects[$this->previous_subject7]['theory'] = $this->previous_theory7;
                    $tocSubjects[$this->previous_subject7]['practical'] = $this->previous_practical7;
                }
            }
            
            //On demand
            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => 0,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                foreach ($studentSubject as $key => $val) {
                    $val->delete();
                }
            }
            if (!empty($this->ondemand_subject)) {
                foreach ($this->ondemand_subject as $value) {
                    $studentSubject1 = new \common\models\StudentSubject;
                    $studentSubject1->student_id = $student->id;
                    $studentSubject1->subject_code = $value;
                    $studentSubject1->course_group_id = 0;
                    $studentSubject1->save();
                }
            }
            
            //Secondary Main Subjects
            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AA,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                foreach ($studentSubject as $key => $val) {
                    $val->delete();
                }
            }
            if (!empty($this->previous_group_aa)) {
                foreach ($this->previous_group_aa as $value) {
                    $studentSubject1 = new \common\models\StudentSubject;
                    $studentSubject1->student_id = $student->id;
                    $studentSubject1->subject_code = $value;
                    $studentSubject1->course_group_id = \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AA;
                    $studentSubject1->save();
                }
            }

            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AB,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->previous_group_ab)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->previous_group_ab;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AB;
                $studentSubject2->save();
            }
            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_B,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                foreach ($studentSubject as $key => $val) {
                    $val->delete();
                }
            }
            if (!empty($this->previous_group_b)) {
                foreach ($this->previous_group_b as $value) {
                    $studentSubject3 = new \common\models\StudentSubject;
                    $studentSubject3->student_id = $student->id;
                    $studentSubject3->subject_code = $value;
                    $studentSubject3->course_group_id = \common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_B;
                    $studentSubject3->save();
                }
            }

            //Senior Secondary Main Subjects

            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AA,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                foreach ($studentSubject as $key => $val) {
                    $val->delete();
                }
            }
            if (!empty($this->ss_group_aa)) {
                foreach ($this->ss_group_aa as $value) {
                    $studentSubject1 = new \common\models\StudentSubject;
                    $studentSubject1->student_id = $student->id;
                    $studentSubject1->subject_code = $value;
                    $studentSubject1->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AA;
                    $studentSubject1->save();
                }
            }

            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AB,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->ss_group_ab)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->ss_group_ab;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AB;
                $studentSubject2->save();
            }

            $params = [
                'resultCount' => 'all',
                'resultFormat' => 'object',
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);

            if (!empty($studentSubject)) {
                foreach ($studentSubject as $key => $val) {
                    $val->delete();
                }
            }
            if (!empty($this->ss_group_b)) {
                foreach ($this->ss_group_b as $value) {
                    $studentSubject1 = new \common\models\StudentSubject;
                    $studentSubject1->student_id = $student->id;
                    $studentSubject1->subject_code = $value;
                    $studentSubject1->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B;
                    $studentSubject1->save();
                }
            }

            $params = [
                'resultCount' => 'all',
                'resultFormat' => 'object',
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->ss_group_c)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->ss_group_c;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C;
                $studentSubject2->save();
            }

            $params = [
                'resultCount' => 'all',
                'resultFormat' => 'object',
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_D,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->ss_group_d)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->ss_group_d;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_D;
                $studentSubject2->save();
            }

            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_E,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->ss_group_e)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->ss_group_e;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_E;
                $studentSubject2->save();
            }

            $params = [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_F,
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($student->id, $params);
            if (!empty($studentSubject)) {
                if (!empty($studentSubject)) {
                    foreach ($studentSubject as $key => $val) {
                        $val->delete();
                    }
                }
            }
            if (!empty($this->ss_group_f)) {
                $studentSubject2 = new \common\models\StudentSubject;
                $studentSubject2->student_id = $student->id;
                $studentSubject2->subject_code = $this->ss_group_f;
                $studentSubject2->course_group_id = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_F;
                $studentSubject2->save();
            }


            if (!empty($this->ss_pilot)) {
                $params = [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B,
                    'subjectCode' => 311,
                ];
                $studentMaths = \common\models\StudentSubject::findByStudentId($student->id, $params);
                if (!empty($studentMaths)) {
                    $studentMaths->delete();
                }

                $params = [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'courseGroupId' => \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C,
                    'subjectCode' => 312,
                ];
                $studentPhysics = \common\models\StudentSubject::findByStudentId($student->id, $params);
                if (!empty($studentPhysics)) {
                    $studentPhysics->delete();
                }
                foreach ($this->ss_pilot as $key => $value) {
                    if ($value == 311) {
                        $courseGroupId = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B;
                    } elseif ($value == 312) {
                        $courseGroupId = \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C;
                    }
                    $studentSubject2 = new \common\models\StudentSubject;
                    $studentSubject2->student_id = $student->id;
                    $studentSubject2->subject_code = $value;
                    $studentSubject2->course_group_id = $courseGroupId;
                    $studentSubject2->save();
                }
            }
            foreach ($tocSubjects as $subjectCode => $value) {
                $tocSubject = new \common\models\StudentSubject;
                $tocSubject->student_id = $student->id;
                $tocSubject->subject_code = $subjectCode;
                $tocSubject->course_group_id = \common\models\CourseGroupSubject::getCode($subjectCode);
                $tocSubject->is_transfer_of_credit = \common\models\StudentPreviousSubject::IS_TOC_YES;
                $tocSubject->transfer_of_credit_theory_mark = $value['theory'];
                $tocSubject->transfer_of_credit_practical_mark = $value['practical'];
                $tocSubject->save();
            }
        }
    }

    public static function getStudentDetail($guid = NULL) {
        if (empty($guid)) {
            throw new \components\exceptions\AppException('guid can\'t be empty');
        }

        return $student = \common\models\Student::findByGuid($guid);
    }

    public static function getYear($limit = NULL) {
        $year = (int) date('Y');
        $data = [];
        do {
            $data[$year] = $year;
            $year--;
        } while ($year != 1959);
        return $data;
    }

    public function validateSubject() {
        
        $board = \common\models\Board::findByCode($this->previous_board);
        $eligibleForToc = false;
        $tocCount = [];
        $mainSubjectCount = [];
        if ($this->is_toc == 1 && empty($board)) {
            throw new \components\exceptions\AppException('Board can\'t be empty');
        }
        
        if($this->is_toc == 1){
            $diff = date('Y') - $this->previous_passing_year;
            if ($diff == 0) {
                $eligibleForToc = true;
            } elseif ($diff < $board['toc_min_year_limit']) {
                $eligibleForToc = true;
            } elseif ($diff >= $board['toc_min_year_limit'] && $diff < $board['toc_max_year_limit']) {
                $eligibleForToc = true;
            } else {
                $eligibleForToc = false;
            }
        }
        
        if (!$eligibleForToc) {
            if (!empty($this->previous_toc1) || !empty($this->previous_toc2) || !empty($this->previous_toc3) || !empty($this->previous_toc4) || !empty($this->previous_toc5) || !empty($this->previous_toc6) || !empty($this->previous_toc7)) {
                throw new \components\exceptions\AppException('You are not eligible for TOC');
            }
        }

        if (!empty($this->previous_toc1)) {
            $tocCount[] = $this->previous_subject1;
        }
        if (!empty($this->previous_toc2)) {
            $tocCount[] = $this->previous_subject2;
        }
        if (!empty($this->previous_toc3)) {
            $tocCount[] = $this->previous_subject3;
        }
        if (!empty($this->previous_toc4)) {
            $tocCount[] = $this->previous_subject4;
        }
        if (!empty($this->previous_toc5)) {
            $tocCount[] = $this->previous_subject5;
        }
        if (!empty($this->previous_toc6)) {
            $tocCount[] = $this->previous_subject6;
        }
        if (!empty($this->previous_toc7)) {
            $tocCount[] = $this->previous_subject7;
        }
        
        if (Yii::$app->student->identity->course_code === \common\models\Course::SECONDARY) {
            if (!empty($this->previous_group_aa)) {
                foreach ($this->previous_group_aa as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
            if (!empty($this->previous_group_ab)) {
                $mainSubjectCount[] = $this->previous_group_ab;
            }
            if (!empty($this->previous_group_b)) {
                foreach ($this->previous_group_b as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
            if (!empty($this->ondemand_subject)) {
                foreach ($this->ondemand_subject as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
        }

        if (Yii::$app->student->identity->course_code === \common\models\Course::SENIOR_SECONDARY) {
            if (!empty($this->ss_group_aa)) {
                foreach ($this->ss_group_aa as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
            if (!empty($this->ss_group_ab)) {
                $mainSubjectCount[] = $this->ss_group_ab;
            }
            if (!empty($this->ss_group_b)) {
                foreach ($this->ss_group_b as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
            if (!empty($this->ss_group_c)) {
                $mainSubjectCount[] = $this->ss_group_c;
            }
            if (!empty($this->ss_group_d)) {
                $mainSubjectCount[] = $this->ss_group_d;
            }
            if (!empty($this->ss_group_e)) {
                $mainSubjectCount[] = $this->ss_group_e;
            }
            if (!empty($this->ss_group_f)) {
                $mainSubjectCount[] = $this->ss_group_f;
            }
            if (!empty($this->ondemand_subject)) {
                foreach ($this->ondemand_subject as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
            if (!empty($this->ss_pilot)) {
                foreach ($this->ss_pilot as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
        }
        if (!empty(array_intersect($mainSubjectCount, $tocCount))) {
            throw new \components\exceptions\AppException('TOC subjects and main subjects can\'t be the same. Please choose different subjects for TOC');
        }
        if (count($tocCount) + count($mainSubjectCount) > 7) {
            throw new \components\exceptions\AppException('You can\'t  apply more than 7 subjects including TOC subjects');
        }

        if (count($mainSubjectCount) == 0) {
            throw new \components\exceptions\AppException('You have to apply in atleast one subject');
        }

        if (Yii::$app->student->identity->persuing_pilot_licence) {
            if (empty($this->ss_pilot)) {
                throw new \components\exceptions\AppException('You have to apply in atleast one pilot subject');
            }
        }
        
        if(Yii::$app->student->identity->part_admission == Student::IS_PART_ADMISSION_YES && count($mainSubjectCount) > 4){
            throw new \components\exceptions\AppException('You can apply in maximum of 4 subjects in Part Admission');
        }
        
        if(!empty($this->previous_subject1) && !empty($this->previous_toc1)){
            $result = $this->checkIsPractical($this->previous_subject1);
            if($result && empty($this->previous_practical1)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject1));
            }
        }
        if(!empty($this->previous_subject2) && !empty($this->previous_toc2)){
            $result = $this->checkIsPractical($this->previous_subject2);
            if($result && empty($this->previous_practical2)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject2));
            }
        }
        if(!empty($this->previous_subject3) && !empty($this->previous_toc3)){
            $result = $this->checkIsPractical($this->previous_subject3);
            if($result && empty($this->previous_practical3)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject3));
            }
        }
        if(!empty($this->previous_subject4) && !empty($this->previous_toc4)){
            $result = $this->checkIsPractical($this->previous_subject4);
            if($result && empty($this->previous_practical4)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject4));
            }
        }
        if(!empty($this->previous_subject5) && !empty($this->previous_toc5)){
            $result = $this->checkIsPractical($this->previous_subject5);
            if($result && empty($this->previous_practical5)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject5));
            }
        }
        if(!empty($this->previous_subject6) && !empty($this->previous_toc6)){
            $result = $this->checkIsPractical($this->previous_subject6);
            if($result && empty($this->previous_practical6)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject6));
            }
        }
        if(!empty($this->previous_subject7) && !empty($this->previous_toc7)){
            $result = $this->checkIsPractical($this->previous_subject7);
            if($result && empty($this->previous_practical7)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject7));
            }
        }
        if ($this->is_toc == 1) {
            $tocSubjectLimit = $board['toc_subjects_limit'];
            if(count($tocCount) > $tocSubjectLimit){
                throw new \components\exceptions\AppException("You can not apply in more than {$tocSubjectLimit} TOC subjects.");
            }
        }
        return true;
    }
    
    private function checkIsPractical($subjectCode = NULL)
    {
        $subjectDetail = \common\models\Subject::findByCode($subjectCode);
        if(empty($subjectDetail)){
            return false;
        }
        if(!empty($subjectDetail) && $subjectDetail['is_practical'] == 1){
            return true;
        }
        return false;
    }

    public function loadStudyCenter() {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid);

            $this->study_center_country = $student['study_center_country'];
            $this->study_center_state = $student['study_center_state'];
            $this->study_center_district = $student['study_center_district'];
        }
    }

    public function postStudyCenter() {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                        'resultFormat' => 'object'
            ]);

            $student->study_center_country = $this->study_center_country;
            $student->study_center_state = $this->study_center_state;
            $student->study_center_district = $this->study_center_district;
            $studyCenterId = \common\models\StudentStudyCenter::getStudentStudyCenter(Yii::$app->student->identity->id);
            if(!empty($studyCenterId)){
                $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
                $student->regional_code = $studyCenterModel['regional_center_code'];
            }
            if (Yii::$app->student->identity->form_step < 4) {
                $student->form_step = 4;
            }
            $student->save();
        }
    }
    
    public function loadNepiaData()
    {
        $studyCenterData = \common\models\StudyCenter::find()->where([
            'is_army' => 1, 
            'command_id' => Yii::$app->student->identity->command_id
            ])->andWhere('study_center.district_code is not NULL')->asArray()->one();
        if(!empty($studyCenterData)){
            $this->study_center_country = $studyCenterData['country_code'];;
            $this->study_center_state = $studyCenterData['state_code'];
            $this->study_center_district = $studyCenterData['district_code'];
        }

    }

    public function loadExamCenter($studentId) 
    {
        $studentExams = \common\models\ExamOnDemand::findByStudentId($studentId, [
                'orderBy' => ['proposed_date' => SORT_ASC]
        ]);
        if(empty($studentExams)){
            return false;
        }
        $examCenterModel = \common\models\ExamCenter::findByCode($studentExams['exam_center_code']);
        $this->exam_center = $studentExams['exam_center_code'];
        $this->exam_center_country = $examCenterModel['country_code'];
        $this->exam_center_state = $examCenterModel['state_code'];
        $this->exam_center_district = $examCenterModel['district_code'];
    }
    
    public function validateExamCenter($studentModel)
    {
        if(empty($studentModel) || $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES){
            if($studentModel->is_result == Student::IS_RESULT_BLOCKED_YES){
                throw new \components\exceptions\AppException('SUBJECT AND DATE SELECTION IS ACTIVATED AFTER OCT-2018 RESULT DECLARATION');
            }
            return;
        }
        if(empty($studentModel->enrollment_no)){
            return;
        }
        $existingStudentModel = \common\models\ExistingStudent::findByEnrollmentNo($studentModel->enrollment_no);
        
        if(empty($existingStudentModel)){
            return;
        }
        if(!empty($existingStudentModel['PREX']) && $existingStudentModel['PREX'] == \common\models\ExistingStudent::TYPE_RW){
            throw new \components\exceptions\AppException('SUBJECT AND DATE SELECTION IS ACTIVATED AFTER OCT-2018 RESULT DECLARATION');
        }
    }

    public function postExamCenter() {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                        'resultFormat' => 'object'
            ]);
            
            $studentExams = \common\models\ExamOnDemand::findByStudentId($student->id, [
                'orderBy' => ['proposed_date' => SORT_ASC]
            ]);

            if(empty($studentExams)){
                throw new \components\exceptions\AppException('Please select exam date for atleast one subject');
            }
            
            $student->regional_code = \common\models\ExamCenter::findByRegionalCode($studentExams['exam_center_code']);
            if (Yii::$app->student->identity->form_step < 4) {
                if (Yii::$app->student->identity->existing_learner == 1) {
                    $student->form_step = 5;
                }else{
                    $student->form_step = 4;
                }
                
            }
            $student->save();
        }
    }

    public function UploadFiles() 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];

            if (!empty($this->category_certificate)) {
                $extension = $this->category_certificate->extension;
                $fileName = time() . '_' . $this->category_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->category_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::CATEGORY_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved category certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save category certificate file.'];
                }
            }
            if (!empty($this->disability_certificate)) {
                $extension = $this->disability_certificate->extension;
                $fileName = time() . '_' . $this->disability_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->disability_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::DISABILITY_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved disability certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save disability certificate file.'];
                }
            }
            if (!empty($this->ex_serviceman_certificate)) {
                $extension = $this->ex_serviceman_certificate->extension;
                $fileName = time() . '_' . $this->ex_serviceman_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->ex_serviceman_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved ex serviceman certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save ex serviceman certificate file.'];
                }
            }
            if (!empty($this->photo)) {
                $extension = $this->photo->extension;
                $fileName = time() . '_' . $this->photo->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->photo->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::PHOTO, $mediaId);
                        if ($val) {
                            $response[] = ['Saved photo file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save photo file.'];
                }
            }
            if (!empty($this->identity_document)) {
                $extension = $this->identity_document->extension;
                $fileName = time() . '_' . $this->identity_document->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->identity_document->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::IDENTITY_DOCUMENT, $mediaId);
                        if ($val) {
                            $response[] = ['Saved identity document file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save identity document file.'];
                }
            }
            if (!empty($this->signature)) {
                $extension = $this->signature->extension;
                $fileName = time() . '_' . $this->signature->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->signature->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::SIGNATURE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved signature file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save signature file.'];
                }
            }
            if (!empty($this->birth_certificate)) {
                $extension = $this->birth_certificate->extension;
                $fileName = time() . '_' . $this->birth_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->birth_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::BIRTH_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved birth certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save birth certificate file.'];
                }
            }

            if (!empty($this->previous_qualification_certificate)) {
                $extension = $this->previous_qualification_certificate->extension;
                $fileName = time() . '_' . $this->previous_qualification_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->previous_qualification_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved previous qualification certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save previous qualification certificate file.'];
                }
            }
            if (!empty($this->correspondence_certificate)) {
                $extension = $this->correspondence_certificate->extension;
                $fileName = time() . '_' . $this->correspondence_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->correspondence_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved correspondence certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save correspondence certificate file.'];
                }
            }
            if (!empty($this->other_certificate)) {
                $extension = $this->other_certificate->extension;
                $fileName = time() . '_' . $this->other_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->other_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::OTHER_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved other certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save other certificate file.'];
                }
            }
            if (!empty($this->x_certificate)) {
                $extension = $this->x_certificate->extension;
                $fileName = time() . '_' . $this->x_certificate->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->x_certificate->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::X_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved Xth certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save Xth certificate file.'];
                }
            }
            
            if (!empty($this->previous_marksheet)) {
                $extension = $this->previous_marksheet->extension;
                $fileName = time() . '_' . $this->previous_marksheet->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->previous_marksheet->saveAs($filePath)) {
                    $result = self::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::PREV_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved Xth certificate file.'];
                        }
                    }
                } else {
                    $response[] = ['Unable to save Xth certificate file.'];
                }
            }
        }

        return true;
    }
    
    public function loadUploads()
    {
        $studentDocument = \common\models\StudentDocument::findByStudentId(Yii::$app->student->identity->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        $studentPrevToc = \common\models\StudentPreviousSubject::findByStudentId(Yii::$app->student->identity->id, [
            'isToc' => 1,
            'existOnly' => 1
            
        ]);
//        var_dump($studentPrevSubjeect);die;
        $docs = \yii\helpers\ArrayHelper::getColumn($studentDocument, 'type');
        
        if( Yii::$app->student->identity->social_class_id != 1 && 
                in_array(\common\models\StudentDocument::CATEGORY_CERTIFICATE, $docs)){
            $this->isCategoryUpload = 1;
        }else if(Yii::$app->student->identity->social_class_id != 1){
            $this->isCategoryUpload = 0;
        }else{
            $this->isCategoryUpload = 1;
        }
//        var_dump(Yii::$app->student->identity->disability_id);die;
        if( Yii::$app->student->identity->disability_id != 33 && 
                in_array(\common\models\StudentDocument::DISABILITY_CERTIFICATE, $docs)){
            $this->isDisabilityUpload = 1;
        }else if(Yii::$app->student->identity->disability_id != 33){
            $this->isDisabilityUpload = 0;
        }else{
            $this->isDisabilityUpload = 1;
        }
        
        if( Yii::$app->student->identity->is_exserviceman == Student::IS_EX_SERVICEMAN_YES && 
                in_array(\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE, $docs)){
            $this->isExServicemanUpload = 1;
        }else if(Yii::$app->student->identity->is_exserviceman == Student::IS_EX_SERVICEMAN_YES){
            $this->isExServicemanUpload = 0;
        }else{
            $this->isExServicemanUpload = 1;
        }
        
        if( in_array(\common\models\StudentDocument::PHOTO, $docs)){
            $this->isPhotoUpload = 1;
        }else{
            $this->isPhotoUpload = 0;
        }
        
        if( in_array(\common\models\StudentDocument::IDENTITY_DOCUMENT, $docs)){
            $this->isIdentityUpload = 1;
        }else{
            $this->isIdentityUpload = 0;
        }
        
        if( in_array(\common\models\StudentDocument::SIGNATURE, $docs)){
            $this->isSignatureUpload = 1;
        }else{
            $this->isSignatureUpload = 0;
        }
        
        if( Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY && 
                in_array(\common\models\StudentDocument::X_CERTIFICATE, $docs)){
            $this->isXCertiUpload = 1;
        }else if(Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY){
            $this->isXCertiUpload = 0;
        }else{
            $this->isXCertiUpload = 1;
        }
        
        if($studentPrevToc && 
                in_array(\common\models\StudentDocument::PREV_CERTIFICATE, $docs)){
            $this->isPrevMarksheetUpload = 1;
        }else if($studentPrevToc){
            $this->isPrevMarksheetUpload = 0;
        }else{
            $this->isPrevMarksheetUpload = 1;
        }
        
        
    }
    
    public function validateUploads()
    {
        $studentRejectedDocument = \common\models\StudentDocument::findByStudentId(Yii::$app->student->identity->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'rejectedOnly' => \common\models\StudentDocument::IS_REJECTED_YES
        ]);
        
        if(empty($studentRejectedDocument)){
            return true;
        }
        
        $rejectedType = \yii\helpers\ArrayHelper::getColumn($studentRejectedDocument, 'type');
        $uploadedDocs = [];
        
        if(!empty($this->category_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::CATEGORY_CERTIFICATE;
        }
        if(!empty($this->disability_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::DISABILITY_CERTIFICATE;
        }
        if(!empty($this->ex_serviceman_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE;
        }
        if(!empty($this->photo)){
            $uploadedDocs[] = \common\models\StudentDocument::PHOTO;
        }
        if(!empty($this->identity_document)){
            $uploadedDocs[] = \common\models\StudentDocument::IDENTITY_DOCUMENT;
        }
        if(!empty($this->signature)){
            $uploadedDocs[] = \common\models\StudentDocument::SIGNATURE;
        }
        if(!empty($this->birth_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::BIRTH_CERTIFICATE;
        }
        if(!empty($this->previous_qualification_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE;
        }
        if(!empty($this->correspondence_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE;
        }
        if(!empty($this->other_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::OTHER_CERTIFICATE;
        }
        if(!empty($this->x_certificate)){
            $uploadedDocs[] = \common\models\StudentDocument::X_CERTIFICATE;
        }
        if(!empty($this->previous_marksheet)){
            $uploadedDocs[] = \common\models\StudentDocument::PREV_CERTIFICATE;
        }

        foreach ($rejectedType as $value) {
            if(!in_array($value, $uploadedDocs)){
                throw new \components\exceptions\AppException('Please upload all the rejected documents !!');
            }
        }
        return true;
        
        
    }


    public function postDocumentUpload() 
    {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                        'resultFormat' => 'object'
            ]);
            if (Yii::$app->student->identity->form_step < 5) {
                $student->form_step = 5;
//                $student->is_document_uploaded = 1;
            }
            if($student->application_status == \common\models\Student::APPLICATION_STATUS_DOC_REQUIRED){
                $student->application_status = \common\models\Student::APPLICATION_STATUS_PENDING;
            }
            $student->save();
        }
    }

    private function saveOnS3($fileName, $extension) {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new \common\models\Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
//        var_dump($filePath);die;
//        unlink($filePath);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }

}
