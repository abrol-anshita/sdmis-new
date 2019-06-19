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
    public $id;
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
    
    // payment field
    public $pay_status;
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_type','mobile_no','email','category','special_category','school_level','medium','gender', 'is_science','name','address1','country_code','state_code','district_code','pincode','std_code','phone_no','principal_name','viceprincipal_name','coordinator_name','classroom','computers','hall','is_library','pgt_tch','tgt_tch','composite_lab','physics_lab','chemistry_lab','biology_lab','math_lab','home_science_lab','computer_lab','management_name','management_address','registration_year','registration_no','registration_period','affiliation_board_code','affiliation_no','affiliation_year','affiliation_level','affiliation_type','certificate_enclosed','bank_account_holder_name','bank_name','bank_account_number','ifsc_code'], 'required'],
            [['id', 'category', 'country_code', 'state_code', 'district_code', 'phone_no', 'std_code', 'mobile_no', 'is_science', 'gender', 'special_category', 'command_id', 'school_level', 'pgt_tch', 'tgt_tch', 'sec_boys', 'srsec_boys', 'sec_girls', 'srsec_girls', 'classroom', 'hall', 'computers', 'is_library', 'library_book', 'registration_year', 'registration_period', 'affiliation_board_code', 'affiliation_year', 'affiliation_level', 'affiliation_type', 'affiliation_period', 'email_verified', 'mobile_verified', 'pay_status'], 'integer'],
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
            
            if(empty($this->id))
            {
                $model = new CenterRegistration;
                $model->isNewRecord = TRUE;
                $this->generateAuthKey();
                $this->setPassword($this->mobile_no);
                $model->loadDefaultValues(TRUE);
                $model->is_email_verified = $this->email_verified;
                $model->is_mobile_verified = $this->mobile_verified;
            }
            else {
                $model = CenterRegistration::findById($this->id, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            }
            
            $model->attributes = $this->attributes;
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
                if(!empty($centerRegistrationId) && empty($this->id))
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
                    \common\models\CenterRegistrationCourseTradeMedium::deleteAll(['center_registration_id' => $centerRegistrationId]);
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
                    CenterRegistrationLab::deleteAll(['center_registration_id' => $centerRegistrationId]);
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
            if(!$this->id)
            {
                Yii::$app->email->sendAiRegistrationSuccessEmail($centerRegistrationId);
                return Yii::$app->user->login($model, 3600 * 60 * 60);
            }
            else 
            {
                return TRUE;
            }
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return false;
    }
    
    /**
     * load detail
     * @param type $guid
     * @throws \components\exceptions\AppException
     */
    public function loadDetails()
    {
        $centerModel = CenterRegistration::findByGuid(Yii::$app->user->identity->guid);
        if (empty($centerModel)) {
            throw new \components\exceptions\AppException('Invalid guid');
        }
        
        $centerMedium = \common\models\CenterRegistrationCourseTradeMedium::findByCenterRegistrationId($centerModel['id']);
        $centerLab = CenterRegistrationLab::findByCenterRegistrationId($centerModel['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        $labList = \yii\helpers\ArrayHelper::map($centerLab, 'lab_type', 'is_available');
        
        $this->medium = isset($centerMedium['medium_code']) ? $centerMedium['medium_code'] : 0;
        $this->id = $centerModel['id'];
        $this->auth_key = $centerModel['auth_key'];
        $this->api_auth_token = $centerModel['api_auth_token'];
        $this->password_hash = $centerModel['password_hash'];
        $this->password_reset_token = $centerModel['password_reset_token'];
        $this->code = $centerModel['code'];
        $this->center_type = $centerModel['center_type'];
        $this->mobile_no = $centerModel['mobile_no'];
        $this->email = $centerModel['email'];
        $this->email_verified = $centerModel['is_email_verified'];
        $this->mobile_verified = $centerModel['is_mobile_verified'];
        $this->category = $centerModel['category'];
        $this->special_category = $centerModel['special_category'];
        $this->school_level = $centerModel['school_level'];
        $this->gender = $centerModel['gender'];
        $this->is_science = $centerModel['is_science'];
        $this->command_id = $centerModel['command_id'];
        $this->name = $centerModel['name'];
        $this->address1 = $centerModel['address1'];
        $this->address2 = $centerModel['address2'];
        $this->address3 = $centerModel['address3'];
        $this->country_code = $centerModel['country_code'];
        $this->state_code = $centerModel['state_code'];
        $this->district_code = $centerModel['district_code'];
        $this->pincode = $centerModel['pincode'];
        $this->std_code = $centerModel['std_code'];
        $this->phone_no = $centerModel['phone_no'];
        $this->principal_name = $centerModel['principal_name'];
        $this->viceprincipal_name = $centerModel['viceprincipal_name'];
        $this->coordinator_name = $centerModel['coordinator_name'];
        $this->sec_boys = $centerModel['sec_boys'];
        $this->srsec_boys = $centerModel['srsec_boys'];
        $this->sec_girls = $centerModel['sec_girls'];
        $this->srsec_girls = $centerModel['srsec_girls'];
        $this->classroom = $centerModel['classroom'];
        $this->computers = $centerModel['computers'];
        $this->hall = $centerModel['hall'];
        $this->is_library = $centerModel['is_library'];
        $this->library_book = $centerModel['library_book'];
        $this->pgt_tch = $centerModel['pgt_tch'];
        $this->tgt_tch = $centerModel['tgt_tch'];
        $this->management_name = $centerModel['management_name'];
        $this->management_address = $centerModel['management_address'];
        $this->registration_year = $centerModel['registration_year'];
        $this->registration_no = $centerModel['registration_no'];
        $this->registration_period = $centerModel['registration_period'];
        $this->affiliation_board_code = $centerModel['affiliation_board_code'];
        $this->affiliation_no = $centerModel['affiliation_no'];
        $this->affiliation_year = $centerModel['affiliation_year'];
        $this->affiliation_level = $centerModel['affiliation_level'];
        $this->affiliation_type = $centerModel['affiliation_type'];
        $this->affiliation_period = $centerModel['affiliation_period'];
        $this->certificate_enclosed = $centerModel['certificate_enclosed'];
        $this->pay_status = $this->decrypt($centerModel['pay_status']);
        
        // bank detail
        $this->bank_account_holder_name = $this->decrypt($centerModel['bank_account_holder_name']);
        $this->bank_name = $this->decrypt($centerModel['bank_name']);
        $this->bank_account_number = $this->decrypt($centerModel['bank_account_number']);
        $this->ifsc_code = $this->decrypt($centerModel['ifsc_code']);
        
        $this->composite_lab = (isset($labList[CenterRegistrationLab::LAB_COMPOSITE])) ? $labList[CenterRegistrationLab::LAB_COMPOSITE] : 0;
        $this->physics_lab = (isset($labList[CenterRegistrationLab::LAB_PHYSICS])) ? $labList[CenterRegistrationLab::LAB_PHYSICS] : 0;
        $this->chemistry_lab = (isset($labList[CenterRegistrationLab::LAB_CHEMISTRY])) ? $labList[CenterRegistrationLab::LAB_CHEMISTRY] : 0;
        $this->biology_lab = (isset($labList[CenterRegistrationLab::LAB_BIOLOGY])) ? $labList[CenterRegistrationLab::LAB_BIOLOGY] : 0;
        $this->math_lab = (isset($labList[CenterRegistrationLab::LAB_MATH])) ? $labList[CenterRegistrationLab::LAB_MATH] : 0;
        $this->home_science_lab = (isset($labList[CenterRegistrationLab::LAB_HOME_SCIENCE])) ? $labList[CenterRegistrationLab::LAB_HOME_SCIENCE] : 0;
        $this->computer_lab = (isset($labList[CenterRegistrationLab::LAB_COMPUTER])) ? $labList[CenterRegistrationLab::LAB_COMPUTER] : 0;
        //echo '<pre>'; print_r($this);die;
        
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

