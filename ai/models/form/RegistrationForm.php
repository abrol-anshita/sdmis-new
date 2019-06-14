<?php

namespace ai\models\form;

use Yii;
use common\models\CenterRegistration;
use common\models\CenterRegistrationLab;
use components\Security;

/**
 * Description of HallTicketForm
 *
 * @author Amit Handa
 */
class RegistrationForm extends \yii\base\Model 
{
    public $api_auth_token;
    public $auth_key;
    public $password_hash;
    public $password_reset_token;
    public $code;
    public $center_type;
    public $mobile_no;
    public $email;
    public $email_verified;
    public $mobile_verified;
    public $category;
    public $special_category;
    public $school_level;
    public $medium;
    public $gender;    
    public $is_science;
    public $command_id;
    public $name;
    public $address1;
    public $address2;
    public $address3;
    public $country_code;
    public $state_code;
    public $district_code;
    public $pincode;
    public $std_code;
    public $phone_no;
    public $principal_name;
    public $viceprincipal_name;
    public $coordinator_name;
    public $sec_boys;
    public $srsec_boys;
    public $sec_girls;
    public $srsec_girls;
    public $classroom;
    public $computers;
    public $hall;
    public $is_library;
    public $library_book;
    public $pgt_tch;
    public $tgt_tch;
    
    
    //Details of Laboratories
    public $composite_lab;
    public $physics_lab;
    public $chemistry_lab;
    public $biology_lab;
    public $math_lab;
    public $home_science_lab;
    public $computer_lab;
    
    // Trust/Society Details
    public $management_name;
    public $management_address;
    public $registration_year;
    public $registration_no;
    public $registration_period;
    
    //
    public $affiliation_board_code;
    public $affiliation_no;
    public $affiliation_year;
    public $affiliation_level;
    public $affiliation_type;
    public $affiliation_period;
    public $certificate_enclosed;
    
