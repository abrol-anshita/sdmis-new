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
class TmaReAllocationSearch extends Model
{
   public $TotStudents;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [[''], 'string'],
            [['regional_code','TotStudents'], 'integer']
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
        $selectParams = [
            'student.regional_code', 
            'regional.name AS RCName',
            // 'study_center.name AS ai_name',
            'student.study_center_id',
            new \yii\db\Expression('COUNT(DISTINCT student.enrollment_no) AS TotStudents'),
            new \yii\db\Expression('COUNT( student_subject.subject_code ) AS TotSubjects'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 1 Then student_subject.student_id End) TotAllocatedSubjects'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 0 Then student_subject.student_id End) TotUnAllocatedSubjects'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 1 And student_subject.tma_evaluation_status = 1 Then student_subject.student_id End) TotEvaluatedSubjects'),
            new \yii\db\Expression('COUNT(Case When student_subject.tma_allocation_status = 1 And student_subject.tma_evaluation_status = 0 Then student_subject.student_id End) TotAllocated_UnEvaluatedSubjects')
        ];
       $query = Student::find();
                $query->where('student_subject.tma_received = :isTmaReceived', [':isTmaReceived' => StudentSubject::TMA_UPLOADED_ONLINE]);
                $query->innerJoin('student_subject', 'student_subject.student_id = student.id');
                $query->innerJoin('regional', 'regional.code = student.regional_code');
                $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
                // $query->groupBy('student.regional_code', 'regional.name','student.study_center_id','study_center.name');
                $query->groupBy('student.regional_code');
                $query->select($selectParams);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ], 
            
        ]);

        $this->load($params);

        //  echo "hi";exit;
    //    echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

}
