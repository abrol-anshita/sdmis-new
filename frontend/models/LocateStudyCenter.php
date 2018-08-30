<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Locate Study Center form
 */
class LocateStudyCenter extends Model
{
    public $country_code;
    public $state_code;
    public $district_code;
    public $code;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_code', 'state_code', 'district_code'], 'integer'],
            [['country_code', 'state_code', 'district_code'], 'required'],
            [['code'], 'string', 'max' => 6],
        ];
    }
    
    public function validateForm()
    {
//        if(empty($this->email) && empty($this->reference_no) && empty($this->enrollment_no)){
//            throw new \components\exceptions\AppException('Please fill atleast on of email, Reference No or Enrollment No');
//        }
//        
//        return true;
    }
}
