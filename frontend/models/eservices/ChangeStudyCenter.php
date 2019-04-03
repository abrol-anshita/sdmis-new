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
    public $mobile_no;
    public $mobile_verified;
   // public $supporting_document;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_country', 'study_center_state', 'study_center_district', 'study_center_id', 'correction_type'], 'integer'],
            [['mobile_no'], 'required'],
//            [['supporting_document'],
//                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024]
            
        ];
    }
    
}
