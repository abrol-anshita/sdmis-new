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
    public $regional_code;
    public $district_code;
    public $code;
    public $stream_code;
    public $study_center_type;
    public $category;
    public $status;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_code', 'state_code', 'regional_code','district_code', 'stream_code', 'study_center_type', 'category', 'status'], 'integer'],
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
