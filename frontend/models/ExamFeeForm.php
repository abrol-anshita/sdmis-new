<?php

namespace frontend\models;

/**
 * Description of HallTicketForm
 *
 * @author Nitish Mallick
 */
class ExamFeeForm extends \yii\base\Model 
{
    public $subjects;
    public $aadhar_no;
    
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subjects', 'aadhar_no'], 'required'],
        ];
    }
}

