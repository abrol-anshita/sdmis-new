<?php

namespace frontend\models;

use Yii;

/**
 * Description of ChangeExamCenterModel
 *
 * @author Nitish
 */
class ChangeExamCenterModel extends \yii\base\Model
{
    public $current_exam_center_id;
    public $exam_center_id;
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_id'], 'required', 'message' => 'Exam Centre can\'t be blank'],
            [['exam_center_id', 'current_exam_center_id'], 'integer'],
        ];
    }
}
