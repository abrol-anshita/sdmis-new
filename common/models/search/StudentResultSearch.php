<?php


namespace common\models\search;

use Yii;
use common\models\Student;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentResultSearch
 *
 * @author  Anshita
 */
class StudentResultSearch extends  \common\models\Student
{
    public $enrollment;
    public $search;
    public $reference_no;
    public $enrollment_no;
    public $regional_code;
    public $study_center_id;
    public $academic_year_code;
    public $stream_code;
    public $course_code;
    public $name;
    public $father_name;
    public $mother_name;
    public $email;
    public $mobile_no;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'father_name', 'mother_name', 'email', 'reference_no', 'enrollment_no', 'mobile_no', 'enrollment_no'], 'string'],
            [['course_code', 'stream_code',  
                'regional_code', 'study_center_id', 
                'academic_year_code', 
                 'result_status'], 'integer']
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Student::find()
                ->select('student.id, student.guid, student.email, student.course_code,student.enrollment_no,student.reference_no,student.name,student.mobile_no,student.is_result ')->distinct()
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_5CODE])
                ;
        
        $query->innerJoin('student_result', 'student_result.student_id = student.id');
        
        if(isset($params['selectCols'])) {
           $query->select($params['selectCols']);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query
            ->andFilterWhere(['student.enrollment_no' => $this->enrollment_no])
            ->andFilterWhere(['student.reference_no' => $this->reference_no])
            ->andFilterWhere(['student.course_code' => $this->course_code])
            ->andFilterWhere(['like', 'student.name', $this->name])
            ->andFilterWhere(['student_result.academic_year_code' => $this->academic_year_code]);
           
        
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
            }
        }

          // Verifier Data Restrictions
        if ( Yii::$app->user->hasRcExaminationRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }
        
        if ( Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('student.regional_code IS NOT NULL');
        }
        
        if (Yii::$app->user->hasStudyCenterRole()) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $this->study_center_id]);
        }
       
     //  echo "hi";exit;
      // echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

}
