<?php

namespace frontend\models;

/**
 * Description of RegistrationForm
 *
 * @author Pawan Kumar
 */
class RegistrationForm extends \yii\base\Model
{
    //Step 1
    public $state_code;
    public $identity_type;
    public $identity_no;
    public $course_id;
    
    // Step 2
    public $name;
    public $father_name;
    public $mother_name;
    public $date_of_birth;
    public $gender;
    public $aadhaar_no;
    public $mobile_no;
    public $email;
    
    
    const SCENARIO_FIRST_STEP = 'firstStep';
    const SCENARIO_SECOND_STEP = 'secondStep';
    
    public function rules()
    {
        return [
          [['state_code', 'course_id', 'identity_type'], 'required', 'on' => self::SCENARIO_FIRST_STEP],
          ['identity_no', 'required', 'when' => function ($model) {
                return $model->identity_type !== 'aadhar';
            }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-identity_type').val() !== 'aadhar';
                }"
            ],
//          // Adhar enrollment validation  
            [['identity_no'], 'match', 'pattern' => '/^[A-Za-z0-9]{4,32}$/', 'when'=>function($model) {
                  return $model->identity_type == 'aadhar_enrollment';
            }, 'whenClient' => "function (attribute, value) {
                  return $('#registrationform-identity_type').val() === 'aadhar_enrollment';
              }"],
//          
//          //Passport validation
            [['identity_no'], 'match', 'pattern' => '/^[A-Z]{1}-[0-9]{7}$/', 'when'=>function($model) {
              return $model->identity_type == 'passport';
            }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-identity_type').val() === 'passport';
                }"],
                  
          // Second Step validation
            [['name', 'father_name', 'mother_name', 'date_of_birth', 'email', 'mobile_no', 'gender', 'aadhaar_no'], 'required', 'on' => self::SCENARIO_SECOND_STEP],
            [['email'], 'email'],
            [['mobile_no'], 'string', 'max'=> 10],
            [['aadhaar_no'], 'string', 'max'=> 12],
            [['date_of_birth'], 'date', 'format' => 'php:d-m-Y'],
            [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Father\'s Name.'],
            [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Name should not exactly match with Mother\'s Name.'],
            [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '!=', 'message' => 'Father\'s name should not exactly match with Mother\'s Name.'],
            [['mobile_no'], 'match', 'pattern' => '/^[6-9]\d{9}$/'],
            [['aadhaar_no'], 'match', 'pattern' => '/^[1-9]\d{11}$/'],
                  
                  
        ];
    }
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[ self::SCENARIO_FIRST_STEP ] = ['state_code', 'course_id', 'identity_type', 'identity_no'];
        $scenarios[ self::SCENARIO_SECOND_STEP ] = ['name', 'father_name', 'mother_name', 'date_of_birth', 'email',
            'mobile_no', 'gender', 'aadhaar_no'];
        return $scenarios;
    }
    
    public static function getIdentityType()
    {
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
    
    public static function getGender()
    {
        return [
            'male' => 'Male',
            'female' => 'Female',
            'transgender' => 'Transgender'
        ];
    }
    
}
