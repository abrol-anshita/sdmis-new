<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class ChangePartAdmission extends Model
{
    public $previous_part_admission;
    public $new_part_admission;
    public $correction_type;
    public $mobile_no;
    public $email;
    public $otp_verified;
    //public $supporting_document;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['new_part_admission','correction_type'], 'integer'],
            [['previous_part_admission', 'new_part_admission'], 'required'],            
        ];
    }
    
    
}

