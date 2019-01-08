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
    public $pcp_batch_id;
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
            [['pcp_calendar_id', 'pcp_batch_id'], 'required'],
            [['pcp_calendar_id', 'pcp_batch_id', 'student_id', 'modified_on'], 'integer'],
            ['selected_student', 'each', 'rule' => ['integer']],
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            // delete all previous
            PcpBatchStudent::deleteAll(['pcp_batch_id' => $this->pcp_batch_id, 'pcp_calendar_id' => $this->pcp_calendar_id]);
            
            $selectedStudents = $this->selected_student;
            if(isset($selectedStudents) && !empty($selectedStudents)) {
                foreach ($selectedStudents as $studentId) {

                    $model = new PcpBatchStudent;
                    $model->loadDefaultValues(TRUE);            

                    $model->setAttributes($this->attributes);
                    $model->student_id = $studentId;
                    $attributes = $this->getAttributes();

                    $updateAttrs = array_keys($attributes);
                    if (!$model->save(TRUE, $updateAttrs)) {
                        return FALSE;
                    }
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
