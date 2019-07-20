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
    public $from_date;
    public $to_date;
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
            [['from_date', 'start_time', 'end_time', 'tutor_name'], 'required'],
            [['pcp_batch_id', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['date', 'from_date', 'to_date'], 'safe'],
            [['start_time', 'end_time'], 'string', 'max' => 10],
            [['tutor_name'], 'string', 'max' => 255],
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            /*$fromDate = $this->from_date;
            $toDate = !empty($this->to_date) ? $this->to_date : $this->from_date;
            while (strtotime($fromDate) <= strtotime($toDate)) {
                
                $model = new PcpCalendar;
                $model->loadDefaultValues(TRUE);            

                $model->setAttributes($this->attributes);
                $model->date = date("Y-m-d", strtotime($fromDate));
                $attributes = $this->getAttributes();
             
                $updateAttrs = array_keys($attributes);
                if (!$model->save(TRUE, $updateAttrs)) {
                    return FALSE;
                }
                
                $fromDate = date("Y-m-d", strtotime("+1 day", strtotime($fromDate)));
            }*/
            
            $dates = explode(',', $this->from_date);
            foreach ($dates as $key => $fromDate) {
                $model = new PcpCalendar;
                $model->loadDefaultValues(TRUE);            

                $model->setAttributes($this->attributes);
                $model->date = date("Y-m-d", strtotime($fromDate));
                $attributes = $this->getAttributes();
             
                $updateAttrs = array_keys($attributes);
                if (!$model->save(TRUE, $updateAttrs)) {
                    return FALSE;
                }
                
                $fromDate = date("Y-m-d", strtotime("+1 day", strtotime($fromDate)));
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
