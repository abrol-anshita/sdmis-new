<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;
use common\models\PcpBatchStudent;

/**
 * Description of BasicDetailForm
 *
 * @author Amit Handa
 */
class PcpBatchStudentForm extends \yii\base\Model
{
    public $pcp_calendar_id;
    public $student_id;
    public $available_student;
    public $selected_student;
    public $modified_on;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['pcp_calendar_id', 'student_id'], 'required'],
            [['pcp_calendar_id', 'student_id', 'modified_on'], 'integer'],
            [['pcp_calendar_id', 'student_id'], 'unique', 'targetAttribute' => ['pcp_calendar_id', 'student_id']],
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
