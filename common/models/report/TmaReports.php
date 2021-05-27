<?php

namespace common\models\report;

use common\models\StudentSubject;
use Yii;
use yii\helpers\ArrayHelper;

class TmaReports extends \yii\base\Model
{
    public $regional_code;
    public $enrollment_no;
    public $received_by;

    public function rules()
    {
        return [
            [['enrollment_no'], 'string'],
            [['regional_code', 'received_by'], 'integer'],
        ];
    }

    public function searchTmaAiReport($params = [])
    {
        $this->load($params);
        if(Yii::$app->user->hasRegionalCenterRole()){
            $this->regional_code = Yii::$app->user->getRegionalCentres();
        }

        if(empty($this->received_by)){
            $this->received_by = StudentSubject::TMA_RECEIVE_AI;
        }

        $reportData = StudentSubject::find()
                        ->select(['regional_code', 'regional.name RCName', 'study_center.code', 'study_center.name AIName', 'tma_marks TMAMarksbyAI', 'tma_revised_marks TMAMarksbyRC', 'student.enrollment_no AS enrol',
                        new \yii\db\Expression("case when student.course_code = 2 then 'Secondary' 
                        when student.course_code = 3 then 'Senior Secondary' End Course"),
                        new \yii\db\Expression("case when student_subject.tma_received = 1 then 'By AI' 
                        when student_subject.tma_received = 2 then 'By RC' End TMAReddBy"),
                        new \yii\db\Expression("count(student_subject.subject_code) totsub")
                        ])
                        ->innerJoin('student', 'student.id = student_subject.student_id')
                        ->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id and 
                        student_exam_subject.subject_code = student_subject.subject_code')
                        ->innerJoin('regional', 'regional.code = student.regional_code')
                        ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                        // ->andWhere('tma_received = 1')
                        ->andWhere('tma_marks is null')
                        ->andWhere('student.application_status = 1')
                        ->andWhere('student_subject.result <> 1')
                        ->groupBy([
                            'regional_code',
                            'regional.name', 
                            'study_center.code',
                            'study_center.name', 
                            'student.enrollment_no'
                        ]);
        
        $reportData->andWhere('student_subject.tma_received = :tmaReceived', [':tmaReceived' => $this->received_by]);
        

        if(!empty($this->regional_code)){
            $reportData->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }

        if(!empty($this->enrollment_no)){
            $reportData->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }

        $result = $reportData->asArray()->all();
        return $result;
    }

    public function searchTmaTotalReport($params)
    {
        $this->load($params);
        if(Yii::$app->user->hasRegionalCenterRole()){
            $this->regional_code = Yii::$app->user->getRegionalCentres();
        }

        if(empty($this->received_by)){
            $this->received_by = StudentSubject::TMA_RECEIVE_AI;
        }

        $groupBy = [
            'regional_code',
            'regional.name', 
        ];
        $globalSelect = [
                    new \yii\db\Expression("count( DISTINCT case when student.course_code = 2 then student.id End) sec_total_student"),
                    new \yii\db\Expression("count(case when student.course_code = 2 then student_subject.subject_code End) sec_total_subject"),
                    new \yii\db\Expression("count( DISTINCT case when student.course_code = 3 then student.id End) sr_sec_total_student"),
                    new \yii\db\Expression("count(case when student.course_code = 3 then student_subject.subject_code End) sr_sec_total_subject"),
                    new \yii\db\Expression("count( DISTINCT student.id ) total_student"),
                    new \yii\db\Expression("count(student_subject.subject_code) total_subject"),
        ];

        $selectByCondition = [
            'regional_code', 
            'regional.name RCName'
        ];


        $reportData = StudentSubject::find()
                        ->innerJoin('student', 'student.id = student_subject.student_id')
                        ->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id and 
                        student_exam_subject.subject_code = student_subject.subject_code')
                        ->innerJoin('regional', 'regional.code = student.regional_code')
                        ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                        // ->andWhere('tma_received = 1')
                        ->andWhere('tma_marks is null')
                        ->andWhere('student.application_status = 1')
                        ->andWhere('student_subject.result <> 1');
        $reportData->andWhere('student_subject.tma_received = :tmaReceived', [':tmaReceived' => $this->received_by]);


        if(!empty($this->regional_code)){
            $reportData->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
            $groupBy = [
                'study_center.code',
                'study_center.name',
            ];
            $selectByCondition = [
                'study_center.code', 
                'study_center.name AIName',
            ];
            
        }
        $reportData->select(ArrayHelper::merge($globalSelect, $selectByCondition));

        $reportData->groupBy($groupBy);

        // echo $reportData->createCommand()->getRawSql(); die;
        $result = $reportData->asArray()->all();
        return $result;
    }

    public static function getTmsStatusDropdown()
    {
        return [
            StudentSubject::TMA_RECEIVE_AI => 'TMA submitted at AI , marking pending',
            StudentSubject::TMA_RECEIVE_RC => 'TMA submitted at RC , marking pending'
        ];
        
    }
}