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
    public $state_id;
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
          [['state_id', 'course_id', 'identity_type'], 'required', 'on' => self::SCENARIO_FIRST_STEP],
            
//          // Adhar enrollment validation  
//          [['identity_no'], 'match', 'pattern' => '/^[A-Za-z0-9]{4,32}$/', 'when'=>function($model) {
//                return $model->identity_type === 'aadhar_enrollment';
//          }],
//          
//          //Passport validation
//          [['identity_no'], 'match', 'pattern' => '/^[A-Za-z0-9]{4,32}$/', 'when'=>function($model) {
//            return $model->identity_type === 'passport';
//          }],
                  
          // Second Step validation
          [['name', 'father_name', 'mother_name', 'date_of_birth', 'email_id', 'mobile_no'], 'required', 'on' => self::SCENARIO_SECOND_STEP],
          [['email_id'], 'email'],
          [['mobile_no'], 'number', 'length'=> 10],
          [['date_of_birth'], 'date', 'format' => 'php:d-m-Y'],
          [['name'], 'compare', 'compareAttribute' => 'father_name', 'operator' => '==', 'message' => 'Father name should not exactly match with name.'],
          [['name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '==', 'message' => 'Mother name should not exactly match with name.'],
          [['father_name'], 'compare', 'compareAttribute' => 'mother_name', 'operator' => '==', 'message' => 'Father name should not exactly match with mother name.'],
                  
                  
                  
        ];
    }
    
}
