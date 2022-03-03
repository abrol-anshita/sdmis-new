<?php

namespace frontend\models;

use Yii;
use common\models\location\State;
use common\models\LibraryUsers;
use common\models\caching\ModelCache;
use common\models\location\Country;
use components\Helper;

/**
 * Description of LibraryUsersRegistrationForm
 *
 * @author Hp
 */
class LibraryUsersRegistrationForm extends \yii\base\Model
{
    
    public $state_code;
    public $gender;
    public $first_name;
    public $last_name;
    public $email;
    public $age_group;
    public $profession;
    public $institute_name;
    public $class;
    public $board;
    public $organization;
    public $designation;
    

    const SCENARIO_FIRST_STEP = 'firstStep';
    
    
    public function rules()
    {
        return [
            [['email', 'first_name', 'last_name'], 'filter', 'filter' => 'trim'],
            [['state_code', 'first_name', 'last_name', 'gender', 'email', 'age_group', 'profession'], 'required', 'on' => self::SCENARIO_FIRST_STEP],
            [['email'], 'email'],
            [['first_name', 'last_name'], 'match', 'pattern' => '/^[^-\s][a-zA-Z_\s-]+$/'],
            [['institute_name', 'class', 'board'], 'required', 'when' => function ($model) {
                    return $model->profession == '1';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#registrationform-profession').val() == '1';
                }"
                , 'on' => self::SCENARIO_FIRST_STEP
            ],
            [['organization', 'designation'], 'required', 'when' => function ($model) {
                return $model->profession == '2';
            }, 'whenClient' => "function (attribute, value) {
            return $('#registrationform-profession').val() == '2';
            }"
            , 'on' => self::SCENARIO_FIRST_STEP
            ],
            [['age_group'], 'integer'],
        ];
    }


    public static function getGender()
    {
        return [
            'male' => 'Male',
            'female' => 'Female',
            'others' => 'Others'
        ];
    }

    public static function getAgeGroup()
    {
        return [
            1 => '5-15 Years',
            2 => '16-30 Years',
            3 => 'Above 30 Years'
        ];
    }
    
    public static function getProfession()
    {
        return [
            1 => 'Student',
            2 => 'Working Professional',
            3 => 'Others'
        ];
    }
    
    public static function getClass()
    {
        return [
            1 => 'Below secondary',
            2 => 'Secondary',
            3 => 'Sr. Sec',
            4 => 'Above Sr. Sec'
        ];
    }
    
    public function setLibraryUsersDetailAttributes($list)
    {
        $this->first_name = $list['first_name'];
        $this->last_name = $list['last_name'];
        $this->gender = $list['gender'];
        $this->email = $list['email'];
        $this->age_group = $list['age_group'];
        $this->state_code = $list['state_code'];
        $this->profession = $list['profession'];
        $this->institute_name = $list['institute_name'];
        $this->class = $list['class'];
        $this->board = $list['board'];
        $this->organization = $list['organization'];
        $this->designation = $list['designation'];
    }

    public function validateLibraryUsersDetail()
    {
        $libraryUserModal = \common\models\LibraryUsers::findByEmailId($this->email);
        if (Yii::$app->libraryUsers->isGuest && !empty($libraryUserModal)) {
            throw new \components\exceptions\AppException('This email is already registered. Please register from a different email', 501);
        }
        return true;
    }

    public function postLibraryUsersDetails()
    {        
        $libraryUserModal = new \common\models\LibraryUsers;
        $libraryUserModal->isNewRecord = TRUE;

        if (!Yii::$app->libraryUsers->isGuest && !empty(Yii::$app->libraryUsers->identity->guid)) {
            $libraryUserModal = \common\models\LibraryUsers::findByGuid(Yii::$app->libraryUsers->identity->guid, [
                        'resultFormat' => 'object'
            ]);
        }
        
        if (empty($libraryUserModal->guid)) {

            $libraryUserModal->first_name = $this->first_name;
            $libraryUserModal->last_name = $this->last_name;
            $libraryUserModal->age_group = $this->age_group;
            $libraryUserModal->gender = $this->gender;
            $libraryUserModal->state_code = $this->state_code;
            $libraryUserModal->profession = $this->profession;
            $libraryUserModal->email = $this->email;            
            $libraryUserModal->institute_name = $this->institute_name;
            $libraryUserModal->class = $this->class;
            $libraryUserModal->board = $this->board;
            $libraryUserModal->organization = $this->organization;
            $libraryUserModal->designation = $this->designation;
        }
        else {
            $libraryUserModal->first_name = Yii::$app->libraryUsers->identity->first_name;
            $libraryUserModal->last_name = Yii::$app->libraryUsers->identity->last_name;
            $libraryUserModal->age_group = Yii::$app->libraryUsers->identity->age_group;
            $libraryUserModal->gender = Yii::$app->libraryUsers->identity->gender;
            $libraryUserModal->state_code = Yii::$app->libraryUsers->identity->state_code;
            $libraryUserModal->profession = Yii::$app->libraryUsers->identity->profession;
            $libraryUserModal->email = Yii::$app->libraryUsers->identity->email;
            $libraryUserModal->institute_name = Yii::$app->libraryUsers->identity->institute_name;
            $libraryUserModal->class = Yii::$app->libraryUsers->identity->class;
            $libraryUserModal->board = Yii::$app->libraryUsers->identity->board;
            $libraryUserModal->organization = Yii::$app->libraryUsers->identity->organization;
            $libraryUserModal->designation = Yii::$app->libraryUsers->identity->designation;
        } 
        
        if (empty($libraryUserModal->institute_name)) {
            $libraryUserModal->institute_name = NULL;
        }
        if (empty($libraryUserModal->class)) {
            $libraryUserModal->class = NULL;
        }
        if (empty($libraryUserModal->board)) {
            $libraryUserModal->board = NULL;
        }
        if (empty($libraryUserModal->organization)) {
            $libraryUserModal->organization = NULL;
        }
        
        if (empty($libraryUserModal->designation)) {
            $libraryUserModal->designation = NULL;
        }
        

        
        return $libraryUserModal->save();
    }

}
