<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Locate Study Center form
 */
class ChangeStudyCenter extends Model
{
    public $study_center_country;
    public $study_center_state;
    public $study_center_district;
    public $study_center_id;
    public $correction_type;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_country', 'study_center_state', 'study_center_district', 'study_center_id', 'correction_type'], 'integer'],
//            [['study_center_country', 'study_center_state', 'study_center_district', 'study_center_id'], 'required'],
            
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
