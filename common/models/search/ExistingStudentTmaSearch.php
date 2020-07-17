<?php

namespace common\models\search;

use Yii;
use yii\data\ActiveDataProvider;
use common\models\ExistingStudentSubject;
use common\models\ExistingStudent;
use common\models\Block;
/**
 * Description of ExistingStudentTmaSearch
 *
 * @author Nitish
 */
class ExistingStudentTmaSearch extends ExistingStudentSubject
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
        return ExistingStudentSubject::scenarios();
    }
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $isPrint = false)
    {
        $query = ExistingStudentSubject::find()
                ->select([
                    'existing_student_subject.existing_student_id',
                    'existing_student_subject.subject_code',
                    'existing_student_subject.tma_marks',
                    'existing_student_subject.tma_revised_marks',
                    'existing_student_subject.tma_status'
                ])
                ->where('existing_student.is_tma_student = :isTmaStudent', [':isTmaStudent' => ExistingStudent::IS_TMA_STUDENT_YES])
                ->innerJoin('existing_student', 'existing_student.id = existing_student_subject.existing_student_id');
                          

        if($isPrint){
            $query ->innerJoin('subject', 'subject.code = existing_student_subject.subject_code');
            $query->select([
                'existing_student.ENROL_N AS enrollment_no',
                'existing_student.NAME name',
                'subject.name as subject_name',
                'existing_student_subject.subject_code',
                'subject.tma_max_marks',
                'existing_student_subject.tma_marks',
                'existing_student_subject.tma_revised_marks',
                new \yii\db\Expression('CASE WHEN(existing_student_subject.tma_status = 1) THEN "AI Freeze" WHEN(existing_student_subject.tma_status = 2) THEN "RC Freeze" ELSE "Pending"  END  as status'),
            ]);
        }
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
            'attributes' => [
                'existing_student_id','name', 'academic_year_code', 'course_code', 'enrollment_no',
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
            ->andFilterWhere(['existing_student_subject.subject_code'=> $this->subject_code])
            ->andFilterWhere(['existing_student_subject.tma_status'=> $this->tma_status]);
        
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
        }
      
        if ($type == Student::TMA_PREVIOUS_YEAR) {
           $query->innerJoin('student_exam_subject', 'student.id = student_exam_subject.existing_student_id and student_exam_subject.subject_code = existing_student_subject.subject_code');
           $query->andWhere('student_exam_subject.academic_year_code =:academicYearCode', [':academicYearCode' => $academicCode]);
           $query->andWhere('student_exam_subject.block_code =:blockCode', [':blockCode' => $blockCode]);
           $query->andWhere(new \yii\db\Expression("NOT(student.academic_year_code = ".$previousAcademicCode." and student.block_code = ".$blockCode.")"));
           //echo $query->createCommand()->rawSql;exit;
        }
        
        if($type == Student::TMA_CURRENT_SESSION){
            $query ->andWhere('student.block_code=:blockCode', [':blockCode' => $blockCode]);
        }
        
        if($type == Student::TMA_LATE_FEE){
            $query ->andWhere('existing_student_subject.is_tma=:isTMA', [':isTMA' => 1]);
        }
        
         // Verifier Data Restrictions
        if ( Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }
        
        if ( Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
        }
        
        if (Yii::$app->user->hasStudyCenterRole()) {
//            $studyCenterModel = \common\models\StudyCenter::findById($this->study_center_id);
//            if($studyCenterModel['is_nodal'] == \common\models\StudyCenter::IS_NODAL_CENTER_YES){
//                 $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
//                $query->andWhere(['study_center.nodal_center_code' => $studyCenterModel['nodal_center_code']]);
//            }
//               
//            else{
                $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
         //   }
            
        }
      
        if($dataArr && Yii::$app->user->hasStudyCenterRole() ) {
            $query->andWhere('existing_student_subject.tma_status =:tma_status AND existing_student_subject.tma_status IS NOT NULL',[':tma_status' => StudentSubject::TMA_STATUS_AI_FREEZE]);
            return $query->asArray()->all();
        }
        
        if($dataArr && (Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasRcExaminationRole())) {
            $query->andWhere('existing_student_subject.tma_status =:tma_status AND existing_student_subject.tma_status IS NOT NULL',[':tma_status' => StudentSubject::TMA_STATUS_RC_FREEZE]);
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
