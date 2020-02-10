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
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
           [['name',  'created_on', 'reference_no', 'enrollment_no', 'subject_name', 'father_name', 'mother_name', 'reference_no'], 'string'],
           [['academic_year_code','application_status', 'stream_code', 'course_code', 'subject_code', 'block_code', 'regional_code', 'study_center_id', 'tma_status'], 'integer'],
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
    public function search($params, $options = [], $dataArr = false)
    {
        $current_academic_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $current_block = Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        
          if($current_block == Block::STREAM_1BLOCK_1_CODE){
            $blockCode = Block::STREAM_1BLOCK_2_CODE;
            $academicCode = $$current_academic_codecurrentAcademicYear;
          }
          if($current_block == Block::STREAM_1BLOCK_2_CODE){
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $academicCode = $current_academic_code + 1;
          }
        $query = StudentSubject::find()
                ->select('student_subject.student_id,student.name, student.father_name, student.mother_name,' 
                        . ' student.enrollment_no, student.reference_no, student.course_code, course.name as course_name,'
                        . 'subject.name as subject_name, student_subject.subject_code, student_subject.tma_marks,student_subject.tma_revised_marks,'
                        . ' subject.tma_max_marks as tma_max_marks, student_subject.tma_status')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere(new \yii\db\Expression("NOT(student.academic_year_code = ".$current_academic_code." and student.block_code = ".$current_block.")"))
                ->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED])
                //->andWhere('student.academic_year_code >= :code',[':code' => date('Y') - 5])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE])
                ->andWhere('student_subject.is_transfer_of_credit = :toc', [':toc' => \common\models\StudentSubject::IS_TOC_NO])
                //->andWhere('student_subject.tma_status = 0')
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->innerJoin('course', 'course.code = student.course_code')
                ;

        if($dataArr){
            $query->select('course.name as course_name, student.enrollment_no, student.name, subject.name as subject_name, '
                    . 'subject.tma_max_marks as tma_max_marks,student_subject.tma_marks,student_subject.tma_revised_marks, '
                    . 'CASE WHEN(student_subject.tma_status = 1) THEN "AI Freeze" WHEN(student_subject.tma_status = 2) THEN "RC Freeze" ELSE "Pending"  END  as status');
        }
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
            'attributes' => [
                'student_id','name', 'academic_year_code', 'course_code', 'enrollment_no',
                'reference_no', 'father_name','mother_name','tma_marks','subject_name', 'subject_code','tma_revised_marks', 'maximum_marks', 'tma_status'
            ],
            'defaultOrder' => [ 'enrollment_no' => SORT_DESC, 'subject_code' => SORT_ASC ],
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
            ->andFilterWhere(['student_subject.subject_code'=> $this->subject_code])
            ->andFilterWhere(['student_subject.tma_status'=> $this->tma_status]);
        
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
        }
        
        if (!empty($this->academic_year_code) && $this->academic_year_code < $current_academic_code) {
            $query->innerJoin('student_exam_subject', 'student.id = student_exam_subject.student_id and student_exam_subject.subject_code = student_subject.subject_code');
           // $query ->andWhere('student.academic_year_code=:academicYearCode', [':academicYearCode' => $this->academic_year_code]);
           $query->andWhere('student_exam_subject.academic_year_code =:academicYearCode', [':academicYearCode' => $academicCode]);
           $query->andWhere('student_exam_subject.block_code =:blockCode', [':blockCode' => $blockCode]);
        }else{
           $query ->andWhere('student.academic_year_code=:academicYearCode', [':academicYearCode' => $current_academic_code]);
        }
        
         // Verifier Data Restrictions
        if ( Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE]]);
        }
        
        if ( Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
            //$query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE]]);
        }
        
        if (Yii::$app->user->hasStudyCenterRole()) {
            $studyCenterModel = \common\models\StudyCenter::findById($this->study_center_id);
            if($studyCenterModel['is_nodal'] == \common\models\StudyCenter::IS_NODAL_CENTER_YES){
                 $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
                $query->andWhere(['study_center.nodal_center_code' => $studyCenterModel['nodal_center_code']]);
            }
               
            else{
                $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
            }
            
           // $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE]]);
        }
      
        if($dataArr && Yii::$app->user->hasStudyCenterRole() ) {
            $query->andWhere('student_subject.tma_status =:tma_status AND student_subject.tma_status IS NOT NULL',[':tma_status' => StudentSubject::TMA_STATUS_AI_FREEZE]);
            return $query->asArray()->all();
        }
        
        if($dataArr && (Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasRcExaminationRole())) {
            $query->andWhere('student_subject.tma_status =:tma_status AND student_subject.tma_status IS NOT NULL',[':tma_status' => StudentSubject::TMA_STATUS_RC_FREEZE]);
            return $query->asArray()->all();
        }
        
        if($dataArr) {
            return $query->asArray()->all();
        }
        //echo "hi";exit;
       //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }
}
