<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;
use common\models\PcpCalendar;

/**
 * Description of BasicDetailForm
 *
 * @author Amit Handa
 */
class PcpCalendarForm extends \yii\base\Model
{
    public $guid;
    public $pcp_batch_id;
    public $date;
    public $start_time;
    public $end_time;
    public $tutor_name;
    public $created_by;
    public $modified_by;
    public $created_on;
    public $modified_on;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['date', 'start_time', 'end_time', 'tutor_name'], 'required'],
            [['pcp_batch_id', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['date'], 'safe'],
            [['start_time', 'end_time'], 'string', 'max' => 10],
            [['tutor_name'], 'string', 'max' => 255],
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            $dates = explode(',', $this->date);
            foreach ($dates as $date) {
                
                $model = new PcpCalendar;
                $model->loadDefaultValues(TRUE);            

                $model->setAttributes($this->attributes);
                $model->date = date('Y-m-d', strtotime($date));
                $attributes = $this->getAttributes();
                
                $updateAttrs = array_keys($attributes);
                if (!$model->save(TRUE, $updateAttrs)) {
                    return FALSE;
                }
            }

            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }

        return TRUE;
    }
    
}
