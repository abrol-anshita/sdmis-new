<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\models;

/**
 * Description of CalenderForm
 *
 * @author Pawan Kumar
 */ 
class CalenderForm extends \yii\base\Model
{
    public $start_date;
    public $end_date;
    public $days;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['start_date', 'end_date'], 'required'],
            [['start_date', 'end_date'], 'date'],
            [['days'], 'safe']
        ];
    }

}
