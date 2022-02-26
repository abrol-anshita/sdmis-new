<?php

namespace common\models\search;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\SubjectExpertDetail;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentResultSearch
 *
 * @author  Anshita
 */
class TmaAllocationSearch extends \common\models\StudentSubject
{
    public $regional_code;
    public $study_center_id;
    public $course_code;
    public $total_students;
    public $total_teachers;
    public $subject_name;
    public $medium_name;
    public $medium_code;
    public $subject_code;
    public $allocation_status;
  

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subject_name', 'medium_name'], 'string'],
            [['course_code', 'medium_code','regional_code', 'study_center_id','subject_code','allocation_status'], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $dataArr = null)
    {
       // $academicCode = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        
         $query = StudentSubject::find();
          $selectParams =[      
                
                  'student_subject.subject_code', 'student_subject.tma_medium_code', 't.totTeachers AS total_teachers,'
                       .new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '0', 1, 0)) AS unallocated_students"),
                        new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                        new \yii\db\Expression("COUNT(student_subject.student_id) AS total_students")
                        
                        ];
                 $query ->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
                // ->andWhere('student_subject.tma_allocation_status = :allocStatus', [':allocStatus' => StudentSubject::TMA_ALLOCATION_STATUS_PENDING])
                 ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                
                ->innerJoin('student', 'student.id = student_subject.student_id');
                 $query->select($selectParams);
        

         $query2 = SubjectExpertDetail::find()
                ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers")
                        . ', subject_expert_detail.subject_code, subject_expert_detail.medium_code'
                        )
                
                ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id');

        if (Yii::$app->user->hasStudyCenterRole()) {
            $query2->andWhere('subject_expert.study_center_id =:studyCenterId AND subject_expert.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        $query2->groupBy('subject_expert_detail.subject_code, subject_expert_detail.medium_code, subject_expert_detail.subject_expert_id');
        
        if (isset($params['selectCols'])) {
            $query->select($params['selectCols']);
        }

        $query->leftJoin(['t' => $query2], 't.subject_code = student_subject.subject_code and t.medium_code = student_subject.tma_medium_code ');
        $query->groupBy('student_subject.subject_code, student_subject.tma_medium_code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
                   'sort' => [
                'attributes' => [
                    'subject_code', 'tma_medium_code', 'unallocated_students', 'allocated_students', 'total_students','total_teachers'
                ],
                'defaultOrder' => [ 'unallocated_students' => SORT_DESC, 'subject_code' => SORT_ASC],
            ],
   

        ]);

        $this->load($params);
//        $query
//                ->andFilterWhere(['student.enrollment_no' => $this->enrollment_no])
//                ->andFilterWhere(['student.reference_no' => $this->reference_no])
//                ->andFilterWhere(['student.course_code' => $this->course_code])
//                ->andFilterWhere(['like', 'student.name', $this->name])
//                ->andFilterWhere(['student_result.academic_year_code' => $this->academic_year_code]);
//
//
//        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
//            if (!empty($this->regional_code)) {
//                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
//            }
//            if (!empty($this->study_center_id)) {
//                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
//            }
//        }

        // Verifier Data Restrictions
        if (Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }

        if (Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        if (isset($this->subject_code) && !empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $this->subject_code]);
        }
        if(isset($this->medium_code) && !empty($this->medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->medium_code]);
        }
        if ($dataArr) {
            //echo $query->createCommand()->rawSql;exit;
            return $query->asArray()->all();
        }
        //  echo "hi";exit;
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

}