    // bank detail
    public $bank_account_holder_name;
    public $bank_name;
    public $bank_account_number;
    public $ifsc_code;
    
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_type','mobile_no','email','category','special_category','school_level','medium','gender', 'is_science','name','address1','country_code','state_code','district_code','pincode','std_code','phone_no','principal_name','viceprincipal_name','coordinator_name','classroom','computers','hall','is_library','pgt_tch','tgt_tch','composite_lab','physics_lab','chemistry_lab','biology_lab','math_lab','home_science_lab','computer_lab','management_name','management_address','registration_year','registration_no','registration_period','affiliation_board_code','affiliation_no','affiliation_year','affiliation_level','affiliation_type','certificate_enclosed','bank_account_holder_name','bank_name','bank_account_number','ifsc_code'], 'required'],
            [['category', 'country_code', 'state_code', 'district_code', 'phone_no', 'std_code', 'mobile_no', 'is_science', 'gender', 'special_category', 'command_id', 'school_level', 'pgt_tch', 'tgt_tch', 'sec_boys', 'srsec_boys', 'sec_girls', 'srsec_girls', 'classroom', 'hall', 'computers', 'is_library', 'library_book', 'registration_year', 'registration_period', 'affiliation_board_code', 'affiliation_year', 'affiliation_level', 'affiliation_type', 'affiliation_period', 'email_verified', 'mobile_verified'], 'integer'],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 50],
            [['email', 'name', 'principal_name', 'viceprincipal_name', 'coordinator_name', 'management_name'], 'filter', 'filter' => 'trim'],
            ['command_id', 'required', 'when' => function ($model) {
                    return $model->special_category == CenterRegistration::TYPE_IS_NEPIA;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-special_category').val() == '2';
                }"
            ],  
            ['affiliation_period', 'required', 'when' => function ($model) {
                    return $model->affiliation_type == CenterRegistration::AFFILIATION_TYPE_SENIOR_Temporary;
                }, 'whenClient' => "function (attribute, value) {
                return $('#registrationform-affiliation_type').val() == '2';
                }"
            ],
            [['center_type'], 'string'],
            [['api_auth_token', 'password_hash', 'password_reset_token', 'address1', 'address2', 'address3', 'management_address', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code'], 'string', 'max' => 255],
            [['code', 'pincode'], 'string', 'max' => 6],
            [['name', 'principal_name', 'viceprincipal_name', 'coordinator_name', 'management_name'], 'string', 'max' => 100],
            [['registration_no', 'affiliation_no', 'certificate_enclosed'], 'string', 'max' => 20]
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'special_category' => 'Type',
            'is_science' => 'With Science',
            'address1' => 'House/Flat No',
            'address2' => 'Village / City / Town',
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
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
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
    
    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }
    
    public function save()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model = new CenterRegistration;
            $model->isNewRecord = TRUE;

            $this->generateAuthKey();
            $this->setPassword($this->mobile_no);
            $model->loadDefaultValues(TRUE);
            $model->attributes = $this->attributes;
            $model->is_email_verified = $this->email_verified;
            $model->is_mobile_verified = $this->mobile_verified;
            $model->library_book = empty($this->library_book) ? 0 : $this->library_book;
            $model->sec_boys = empty($this->sec_boys) ? 0 : $this->sec_boys;
            $model->srsec_boys = empty($this->srsec_boys) ? 0 : $this->srsec_boys;
            $model->sec_girls = empty($this->sec_girls) ? 0 : $this->sec_girls;
            $model->srsec_girls = empty($this->srsec_girls) ? 0 : $this->srsec_girls;

            if (!empty($this->bank_account_holder_name)) 
            {
                $model->bank_account_holder_name = $this->encrypt($this->bank_account_holder_name);
            }
            if (!empty($this->bank_name)) 
            {
                $model->bank_name = $this->encrypt($this->bank_name);
            }
            if (!empty($this->bank_account_number)) 
            {
                $model->bank_account_number = $this->encrypt($this->bank_account_number);
            }
            if (!empty($this->ifsc_code)) 
            {
                $model->ifsc_code = $this->encrypt($this->ifsc_code);
            }

            if($model->save()) 
            {
                $centerRegistrationId = $model->id;

                // save CenterRegistrationActivity
                if(!empty($centerRegistrationId))
                {
                    $activityModel = new \common\models\CenterRegistrationActivity;
                    $activityModel->isNewRecord = TRUE;
                    $activityModel->center_registration_id = $centerRegistrationId;
                    $activityModel->application_status = \common\models\CenterRegistrationActivity::APPLICATION_STATUS_PENDING;
                    if(!$activityModel->save())
                    {
                        throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($activityModel->getErrors()));
                    }
                }            

                // save CenterRegistrationCourseTradeMedium
                if(!empty($this->medium) && !empty($centerRegistrationId))
                {
                    $mediumModel = new \common\models\CenterRegistrationCourseTradeMedium;
                    $mediumModel->isNewRecord = TRUE;
                    $mediumModel->center_registration_id = $centerRegistrationId;
                    $mediumModel->medium_code = $this->medium;
                    if(!$mediumModel->save())
                    {
                        throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($mediumModel->getErrors()));
                    }
                }

                $labData = [];
                if(isset($this->composite_lab))
                {
                    $labData[CenterRegistrationLab::LAB_COMPOSITE]['lab_type'] = CenterRegistrationLab::LAB_COMPOSITE;
                    $labData[CenterRegistrationLab::LAB_COMPOSITE]['is_available'] = $this->composite_lab;
                }

                if(isset($this->physics_lab))
                {
                    $labData[CenterRegistrationLab::LAB_PHYSICS]['lab_type'] = CenterRegistrationLab::LAB_PHYSICS;
                    $labData[CenterRegistrationLab::LAB_PHYSICS]['is_available'] = $this->physics_lab;
                }

                if(isset($this->chemistry_lab))
                {
                    $labData[CenterRegistrationLab::LAB_CHEMISTRY]['lab_type'] = CenterRegistrationLab::LAB_CHEMISTRY;
                    $labData[CenterRegistrationLab::LAB_CHEMISTRY]['is_available'] = $this->chemistry_lab;
                }

                if(isset($this->biology_lab))
                {
                    $labData[CenterRegistrationLab::LAB_BIOLOGY]['lab_type'] = CenterRegistrationLab::LAB_BIOLOGY;
                    $labData[CenterRegistrationLab::LAB_BIOLOGY]['is_available'] = $this->biology_lab;
                }

                if(isset($this->math_lab))
                {
                    $labData[CenterRegistrationLab::LAB_MATH]['lab_type'] = CenterRegistrationLab::LAB_MATH;
                    $labData[CenterRegistrationLab::LAB_MATH]['is_available'] = $this->math_lab;
                }

                if(isset($this->home_science_lab))
                {
                    $labData[CenterRegistrationLab::LAB_HOME_SCIENCE]['lab_type'] = CenterRegistrationLab::LAB_HOME_SCIENCE;
                    $labData[CenterRegistrationLab::LAB_HOME_SCIENCE]['is_available'] = $this->home_science_lab;
                }

                if(isset($this->computer_lab))
                {
                    $labData[CenterRegistrationLab::LAB_COMPUTER]['lab_type'] = CenterRegistrationLab::LAB_COMPUTER;
                    $labData[CenterRegistrationLab::LAB_COMPUTER]['is_available'] = $this->computer_lab;
                }

                // save CenterRegistrationLab
                if(!empty($centerRegistrationId))
                {
                    foreach ($labData as $key => $lab) 
                    {
                        $labModel = new CenterRegistrationLab;
                        $labModel->isNewRecord = TRUE;
                        $labModel->center_registration_id = $centerRegistrationId;
                        $labModel->lab_type = $lab['lab_type'];
                        $labModel->is_available = $lab['is_available'];
                        $labModel->created_by = $centerRegistrationId;
                        if(!$labModel->save())
                        {
                            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($labModel->getErrors()));
                        }
                    }
                }
            }
            else 
            {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->getErrors()));
            }
            
            $transaction->commit();
            Yii::$app->email->sendAiRegistrationSuccessEmail($centerRegistrationId);
            //return Yii::$app->student->login($student, 3600 * 60 * 60);
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return false;
    }
    
    public static function getCategory()
    {
        return [
            CenterRegistration::CATEGORY_ACADEMIC => 'Academic',
            CenterRegistration::CATEGORY_VOCATIONAL => 'Vocational',
            CenterRegistration::CATEGORY_OBC => 'OBC',
        ];
    }
    
    public static function getType()
    {
        return [
            CenterRegistration::TYPE_IS_GENERAL => 'GENERAL',
            CenterRegistration::TYPE_IS_SAIED => 'SAIED',
            CenterRegistration::TYPE_IS_NEPIA => 'NEPIA',
            CenterRegistration::TYPE_IS_JAIL => 'JAIL',            
            CenterRegistration::TYPE_IS_MINORITY => 'MINORITY',
            CenterRegistration::TYPE_IS_SPQEM => 'SPQEM/MADARSA'
        ];
    }
    
    public static function getLevelOfSchool()
    {
        return [
            CenterRegistration::SCHOOL_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::SCHOOL_LEVEL_SENIOR_SECONDARY => 'SeniorSecondary',
            CenterRegistration::SCHOOL_LEVEL_BOTH => 'Both',
        ];
    }
    
    public static function getGender()
    {
        return [
            CenterRegistration::GENDER_MALE => 'Male Only',
            CenterRegistration::GENDER_FEMALE => 'Female Only',
            CenterRegistration::GENDER_BOTH => 'Both',
        ];
    }
    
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
    
    public static function getSelectOption()
    {
        return [
            1 => 'Yes',
            0 => 'No' 
        ];
    }
    
    public static function getAffiliationLevel()
    {
        return [
            CenterRegistration::AFFILIATION_LEVEL_SECONDARY => 'Secondary',
            CenterRegistration::AFFILIATION_LEVEL_SENIOR_SECONDARY => 'Senior Secondary'
        ];
    }
    
    public static function getAffiliationType()
    {
        return [
            CenterRegistration::AFFILIATION_TYPE_Permanent => 'Permanent',
            CenterRegistration::AFFILIATION_TYPE_SENIOR_Temporary => 'Temporary'
        ];
    }
    
    public static function getYear()
    {
        $year = [];
        for ($i = 1970; $i<= date('Y'); $i++)
        {
            $year[$i] = $i;
        }
        
        return $year;
    }
    
    private function encrypt($key)
    {
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $key);
        return $encrypt->getData();
    }
    
    private function decrypt($key)
    {
        $encrypt = Security::decrypt(Yii::$app->params['hashKey'], $key);
        return $encrypt->getData();
    }
}

