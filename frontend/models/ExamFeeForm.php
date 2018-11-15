<?php

namespace frontend\models;

use common\models\StudentExamSubject;

/**
 * Description of HallTicketForm
 *
 * @author Nitish Mallick
 */
class ExamFeeForm extends \yii\base\Model 
{
    public $subject;
    
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject'], 'integer'],
        ];
    }
    
    public function save($params)
    {
        if(empty($params)){
            return false;;
        }
        
        StudentExamSubject::deleteAll('student_id =:studentId', ['studentId' => $params['studentId']]);
        foreach ($params['selectedSubjects'] as $key => $selectedSubject) {
            $studentExamSubjectModel = new StudentExamSubject;
            $studentExamSubjectModel->student_id = $params['studentId'];
            $studentExamSubjectModel->subject_code = $selectedSubject;
            $studentExamSubjectModel->save();
        }
        
        return true;
    }
}

