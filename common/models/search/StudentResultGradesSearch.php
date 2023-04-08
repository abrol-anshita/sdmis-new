<?php

namespace common\models\search;

use Yii;
use common\models\StudentResult;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentResultGradesSearch
 *
 * @author  Jaspreet
 */
class StudentResultGradesSearch extends \common\models\StudentResult
{

    
    public $reference_no;
    public $enrollment_no;
    public $regional_code;
    public $study_center_id;
    public $academic_year_code;
    public $name;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'reference_no', 'enrollment_no', ], 'string'],
            [['regional_code', 'study_center_id','academic_year_code',], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    
    public function search($params, $isArray = false)
    {
        
        $this->load($params);
        $selectParams = [
            new \yii\db\Expression('DISTINCT student.regional_code' ),
            'regional.name rcName',
            'student.enrollment_no',
            'study_center.code ai_code',
            'student.course_code', 
            'student.guid',
            'student.name stuName',
            new \yii\db\Expression('CASE WHEN student.course_code = 11 THEN "Level A" WHEN student.course_code = 21 THEN "Level B" WHEN student.course_code = 31 THEN "Level C" END course' ),
            
            new \yii\db\Expression("GROUP_CONCAT(student_result.subject_code, '-', subject.name, ' : ',
                CASE WHEN student_result.grade = 1 THEN 'Grade A' 
                WHEN student_result.grade = 2 THEN 'Grade B' 
                WHEN student_result.grade = 3 THEN 'Grade C' 
                WHEN student_result.grade = 4 THEN 'Grade D' 
                WHEN student_result.grade = 5 THEN 'Grade E' 
                WHEN student_result.grade = 6 THEN 'Grade F' 
                WHEN student_result.grade = 7 THEN 'Grade G' END, '\t' ) subjects_grade "
            ),
            
        ];

        $query = StudentResult::find();
        $query->select($selectParams);
        $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_5CODE]);
        $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);

        $query->innerJoin('student', 'student.id = student_result.student_id');
        $query->innerJoin('subject', 'subject.code = student_result.subject_code');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        $query->innerJoin('study_center', 'study_center.id = student.study_center_id');
        
        $query->groupBy(['student.enrollment_no']);
        $query->orderBy([
            'student.course_code' => SORT_ASC,
        ]);
        
        if (isset($this->academic_year_code) && !empty($this->academic_year_code)) {
            $query->andWhere('student.academic_year_code =:academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }else{
            $query->andWhere('student.academic_year_code =:academicYearCode', [':academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE)]);
        }

        if (isset($this->regional_code) && !empty($this->regional_code)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if(isset($this->study_center_id) && !empty($this->study_center_id)){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if(isset($this->name) && !empty($this->name)){
            $query->andWhere('student.name =:studentName', [':studentName' => $this->name]);
        }
        if(isset($this->reference_no) && !empty($this->reference_no)){
            $query->andWhere('student.reference_no =:referanceNo', [':referanceNo' => $this->reference_no]);
        }
        if(isset($this->enrollment_no) && !empty($this->enrollment_no)){
            $query->andWhere('student.enrollment_no =:enrollNo', [':enrollNo' => $this->enrollment_no]);
        }
        
        if (isset($isArray)&& !empty($isArray)) {
            return $query->asArray()->all();
        }
        
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
        
    }

}
