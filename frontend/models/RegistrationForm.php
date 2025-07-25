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
use common\models\location\Country;
use components\Helper;
use Exception;
use common\models\Course;
use common\models\CourseGroup;
use common\models\ListType;
use common\models\StudentProfile;

/**
 * Description of RegistrationForm
 *
 * @author Pawan Kumar
 */
class RegistrationForm extends \yii\base\Model
{

    //Step 1
    public $stream_code;
    public $block_code;
    public $state_code;
    public $identity_type;
    public $associated_program;
    public $identity_no;
    public $course_code;
    public $existing_learner;
    public $enrolment_no;
    public $enrollment_no;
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
    public $previous_qualification_status;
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
    public $x_passing_month;
    public $x_roll_number;
    public $x_board;
    public $x_certificate;
    public $approval_letter_from_force;
    public $agniveer_batch_id;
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
    public $subjects;
    public $itl_language;
    public $itl_subject;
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
    public $isApprovalLetterFromForce;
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
    public $declaration;
    public $form_step;
    public $trade_id;
    public $parent_child_id;
    public $project_password;
    public $nearest_post_office;
    public $validate_otp;
    public $is_ai_register;
    public $is_api;    
    public $created_by;

    public $selected_category;

    const SCENARIO_FIRST_STEP = 'firstStep';
    const SCENARIO_SECOND_STEP = 'secondStep';
    const SCENARIO_EXISTING_LEARNER = 'existingLearner';
    const SCENARIO_THIRD_STEP = 'thirdStep';
    const SCENARIO_FOURTH_STEP = 'fourthStep';
    const SCENARIO_FIFTH_STEP = 'fifthStep';
    const SCENARIO_SIXTH_STEP = 'sixthStep';
    const SCENARIO_DOCUMENT_UPLOAD = 'documentUpload';
    const SCENARIO_EXAM_REGISTRATION = 'examRegistration';
    const SCENARIO_OBE_REGISTRATION = 'obeRegistration';
    const SCENARIO_OBE_SUBJECT = 'obeSubjact';
    const SCENARIO_PASSWORD_VERIFICATION = 'passwordVerification';
    const SCENARIO_SELECT_AI_TYPE = 'selectAiType';
    const IDENTITY_TYPE_ITI_REG_NO = 'iti_registration_no';
    const IDENTITY_TYPE_ODISHA_ITI = 'odisha-iti';

