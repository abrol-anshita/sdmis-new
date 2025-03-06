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
    // public $academicYearCode;
    // public $blockCode;
 
  

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subject_name', 'medium_name'], 'string'],
            [['course_code', 'medium_code','regional_code', 'study_center_id','subject_code','allocation_status','academicYearCode','blockCode'], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $mapped = false, $dataArr = null)
    {
       // $academicCode = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
       
         $query = StudentSubject::find();
          $selectParams =[      
                
                  'student_subject.subject_code',
                  'study_center.name as ai_name',
                  'study_center.id as ai_id',
                  'regional.code as rc_code', 
                  'student_subject.tma_medium_code', 
                  't.totTeachers AS total_teachers,'
                    .new \yii\db\Expression("(SUM(IF(student_subject.tma_allocation_status = 0 OR student_subject.tma_allocation_status IS NULL,1, 0))) AS `unallocated_students`"),
                    new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                    new \yii\db\Expression("COUNT(DISTINCT student_subject.student_id) AS total_students")
                    
                    ];
                 $query ->where(['IN', 'student_subject.tma_evaluation_status', [StudentSubject::TMA_EVALUATION_STATUS_PENDING, NULL]])
                ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('regional', 'student.regional_code = regional.code');
                 
            if($mapped){
                $query->innerJoin('study_center', 'student.pcp_centre_id = study_center.id');
            }
            else{
                $query->innerJoin('study_center', 'student.study_center_id = study_center.id'); 
            }
            $query->select($selectParams);
        

         $query2 = SubjectExpertDetail::find()
                ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers")
                        . ', subject_expert_detail.subject_code, subject_expert_detail.medium_code,  subject_expert.study_center_id as se_study_centre'
                        )
                
                ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id')
                ->andWhere('subject_expert.is_deleted =:isDeletedNO' , [':isDeletedNO' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('subject_expert.status =:isActive' , [':isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES]);
                if(isset($this->medium_code) && !empty($this->medium_code)){
                    $query2->andWhere('subject_expert_detail.subject_code =:subCode' , [':subCode' => $this->subject_code]);
                }
                if (isset($this->subject_code) && !empty($this->subject_code)) {
                    $query2->andWhere('subject_expert_detail.medium_code =:medCode' , [':medCode' => $this->medium_code]);
                }
        if (Yii::$app->user->hasStudyCenterRole()) {
            $query2->andWhere('subject_expert.study_center_id =:studyCenterId AND subject_expert.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        
        
        $query2->groupBy('subject_expert_detail.subject_code, 
        subject_expert_detail.medium_code, 
        subject_expert.study_center_id');
        
        if (isset($params['selectCols'])) {
            $query->select($params['selectCols']);
        }

        if(!$mapped){
             $query->leftJoin(['t' => $query2], 't.subject_code = student_subject.subject_code and t.medium_code = student_subject.tma_medium_code  and t.se_study_centre = student.study_center_id ');
        }else{
             $query->leftJoin(['t' => $query2], 't.subject_code = student_subject.subject_code and t.medium_code = student_subject.tma_medium_code  and t.se_study_centre = student.pcp_centre_id ');
        }
       
        if(!$mapped){
            $query->groupBy('student_subject.subject_code, student_subject.tma_medium_code, student.study_center_id');
        }else{
           $query->groupBy('student_subject.subject_code, student_subject.tma_medium_code, student.pcp_centre_id'); 
        }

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

        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }

            if (!empty($this->study_center_id) && !$mapped) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
            
            if (!empty($this->study_center_id) && $mapped) {
                $query->andWhere('student.pcp_centre_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
            
        }
        // Verifier Data Restrictions
        if (Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }

       if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
       }

        if (Yii::$app->user->hasStudyCenterRole() && !$mapped) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        
        if (Yii::$app->user->hasStudyCenterRole() && $mapped) {
            $query->andWhere('student.pcp_centre_id =:studyCenterId AND student.pcp_centre_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
        
        if (isset($this->subject_code) && !empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $this->subject_code]);
        }
        if(isset($this->medium_code) && !empty($this->medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->medium_code]);
        }
        if (isset($this->allocation_status) && in_array($this->allocation_status, [0,1])) {
            $query->andWhere('student_subject.tma_allocation_status =:allocation_status', [':allocation_status' => $this->allocation_status]);
        }
        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        $query->andWhere('student_subject.tma_upload_date >= :tmaUploadDate', [':tmaUploadDate' => $blockData['tmaStartDate']]);
        
        // if(isset($this->academicYearCode) && !empty($this->academicYearCode)){
        //     $query->andWhere('student_subject_tma_log.academic_year_code =:academicYearCode', [':academicYearCode' => $this->academicYearCode]);
        // }else{
        //     $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        //     $query->andWhere('student_subject_tma_log.academic_year_code =:academicYearCode', [':academicYearCode' => $blockData['academicYearCode']]);
        // }

        // if(isset($this->blockCode) && !empty($this->blockCode)){
        //     $query->andWhere('student_subject_tma_log.block_code =:blockCode', [':blockCode' => $this->blockCode]);
        // }else{
        //     $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        //     $query->andWhere('student_subject_tma_log.block_code =:blockCode', [':blockCode' => $blockData['blockCode']]);
        // }
        if ($dataArr) {
            //echo $query->createCommand()->rawSql;exit;
            return $query->asArray()->all();
        }
        //  echo "hi";exit;
        // echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

}
