<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\StudentSubject;
use common\models\SubjectExpertDetail;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentResultSearch
 *
 * @author  Hp
 */
class TmaReAllocationSearch extends Student
{
    public $regional_code;
    public $study_center_id;
    public $tma_medium_code;
    public $subject_code;
    public $tma_allocation_status = StudentSubject::IS_TMA_ALLOCATED_NO;
    public $academicYearCode;
    public $blockCode;

    public $rc_level;

    const TMA_ALLOCATION_STATUS_NO_SELECTION = 2;
    const RC_LEVEL = 1;
    const AI_LEVEL = 0;
    const SUBJECT_MEDIUM_LEVEL = 2;
    const MEDIUM_LEVEL = 3;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
           [['tma_medium_code','regional_code', 'study_center_id','subject_code', 'rc_level','tma_allocation_status','academicYearCode','blockCode'], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    
    
    public function reAllocationSearch($params)
    {
       // print_r($params);
        $this->load($params);
        $selectParams = [
            'student_subject.subject_code',
           // 'student.study_center_id',
            'subject.name subjectName',
            'student_subject.tma_medium_code',
            'medium.name mediumName',
            new \yii\db\Expression('COUNT(student.enrollment_no) AS TotStudents'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 1 Then student_subject.student_id End) TotAllocatedSubjects'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 0 OR student_subject.tma_allocation_status IS NULL Then student_subject.student_id End) TotUnAllocatedSubjects'),
            new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 0 OR student_subject.tma_evaluation_status IS NULL THEN student_subject.student_id END) TotAllocated_UnEvaluatedSubjects"),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 1 And student_subject.tma_evaluation_status = 1 Then student_subject.student_id End) TotEvaluatedSubjects')
            
        ];
       $query = Student::find();
                $query->where(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]]);
                // $query->andWhere('student_subject.tma_allocation_status = :isTmaAllocated', [':isTmaAllocated' => StudentSubject::IS_TMA_ALLOCATED_NO]);
                $query->andWhere(['IN', 'student_subject.tma_evaluation_status', [StudentSubject::TMA_EVALUATION_STATUS_PENDING, NULL]]);
                //$query->andWhere('student_subject_tma_log.student_id = student.id');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ], 
        ]);

        $query->innerJoin('student_subject', 'student_subject.student_id = student.id');
        $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
        $query->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        //$query->innerJoin('student_subject_tma_log', 'student_subject.subject_code = student_subject_tma_log.subject_code and student_subject.student_id = student_subject_tma_log.student_id');
        if(!empty($this->rc_level) && ($this->rc_level == self::SUBJECT_MEDIUM_LEVEL || $this->rc_level == self::MEDIUM_LEVEL)){
            // subject and medium wise level
            $query->groupBy(['student_subject.subject_code','student_subject.tma_medium_code']);
        }else if(!empty($this->rc_level) && $this->rc_level == self::RC_LEVEL){
            // rc level 
            $selectParams[] =  'student.regional_code';
            $selectParams[] = 'regional.name AS RCName';
            $query->groupBy(['student.regional_code','student_subject.subject_code','student_subject.tma_medium_code']);
        } else {
            // ai level
            $selectParams[] =  'student.regional_code';
            $selectParams[] = 'regional.name AS RCName';
            $selectParams[] =  'student.study_center_id';
            $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
            $query->groupBy(['student.regional_code','student.study_center_id','student_subject.subject_code','student_subject.tma_medium_code']);
        }
        $query->select($selectParams);

        
        if (isset($this->regional_code) && !empty($this->regional_code)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if(isset($this->study_center_id) && !empty($this->study_center_id)){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }

        if (isset($this->subject_code) && !empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $this->subject_code]);
        }
        if(isset($this->tma_medium_code) && !empty($this->tma_medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->tma_medium_code]);
        } 

        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        $query->andWhere('student_subject.tma_upload_date >= :tmaUploadDate', [':tmaUploadDate' => $blockData['tmaStartDate']]);
        
        // if(isset($this->tma_allocation_status) && in_array($this->tma_allocation_status, ['0', '1']) ){
        //     $query->andWhere('student_subject.tma_allocation_status = :isTmaAllocated', [':isTmaAllocated' => $this->tma_allocation_status]);
        // }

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
        
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

    public function search($params)
    {
       // print_r($params);
        $this->load($params);
        $selectParams = [
            new \yii\db\Expression('COUNT(CASE When student_subject.tma_allocation_status = 0 OR student_subject.tma_allocation_status IS NULL Then student_subject.student_id End) TotUnAllocatedSubjects'),
            new \yii\db\Expression("COUNT(CASE WHEN student_subject.tma_allocation_status = 1 AND student_subject.tma_evaluation_status = 0 OR student_subject.tma_evaluation_status IS NULL THEN student_subject.student_id END) TotAllocated_UnEvaluatedSubjects"),
        ];
       $query = Student::find();
                $query ->where(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]]);
                $query ->andWhere(['IN', 'student_subject.tma_evaluation_status', [StudentSubject::IS_TMA_EVALUATED_NO, NULL]]);

        $query->innerJoin('student_subject', 'student_subject.student_id = student.id');
        $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
        $query->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
        $query->innerJoin('student_subject_tma_log', 'student_subject.subject_code = student_subject_tma_log.subject_code and student_subject.student_id = student_subject_tma_log.student_id');
        
        // for AI level
        if(isset($params['studyCentre']) && !empty($params['studyCentre'])){
            $selectParams[] =  'student.study_center_id';
            $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
        }
        // for rc level
        if (isset($params['regionalCenterCode']) && !empty($params['regionalCenterCode'])) {
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->groupBy(['student.regional_code','student_subject.subject_code','student_subject.tma_medium_code']);
        }
        // for subject and medium wise level
        if (empty($params['regionalCenterCode'])) {
            $query->groupBy(['student_subject.subject_code','student_subject.tma_medium_code']);
        }
        $query->select($selectParams);
        
        if (isset($params['regionalCenterCode']) && !empty($params['regionalCenterCode'])) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $params['regionalCenterCode']]);
        }
        if(isset($params['studyCentre']) && !empty($params['studyCentre'])){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCentre']]);
        }

        if (isset($params['subjectCode']) && !empty($params['subjectCode'])) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if(isset($params['mediumCode']) && !empty($params['mediumCode'])){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        //$query->andWhere('student.academic_year_code < :academicYearLessThan', [':academicYearLessThan' => \common\models\AcademicYear::ACADEMIC_YEAR_2024]);
        
        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        $query->andWhere('student_subject_tma_log.academic_year_code =:academicYearCode', [':academicYearCode' => $blockData['academicYearCode']]);
        $query->andWhere('student_subject_tma_log.block_code =:blockCode', [':blockCode' => $blockData['blockCode']]);
        
        //echo $query->createCommand()->rawSql;exit;
        return $query->asArray()->one();
    }

}
