<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentSubject;
use common\models\Student;
use common\models\Block;

/**
 * TmaSearch represents the model behind the search form of `TMA`.
 */
class TmaSearch extends StudentSubject
{

    public $subject_code;
    public $subject_name;
    public $course_code;
    public $enrollment_no;
    public $academic_year_code;
    public $block_code;
    public $name;
    public $regional_code;
    public $study_center_id;
    public $tma_marks;
    public $father_name;
    public $mother_name;
    public $reference_no;
    public $tma_status;
    public $tma_received_status;
    public $is_tma_checked;
    public $current_year;
    public $current_block;
    public $subject_expert_id;
    public $tma_evaluation_status;

    public $is_pcp_student = 0; // for searching students with pcp centre id as current centre user 

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'created_on', 'reference_no', 'enrollment_no', 'subject_name', 'father_name', 'mother_name', 'reference_no'], 'string'],
            [['academic_year_code', 'application_status', 'stream_code', 'course_code', 'subject_code', 'block_code', 'regional_code', 'study_center_id','is_pcp_student', 'tma_status','tma_evaluation_status','is_tma_checked'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $type, $options = [], $dataArr = false)
    {
        $blockCode = $this->current_block;
        if($this->current_block == Block::STREAM_1BLOCK_1_CODE){
            $previousAcademicCode = $this->current_year - 1;
        }
        if($this->current_block == Block::STREAM_1BLOCK_2_CODE){
            $previousAcademicCode = $this->current_year;
        }
        $eligible_year = $this->current_year - 5;
       
        $query = StudentSubject::find()
                ->select('student_subject.student_id,'
                        . ' student_subject.subject_code, student_subject.tma_marks,student_subject.tma_revised_marks,student_subject.tma_media_id, student_subject.is_tma_checked,'
                        . '  student_subject.tma_status, student.guid as studentGuid')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE])
                ->andWhere('student_subject.is_transfer_of_credit = :toc', [':toc' => \common\models\StudentSubject::IS_TOC_NO])
                ->innerJoin('student', 'student.id = student_subject.student_id');


        if ($dataArr) {
            $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
            $query->innerJoin('course', 'course.code = student.course_code');
            $query->select('course.name as course_name, student.enrollment_no, student.name, subject.name as subject_name, student_subject.subject_code,'
                    . 'subject.tma_max_marks as tma_max_marks,student_subject.tma_marks,student_subject.tma_revised_marks, '
                    . 'CASE WHEN(student_subject.tma_status = 1) THEN "AI Freeze" WHEN(student_subject.tma_status = 2) THEN "RC Freeze" ELSE "Pending"  END  as status');
        }
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'student_id', 'name', 'academic_year_code', 'course_code', 'enrollment_no',
                    'reference_no', 'father_name', 'mother_name', 'tma_marks', 'subject_name', 'subject_code', 'tma_revised_marks', 'maximum_marks', 'tma_status'
                ],
                'defaultOrder' => [ 'enrollment_no' => SORT_DESC, 'subject_code' => SORT_ASC],
            ],
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        // grid filtering conditions

        $query->andFilterWhere(['like', 'student.course_code', $this->course_code])
                ->andFilterWhere(['student.enrollment_no' => $this->enrollment_no])
                ->andFilterWhere(['student.reference_no' => $this->reference_no])
                ->andFilterWhere(['like', 'student.name', $this->name])
                ->andFilterWhere(['like', 'student.father_name', $this->father_name])
                ->andFilterWhere(['like', 'student.mother_name', $this->mother_name])
                ->andFilterWhere(['student.academic_year_code' => $this->academic_year_code])
                ->andFilterWhere(['student.block_code' => $this->block_code])
                ->andFilterWhere(['student_subject.subject_code' => $this->subject_code])
                ->andFilterWhere(['student_subject.tma_status' => $this->tma_status]);

        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }

            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
            
        }

        if ($type == Student::TMA_PREVIOUS_YEAR) {
            $query->innerJoin('student_exam_subject', 'student.id = student_exam_subject.student_id and student_exam_subject.subject_code = student_subject.subject_code');
           // $query->andWhere('student_exam_subject.academic_year_code =:academicYearCode', [':academicYearCode' => $academicCode]);
           // $query->andWhere('student_exam_subject.block_code =:blockCode', [':blockCode' => $blockCode]);
            $query->andWhere(new \yii\db\Expression("student.academic_year_code between " . $eligible_year . " and  " . $previousAcademicCode));
            //$query->andWhere(new \yii\db\Expression("NOT(student.academic_year_code = " . $previousAcademicCode . " and student.block_code = " . $blockCode . ")"));
            $query->andWhere(new \yii\db\Expression("NOT(student.academic_year_code = " . $eligible_year . " and student.block_code = " . $blockCode . ")"));
        }


        if ($type == Student::TMA_LATE_FEE) {
            $query->andWhere('student_subject.is_tma=:isTMA', [':isTMA' => 1]);
        }

        // Verifier Data Restrictions
        if (Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            if ($this->tma_received_status) {
              // $query->innerJoin('student_subject_tma_log', 'student_subject_tma_log.student_id = student_subject.student_id');
             //  $query->andWhere('student_subject_tma_log.subject_code =student_subject.subject_code'); 
             //  $query->andWhere('student_subject_tma_log.status =:status ', [':status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_RECEIVED]);
               $query->andWhere('student_subject.tma_received =:tma_received AND student_subject.tma_received IS NOT NULL', [':tma_received' => StudentSubject::TMA_RECEIVE_RC]);
              // $query->andWhere('student_subject.tma_marks =:tma_marks OR student_subject.tma_marks IS NULL', [':tma_marks' => StudentSubject::TMA_MARKS_NOT_ENTERED]);
            }
        }

        if (Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
            if ($this->tma_received_status) {
              // $query->innerJoin('student_subject_tma_log', 'student_subject_tma_log.student_id = student_subject.student_id');
              // $query->andWhere('student_subject_tma_log.subject_code =student_subject.subject_code'); 
              // $query->andWhere('student_subject_tma_log.status =:status ', [':status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_RECEIVED]);
               $query->andWhere('student_subject.tma_received =:tma_received ', [':tma_received' => StudentSubject::TMA_RECEIVE_RC]);
              // $query->andWhere('student_subject.tma_marks =:tma_marks OR student_subject.tma_marks IS NULL', [':tma_marks' => StudentSubject::TMA_MARKS_NOT_ENTERED]);
            }
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
           if($this->is_pcp_student){
               $query->andWhere('student.pcp_centre_id =:pcpCentreId', [':pcpCentreId' => $this->study_center_id]);
           } else {
               $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
           }
            if ($this->tma_received_status) {
              // $query->innerJoin('student_subject_tma_log', 'student_subject_tma_log.student_id = student_subject.student_id');
              // $query->andWhere('student_subject_tma_log.subject_code =student_subject.subject_code'); 
              // $query->andWhere('student_subject_tma_log.status =:status ', [':status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_RECEIVED]);
               $query->andWhere('student_subject.tma_received =:tma_received ', [':tma_received' => StudentSubject::TMA_RECEIVE_AI]);
             //  $query->andWhere('student_subject.tma_marks =:tma_marks OR student_subject.tma_marks IS NULL', [':tma_marks' => StudentSubject::TMA_MARKS_NOT_ENTERED]);
            }
        }

        if (Yii::$app->user->hasProjectManagerRole()) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_SSSLSG]);
            $query->andFilterWhere(['student.form_step' => Student::FORM_STEP_FINAL_SUBMITTED]);            
        }
        
        if(!$this->tma_received_status){
            $query->andWhere('student_subject.tma_received =:tma_received OR student_subject.tma_received IS NULL', [':tma_received' => StudentSubject::TMA_NOT_RECEIVE]);
        }

        //  if (!$this->tma_received_status){
        //     $query->andWhere('student_subject.tma_received =:tma_received OR student_subject.tma_received IS NULL', [':tma_received' => StudentSubject::TMA_NOT_RECEIVE]);
        //     $query->andWhere('student_subject.tma_status =:tma_status ', [':tma_status' => StudentSubject::TMA_STATUS_PENDING]);

        // }
            

        if ($dataArr && Yii::$app->user->hasStudyCenterRole()) {
            $query->andWhere('student_subject.tma_status =:tma_status AND student_subject.tma_status IS NOT NULL', [':tma_status' => StudentSubject::TMA_STATUS_AI_FREEZE]);
            return $query->asArray()->all();
        }

        if ($dataArr && (Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasRcExaminationRole())) {
            $query->andWhere('student_subject.tma_status =:tma_status AND student_subject.tma_status IS NOT NULL', [':tma_status' => StudentSubject::TMA_STATUS_RC_FREEZE]);
            return $query->asArray()->all();
        }

        if ($dataArr) {
            return $query->asArray()->all();
        }
    // echo $query->createCommand()->rawSql;
    // exit;
        return $dataProvider;
    }
    
    public function subject_expert_search($params, $options = [], $dataArr = false)
    {
        $query = StudentSubject::find()
                ->select('student_subject.student_id,'
                        . ' student_subject.subject_code, student_subject.tma_marks,student_subject.tma_revised_marks,student_subject.tma_media_id, student_subject.is_tma_checked,'
                        . '  student_subject.tma_status,student_subject.tma_evaluation_status, student.guid as studentGuid')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE])
                ->andWhere('student_subject.is_transfer_of_credit = :toc', [':toc' => \common\models\StudentSubject::IS_TOC_NO])
                ->andWhere('student_subject.subject_expert_id = :subjectExpert', [':subjectExpert' => $this->subject_expert_id])
                ->innerJoin('student', 'student.id = student_subject.student_id');


        
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'student_id', 'name', 'academic_year_code', 'course_code', 'enrollment_no',
                    'reference_no', 'father_name', 'mother_name', 'tma_marks', 'subject_name', 'subject_code', 'tma_revised_marks', 'maximum_marks', 'tma_status','tma_evaluation_status'
                ],
                'defaultOrder' => ['tma_evaluation_status' => SORT_ASC, 'enrollment_no' => SORT_DESC, 'subject_code' => SORT_ASC],
            ],
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        // grid filtering conditions

        $query->andFilterWhere(['like', 'student.course_code', $this->course_code])
                ->andFilterWhere(['student.enrollment_no' => $this->enrollment_no])
                ->andFilterWhere(['student.reference_no' => $this->reference_no])
                ->andFilterWhere(['like', 'student.name', $this->name])
                ->andFilterWhere(['like', 'student.father_name', $this->father_name])
                ->andFilterWhere(['like', 'student.mother_name', $this->mother_name])
                ->andFilterWhere(['student.academic_year_code' => $this->academic_year_code])
                ->andFilterWhere(['student.block_code' => $this->block_code])
                ->andFilterWhere(['student_subject.subject_code' => $this->subject_code])
                ->andFilterWhere(['student_subject.tma_status' => $this->tma_status])
                ->andFilterWhere(['student_subject.tma_evaluation_status' => $this->tma_evaluation_status]);


    //echo $query->createCommand()->rawSql;
    //exit;
        return $dataProvider;
    }

}