    const PROJECT_PASSWORD = 'Project@123';
    const PROJECT_PASSWORD_TEJASWINI = 'Tej@sw1ni@1978#';
    const PROJECT_JEU_PASSWORD = 'JEU@123';
    const PROJECT_CH_PASSWORD = 'CH@2023';
    const PROJECT_PASSWORD_KARNATAKA = 'P@ssword#Gram123';
    
    
    public function rules()
    {
        return [
            [['email', 'name', 'father_name', 'mother_name'], 'filter', 'filter' => 'trim'],
            [['name', 'father_name', 'mother_name'], 'string', 'max' => 75],
            [['state_code', 'course_code', 'identity_type', 'stream_code', 'identity_no'], 'required', 'on' => self::SCENARIO_FIRST_STEP],
            //            ['study_center_country', 'required', 'when' => function ($model) {
            //                    return $model->stream_code == Stream::STREAM_1CODE;
            //                }, 'whenClient' => "function (attribute, value) {
            //                return $('#registrationform-stream_code').val() == '1';
            //                }", 'on' => self::SCENARIO_FIRST_STEP
            //            ],
            [
                'existing_learner', 'required', 'when' => function ($model) {
                    return $model->stream_code == '3';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-stream_code').val() == '3';
                }", 'on' => self::SCENARIO_FIRST_STEP
            ],
            [
                'other_identity_name', 'required', 'when' => function ($model) {
                    return $model->identity_type == 'other_govt_identity';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-identity_type').val() == 'other_govt_identity';
                }", 'on' => self::SCENARIO_FIRST_STEP
            ],
            [
                'command_id', 'required', 'when' => function ($model) {
                    return $model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-is_special_category').val() == '2';
                }", 'on' => self::SCENARIO_FIRST_STEP
            ],
            [
                'enrolment_no', 'required', 'when' => function ($model) {
                    return $model->existing_learner == '1';
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-existing_learner').val() == '1';
                }", 'on' => self::SCENARIO_FIRST_STEP
            ],
            //            ['identity_no', 'validateAadharNo', 'when' => function ($model) {
            //                    return $model->identity_type == 'aadhar';
            //                }
            //                , 'on' => self::SCENARIO_FIRST_STEP
            //            ], 
            //            ['aadhaar_no', 'validateAadharNo'],
            //          // Adhar enrollment validation  
            //            [['identity_no'], 'match', 'pattern' => '/^\d{4}\s\d{5}\s\d{5}$/', 'when' => function($model) {
            //                    return $model->identity_type === 'aadhar_enrollment';
            //                }, 'whenClient' => "function (attribute, value) {
            //                  return $('#registrationform-identity_type').val() === 'aadhar_enrollment';
            //              }"],
            //          
            //          //Passport validation
            [['identity_no'], 'match', 'pattern' => '/^[A-PR-WYa-pr-wy][0-9]\d\s?\d{4}[1-9]$/', 'when' => function ($model) {
                return $model->identity_type == 'passport';
            }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'passport';
                }", 'message' => 'Please enter valid Passport No.'],
            [['identity_no'], 'match', 'pattern' => '/^[2-9]\d{11}$/', 'when' => function ($model) {
                return $model->identity_type == 'aadhar';
            }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'aadhar';
                }", 'message' => 'Please enter valid Aadhaar'],
            [['identity_no'],'match', 'pattern' => '/^N3\d{6}[A-Z]$/', 'when' => function ($model) {
                return $model->identity_type == 'angiveer_id_navy';
            }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'angiveer_id_navy';
                }", 'message' => 'Identity No. is invalid . It  should start with N3 followed by six digits and end with Uppercase letter.'],
            [['identity_no'], 'match', 'pattern' => '/^([6]\d{6})$/', 'when' => function ($model) {
                return $model->identity_type == 'angiveer_id_airforce';
            }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'angiveer_id_airforce';
                }", 'message' => 'Please enter valid Agniveer Id'],
            // Second Step validation 'permanent_house_no', 'permanent_street', 'correspondence_house_no', 'correspondence_street', 
            [[
                'name', 'father_name', 'mother_name', 'date_of_birth', 'course_code',
                'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code',
                'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code'
            ], 'required', 'on' => self::SCENARIO_SECOND_STEP],
            [['gender'], 'required', 'on' => self::SCENARIO_SECOND_STEP,'message'=> 'Please select Gender'], // added to give different message for gender attribute
            [[
                'name', 'father_name', 'mother_name', 'date_of_birth',  'gender',
                'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code',
                'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code'
            ], 'required', 'on' => self::SCENARIO_OBE_REGISTRATION],
            [
                'is_self_certificate', 'required', 'when' => function ($model) {
                    return $model->previous_qualification == 122;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_qualification').val() == '122';
                }", 'on' => self::SCENARIO_SECOND_STEP
            ],
            [
                'agniveer_batch_id', 'required', 'when' => function ($model) {
                    return (in_array($model->is_special_category,[ Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY]));
                }, 'message' => 'Please select Batch Number', 'on' => self::SCENARIO_SECOND_STEP
            ],
            [
                'trade_id', 'required', 'when' => function ($model) {
                    return $model->is_special_category == Student::SPECIAL_CATEGORY_ITI;
                }, 'message' => 'Please select one trade', 'on' => self::SCENARIO_SECOND_STEP
            ],
             [
                'trade_id', 'required', 'when' => function ($model) {
                    return (in_array($model->is_special_category,[ Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY]) && $model->course_code == \common\models\Course::SENIOR_SECONDARY);
                }, 'message' => 'Please select one trade', 'on' => self::SCENARIO_SECOND_STEP
            ],
            [
                'email', 'required', 'when' => function ($model) {
                    return $model->validate_otp == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-validate_otp').val() == '1';
                }", 'message' => 'Email cannot be blank', 'on' => self::SCENARIO_SECOND_STEP
            ],
            [
                'mobile_no', 'required', 'when' => function ($model) {
                    return $model->validate_otp == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-validate_otp').val() == '1';
                }", 'message' => 'Mobile No cannot be blank', 'on' => self::SCENARIO_SECOND_STEP
            ],
            [['name', 'father_name', 'mother_name', 'date_of_birth', 'email', 'mobile_no', 'gender'], 'required', 'on' => self::SCENARIO_EXISTING_LEARNER],
            [['email'], 'email'],
            [['is_ai_register', 'is_api'], 'integer'],
            [['study_center_id'], 'integer'],
            [['mobile_no'], 'string', 'max' => 10],
         //  [['identity_no'],'integer','max' => 7],
            [['aadhaar_no', 'enrollment_no'], 'string', 'max' => 12],
            [['reference_no'], 'string'],
            [['date_of_birth'], 'date', 'format' => 'php:d-m-Y'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'guardian_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Guardian\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            [
                ['mobile_no'], 'match', 'pattern' => '/[6789][0-9]{9}/', 'when' => function ($model) {
                    return $model->validate_otp == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-validate_otp').val() == '1';
                }", 'message' => 'Mobile No is invalid', 'on' => self::SCENARIO_SECOND_STEP
            ],
            [['aadhaar_no'], 'match', 'pattern' => '/^[2-9]\d{11}$/'],
            [['name', 'father_name', 'mother_name'], 'match', 'pattern' => '/^[a-zA-Z][a-zA-Z ]+$/', 'when' => function($model) {
                return $model->is_api != 1;
            }],
            [['permanent_house_no', 'permanent_street', 'permanent_village', 'correspondence_house_no', 'correspondence_street', 'correspondence_village'], 'string', 'max' => 255],
            [['permanent_state', 'permanent_district', 'correspondence_state', 'correspondence_district', 'permanent_telephone_code', 'permanent_telephone_no', 'correspondence_telephone_code', 'correspondence_telephone_no'], 'integer'],
            [['permanent_telephone_code', 'correspondence_telephone_code'], 'match', 'pattern' => '/^\d{0,6}$/'],
            [['permanent_pin_code', 'correspondence_pin_code',], 'string', 'length' => [6, 6]],
            [['permanent_pin_code', 'correspondence_pin_code',], 'match', 'pattern' => '/^[1-9][0-9]*$/'],
            [['permanent_telephone_no', 'correspondence_telephone_no'], 'match', 'pattern' => '/^\d{5,8}$/'],
            [[
                'category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'previous_qualification_status', 'part_admission',
                'email_verified', 'mobile_verified', 'declaration'
            ], 'required', 'on' => self::SCENARIO_SECOND_STEP],

            [['category', 'previous_qualification', 'email_verified', 'mobile_verified', 'declaration', 'study_medium'], 'required', 'on' => self::SCENARIO_OBE_REGISTRATION],
            //            [['photo', 'identity_document', 'signature', 'x_certificate'], 'required', 'on' => self::SCENARIO_DOCUMENT_UPLOAD],
            [['category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'part_admission', 'previous_qualification_status'], 'integer'],
            [
                [
                    'category_certificate', 'disability_certificate', 'ex_serviceman_certificate', 'photo', 'identity_document',
                    'signature', 'birth_certificate', 'previous_qualification_certificate', 'correspondence_certificate', 'other_certificate', 'x_certificate'
                ],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024
            ],
            [[
                'isCategoryUpload', 'isDisabilityUpload', 'isExServicemanUpload', 'isPhotoUpload', 'isIdentityUpload',
                'isSignatureUpload', 'isBirthCertificateUpload', 'isPreviousQualUpload', 'isCorrespondenceCertiUpload',
                'isOtherCertiUpload', 'isXCertiUpload', 'isPrevMarksheetUpload'
            ], 'integer'],
            [
                'category_certificate', 'required', 'when' => function ($model) {
                    return $model->isCategoryUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-iscategoryupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'disability_certificate', 'required', 'when' => function ($model) {
                    return $model->isDisabilityUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isdisabilityupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'ex_serviceman_certificate', 'required', 'when' => function ($model) {
                    return $model->isExServicemanUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isexservicemanupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'photo', 'required', 'when' => function ($model) {
                    return $model->isPhotoUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isphotoupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'identity_document', 'required', 'when' => function ($model) {
                    return $model->isIdentityUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isidentityupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'signature', 'required', 'when' => function ($model) {
                    return $model->isSignatureUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-issignatureupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'x_certificate', 'required', 'when' => function ($model) {
                    return $model->isXCertiUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isxcertiupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],
            [
                'previous_marksheet', 'required', 'when' => function ($model) {
                    return $model->isPrevMarksheetUpload === 0;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isprevmarksheetupload').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ], 
                        
            [
                'approval_letter_from_force', 'required', 'when' => function ($model) {
                    return $model->isApprovalLetterFromForce === 0 && 
                            ($model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY || $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY
                            || $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE);
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-isapprovalletterfromforce').val() === '0';
                }", 'on' => self::SCENARIO_DOCUMENT_UPLOAD
            ],  
                        
            [
                'guardian_name', 'required', 'when' => function ($model) {
                    return $model->orphan != 117;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-orphan').val() != '117';
                }", 'on' => self::SCENARIO_SECOND_STEP
            ],
            [['x_roll_number'], 'string'],
            [['pursuing_pilot_licence', 'x_board', 'x_passing_year', 'x_passing_month'], 'integer'],
            [
                ['x_passing_year', 'x_roll_number', 'x_board'], 'required', 'when' => function ($model) {
                    return $model->course_code == \common\models\Course::SENIOR_SECONDARY;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-course_code').val() == '3';
                }", 'on' => self::SCENARIO_SECOND_STEP
            ],
            [
                ['x_passing_month'], 'required', 'when' => function ($model) {
                    return ($model->x_board == \common\models\Board::NIOS_BOARD_CODE && $model->course_code == \common\models\Course::SENIOR_SECONDARY);
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-x_board').val() == '9901';
                }", 'on' => self::SCENARIO_SECOND_STEP
            ],
            //Third Step Validations
            [[
                'disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification', 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
                'family_income', 'economically_backward'
            ], 'integer'],
            [[
                'disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification', 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
                'family_income', 'economically_backward'
            ], 'required', 'on' => self::SCENARIO_THIRD_STEP],
            //Fourth Step Validations
            [[
                'previous_board', 'previous_subject1', 'previous_subject2', 'previous_subject3', 'previous_subject4', 'previous_subject5',
                'previous_subject6', 'previous_subject7', 'previous_toc1', 'previous_toc2', 'previous_toc3', 'previous_toc4', 'previous_toc5',
                'previous_toc6', 'previous_toc7'
            ], 'integer'],
            [[
                'previous_passing_year', 'previous_roll_number', 'previous_other_subject1', 'previous_other_subject2', 'previous_other_subject3',
                'previous_other_subject4', 'previous_other_subject5', 'previous_other_subject6', 'previous_other_subject7', 'previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5', 'previous_theory6', 'previous_theory7',
                'previous_practical1', 'previous_practical2', 'previous_practical3', 'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7'
            ], 'string'],
            [[
                'previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5',
                'previous_theory5', 'previous_theory7', 'previous_practical1', 'previous_practical2', 'previous_practical3',
                'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7'
            ], 'number'],
            [['is_toc', 'not_stream_one'], 'integer'],
            [
                ['previous_board', 'previous_passing_year', 'previous_roll_number'], 'required', 'when' => function ($model) {
                    return $model->is_toc == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-is_toc').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                ['previous_board', 'previous_passing_year', 'previous_roll_number'], 'required', 'when' => function ($model) {
                    return $model->not_stream_one == 1 and $model->is_toc == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-not_stream_one').val() == '1' && $('#registrationform-is_toc').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [['previous_marksheet'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            [
                'previous_theory1', 'required', 'when' => function ($model) {
                    return $model->previous_toc1 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc1').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory2', 'required', 'when' => function ($model) {
                    return $model->previous_toc2 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc2').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory3', 'required', 'when' => function ($model) {
                    return $model->previous_toc3 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc3').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory4', 'required', 'when' => function ($model) {
                    return $model->previous_toc4 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc4').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory5', 'required', 'when' => function ($model) {
                    return $model->previous_toc5 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc5').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory6', 'required', 'when' => function ($model) {
                    return $model->previous_toc6 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc6').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            [
                'previous_theory7', 'required', 'when' => function ($model) {
                    return $model->previous_toc7 == 1;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-previous_toc7').val() == '1';
                }", 'on' => self::SCENARIO_FOURTH_STEP
            ],
            //            [['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'], 'required', 'on' => self::SCENARIO_FIFTH_STEP],
            [['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'], 'integer'],
            [['study_center_country', 'study_center_state', 'study_center_district'], 'integer'],
            [['study_center_country', 'study_center_state', 'study_center_district'], 'required', 'on' => self::SCENARIO_SIXTH_STEP],
            [['enrolment_no'], 'required', 'on' => self::SCENARIO_EXAM_REGISTRATION],
            [['project_password'], 'required', 'on' => self::SCENARIO_PASSWORD_VERIFICATION],
            [['enrolment_no'], 'string', 'max' => 12, 'on' => self::SCENARIO_EXAM_REGISTRATION],
            [['selected_category'], 'required' , 'on' => self::SCENARIO_SELECT_AI_TYPE],
        ];
    }

    public function validateAadharNo($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $aadharNo = !empty($this->aadhaar_no) ? $this->aadhaar_no : $this->identity_no;
            $studentModel = Student::findByAadharNo($aadharNo);
            if (!empty($studentModel) && empty($this->parent_child_id)) {
                $this->addError($attribute, 'This Aadhar No is already Registered');
            }
        }
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_FIRST_STEP] = ['state_code', 'course_code', 'identity_type','associated_program', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'is_nepia', 'command_id', 'other_identity_name', 'is_jail', 'is_special_category'];

        $scenarios[self::SCENARIO_SECOND_STEP] = [
            'state_code', 'course_code', 'identity_type','associated_program', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no', 'permanent_house_no', 'permanent_street', 'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code', 'permanent_telephone_code', 'permanent_telephone_no',
            'correspondence_house_no', 'correspondence_street', 'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code', 'correspondence_telephone_code', 'correspondence_telephone_no',
            'category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'previous_qualification_status', 'part_admission', 'email_verified', 'mobile_verified', 'same_as_permanent_address',
            'x_passing_year', 'x_passing_month', 'x_roll_number', 'x_board', 'pursuing_pilot_licence', 'is_army_ward', 'guardian_name', 'is_self_certificate', 'declaration', 'form_step', 'enrolment_no', 'trade_id', 'parent_child_id','is_special_category', 'agniveer_batch_id',
        ];
        $scenarios[self::SCENARIO_EXISTING_LEARNER] = [
            'state_code', 'course_code', 'identity_type', 'associated_program', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no', 'permanent_house_no', 'permanent_street', 'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code', 'permanent_telephone_code', 'permanent_telephone_no',
            'correspondence_house_no', 'correspondence_street', 'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code', 'correspondence_telephone_code', 'correspondence_telephone_no',
            'category', 'disability', 'ex_serviceman', 'orphan', 'study_medium', 'previous_qualification', 'previous_qualification_status', 'part_admission', 'email_verified', 'mobile_verified', 'same_as_permanent_address',
            'x_passing_year', 'x_passing_month', 'x_roll_number', 'x_board', 'pursuing_pilot_licence', 'reference_no', 'regional_code', 'academic_year', 'study_center_id', 'trade_id', 'disadvanteged_group'
        ];

        $scenarios[self::SCENARIO_THIRD_STEP] = [
            'disadvanteged_group', 'mother_tongue', 'nationality', 'religion', 'father_qualification', 'mother_qualification', 'residence_place', 'geographical_area', 'employment', 'extra_curricular',
            'family_income', 'economically_backward'
        ];

        $scenarios[self::SCENARIO_FOURTH_STEP] = [
            'is_toc', 'not_stream_one', 'course_code', 'previous_board', 'previous_subject1', 'previous_subject2', 'previous_subject3', 'previous_subject4', 'previous_subject5',
            'previous_subject6', 'previous_subject7', 'previous_toc1', 'previous_toc2', 'previous_toc3', 'previous_toc4', 'previous_toc5',
            'previous_toc6', 'previous_toc7', 'previous_group_aa', 'subjects', 'previous_group_ab', 'previous_group_b', 'previous_passing_year', 'previous_roll_number', 'previous_other_subject1', 'previous_other_subject2', 'previous_other_subject3',
            'previous_other_subject4', 'previous_other_subject5', 'previous_other_subject6', 'previous_other_subject7', 'previous_theory1', 'previous_theory2', 'previous_theory3', 'previous_theory4', 'previous_theory5', 'previous_theory6', 'previous_theory7',
            'previous_practical1', 'previous_practical2', 'previous_practical3', 'previous_practical4', 'previous_practical5', 'previous_practical6', 'previous_practical7',
            'ss_group_aa', 'ss_group_ab', 'ss_group_b', 'ss_group_c', 'ss_group_d', 'ss_group_e', 'ss_group_f', 'ss_pilot', 'ondemand_subject', 'itl_language', 'itl_subject'
        ];

        $scenarios[self::SCENARIO_OBE_SUBJECT] = ['is_toc', 'not_stream_one', 'course_code', 'subjects'];

        $scenarios[self::SCENARIO_FIFTH_STEP] = ['exam_center_country', 'exam_center_state', 'exam_center_district', 'exam_center'];

        $scenarios[self::SCENARIO_SIXTH_STEP] = ['study_center_country', 'study_center_state', 'study_center_district'];

        $scenarios[self::SCENARIO_DOCUMENT_UPLOAD] = [
            'category_certificate', 'isCategoryUpload', 'disability_certificate', 'ex_serviceman_certificate', 'photo', 'identity_document',
            'signature', 'birth_certificate', 'previous_qualification_certificate', 'correspondence_certificate', 'other_certificate', 'x_certificate', 'previous_marksheet','approval_letter_from_force',
            'isCategoryUpload', 'isDisabilityUpload', 'isExServicemanUpload', 'isPhotoUpload', 'isIdentityUpload',
            'isSignatureUpload', 'isBirthCertificateUpload', 'isPreviousQualUpload', 'isCorrespondenceCertiUpload',
            'isOtherCertiUpload', 'isXCertiUpload', 'isPrevMarksheetUpload','isApprovalLetterFromForce'
        ];

        $scenarios[self::SCENARIO_EXAM_REGISTRATION] = ['enrolment_no'];

        $scenarios[self::SCENARIO_OBE_REGISTRATION] = [
            'state_code', 'course_code', 'identity_type', 'identity_no', 'stream_code', 'block_code', 'existing_learner', 'enrolment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no', 'permanent_house_no', 'permanent_street', 'permanent_village', 'permanent_state', 'permanent_district', 'permanent_pin_code', 'permanent_telephone_code', 'permanent_telephone_no',
            'correspondence_house_no', 'correspondence_street', 'correspondence_village', 'correspondence_state', 'correspondence_district', 'correspondence_pin_code', 'correspondence_telephone_code', 'correspondence_telephone_no',
            'category', 'previous_qualification', 'email_verified', 'mobile_verified', 'same_as_permanent_address',
            'guardian_name', 'is_self_certificate', 'declaration', 'form_step', 'enrolment_no', 'study_medium', 'disability'
        ];

        $scenarios[self::SCENARIO_PASSWORD_VERIFICATION] = ['project_password'];
        $scenarios[self::SCENARIO_SELECT_AI_TYPE] = ['selected_category'];

        return $scenarios;
    }

    public static function getIdentityType()
    {
        $specialIdentity = self::getIdentityTypesByCategory(isset($_GET['special_category']) ? $_GET['special_category'] : null);
        if(isset($_GET['special_category']) && ($_GET['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY)){
            return [
               'aadhar' => 'Aadhaar',
            ];
        }  
        elseif(isset($_GET['special_category']) && ($_GET['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY)){
            return [
                Student::AGNIVEER_ID_NAVY => 'Agniveer Id - Navy',
            ];
        }  
        elseif(isset($_GET['special_category']) && ($_GET['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE)){
            return [
                Student::AGNIVEER_ID_AIRFORCE => 'Agniveer Id - Airforce',
            ];
        } 
        elseif(!empty($_GET['special_category']) && !empty($specialIdentity)){
            $list = self::getIdentityTypesByCategory();
            $specialCategoryId = $_GET['special_category'];
            $list = array_filter($list, function($key) use($specialCategoryId) { return $key == $specialCategoryId;},ARRAY_FILTER_USE_KEY);
            return $list;
        }  
        else{
        return [
            'aadhar' => 'Aadhaar',
            'aadhar_enrollment' => 'Aadhaar Enrollment',
            'passport' => 'Passport',
            'ration_card' => 'Ration Card',
            'bank_account' => 'Bank Account',
            'birth_certificate' => 'Birth Certificate',
            'other_govt_identity' => 'Other Valid Identity',
            'ddu_gky_token_no_or_candidate_id' => 'DDU-GKY token no/Candidate ID',
            'iti_registration_no' => 'ITI Registration No',
            // 'iti_enrollment_no' => 'ITI Enrollment No',
            Student::IDENTITY_TYPE_TEJASVANI => 'Tejasvani Enrollment No',
            Student::IDENTITY_TYPE_CCI => 'CCI Tracking ID',
//            Student::AGNIVEER_ID_ARMY => 'Agniveer Id - Army',
//            Student::AGNIVEER_ID_NAVY => 'Agniveer Id - Navy',
//            Student::AGNIVEER_ID_AIRFORCE => 'Agniveer Id - Air Force'
        ];
        }
    }
    
    public static function getTejaswiniIdentityType()
    {
        return [
            Student::IDENTITY_TYPE_TEJASVANI => 'Tejaswini Enrollment No'
        ];
    }

    public static function getIdentityTypesByCategory($specialCategoryId = null)
    {
        $list = [
            Student::IDENTITY_TYPE_PM_VIKAS => 'PM Vikas Candidate No'
        ];
        if(!empty($specialCategoryId) ){
            return array_key_exists($specialCategoryId,$list)? $list[ $specialCategoryId ] : null;
        }
        return $list;
    }

    public static function getCCIIdentityType()
    {
        return [
            Student::IDENTITY_TYPE_CCI => 'CCI Tracking ID'
        ];
    }
    public static function getAgniveerIdAirForceType()
    {
        return [
            Student::AGNIVEER_ID_AIRFORCE => 'Agniveer Id Airforce'
        ];
    }
    
    public static function getAgniveerIdArmyType()
    {
        return [
           'aadhar' => 'Aadhaar'
        ];
    }
    
    public static function getAgniveerIdNavyType()
    {
        return [
            Student::AGNIVEER_ID_NAVY => 'Agniveer Id Navy'
        ];
    }
    
    public static function getGender()
    {
        return [
            'male' => 'Male',
            'female' => 'Female',
            'transgender' => 'Transgender'
        ];
    }

    public static function getYesNO()
    {
        return [
            0 => 'No',
            1 => 'Yes'
        ];
    }

    public static function getPreviousQualificationStatus()
    {
        return [
            0 => 'Failed/Compartment',
            1 => 'Passed'
        ];
    }

    public static function getPreviousQualificationStatusITI()
    {
        return [
            2 => 'Passed out from ITI',
            3 => 'Purrsuing at ITI'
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

    public function setStateData()
    {
        $stateList = [];
        if (!empty(Yii::$app->request->get('stream_code'))) {
            $stateList['stream_code'] = Yii::$app->request->get('stream_code');
            $this->stream_code = Yii::$app->request->get('stream_code');
        }
        if (!empty(Yii::$app->request->get('block_code'))) {
            $stateList['block_code'] = Yii::$app->request->get('block_code');
            $this->block_code = Yii::$app->request->get('block_code');
        }
        if (!empty(Yii::$app->request->get('is_special_category'))) {
            $stateList['is_special_category'] = Yii::$app->request->get('is_special_category');
            $this->is_special_category = Yii::$app->request->get('is_special_category');
        }
        if(!empty(Yii::$app->request->get('special_category'))) {
            $stateList['is_special_category'] = Yii::$app->request->get('special_category');
            $this->is_special_category = Yii::$app->request->get('special_category');
        }
        Yii::$app->session->set('stateList', $stateList);
    }

    public function setIndexData()
    {
        $stateList = Yii::$app->session->get('stateList');
       
        // Comparing session stored block with active block
        $blockCode = \common\models\Block::getActiveBlock($stateList['stream_code']);
        
        if (empty($blockCode) || $blockCode != $stateList['block_code']) {
            throw new \components\exceptions\AppException('Registration for Stream ' . $stateList['stream_code'] . ' Block ' . substr($stateList['block_code'], -1) . ' is closed now!!');
        }
        
        $indexList = [];

        $indexList['stream_code'] = $stateList['stream_code'];
        $indexList['block_code'] = $stateList['block_code'];

        if ($stateList['stream_code'] < Stream::STREAM_3CODE) {
            $this->existing_learner = 0;
            $this->enrolment_no = NULL;
        }
        if (!empty($stateList['is_special_category'])) {
             $indexList['is_special_category'] = $stateList['is_special_category'];
        }
        
        if (!empty($stateList['is_special_category']) && $stateList['is_special_category'] != Student::SPECIAL_CATEGORY_NEPIA) {
            $this->command_id = NULL;
        }
        
        if ($this->identity_type == Student::IDENTITY_TYPE_TEJASVANI) {
            $this->is_special_category = Student::SPECIAL_CATEGORY_TEJASVINI;
        }
        
        if (!empty($stateList['is_special_category']) && $stateList['is_special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY) {
           $this->is_special_category = Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY;
        }
        
        if ($this->identity_type == Student::AGNIVEER_ID_NAVY) {
            $this->is_special_category = Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY;
        }
        
        if ($this->identity_type == Student::AGNIVEER_ID_AIRFORCE) {
            $this->is_special_category = Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE;
        }
        
        if ($stateList['stream_code'] == Stream::STREAM_3CODE && $this->course_code == \common\models\Course::SENIOR_SECONDARY) {
            $indexList['stream_code'] = Stream::STREAM_4CODE;
        } else if ($stateList['stream_code'] == Stream::STREAM_4CODE && $this->course_code == \common\models\Course::SECONDARY) {
            $indexList['stream_code'] = Stream::STREAM_3CODE;
        }

        if ($indexList['stream_code'] >= Stream::STREAM_3CODE) {
            $blockCode = \common\models\Block::getActiveBlock($indexList['stream_code']);
            if (empty($blockCode)) {
                throw new \components\exceptions\AppException('Block Date data not found !!');
            }
            $indexList['block_code'] = $blockCode;
        }
        $indexList['state_code'] = $this->state_code;
        $indexList['identity_type'] = $this->identity_type;
        $indexList['trade_id'] = $this->trade_id;
        $indexList['identity_no'] = $this->identity_no;
        $indexList['course_code'] = $this->course_code;
        $indexList['existing_learner'] = $this->existing_learner;
        $indexList['enrolment_no'] = $this->enrolment_no;
        $indexList['filled_state'] = 1;
        $indexList['is_special_category'] = $this->is_special_category;
        $indexList['command_id'] = $this->command_id;
        $indexList['other_identity_name'] = $this->other_identity_name;
       // print_r($indexList);exit;
        Yii::$app->session->set('indexList', $indexList);
    }

    public function setBasicDetailAttributes($list)
    {
      
        $blockCode = \common\models\Block::getActiveBlock($list['stream_code']);
        if (empty($blockCode) || $blockCode != $list['block_code']) {
            throw new \components\exceptions\AppException('Registration for Stream ' . $list['stream_code'] . ' Block ' . substr($list['block_code'], -1) . ' is closed now!!');
        }
        $this->stream_code = $list['stream_code'];
        $this->block_code = $list['block_code'];
        $this->state_code = $list['state_code'];
        $this->identity_type = $list['identity_type'];
        $this->trade_id = $list['trade_id'];
        $this->identity_no = $list['identity_no'];
        $this->course_code = $list['course_code'];
        $this->existing_learner = $list['existing_learner'];
        $this->enrolment_no = $list['enrolment_no'];
        $this->is_special_category = $list['is_special_category'];
        $this->command_id = $list['command_id'];
        $this->other_identity_name = $list['other_identity_name'];
        $this->permanent_state = $list['state_code'];
        if (isset($list['is_api'])) {
            $this->is_api = $list['is_api'];
        }
        if (isset($list['study_center_id'])) {
            $this->study_center_id = $list['study_center_id'];
        }

        $this->academic_year = \common\models\AcademicYear::getActiveAcademicYearCode($this->stream_code);

        $stateModel = State::findByCode($list['state_code']);
        if (
            $this->is_special_category == Student::SPECIAL_CATEGORY_NEPIA || $this->is_special_category == Student::SPECIAL_CATEGORY_JAIL
            || $stateModel['country_code'] != \common\models\location\Country::INDIA_COUNTRY
        ) {
            $this->email_verified = 1;
            $this->mobile_verified = 1;
            $this->ex_serviceman = 0;
        }

        if ($this->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $this->loadExistingData();
        }

        if ($this->identity_type == self::IDENTITY_TYPE_ITI_REG_NO) {
            $this->setDetailsFromITIApi();
        }
        
        if ($this->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY) {
            if(isset($list['token']) && !empty($list['token'])){
                $aiRegister = 1;
            }else{
                $aiRegister = 0;
            }
           // echo "hello";exit;
            //$this->_setAgniveerData($aiRegister);
        }
    }

    private function _setAgniveerData($aiRegister){
        if($aiRegister == 1){
            $this->mobile_no = Student::generateMobileNumber($this->is_special_category);
            $this->email = $this->mobile_no.'@nios.ac.in';
        }
        
        $this->category = \common\models\ListType::GENERAL_CATEGORY;
        $this->ex_serviceman = 0;
        $this->disability = \common\models\ListType::DISABILITY_NOT_APPLICABLE;
        $this->orphan = \common\models\ListType::ORPHAN_NOT_APPLICABLE;;
        $this->guardian_name = 'na';
        $this->study_medium = \common\models\Medium::ENGLISH;
        $this->part_admission = \common\models\ListType::PART_ADMISSION_NO;
        $this->previous_qualification = \common\models\ListType::PREV_QUAL_X;
        $this->previous_qualification_status = 1;
       // echo "hh";exit;
    }
    
    public function setDetailsFromITIApi()
    {
        $itiStudentApiObj = new \components\ITIStudentApi();
        $resp = $itiStudentApiObj->getTrainees($this->identity_no);
        $itiStudentDetails = [];
        if (!is_array($resp) || !isset($resp[0]) || !is_array($resp[0])) {
            throw new \components\exceptions\AppException('Not a valid response from ITI api');
        }
        $itiStudentDetails = $resp[0];
        if (!isset($itiStudentDetails['TraineeFirstName']) || empty($itiStudentDetails['TraineeFirstName'])) {
            throw new \components\exceptions\AppException('Not a valid name from ITI api');
        }
        $this->name = $itiStudentDetails['TraineeFirstName'];
        if (!empty($itiStudentDetails['TraineeMiddleName'])) {
            $this->name .= ' ' . $itiStudentDetails['TraineeMiddleName'];
        }
        if (!empty($itiStudentDetails['TraineeLastName'])) {
            $this->name .= ' ' . $itiStudentDetails['TraineeLastName'];
        }
        if (!isset($itiStudentDetails['MotherName']) || empty($itiStudentDetails['MotherName'])) {
            throw new \components\exceptions\AppException('Not a valid mother name from ITI api');
        }
        $this->mother_name = $itiStudentDetails['MotherName'];
        if (!isset($itiStudentDetails['FatherGuardianName']) || empty($itiStudentDetails['FatherGuardianName'])) {
            throw new \components\exceptions\AppException('Not a valid father name from ITI api');
        }
        $this->father_name = $itiStudentDetails['FatherGuardianName'];
        if (!isset($itiStudentDetails['DOB']) || empty($itiStudentDetails['DOB'])) {
            throw new \components\exceptions\AppException('Not a valid date of birth from ITI api');
        }
        $this->date_of_birth = date('d-m-Y', strtotime($itiStudentDetails['DOB']));
        if (!isset($itiStudentDetails['Gender']) || empty($itiStudentDetails['Gender'])) {
            throw new \components\exceptions\AppException('Not a valid gender from ITI api');
        }
        if ($itiStudentDetails['Gender'] == 'M') {
            $this->gender = 'male';
        } elseif ($itiStudentDetails['Gender'] == 'F') {
            $this->gender = 'female';
        } else {
            throw new \components\exceptions\AppException('Not a valid gender from ITI api');
        }
        $this->aadhaar_no = $itiStudentDetails['Aadhar'] ?? '';
        $this->email = $itiStudentDetails['EmailID'] ?? '';
        $this->mobile_no = $itiStudentDetails['MobileNumber'] ?? '';
        $this->is_api = 1;
        $this->is_special_category = Student::SPECIAL_CATEGORY_ITI;
    }

    public function loadBasicDetails($guid = NULL)
    {
        $studentModel = \common\models\Student::findByGuid(Yii::$app->student->identity->guid);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }

        $studentProfile = \common\models\StudentProfile::findByStudentId($studentModel['id']);

        $this->state_code = isset($studentModel['state_code']) && !empty($studentModel['state_code']) ? $studentModel['state_code'] : '';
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
        $this->orphan = $studentProfile['orphan_id'];
        $this->guardian_name = isset($studentProfile['guardian_name']) ? $studentProfile['guardian_name'] : null;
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
        $this->x_passing_month = $studentModel['x_passing_month'];
        $this->x_roll_number = $studentModel['x_roll_number'];
        $this->x_board = $studentModel['x_board'];
        $this->pursuing_pilot_licence = $studentModel['persuing_pilot_licence'];
        $this->previous_qualification = $studentModel['previous_qualification_id'];
        $this->trade_id = $studentModel['trade_id'];
        $this->previous_qualification_status = $studentModel['previous_qualification_status'];
        $this->reference_no = $studentModel['reference_no'];
        $this->regional_code = $studentModel['regional_code'];
        $this->is_special_category = $studentModel['is_special_category'];
        $this->command_id = $studentModel['command_id'];
        $this->is_army_ward = $studentModel['is_army_ward'];
        $this->other_identity_name = $studentModel['other_docname'];
        $this->is_self_certificate = $studentModel['is_self_certificate'];
        $this->academic_year = $studentModel['academic_year_code'];
        $this->study_center_id = $studentModel['study_center_id'];
        $this->parent_child_id = $studentModel['parent_child_id'];
        $this->nearest_post_office = $studentModel['nearest_post_office'];
    }

    public function loadAddressDetails($studentId)
    {
        $permanentAddress = StudentAddress::findByStudentId($studentId, [
            'addressType' => StudentAddress::TYPE_PERMANENT
        ]);

        if (!empty($permanentAddress)) {
            $this->permanent_house_no = $permanentAddress['house_number'];
            $this->permanent_street = $permanentAddress['street'];
            $this->permanent_village = $permanentAddress['village'];
            $this->permanent_state = $permanentAddress['state_code'];
            $this->state_code = $permanentAddress['state_code'];
            $this->permanent_district = $permanentAddress['district_code'];
            $this->permanent_telephone_code = $permanentAddress['std_code'];
            $this->permanent_telephone_no = $permanentAddress['telephone'];
            $this->permanent_pin_code = $permanentAddress['pincode'];

            if ($this->same_as_permanent_address) {
                $this->correspondence_house_no = $permanentAddress['house_number'];
                $this->correspondence_street = $permanentAddress['street'];
                $this->correspondence_village = $permanentAddress['village'];
                $this->correspondence_state = $permanentAddress['state_code'];
                $this->correspondence_district = $permanentAddress['district_code'];
                $this->correspondence_telephone_code = $permanentAddress['std_code'];
                $this->correspondence_telephone_no = $permanentAddress['telephone'];
                $this->correspondence_pin_code = $permanentAddress['pincode'];
            } else {
                $correspondenceAddress = StudentAddress::findByStudentId($studentId, [
                    'addressType' => StudentAddress::TYPE_CORRESPONDENCE
                ]);
                if ($correspondenceAddress) {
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
    }

    public function loadExistingData()
    {
        $student = \common\models\ExistingStudent::checkValidity([
            'enrollmentNo' => $this->enrolment_no,
            'courseCode' => $this->course_code
        ]);

        if ($student == 0) {
            throw new \components\exceptions\AppException('Invalid Enrollment Number !!');
        }

        if ($student == 2) {
            throw new \components\exceptions\AppException('You have already registered with this enrollment number, Please login and complete your application !!');
        }
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($this->enrolment_no);
        $this->loadExistingStudentData($studentData);
    }

    public function loadExistingExamData($enrollmentNo, $type = null)
    {
        if ($type == 'eservice') {
            $result = \common\models\ExistingStudent::checkValidityEservice([
                'enrollmentNo' => $enrollmentNo
            ]);
        } else {
            $result = \common\models\ExistingStudent::checkValidityExam([
                'enrollmentNo' => $enrollmentNo
            ]);
        }

        if (empty($result['student'])) {
            throw new \components\exceptions\AppException('No existing learner record found!!');
        }
        $studentData = $result['student'];
        $this->loadExistingStudentData($studentData);
    }

    public function loadExistingStudentData($studentData)
    {
        $bdate = date('d-m-Y', strtotime($studentData['BDATE']));
        $this->name = $studentData['name'];
        $this->father_name = $studentData['FNAME'];
        $this->mother_name = $studentData['mNAME'];
        $this->date_of_birth = $bdate;
        $this->enrolment_no = $studentData['ENROL_N'];
        if ($studentData['SEX'] == 1) {
            $this->gender = 'male';
        } elseif ($studentData['SEX'] == 2) {
            $this->gender = 'female';
        } elseif ($studentData['SEX'] == 3) {
            $this->gender = 'transgender';
        }
        if (strlen($studentData['ENROL']) != 11) {
            $this->reference_no = substr($this->enrolment_no, -11);
        } else {
            $this->reference_no = $studentData['ENROL'];
        }
        $isExistReferenceNo = Student::findByKeys([
            'referenceNo' => $this->reference_no,
            'existOnly' => true
        ]);
        if ($isExistReferenceNo) {
            $this->reference_no = substr($this->enrolment_no, -11);
        }
        if ($studentData['COURSE'] == 1) {
            $this->course_code = \common\models\Course::SECONDARY;
        } else if ($studentData['COURSE'] == 2) {
            $this->course_code = \common\models\Course::SENIOR_SECONDARY;
        }
        if (!empty($studentData['YR_PASS_X'])) {
            $this->x_passing_year = $studentData['YR_PASS_X'];
            $this->x_passing_month = NULL;
        }
        $this->aadhaar_no = $studentData['AADHAAR'];
        $this->regional_code = '1' . substr($studentData['REGION'], -2);
        $result1 = substr($this->enrolment_no, 0, 2);
        if ($result1 == '92') {
            $this->stream_code = Stream::STREAM_2CODE;
            $this->block_code = \common\models\Block::STREAM_2_BLOCK;
        } elseif ($result1 == '93') {
            $this->stream_code = Stream::STREAM_3CODE;
            if ($this->course_code == \common\models\Course::SECONDARY) {
                $this->stream_code = Stream::STREAM_3CODE;
            }
            if ($this->course_code == \common\models\Course::SENIOR_SECONDARY) {
                $this->stream_code = Stream::STREAM_4CODE;
            }
            $result2 = substr($this->enrolment_no, -3);
            if ($this->stream_code == Stream::STREAM_3CODE) {
                if ($result2 <= 500) {
                    $this->block_code = \common\models\Block::STREAM_3BLOCK_1_CODE;
                } else {
                    $this->block_code = \common\models\Block::STREAM_3BLOCK_2_CODE;
                }
            }
            if ($this->stream_code == Stream::STREAM_4CODE) {
                if ($result2 <= 500) {
                    $this->block_code = \common\models\Block::STREAM_4BLOCK_1_CODE;
                } else {
                    $this->block_code = \common\models\Block::STREAM_4BLOCK_2_CODE;
                }
            }
        } else {
            $this->stream_code = Stream::STREAM_1CODE;
            $result3 = substr($this->enrolment_no, -3);
            if ($result3 <= 500) {
                $this->block_code = \common\models\Block::STREAM_1BLOCK_1_CODE;
            } else {
                $this->block_code = \common\models\Block::STREAM_1BLOCK_2_CODE;
            }
        }
        $this->academic_year = $studentData['YEAR'];
        if (!empty($studentData['AINO_N'])) {
            $studyCenterModel = \common\models\StudyCenter::findByCode($studentData['AINO_N']);
            $this->study_center_id = !empty($studyCenterModel) && in_array($this->stream_code, [
                Stream::STREAM_1CODE, Stream::STREAM_2CODE
            ]) ? $studyCenterModel['id'] : NULL;
        }
        $this->category = $studentData['social_class_id'];
        $this->ex_serviceman = $studentData['is_exserviceman'];
        $this->disability = $studentData['disability_id'];;
        $this->disadvanteged_group = $studentData['disadvantaged_group_id'];
    }

    public function validateBasicDetail()
    {

        $student = \common\models\Student::findByUsername($this->email);
        if (Yii::$app->student->isGuest && !empty($student)) {
            throw new \components\exceptions\AppException('This email is already registered. Please register from a different email', 501);
        }

        //Mobile Number Validation Check removed for some special Categories 
        $skipMobileNoValidationCategories = self::skipMobileNumberValidation();
        if(!in_array($this->is_special_category, $skipMobileNoValidationCategories)){
            $studentCount = Student::findByMobileNo($this->mobile_no, [
                'countOnly' => 1,
                'resultCount' => 'all'
            ]);
            if (Yii::$app->student->isGuest && $studentCount >= 3) {
                throw new \components\exceptions\AppException('You can register only 3 time with a single mobile No.!!', 501);
            }
        }
        
        Student::ValidateDateOfBirth([
            'dob' => $this->date_of_birth,
            'streamCode' => $this->stream_code,
            'blockCode' => $this->block_code,
            'courseCode' => $this->course_code,
            'academicYearCode' => $this->academic_year
        ]);

        if (Yii::$app->student->isGuest) {
            $result = Student::checkUniqueStudent($this->course_code, [
                'name' => strtolower($this->name),
                'motherName' => strtolower($this->mother_name),
                'fatherName' => strtolower($this->father_name),
                'dob' => date('Y-m-d', strtotime($this->date_of_birth)),
                'gender' => strtolower($this->gender),
            ]);
            if ($result === true) {
                throw new \components\exceptions\AppException("Student already exist with Name={$this->name}, Father's Name = {$this->father_name}, Mother's Name= {$this->mother_name}, Gender= {$this->gender} and Date of Birth= {$this->date_of_birth}");
            }
        }


        return true;
    }

    public function postBasicDetails()
    {
        if (!Yii::$app->student->isGuest && !empty(Yii::$app->student->identity->guid)) {
            $student = \common\models\Student::findByGuid(Yii::$app->student->identity->guid, [
                'resultFormat' => 'object'
            ]);
        } else {
            $student = new \common\models\Student;
            $student->isNewRecord = TRUE;
        }
        $isCourseChanged = !empty($student->id) && $this->course_code != $student->course_code ? true : false;
        
        if (empty($student->guid)) {
            //            if($this->validate_otp == 0){
                            //$this->mobile_no = Student::generateMobileNumber($this->is_special_category);
            //                $this->mobile_no = '1111111111';
            //                $this->email = $this->mobile_no.'@nios.ac.in';
            // 

            // clearing double spaces
            $this->name = preg_replace('/[ ]{2,}/',' ',$this->name);
            $this->father_name = preg_replace('/[ ]{2,}/',' ',$this->father_name);
           $this->mother_name = preg_replace('/[ ]{2,}/',' ',$this->mother_name);

            $student->stream_code = $this->stream_code;
            $student->block_code = $this->block_code;
            $student->course_code = $this->course_code;    
            $student->academic_year_code = $this->academic_year;
            $student->name = $this->name;
            $student->father_name = $this->father_name;
            $student->mother_name = $this->mother_name;
            $student->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
            $student->gender = $this->gender;
            $student->aadhaar_number = $this->aadhaar_no;
            $student->mobile_no = $this->mobile_no;
            $student->email = $this->email;
            $student->master_name = \components\Helper::convertParamsToString([
                'name' => strtolower($this->name),
                'motherName' => strtolower($this->mother_name),
                'fatherName' => strtolower($this->father_name),
                'dob' => date('Y-m-d', strtotime($this->date_of_birth)),
                'gender' => strtolower($this->gender),
            ]);
        } else {
            $student->stream_code =Yii::$app->student->identity->stream_code;
            $student->block_code = Yii::$app->student->identity->block_code;
            $student->course_code = Yii::$app->student->identity->course_code;
            $student->academic_year_code = Yii::$app->student->identity->academic_year_code;
            $student->name = Yii::$app->student->identity->name;
            $student->father_name = Yii::$app->student->identity->father_name;
            $student->mother_name = Yii::$app->student->identity->mother_name;
            $student->date_of_birth = date('Y-m-d', strtotime(Yii::$app->student->identity->date_of_birth));
            $student->gender = Yii::$app->student->identity->gender;
            $student->aadhaar_number = Yii::$app->student->identity->aadhaar_number;
            $student->mobile_no = Yii::$app->student->identity->mobile_no;
            $student->email = Yii::$app->student->identity->email;
        }

        //check applied for 10th and 12th previous qualification
        if(($student->course_code == Course::SECONDARY) && (($this->previous_qualification == ListType::PREV_QUAL_XI) && ($this->previous_qualification == ListType::PREV_QUAL_XII) && ($this->previous_qualification == ListType::PREV_QUAL_MORE_XII))){
            throw new \components\exceptions\AppException("You are not elegible to apply for this course");
        }else if(($student->course_code == Course::SENIOR_SECONDARY) && (($this->previous_qualification != ListType::PREV_QUAL_X) && ($this->previous_qualification != ListType::PREV_QUAL_XI) && ($this->previous_qualification != ListType::PREV_QUAL_XII))){
            throw new \components\exceptions\AppException("You are not elegible to apply for this course"); 
        }

        //check applied for part admission 
        if(($this->previous_qualification_status == Student::PREV_QUAL_STATUS_FAIL_COMP) && 
            (($student->course_code == Course::SECONDARY && $this->previous_qualification == ListType::PREV_QUAL_X)
            || ($student->course_code == Course::SENIOR_SECONDARY && $this->previous_qualification == ListType::PREV_QUAL_XII)))
        {
            $this->part_admission = Student::IS_PART_ADMISSION_NO;
        }

        //check for Strean 2 registration 
        if($student->stream_code == Stream::STREAM_2CODE){

            //check for secondary registration can only apply in 10th in case for stream 2
            if($student->course_code == Course::SECONDARY && $this->previous_qualification != ListType::PREV_QUAL_X){
                throw new \components\exceptions\AppException("You are not elegible to apply for this course");
            }

            //check for seniour secondary registration can only apply in 12th in case for stream 2
            if($student->course_code == Course::SENIOR_SECONDARY && $this->previous_qualification != ListType::PREV_QUAL_XII){
                throw new \components\exceptions\AppException("You are not elegible to apply for this course");
            }

            //check for previous qualification status = pass can only register as part admission yes in stream 2
            if($this->previous_qualification_status == Student::PREVIOS_QUAL_STATUS_PASS){
                $this->part_admission = Student::IS_PART_ADMISSION_YES;
            }
        }
        
        $student->social_class_id = $this->category;
        $student->is_exserviceman = $this->ex_serviceman;
        $student->disability_id = $this->disability;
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
        $student->x_passing_month = $this->x_passing_month;
        $student->x_roll_number = $this->x_roll_number;
        $student->x_board = $this->x_board;
        $student->persuing_pilot_licence = $this->pursuing_pilot_licence;
        $student->previous_qualification_id = $this->previous_qualification;
        $student->previous_qualification_status = $this->previous_qualification_status;
        $student->reference_no = $this->reference_no;
        $student->regional_code = $this->regional_code;
        $student->is_special_category = $this->is_special_category;
        $student->command_id = $this->command_id;
        $student->is_army_ward = $this->is_army_ward;
        $student->other_docname = $this->other_identity_name;
        $student->is_self_certificate = $this->is_self_certificate;
       
        $student->study_center_id = $this->study_center_id;
        $student->trade_id = $this->trade_id;
        $student->is_ai_register = $this->is_ai_register ?? 0;
        $student->is_api = $this->is_api ?? 0;

        if (empty($student->other_docname)) {
            $student->other_docname = NULL;
        }
        if (empty($student->enrollment_no)) {
            $student->enrollment_no = NULL;
        }
        if (empty($student->reference_no)) {
            $student->reference_no = NULL;
        }
        if (empty($student->regional_code)) {
            $student->regional_code = NULL;
        }

        if (empty($student->is_nepia)) {
            $student->is_nepia = 0;
        }
        if (empty($student->command_id)) {
            $student->command_id = 0;
        }
        if (empty($student->is_jail)) {
            $student->is_jail = 0;
        }
        if (empty($student->is_special_category)) {
            $student->is_special_category = 0;
        }

        if (empty($student->is_self_certificate)) {
            $student->is_self_certificate = 0;
        }

        if (empty($student->is_army_ward)) {
            $student->is_army_ward = 0;
        }

        if (empty($student->same_as_permanent_address)) {
            $student->same_as_permanent_address = 0;
        }

        if (empty($student->persuing_pilot_licence)) {
            $student->persuing_pilot_licence = 0;
        }

        if (empty($student->aadhaar_number)) {
            $student->aadhaar_number = NULL;
        }

        if (empty($student->is_exserviceman)) {
            $student->is_exserviceman = 0;
        }

        if (empty($student->trade_id)) {
            $student->trade_id = NULL;
        }
        
        if (!empty($this->state_code)) {
            $stateModel = State::findByCode($this->state_code);
            if ($stateModel['country_code'] != Country::INDIA_COUNTRY) {
                $student->admission_type = student::ADMISSION_TYPE_FOREIGN;
            } else {
                $student->admission_type = student::ADMISSION_TYPE_DOMESTIC;
            }
        }

        if (empty($student->guid)) {
            $student->is_ftl = 1;
            if ($student->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                $student->form_step = 2;
            } else {
                $student->form_step = 1;
            }
            $password = Yii::$app->security->generateRandomString(8);
            $student->setPassword($password);
            if ($this->existing_learner != Student::IS_EXISTING_LEARNER_YES) {
                $student->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($student->stream_code); //Yii::$app->security->generateRandomString(6)
            }
        }
        if ($student->form_step < 1) {
            if ($student->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                $student->form_step = 3;
            } else if($student->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY){
                 $student->form_step = 2;
            }else {
                $student->form_step = 1;
            }
        }

        if(in_array($student->is_special_category, [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE])){
           $student->form_step = 2;
        }
        if (date('Y-m-d H:i:s') < Stream::STREAM1_BLOCK1_ENDTIME_KERALA && $student->state_code == State::KERALA_STATE && $student->cros_state_code == State::KERALA_STATE && $student->stream_code == Stream::STREAM_1CODE && $student->block_code == 2) {
            $student->block_code = 1;
        }

        if ($isCourseChanged) {
            $student->form_step = 2;
            $student->is_toc = 0;
            if (in_array($student->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
                $student->stream_code = $this->course_code == \common\models\Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
                $student->block_code = Block::getActiveBlock($student->stream_code);
            }
            if ($student->course_code == \common\models\Course::SECONDARY) {
                $student->x_passing_year = NULL;
                $student->x_passing_month = NULL;
                $student->x_roll_number = NULL;
                $student->x_board = NULL;
            }
            \common\models\Student::UpdateOnCourseChange($student->id);
        }
       
        $result = $student->save();
            if ($result) {
                $studentProfile = StudentProfile::findByStudentId($student->id,[
                'resultFormat' => 'object'
            ]);
            if(empty($studentProfile)){
                $studentProfile = new StudentProfile();
            }
            // saving student profile data
            if(empty($studentProfile->id)){
                $studentProfile->isNewRecord = TRUE;
                $studentProfile->student_id = $student->id;
                $studentProfile->orphan_id = $this->orphan;
                $studentProfile->guardian_name = $this->guardian_name;
            }
            if($studentProfile->save()){
                $this->addError('error', \components\Helper::convertModelErrorsToString($studentProfile->getErrors()));
            }
            
            $this->postAddressDetails($student->id);

            if(in_array($student->is_special_category, [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE])){
                $this->postAgniveerBatchId($student->id);
            }
            
        } else {
            $this->addError('error', \components\Helper::convertModelErrorsToString($student->getErrors()));
            return false;
        }
        if ($result && Yii::$app->student->isGuest) {
            if ($student->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                self::AddExamSubject($student);
            }
            Yii::$app->email->sendRegistrationSuccessEmail($student->id, $password);
            if (!$this->is_api) {
                return (new \frontend\models\LoginForm())->loginWithStudentModel($student);
                // return Yii::$app->student->login($student, 3600 * 60 * 60);
            }
            return $student;
        }
        return true;
    }

    public function postAgniveerBatchId($studentId)
    {
        $studentProfile = \common\models\StudentProfile::findByStudentId($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if(!empty($studentProfile)){
            $studentProfile->agniveer_batch_id = $this->agniveer_batch_id;
            $studentProfile->save(true, ['agniveer_batch_id',  'modified_on']);
        }
        
    }

    public function loadAgniveerBatchId($studentId)
    {
        $studentProfile = \common\models\StudentProfile::findByStudentId($studentId, [
            'isNotNullAgniveerBatchId' => true,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentProfile)) {
            $this->agniveer_batch_id = $studentProfile->agniveer_batch_id;
        }
    }

    public function postBasicDetailsExam()
    {
        $student = new \common\models\Student;
        $student->isNewRecord = TRUE;

        $studentProfile = new \common\models\StudentProfile();
        $studentProfile->isNewRecord = TRUE;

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
        $student->x_passing_month = $this->x_passing_month;
        $student->reference_no = $this->reference_no;
        $student->regional_code = $this->regional_code;
        $student->academic_year_code = $this->academic_year;
        $student->study_center_id = $this->study_center_id;
        $student->pay_status = Student::PAY_STATUS_PAID;
        $student->application_status = Student::APPLICATION_STATUS_APPROVED;
        $student->ip_address = \components\Helper::GetUserIp();
        $student->device_type = \common\models\StudentActivity::getDeviceType();
        $student->form_step = 5;
        $student->trade_id = $this->trade_id;
        $student->social_class_id = $this->category;
        $student->is_exserviceman = $this->ex_serviceman;
        $student->disability_id = $this->disability;
        $studentProfile->disadvantage_group_id = $this->disadvanteged_group;
        $studentProfile->guardian_name = $this->guardian_name;
        if (empty($student->other_docname)) {
            $student->other_docname = NULL;
        }
        if (empty($student->enrollment_no)) {
            $student->enrollment_no = NULL;
        }
        if (empty($student->reference_no)) {
            $student->reference_no = NULL;
        }
        if (empty($student->regional_code)) {
            $student->regional_code = NULL;
        }
        if (empty($student->is_nepia)) {
            $student->is_nepia = 0;
        }
        if (empty($student->command_id)) {
            $student->command_id = 0;
        }
        if (empty($student->is_jail)) {
            $student->is_jail = 0;
        }
        if (empty($student->is_special_category)) {
            $student->is_special_category = 0;
        }

        if (empty($student->is_self_certificate)) {
            $student->is_self_certificate = 0;
        }

        if (empty($student->is_army_ward)) {
            $student->is_army_ward = 0;
        }

        if (empty($student->same_as_permanent_address)) {
            $student->same_as_permanent_address = 0;
        }

        if (empty($student->persuing_pilot_licence)) {
            $student->persuing_pilot_licence = 0;
        }

        if (empty($student->aadhaar_number)) {
            $student->aadhaar_number = NULL;
        }

        if (empty($student->is_exserviceman)) {
            $student->is_exserviceman = 0;
        }

        if (empty($student->trade_id)) {
            $student->trade_id = NULL;
        }

        if ($student->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $existingStudent = ExistingStudent::findByEnrollmentNo($this->enrolment_no);
            if (!empty($existingStudent)) {
                if ($existingStudent['TOT_RES'] == 'RW') {
                    $student->is_result = Student::IS_RESULT_BLOCKED_YES;
                } else if ($existingStudent['TOT_RES'] == 'PS') {
                    $student->is_result = Student::IS_RESULT_PASS;
                } else if ($existingStudent['TOT_RES'] == 'IM') {
                    $student->is_result = Student::IS_RESULT_PASS;
                } else if ($existingStudent['TOT_RES'] == 'AD') {
                    $student->is_result = Student::IS_RESULT_PASS;
                } else {
                    $student->is_result = Student::IS_RESULT_BLOCKED_NO;
                }
            }
        }

        if (empty($student->guid)) {
            $student->is_ftl = 1;
            $password = Yii::$app->security->generateRandomString(8);
            $student->setPassword($password);
            $student->master_name = \components\Helper::convertParamsToString([
                'name' => strtolower($this->name),
                'motherName' => strtolower($this->mother_name),
                'fatherName' => strtolower($this->father_name),
                'dob' => date('Y-m-d', strtotime($this->date_of_birth)),
                'gender' => strtolower($this->gender),
            ]);
        }
        $result = $student->save();
        if($result){
            $studentProfile->student_id = $student->id;
            $studentProfile->save();
            if (Yii::$app->student->isGuest) {
                self::AddExamSubject($student->enrollment_no);
                self::AddTocSubject($student->enrollment_no);
                self::AddAddress($student->enrollment_no);
                self::AddTmaSubject($student->enrollment_no);
                Yii::$app->email->sendRegistrationSuccessEmail($student->id, $password);
                return (new \frontend\models\LoginForm())->loginWithStudentModel($student);
                // return Yii::$app->student->login($student, 3600 * 60 * 60);
            }
        }
        return true;
    }

    public static function AddExamSubject($enrollmentNo)
    {
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
        $studentModel = Student::findByEnrollment($enrollmentNo);
        if (empty($studentData)) {
            throw new \components\exceptions\AppException('No existing learner recored found!!');
        }
        $subjects = [];
        if (!empty($studentData['SUBJECT1'])) {
            $subjects[$studentData['SUBJECT1']] = $studentData['EXT_STAT_1'];
        }
        if (!empty($studentData['SUBJECT2'])) {
            $subjects[$studentData['SUBJECT2']] = $studentData['EXT_STAT_2'];
        }
        if (!empty($studentData['SUBJECT3'])) {
            $subjects[$studentData['SUBJECT3']] = $studentData['EXT_STAT_3'];
        }
        if (!empty($studentData['SUBJECT4'])) {
            $subjects[$studentData['SUBJECT4']] = $studentData['EXT_STAT_4'];
        }
        if (!empty($studentData['SUBJECT5'])) {
            $subjects[$studentData['SUBJECT5']] = $studentData['EXT_STAT_5'];
        }
        if (!empty($studentData['ADDSUB1'])) {
            $subjects[$studentData['ADDSUB1']] = $studentData['EXT_STAT_6'];
        }
        if (!empty($studentData['ADDSUB2'])) {
            $subjects[$studentData['ADDSUB2']] = $studentData['EXT_STAT_7'];
        }
        if (!empty($subjects)) {
            foreach ($subjects as $subjectCode => $subjectResultStatus) {
                $studentSubjectModel = new \common\models\StudentSubject;
                $studentSubjectModel->student_id = $studentModel['id'];
                $studentSubjectModel->subject_code = $subjectCode;
                if ($subjectResultStatus == 'P') {
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_RESULT_PASS;
                } else if ($subjectResultStatus == 'FT') {
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_FAILED;
                } else {
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE;
                }
                $studentSubjectModel->course_group_id = \common\models\CourseGroupSubject::getCode($subjectCode);
                $studentSubjectModel->created_on = time();
                $studentSubjectModel->modified_on = time();
                $studentSubjectModel->created_by = $studentModel['id'];
                $studentSubjectModel->modified_by = $studentModel['id'];
                $studentSubjectModel->save(true);
            }
        }
    }

    public static function AddTocSubject($enrollmentNo)
    {
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
        $studentModel = Student::findByEnrollment($enrollmentNo);
        if (empty($studentData) || empty($studentModel)) {
            return;
        }
        if (empty($studentData)) {
            throw new \components\exceptions\AppException('No existing learner recored found!!');
        }

        $tocSubjects = [];
        if (!empty($studentData['OLSUB1'])) {
            $tocSubjects[$studentData['OLSUB1']]['Theory'] = !empty($studentData['OLMR11']) ? (int) $studentData['OLMR11'] : 0;
            $tocSubjects[$studentData['OLSUB1']]['Practical'] = !empty($studentData['OLMR31']) ? (int) $studentData['OLMR31'] : 0;
        }
        if (!empty($studentData['OLSUB2'])) {
            $tocSubjects[$studentData['OLSUB2']]['Theory'] = !empty($studentData['OLMR12']) ? (int) $studentData['OLMR12'] : 0;
            $tocSubjects[$studentData['OLSUB2']]['Practical'] = !empty($studentData['OLMR32']) ? (int) $studentData['OLMR32'] : 0;
        }
        if (!empty($studentData['OLSUB3'])) {
            $tocSubjects[$studentData['OLSUB3']]['Theory'] = !empty($studentData['OLMR13']) ? (int) $studentData['OLMR13'] : 0;
            $tocSubjects[$studentData['OLSUB3']]['Practical'] = !empty($studentData['OLMR33']) ? (int) $studentData['OLMR33'] : 0;
        }
        if (!empty($studentData['OLSUB4'])) {
            $tocSubjects[$studentData['OLSUB4']]['Theory'] = !empty($studentData['OLMR14']) ? (int) $studentData['OLMR14'] : 0;
            $tocSubjects[$studentData['OLSUB4']]['Practical'] = !empty($studentData['OLMR34']) ? (int) $studentData['OLMR34'] : 0;
        }
        if (!empty($tocSubjects)) {
            foreach ($tocSubjects as $subjectCode => $subject) {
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
                if (empty($studentSubjectExist)) {
                    $studentSubjectModel = new \common\models\StudentSubject;
                    $studentSubjectModel->student_id = $studentModel['id'];
                    $studentSubjectModel->subject_code = $subjectCode;
                    $studentSubjectModel->result = \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE;
                    $studentSubjectModel->course_group_id = \common\models\CourseGroupSubject::getCode($subjectCode);
                    $studentSubjectModel->created_on = time();
                    $studentSubjectModel->modified_on = time();
                    $studentSubjectModel->created_by = $studentModel['id'];
                    $studentSubjectModel->modified_by = $studentModel['id'];
                    $studentSubjectModel->is_transfer_of_credit = \common\models\StudentPreviousSubject::IS_TOC_YES;
                    $studentSubjectModel->transfer_of_credit_theory_mark = $subject['Theory'];
                    $studentSubjectModel->transfer_of_credit_practical_mark = $subject['Practical'];
                    $studentSubjectModel->transfer_of_credit_status = \common\models\StudentPreviousSubject::TOC_STATUS_APPROVED;
                    $studentSubjectModel->save(true);
                }
            }
        }
    }

    public static function AddTmaSubject($enrollmentNo)
    {
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $studentModel = Student::findByEnrollment($enrollmentNo);

        if (empty($studentData) || empty($studentModel)) {
            return;
        }

        $existingTmaSubjects = \common\models\ExistingStudentSubject::findByExistingStudentId($studentData->id, [
            'resultCount' => ModelCache::RETURN_ALL
        ]);

        if (empty($existingTmaSubjects)) {
            return;
        }

        foreach ($existingTmaSubjects as $key => $existingTmaSubject) {
            $studentSubjectModel = \common\models\StudentSubject::findByStudentId($studentModel['id'], [
                'subjectCode' => $existingTmaSubject['subject_code'],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (!empty($studentSubjectModel)) {
                $studentSubjectModel->tma_marks = $existingTmaSubject['tma_marks'];
                $studentSubjectModel->tma_revised_marks = $existingTmaSubject['tma_revised_marks'];
                $studentSubjectModel->tma_status = $existingTmaSubject['tma_status'];

                $studentSubjectModel->save(true, ['tma_marks', 'tma_revised_marks', 'tma_status']);
            }
        }

        $studentData->is_tma_student = ExistingStudent::IS_TMA_STUDENT_NO;
        $studentData->save(true, ['is_tma_student']);
    }

    public static function AddAddress($enrollmentNo)
    {
        $studentModel = Student::findByEnrollment($enrollmentNo, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        $studentAddress = StudentAddress::findByStudentId($studentModel->id);
        if (!empty($studentAddress)) {
            return false;
        }
        $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
        if (empty($studentData)) {
            return;
        }
        if (empty($studentData['DTCODE']) || empty($studentData['STCODE'])) {
            return;
        }
        $address = [];
        if (!empty($studentData['ADD1'])) {
            $address['house_number'] = $studentData['ADD1'];
        }
        if (!empty($studentData['ADD2'])) {
            $address['street'] = $studentData['ADD2'];
        }
        if (!empty($studentData['ADD3'])) {
            $address['village'] = $studentData['ADD3'];
        }
        if (!empty($studentData['DTCODE'])) {
            $address['district_code'] = $studentData['DTCODE'];
        }
        if (!empty($studentData['STCODE'])) {
            $address['state_code'] = $studentData['STCODE'];
            $stateModel = State::findByCode($studentData['STCODE']);
            $address['country_code'] = !empty($stateModel) ? $stateModel['country_code'] : NULL;
        }
        if (!empty($studentData['PIN'])) {
            $address['pincode'] = $studentData['PIN'];
        }
        if (!empty($studentData['TELE'])) {
            $address['telephone'] = $studentData['TELE'];
        }

        if (!empty($address)) {
            $studentAddress = new StudentAddress;
            $studentAddress->student_id = $studentModel->id;
            $studentAddress->house_number = !empty($address['house_number']) ? $address['house_number'] : NULL;
            $studentAddress->street = !empty($address['street']) ? $address['street'] : NULL;
            $studentAddress->village = !empty($address['village']) ? $address['village'] : NULL;
            $studentAddress->district_code = !empty($address['district_code']) ? $address['district_code'] : NULL;
            $studentAddress->state_code = !empty($address['state_code']) ? $address['state_code'] : NULL;
            $studentAddress->country_code = !empty($address['country_code']) ? $address['country_code'] : NULL;
            $studentAddress->pincode = !empty($address['pincode']) ? $address['pincode'] : NULL;
            $studentAddress->telephone = !empty($address['telephone']) ? $address['telephone'] : NULL;
            $studentAddress->address_type = StudentAddress::TYPE_PERMANENT;
            if ($studentAddress->save()) {
                $studentModel->same_as_permanent_address = 1;
                $studentModel->save(true, ['same_as_permanent_address']);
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
        if (empty($permanentAddress)) {
            $permanentAddress = new StudentAddress;
        }

        $permanentAddress->setAttributes($params1);
        $permanentAddress->save();

        if (!$this->same_as_permanent_address) {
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
            if (empty($correspondenceAddress)) {
                $correspondenceAddress = new StudentAddress;
            }

            $correspondenceAddress->setAttributes($params2);
            $correspondenceAddress->save();
        } else {
            $correspondenceAddress = StudentAddress::findByStudentId($studentId, [
                'addressType' => StudentAddress::TYPE_CORRESPONDENCE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (!empty($correspondenceAddress)) {
                $correspondenceAddress->delete();
            }
        }
    }

    public function postOptionalDetail()
    {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            throw new \components\exceptions\AppException('previous data not filled');
        }

        $student = \common\models\Student::findByGuid($StudentGuid, [
            'resultFormat' => 'object'
        ]);

        $studentProfile = \common\models\StudentProfile::findByStudentId($student->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentProfile)) {
            throw new \components\exceptions\AppException('student profile not found');
        }

        $studentProfile->disadvantage_group_id = $this->disadvanteged_group;
        $studentProfile->mother_tongue_id = $this->mother_tongue;
        $studentProfile->nationality_id = $this->nationality;
        $studentProfile->religion_id = $this->religion;
        $studentProfile->father_edu_qualification_id = $this->father_qualification;
        $studentProfile->mother_edu_qualification_id = $this->father_qualification;
        $studentProfile->residence_place_id = $this->residence_place;
        $studentProfile->geographical_area_id = $this->geographical_area;
        $studentProfile->employment_id = $this->employment;
        $studentProfile->extra_curricular_id = $this->extra_curricular;
        $studentProfile->annual_family_income_id = $this->family_income;
        $student->economically_backward_class_id = $this->economically_backward;
        if (Yii::$app->student->identity->form_step < 2) {
            $student->form_step = 2;
        }
        if($student->save()){
            $studentProfile->save();
        }
    }

    public function loadOptionalDetail($guid = NULL)
    {
        $student = \common\models\Student::findByGuid($guid);
        if (empty($student)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }

        $studentProfile = \common\models\StudentProfile::findByStudentId($student['id'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $this->disadvanteged_group = isset($studentProfile['disadvantage_group_id']) ? $studentProfile['disadvantage_group_id'] : null;
        $this->mother_tongue = isset($studentProfile['mother_tongue_id']) ? $studentProfile['mother_tongue_id'] : null;
        $this->nationality = isset($studentProfile['nationality_id']) ? $studentProfile['nationality_id'] : null;
        $this->religion = isset($studentProfile['religion_id']) ? $studentProfile['religion_id'] : null;
        $this->father_qualification = isset($studentProfile['father_edu_qualification_id']) ? $studentProfile['father_edu_qualification_id'] : null;
        $this->mother_qualification = isset($studentProfile['mother_edu_qualification_id']) ? $studentProfile['mother_edu_qualification_id'] : null;
        $this->residence_place = isset($studentProfile['residence_place_id']) ? $studentProfile['residence_place_id'] : null;
        $this->geographical_area = isset($studentProfile['geographical_area_id']) ? $studentProfile['geographical_area_id'] : null;
        $this->employment = isset($studentProfile['employment_id']) ? $studentProfile['employment_id'] : null;
        $this->extra_curricular = isset($studentProfile['extra_curricular_id']) ? $studentProfile['extra_curricular_id'] : null;
        $this->family_income = isset($studentProfile['annual_family_income_id']) ? $studentProfile['annual_family_income_id'] : null;
        $this->economically_backward = isset($studentProfile['economically_backward_class_id']) ? $studentProfile['economically_backward_class_id'] : null;
    }

    public function loadSubjectDetail($guid = NULL)
    {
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
        if (!empty($previousSubjects) && $student['persuing_pilot_licence'] == Student::IS_PILOT_NO) {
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
        $mainSubjectList = [];
        if (!empty($studentSubjects)) {
            foreach ($studentSubjects as $keyVal => $subject) {
                if ($subject['is_transfer_of_credit'] == \common\models\StudentPreviousSubject::IS_TOC_YES) {
                    unset($studentSubjects[$keyVal]);
                }
            }
            foreach ($studentSubjects as $key => $value) {
                if ($student['persuing_pilot_licence'] == Student::IS_PILOT_YES) {
                    $pilotSubjects = \common\models\Subject::getSubjectDropdown($student['course_code'], [
                        'isPilot' => Student::IS_PILOT_YES
                    ]);
                    if (array_key_exists($value['subject_code'], $pilotSubjects)) {
                        $data['ssCoursePilot'][] = $value['subject_code'];
                    }
                }
                if ($student['stream_code'] < Stream::STREAM_3CODE) {
                    if ($student['is_special_category'] == Student::SPECIAL_CATEGORY_ITI) {
                        if (
                            $student['course_code'] == \common\models\Course::SECONDARY
                            && in_array($value['course_group_id'], [\common\models\CourseGroup::SECONDARY_LANGUAGE_GROUP1, \common\models\CourseGroup::SECONDARY_LANGUAGE_GROUP2])
                        ) {
                            $this->itl_language = $value['subject_code'];
                        } else {
                            $this->itl_subject = $value['subject_code'];
                        }

                        if (
                            $student['course_code'] == \common\models\Course::SENIOR_SECONDARY
                            && in_array($value['course_group_id'], [\common\models\CourseGroup::SR_SECONDARY_LANGUAGE_GROUP1, \common\models\CourseGroup::SR_SECONDARY_LANGUAGE_GROUP2])
                        ) {
                            $this->itl_language = $value['subject_code'];
                        } else {
                            $this->itl_subject = $value['subject_code'];
                        }
                        continue;
                    }
                    $mainSubjectList[$value['course_group_id']][] = $value['subject_code'];
                } else {
                    if (in_array($value['course_group_id'], [\common\models\CourseGroup::SEC_ODE_GROUP, \common\models\CourseGroup::SR_SEC_ODE_GROUP])) {
                        $data['ondemand_subject'][] = $value['subject_code'];
                    } else {
                        $mainSubjectList[$value['course_group_id']][] = $value['subject_code'];
                    }
                }
            }
        }
        $this->subjects = $mainSubjectList;
        if ($student['persuing_pilot_licence'] == Student::IS_PILOT_YES) {
            if (!empty($data['ssCoursePilot'])) {
                $this->ss_pilot = $data['ssCoursePilot'];
            }
        }
        if (!empty($data['ondemand_subject'])) {
            $this->ondemand_subject = $data['ondemand_subject'];
        }
    }

    public function postSubjectDetail($studentId)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $student = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $student->previous_board = $this->previous_board;
            $student->previous_year_of_passing = $this->previous_passing_year;
            $student->previous_roll_number = $this->previous_roll_number;
            $student->is_toc = $this->is_toc;
            if ($student->form_step < 3) {
                $student->form_step = 3;
            }
            if ($student->save()) {
                $previousSubjects = [];
                $mainSubjects = [];
                if (!empty($this->previous_subject1)) {
                    $previousSubjects[$this->previous_subject1]['is_toc'] = $this->previous_toc1;
                    $previousSubjects[$this->previous_subject1]['theory'] = $this->previous_theory1;
                    $previousSubjects[$this->previous_subject1]['practical'] = $this->previous_practical1;
                }
                if (!empty($this->previous_subject2)) {
                    $previousSubjects[$this->previous_subject2]['is_toc'] = $this->previous_toc2;
                    $previousSubjects[$this->previous_subject2]['theory'] = $this->previous_theory2;
                    $previousSubjects[$this->previous_subject2]['practical'] = $this->previous_practical2;
                }
                if (!empty($this->previous_subject3)) {
                    $previousSubjects[$this->previous_subject3]['is_toc'] = $this->previous_toc3;
                    $previousSubjects[$this->previous_subject3]['theory'] = $this->previous_theory3;
                    $previousSubjects[$this->previous_subject3]['practical'] = $this->previous_practical3;
                }
                if (!empty($this->previous_subject4)) {
                    $previousSubjects[$this->previous_subject4]['is_toc'] = $this->previous_toc4;
                    $previousSubjects[$this->previous_subject4]['theory'] = $this->previous_theory4;
                    $previousSubjects[$this->previous_subject4]['practical'] = $this->previous_practical4;
                }
                if (!empty($this->previous_subject5)) {
                    $previousSubjects[$this->previous_subject5]['is_toc'] = $this->previous_toc5;
                    $previousSubjects[$this->previous_subject5]['theory'] = $this->previous_theory5;
                    $previousSubjects[$this->previous_subject5]['practical'] = $this->previous_practical5;
                }
                if (!empty($this->previous_subject6)) {
                    $previousSubjects[$this->previous_subject6]['is_toc'] = $this->previous_toc6;
                    $previousSubjects[$this->previous_subject6]['theory'] = $this->previous_theory6;
                    $previousSubjects[$this->previous_subject6]['practical'] = $this->previous_practical6;
                }
                if (!empty($this->previous_subject7)) {
                    $previousSubjects[$this->previous_subject7]['is_toc'] = $this->previous_toc7;
                    $previousSubjects[$this->previous_subject7]['theory'] = $this->previous_theory7;
                    $previousSubjects[$this->previous_subject7]['practical'] = $this->previous_practical7;
                }
                \common\models\StudentPreviousSubject::saveData($student->id, [
                    'previousSubjects' => $previousSubjects
                ]);
               
                if (!empty($this->subjects)) {
                    foreach ($this->subjects as $key => $subjects) {
                        if (empty($subjects)) {
                            continue;
                        }
                        if (!is_array($subjects)) {
                            $mainSubjects[$subjects]['code'] = $subjects;
                             $mainSubjects[$subjects]['coursegroup'] = $key;
                        } else {
                            foreach ($subjects as  $subjectCode) {
                                if (!empty($subjectCode)) {
                                    $mainSubjects[$subjectCode]['code'] = $subjectCode;
                                    $mainSubjects[$subjectCode]['coursegroup'] = $key;
                                }
                            }
                        }
                    }
                }
                if (!empty($this->ondemand_subject)) {
                    foreach ($this->ondemand_subject as $key => $value) {
                        $mainSubjects[$value]['code'] = $value;
                        $mainSubjects[$value]['isOndemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
                    }
                }
                if ($student->course_code === \common\models\Course::SENIOR_SECONDARY) {
                    if (!empty($this->ss_pilot)) {
                        foreach ($this->ss_pilot as $key => $value) {
                            $mainSubjects[$value]['code'] = $value;
                        }
                    }
                }
                if (!empty($this->itl_language)) {
                    $mainSubjects[$this->itl_language]['code'] = $this->itl_language;
                }

                if (!empty($this->itl_subject)) {
                    $mainSubjects[$this->itl_subject]['code'] = $this->itl_subject;
                }
                if (!empty($previousSubjects)) {
                    foreach ($previousSubjects as $subjectCode => $previousSubject) {
                        if ($previousSubject['is_toc'] == \common\models\StudentPreviousSubject::IS_TOC_YES) {
                            $mainSubjects[$subjectCode]['code'] = $subjectCode;
                            $mainSubjects[$subjectCode]['isToc'] = \common\models\StudentPreviousSubject::IS_TOC_YES;
                            $mainSubjects[$subjectCode]['theory'] = $previousSubject['theory'];
                            $mainSubjects[$subjectCode]['practical'] = $previousSubject['practical'];
                        }
                    }
                }
                //print_r($mainSubjects);exit;
                \common\models\StudentSubject::saveData($student->id, [
                    'subjects' => $mainSubjects,
                    'courseCode' => $student->course_code,
                    'isSpecialCategory' => $student->is_special_category
                ]);
            }
            $transaction->commit();
            return true;
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return false;
    }

    public static function getStudentDetail($guid = NULL)
    {
        if (empty($guid)) {
            throw new \components\exceptions\AppException('guid can\'t be empty');
        }

        return $student = \common\models\Student::findByGuid($guid);
    }

    public static function getYear($limit = NULL)
    {
        $year = (int) date('Y');
        $data = [];
        do {
            $data[$year] = $year;
            $year--;
        } while ($year != 1959);
        return $data;
    }

    public static function getExamMonth($limit = NULL)
    {
        return [
            Block::STREAM_1BLOCK_1_CODE => 'April',
            Block::STREAM_1BLOCK_2_CODE => 'October',
        ];
    }

    public function validateSubject($studentModel)
    {
        $courseModel = \common\models\Course::findByCode($studentModel->course_code);
        $board = \common\models\Board::findByCode($this->previous_board);
        $eligibleForToc = false;
        $tocCount = [];
        $previousSubjectCount = [];
        $mainSubjectCount = [];
        $maxToc = 0;
        if (!empty($board)) {
            $maxToc = $board['toc_subjects_limit'];
        }
        if (
            $this->is_toc == Student::IS_TOC_YES
            && $studentModel->is_special_category != Student::SPECIAL_CATEGORY_ITI
            && empty($board)
        ) {
            throw new \components\exceptions\AppException('Board can\'t be empty');
        }

        if (
            $this->is_toc == Student::IS_TOC_YES
            && $studentModel->is_special_category != Student::SPECIAL_CATEGORY_ITI
        ) {
            $academicYear = $studentModel->academic_year_code;
            $diff = $academicYear - $this->previous_passing_year;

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

        if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
            $eligibleForToc = true;
            $maxToc = \common\models\Subject::ITI_TOC_LIMIT;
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

        if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
            if (empty($this->itl_language)) {
                throw new \components\exceptions\AppException('Language subject can not be empty.');                
            }
            $mainSubjectCount[] = $this->itl_language;
            if (empty($this->itl_subject)) {
                throw new \components\exceptions\AppException('Other subject can not be empty.');
            }
            $mainSubjectCount[] = $this->itl_subject;
            if ( $this->itl_language == $this->itl_subject) {
                throw new \components\exceptions\AppException('language and other subject can not be same.');
            }            
        }
        if (!empty($this->ondemand_subject)) {
            foreach ($this->ondemand_subject as $key => $value) {
                $mainSubjectCount[] = $value;
            }
        }
        if ($studentModel->course_code === \common\models\Course::SENIOR_SECONDARY) {
            if (!empty($this->ss_pilot)) {
                foreach ($this->ss_pilot as $key => $value) {
                    $mainSubjectCount[] = $value;
                }
            }
        }
        if (!empty($this->subjects)) {
            foreach ($this->subjects as $courseGroupId => $subjects) {
                $courseGroupModal = CourseGroup::findById($courseGroupId);
                // if (empty($subjects)) {
                //     // if ((($courseGroupId  == \common\models\CourseGroup::SEC_VOCATIONAL_GROUP) || ($courseGroupId  == \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP)) && ($studentModel->part_admission == Student::IS_PART_ADMISSION_NO) && $courseModel['maximum_subjects'] > 5) {
                //     //     $this->addError("subjects[$courseGroupId]", 'Vocational subject is required.');
                //     //     return false;
                //     // }
                //     continue;
                // }
                // if (empty($subjects)) {
                //     continue;
                // }
                if (!empty($subjects)) {
                    if (!is_array($subjects)) {
                        $mainSubjectCount[] = $subjects;
                    } else {
                        foreach ($subjects as $subjectCode) {
                            if (!empty($subjectCode)) {
                                $mainSubjectCount[] = $subjectCode;
                            }
                        }
                    }
                }

                // vocational subjects are only for stream 1 students
                if($studentModel->stream_code != Stream::STREAM_1CODE && in_array($courseGroupId, [\common\models\CourseGroup::SEC_VOCATIONAL_GROUP, \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP])){
                    throw new \components\exceptions\AppException('Invalid Subjects Selected');
                }
                if($studentModel->course_code == \common\models\Course::OBE_LEVEL_A || $studentModel->course_code == \common\models\Course::OBE_LEVEL_B) {
                    if(in_array($courseGroupId, [\common\models\CourseGroup::LEVEL_A_ACADEMIC, \common\models\CourseGroup::LEVEL_B_ACADEMIC])){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('2 Academic subjects are required.');
                        }
                    }
                    if(in_array($courseGroupId, [\common\models\CourseGroup::LEVEL_A_LANGUAGE, \common\models\CourseGroup::LEVEL_B_LANGUAGE])){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('1 Language subject is required.');
                        }
                    }
                    if(in_array($courseGroupId, [\common\models\CourseGroup::LEVEL_A_PRE_VOCATIONAL, \common\models\CourseGroup::LEVEL_B_PRE_VOCATIONAL])){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('1 Pre-Vocational subject is required.');
                        }
                    }
                    
                }
                if($studentModel->course_code == \common\models\Course::OBE_LEVEL_C ) {
                    if($courseGroupId == \common\models\CourseGroup::LEVEL_C_LANGUAGE){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('1 Language subject is required.');
                        }
                    }
                    if($courseGroupId == \common\models\CourseGroup::LEVEL_C_ACADEMIC){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('3 Academic subjects are required.');
                        }
                    }
                    if($courseGroupId == \common\models\CourseGroup::LEVEL_C_PRE_VOCATIONAL){
                        if(empty($subjects) || (count($subjects) < $courseGroupModal['min_limit'])){
                            throw new \components\exceptions\AppException('1 Pre-Vocational subject is required.');
                        }
                    }
                }
                
            }
        }
        
        if (!empty(array_intersect($mainSubjectCount, $tocCount))) {
            throw new \components\exceptions\AppException('TOC subjects and main subjects can\'t be the same. Please choose different subjects for TOC');
        }
        if (count($tocCount) + count($mainSubjectCount) > $courseModel['maximum_subjects']) {
            throw new \components\exceptions\AppException('You can\'t  apply more than 7 subjects including TOC subjects');
        }

        if ($this->is_toc == Student::IS_TOC_YES && count($tocCount) == 0) {
            throw new \components\exceptions\AppException('Please apply for atleast one TOC subject.');
        }

        if (count($mainSubjectCount) == 0) {
            throw new \components\exceptions\AppException('You have to apply in atleast one subject');
        }

        if ($studentModel->persuing_pilot_licence) {
            if (empty($this->ss_pilot)) {
                throw new \components\exceptions\AppException('You have to apply in atleast one pilot subject');
            }
        }

        // check for part admission yes can only apply in maximum 4 subjects
        if ($studentModel->part_admission == Student::IS_PART_ADMISSION_YES && (count($mainSubjectCount) + count($tocCount)) > $courseModel['part_admission_maximum_subjects']) {
            throw new \components\exceptions\AppException('You can apply in maximum of 4 subjects in Part Admission');
        }

        if (!empty($this->previous_subject1) && !empty($this->previous_toc1)) {
            $result = $this->checkIsPractical($this->previous_subject1);
            if ($result && empty($this->previous_practical1)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject1));
            }
        }
        if (!empty($this->previous_subject2) && !empty($this->previous_toc2)) {
            $result = $this->checkIsPractical($this->previous_subject2);
            if ($result && empty($this->previous_practical2)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject2));
            }
        }
        if (!empty($this->previous_subject3) && !empty($this->previous_toc3)) {
            $result = $this->checkIsPractical($this->previous_subject3);
            if ($result && empty($this->previous_practical3)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject3));
            }
        }
        if (!empty($this->previous_subject4) && !empty($this->previous_toc4)) {
            $result = $this->checkIsPractical($this->previous_subject4);
            if ($result && empty($this->previous_practical4)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject4));
            }
        }
        if (!empty($this->previous_subject5) && !empty($this->previous_toc5)) {
            $result = $this->checkIsPractical($this->previous_subject5);
            if ($result && empty($this->previous_practical5)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject5));
            }
        }
        if (!empty($this->previous_subject6) && !empty($this->previous_toc6)) {
            $result = $this->checkIsPractical($this->previous_subject6);
            if ($result && empty($this->previous_practical6)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject6));
            }
        }
        if (!empty($this->previous_subject7) && !empty($this->previous_toc7)) {
            $result = $this->checkIsPractical($this->previous_subject7);
            if ($result && empty($this->previous_practical7)) {
                throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                    . \common\models\Subject::getName($this->previous_subject7));
            }
        }
        
        // check for stream 2 students for previous subjects cant be less than 5
        if($studentModel->stream_code == Stream::STREAM_2CODE){
            if (!empty($this->previous_subject1)) {
                $previousSubjectCount[] = $this->previous_subject1;
            }
            if (!empty($this->previous_subject2)) {
                $previousSubjectCount[] = $this->previous_subject2;
            }
            if (!empty($this->previous_subject3)) {
                $previousSubjectCount[] = $this->previous_subject3;
            }
            if (!empty($this->previous_subject4)) {
                $previousSubjectCount[] = $this->previous_subject4;
            }
            if (!empty($this->previous_subject5)) {
                $previousSubjectCount[] = $this->previous_subject5;
            }
            if (!empty($this->previous_subject6)) {
                $previousSubjectCount[] = $this->previous_subject6;
            }
            if (!empty($this->previous_subject7)) {
                $previousSubjectCount[] = $this->previous_subject7;
            }

            //check removed for sometime
            // if(count($previousSubjectCount) < 5){
            //     throw new \components\exceptions\AppException('Please select atleast 5 previous subjects');
            // }
        }
        if ($this->is_toc == Student::IS_TOC_YES) {
            $tocSubjectLimit = $maxToc;
            if (count($tocCount) > $tocSubjectLimit) {
                throw new \components\exceptions\AppException("You can not apply in more than {$tocSubjectLimit} TOC subjects.");
            }
        }

        if (
            !empty($this->previous_passing_year) && !empty($studentModel->x_passing_year)
            && $this->previous_passing_year == $studentModel->x_passing_year
        ) {
            throw new \components\exceptions\AppException("Previous passing year can not be same as Xth passing year");
        }

        if ($studentModel->course_code === \common\models\Course::SECONDARY 
            && (($studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_X && $studentModel->previous_qualification_status == 1) 
                || $studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_XI
                || $studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_XII
                || $studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_MORE_XII
            ) 
            && count($mainSubjectCount) > 4
        ){
            throw new \components\exceptions\AppException('You can not apply in more than 4 subjects');
        }

        if ($studentModel->course_code === \common\models\Course::SENIOR_SECONDARY 
            && (($studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_XII && $studentModel->previous_qualification_status == 1) 
                || $studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_MORE_XII
            ) 
            && count($mainSubjectCount) > 4
        ){
            throw new \components\exceptions\AppException('You can not apply in more than 4 subjects');
        }
        
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY && count($mainSubjectCount) < 5){
                throw new \components\exceptions\AppException('Need to choose minimum 5 subjects');
            }
            
        if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE && count($mainSubjectCount) < 5){
                throw new \components\exceptions\AppException('Need to choose minimum 5 subjects');
        }
        return true;
    }

    private function checkIsPractical($subjectCode = NULL)
    {
        $subjectDetail = \common\models\Subject::findByCode($subjectCode);
        if (empty($subjectDetail)) {
            return false;
        }
        if (!empty($subjectDetail) && $subjectDetail['is_practical'] == 1) {
            return true;
        }
        return false;
    }

    public function loadStudyCenter($studentId)
    {
        $studentModel = Student::findById($studentId);
        $studentAddress = StudentAddress::getStudentAddress($studentId);
        if (empty($studentAddress)) {
            throw new \components\exceptions\AppException('Please fill the address details');
        }

        !empty($studentAddress['correspondenceAddress']) ? $stateCode = $studentAddress['correspondenceAddress']['state_code'] : $stateCode = $studentAddress['permanentAddress']['state_code'];
        
        $stateModel = State::findByCode($stateCode);
        $this->study_center_country = !empty($stateModel) ? $stateModel['country_code'] : NULL;
        $this->study_center_state = !empty($studentModel['study_center_state']) ? $studentModel['study_center_state'] : $stateCode;
        $this->study_center_district = $studentModel['study_center_district'];
    }

    public function postStudyCenter()
    {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                'resultFormat' => 'object'
            ]);

            $student->study_center_country = $this->study_center_country;
            $student->study_center_state = $this->study_center_state;
            $student->study_center_district = $this->study_center_district;
            $studyCenterId = \common\models\StudentStudyCenter::getStudentStudyCenter(Yii::$app->student->identity->id);
            if (!empty($studyCenterId)) {
                $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
                $student->regional_code = $studyCenterModel['regional_center_code'];
            }
            if (Yii::$app->student->identity->form_step < 4) {
                $student->form_step = 4;
            }
            $student->admission_type = $student->study_center_country == Country::INDIA_COUNTRY ? Student::ADMISSION_TYPE_DOMESTIC : Student::ADMISSION_TYPE_FOREIGN;
            $student->save();
        }
    }

    public function loadNepiaData()
    {
        $studyCenterData = \common\models\StudyCenter::find()->where([
            'is_army' => 1,
            'command_id' => Yii::$app->student->identity->command_id
        ])->andWhere('study_center.district_code is not NULL')->asArray()->one();
        if (!empty($studyCenterData)) {
            $this->study_center_country = $studyCenterData['country_code'];;
            $this->study_center_state = $studyCenterData['state_code'];
            $this->study_center_district = $studyCenterData['district_code'];
        }
    }
    
    public function loadAgniveerData($type)
    {
        $studyCenterData = \common\models\StudyCenter::find()->where([
            'study_center_type' => $type,
           // 'command_id' => Yii::$app->student->identity->command_id
        ])->andWhere('study_center.district_code is not NULL')->asArray()->one();
        if (!empty($studyCenterData)) {
            $this->study_center_country = $studyCenterData['country_code'];;
            $this->study_center_state = $studyCenterData['state_code'];
            $this->study_center_district = $studyCenterData['district_code'];
        }
    }

    public function loadExamCenter($studentId)
    {
        $studentExams = \common\models\StudentExamOndemand::findByStudentId($studentId, [
            'orderBy' => ['proposed_date' => SORT_ASC]
        ]);
        if (empty($studentExams)) {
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
        if (empty($studentModel) || $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            if ($studentModel->is_result == Student::IS_RESULT_BLOCKED_YES) {
                throw new \components\exceptions\AppException('SUBJECT AND DATE SELECTION IS ACTIVATED AFTER OCT-2018 RESULT DECLARATION');
            }
            return;
        }
        if (empty($studentModel->enrollment_no)) {
            return;
        }
        $existingStudentModel = \common\models\ExistingStudent::findByEnrollmentNo($studentModel->enrollment_no);

        if (empty($existingStudentModel)) {
            return;
        }
        if (!empty($existingStudentModel['PREX']) && $existingStudentModel['PREX'] == \common\models\ExistingStudent::TYPE_RW) {
            throw new \components\exceptions\AppException('SUBJECT AND DATE SELECTION IS ACTIVATED AFTER OCT-2018 RESULT DECLARATION');
        }
    }

    public function postExamCenter()
    {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid)) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                'resultFormat' => 'object'
            ]);

            $studentExams = \common\models\StudentExamOndemand::findByStudentId($student->id, [
                'orderBy' => ['proposed_date' => SORT_ASC]
            ]);

            if (empty($studentExams)) {
                throw new \components\exceptions\AppException('Please select exam date for atleast one subject');
            }

            $student->regional_code = \common\models\ExamCenter::findByRegionalCode($studentExams['exam_center_code']);
            if (Yii::$app->student->identity->form_step < 4) {
                if (Yii::$app->student->identity->existing_learner == 1) {
                    $student->form_step = 5;
                } else {
                    $student->form_step = 4;
                }
            }
            $student->save();
        }
    }

    public static function checkSkipOtp()
    {
        return [
            Student::SPECIAL_CATEGORY_OOSC,
            Student::SPECIAL_CATEGORY_TEJASVINI,
            Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA,
            Student::SPECIAL_CATEGORY_CORRECTION_HOME
        ];
    }

    public static function mobileNoSeries()
    {
        return [
            Student::SPECIAL_CATEGORY_OOSC => 1111111110
        ];
    }

    public function UploadFiles()
    {
        //Check for document last upload date
        $isBeforeLastDate = \common\models\BlockDate::isBeforeLastDocumentUploadDate(
            Yii::$app->student->identity->stream_code,
            Yii::$app->student->identity->academic_year_code,
            Yii::$app->student->identity->block_code
        );
        if(!$isBeforeLastDate){
            throw new \components\exceptions\AppException('Document Last Uploaded date Ended !!');
        }
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            if (!in_array(Yii::$app->student->identity->application_status , [Student::APPLICATION_STATUS_DOC_REQUIRED, Student::APPLICATION_STATUS_PENDING])) {
               return true;
            }
            if (!empty($this->category_certificate)) {
                $this->upload($this->category_certificate, \common\models\StudentDocument::CATEGORY_CERTIFICATE, $studentId);
            }
            if (!empty($this->disability_certificate)) {
                $this->upload($this->disability_certificate, \common\models\StudentDocument::DISABILITY_CERTIFICATE, $studentId);
            }
            if (!empty($this->ex_serviceman_certificate)) {
                $this->upload($this->ex_serviceman_certificate, \common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE, $studentId);
            }
            if (!empty($this->photo)) {
                $this->upload($this->photo, \common\models\StudentDocument::PHOTO, $studentId);
            }
            if (!empty($this->identity_document)) {
                $this->upload($this->identity_document, \common\models\StudentDocument::IDENTITY_DOCUMENT, $studentId);
            }
            if (!empty($this->signature)) {
                $this->upload($this->signature, \common\models\StudentDocument::SIGNATURE, $studentId);
            }
            if (!empty($this->birth_certificate)) {
                $this->upload($this->birth_certificate, \common\models\StudentDocument::BIRTH_CERTIFICATE, $studentId);
            }
            if (!empty($this->previous_qualification_certificate)) {
                $this->upload($this->previous_qualification_certificate, \common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE, $studentId);
            }
            if (!empty($this->correspondence_certificate)) {
                $this->upload($this->correspondence_certificate, \common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE, $studentId);
            }
            if (!empty($this->other_certificate)) {
                $this->upload($this->other_certificate, \common\models\StudentDocument::OTHER_CERTIFICATE, $studentId);
            }
            if (!empty($this->x_certificate)) {
                $this->upload($this->x_certificate, \common\models\StudentDocument::X_CERTIFICATE, $studentId);
            }
            if (!empty($this->previous_marksheet)) {
                $this->upload($this->previous_marksheet, \common\models\StudentDocument::PREV_CERTIFICATE, $studentId);
            }
            if (!empty($this->approval_letter_from_force)) {
                $this->upload($this->approval_letter_from_force, \common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE, $studentId);
            }
        }

        return true;
    }

    public function upload($doc, $type, $studentId)
    {
        $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
        $extension = $doc->extension;
        $fileName = time() . '_' . $doc->baseName;
        $filePath = $uploadDir . '/' . $fileName . '.' . $extension;

        // checking content type
        $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
        if (!$fileValidator->validate($doc, $error)) {
            throw new \components\exceptions\AppException("Invalid file type.");
        }

        //saving the file to temporary folder
        if ($doc->saveAs($filePath)) {

            // checking upload file content
            if (!Helper::checkUploadFileContent($filePath)) {
                @unlink($filePath);
                throw new \components\exceptions\AppException("Invalid File");
            }

            $result = self::saveOnS3($fileName . '.' . $extension, $extension);
            if (!empty($result['media'])) {
                $mediaId = $result['media']['orig'];
                $val = \common\models\StudentDocument::SaveDocument($studentId, $type, $mediaId);
            }
        }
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

        if (
            Yii::$app->student->identity->social_class_id != 1 &&
            in_array(\common\models\StudentDocument::CATEGORY_CERTIFICATE, $docs)
        ) {
            $this->isCategoryUpload = 1;
        } else if (Yii::$app->student->identity->social_class_id != 1) {
            $this->isCategoryUpload = 0;
        } else {
            $this->isCategoryUpload = 1;
        }
        //        var_dump(Yii::$app->student->identity->disability_id);die;
        if (
            Yii::$app->student->identity->disability_id != 33 &&
            in_array(\common\models\StudentDocument::DISABILITY_CERTIFICATE, $docs)
        ) {
            $this->isDisabilityUpload = 1;
        } else if (Yii::$app->student->identity->disability_id != 33) {
            $this->isDisabilityUpload = 0;
        } else {
            $this->isDisabilityUpload = 1;
        }

        if (
            Yii::$app->student->identity->is_exserviceman == Student::IS_EX_SERVICEMAN_YES &&
            in_array(\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE, $docs)
        ) {
            $this->isExServicemanUpload = 1;
        } else if (Yii::$app->student->identity->is_exserviceman == Student::IS_EX_SERVICEMAN_YES) {
            $this->isExServicemanUpload = 0;
        } else {
            $this->isExServicemanUpload = 1;
        }

        if (in_array(\common\models\StudentDocument::PHOTO, $docs)) {
            $this->isPhotoUpload = 1;
        } else {
            $this->isPhotoUpload = 0;
        }

        if (in_array(\common\models\StudentDocument::IDENTITY_DOCUMENT, $docs)) {
            $this->isIdentityUpload = 1;
        } else {
            $this->isIdentityUpload = 0;
        }
        if (in_array(\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE, $docs)) {
            $this->isApprovalLetterFromForce = 1;
        } else {
            $this->isApprovalLetterFromForce = 0;
        }

        if (in_array(\common\models\StudentDocument::SIGNATURE, $docs)) {
            $this->isSignatureUpload = 1;
        } else {
            $this->isSignatureUpload = 0;
        }

        if (
            Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY &&
            in_array(\common\models\StudentDocument::X_CERTIFICATE, $docs)
        ) {
            $this->isXCertiUpload = 1;
        } else if (Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY) {
            $this->isXCertiUpload = 0;
        } else {
            $this->isXCertiUpload = 1;
        }

        if (
            $studentPrevToc &&
            in_array(\common\models\StudentDocument::PREV_CERTIFICATE, $docs)
        ) {
            $this->isPrevMarksheetUpload = 1;
        } else if ($studentPrevToc) {
            $this->isPrevMarksheetUpload = 0;
        } else {
            $this->isPrevMarksheetUpload = 1;
        }
    }

    public function validateUploads()
    {
        //Check for document last upload date
        $isBeforeLastDate = \common\models\BlockDate::isBeforeLastDocumentUploadDate(
            Yii::$app->student->identity->stream_code,
            Yii::$app->student->identity->academic_year_code,
            Yii::$app->student->identity->block_code
        );
        if(!$isBeforeLastDate){
            throw new \components\exceptions\AppException('Document Last Uploaded date Ended !!');
        }

        if (!in_array(Yii::$app->student->identity->application_status , [Student::APPLICATION_STATUS_DOC_REQUIRED, Student::APPLICATION_STATUS_PENDING])) {
            return true;
        }
        
        $studentRejectedDocument = \common\models\StudentDocument::findByStudentId(Yii::$app->student->identity->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'rejectedOnly' => \common\models\StudentDocument::IS_REJECTED_YES
        ]);

        if (empty($studentRejectedDocument)) {
            return true;
        }

        $rejectedType = \yii\helpers\ArrayHelper::getColumn($studentRejectedDocument, 'type');
        $uploadedDocs = [];

        if (!empty($this->category_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::CATEGORY_CERTIFICATE;
        }
        if (!empty($this->disability_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::DISABILITY_CERTIFICATE;
        }
        if (!empty($this->ex_serviceman_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE;
        }
        if (!empty($this->photo)) {
            $uploadedDocs[] = \common\models\StudentDocument::PHOTO;
        }
        if (!empty($this->identity_document)) {
            $uploadedDocs[] = \common\models\StudentDocument::IDENTITY_DOCUMENT;
        }
        if (!empty($this->approval_letter_from_force)) {
            $uploadedDocs[] = \common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE;
        }
        if (!empty($this->signature)) {
            $uploadedDocs[] = \common\models\StudentDocument::SIGNATURE;
        }
        if (!empty($this->birth_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::BIRTH_CERTIFICATE;
        }
        if (!empty($this->previous_qualification_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE;
        }
        if (!empty($this->correspondence_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE;
        }
        if (!empty($this->other_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::OTHER_CERTIFICATE;
        }
        if (!empty($this->x_certificate)) {
            $uploadedDocs[] = \common\models\StudentDocument::X_CERTIFICATE;
        }
        if (!empty($this->previous_marksheet)) {
            $uploadedDocs[] = \common\models\StudentDocument::PREV_CERTIFICATE;
        }

        foreach ($rejectedType as $value) {
            if (!in_array($value, $uploadedDocs)) {
                throw new \components\exceptions\AppException('Please upload all the rejected documents !!');
            }
        }
        
        if(Yii::$app->student->identity->application_status == Student::APPLICATION_STATUS_DOC_REQUIRED){
            foreach ($uploadedDocs as $value) {
                if (!in_array($value, $rejectedType)) {
                    throw new \components\exceptions\AppException('You can up!oad only rejected document!');
                }
            }
        }
        
        return true;
    }

    public function postDocumentUpload()
    {
        $StudentGuid = Yii::$app->student->identity->guid;
        if (!empty($StudentGuid) && in_array(Yii::$app->student->identity->application_status , [\common\models\Student::APPLICATION_STATUS_DOC_REQUIRED,\common\models\Student::APPLICATION_STATUS_PENDING])) {
            $student = \common\models\Student::findByGuid($StudentGuid, [
                'resultFormat' => 'object'
            ]);
            if (Yii::$app->student->identity->form_step < 5) {
                $student->form_step = 5;
                //                $student->is_document_uploaded = 1;
            }
            if ($student->application_status == \common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                $student->application_status = \common\models\Student::APPLICATION_STATUS_PENDING;
            }
            $student->save();
        }
    }

    private function saveOnS3($fileName, $extension)
    {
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

    public static function skipMobileNumberValidation()
    {
        return [
            Student::SPECIAL_CATEGORY_SSSLSG,
        ];
    }
    
}
