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
        
        $examSubjects = StudentExamSubject::find()
                ->where('student_id =:studentId', ['studentId' => $params['studentId']])
                ->andWhere('academic_year_code =:academicYearCode', ['academicYearCode' => $params['activeExamBlock']['academic_year_code']])
                ->andWhere('block_code =:blockCode', ['blockCode' => $params['activeExamBlock']['block_code']])
                ->all();
        
        if(!empty($examSubjects)){
            foreach($examSubjects as $examSubject){
                $examSubject->delete();
            }
        }
        
        foreach ($params['selectedSubjects'] as $key => $selectedSubject) {
            $studentExamSubjectModel = new StudentExamSubject;
            $studentExamSubjectModel->student_id = $params['studentId'];
            $studentExamSubjectModel->subject_code = $selectedSubject;
            $studentExamSubjectModel->academic_year_code = $params['activeExamBlock']['academic_year_code'];
            $studentExamSubjectModel->block_code = $params['activeExamBlock']['block_code'];
            $studentExamSubjectModel->save();
        }
        
        return true;
    }
}

