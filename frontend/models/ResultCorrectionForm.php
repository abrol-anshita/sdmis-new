<?php
namespace frontend\models;

use Yii;
use yii\base\Model;


/**
 *  Result  CorrectionForm
 */
class ResultCorrectionForm extends Model
{
    public $subject;
    public $result_correction;
    public $otp_verified;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['result_correction', 'subject'], 'integer'],
            [['result_correction', 'subject','otp_verified'], 'required'],
            
        ];
    }
    
}
