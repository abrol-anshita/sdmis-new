<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentSubject;

/**
 * FeesSearch represents the model behind the search form of `common\models\Fees`.
 */
class AllocatedAndUnEvaluatedSearch extends StudentSubject
{
    public $RCCode;
    public $AiCode;
    public $tma_medium_code;
    public $subjectCode;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['RCCode', 'AiCode','tma_medium_code', 'subjectCode'], 'integer']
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
    public function search($params)
    {
        $this->load($params);
        $selectParams = [
            new \yii\db\Expression('student.enrollment_no AS stuEnroll'),
            'student.regional_code AS RCCode', 
            'regional.name AS RCName',
            'student.name AS name', 
            'student_subject.subject_code AS subjectCode',
            'student.study_center_id AS AiCode',
            'study_center.name AS AiName',
            'subject.name subjectName',
            'student_subject.tma_medium_code',
            'medium.name mediumName',
            'student_subject.tma_allocation_status'
        ];
       $query = StudentSubject::find();
                $query->where('student_subject.tma_received = :isTmaReceived', [':isTmaReceived' => StudentSubject::TMA_UPLOADED_ONLINE]);
                $query->andWhere('student_subject.tma_allocation_status = :isTmaAllocated', [':isTmaAllocated' => StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED]);
                $query->andWhere('student_subject.tma_evaluation_status = :isTmaEvaluated', [':isTmaEvaluated' => StudentSubject::IS_TMA_EVALUATED_NO]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ], 
        ]);

        $query->innerJoin('student', 'student_subject.student_id = student.id');
        $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
        $query->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
        
        $query->groupBy(['student.enrollment_no','student_subject.subject_code','student_subject.tma_medium_code']);
        $query->orderBy(['RCCode' => SORT_ASC,
            'AiCode' => SORT_ASC,
            'stuEnroll' => SORT_ASC,
            'subjectCode' => SORT_ASC,
        ]);
        
        $query->select($selectParams);

        
        if (isset($this->RCCode) && !empty($this->RCCode)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->RCCode]);
        }
        if(isset($this->AiCode) && !empty($this->AiCode)){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->AiCode]);
        }

        if (isset($this->subjectCode) && !empty($this->subjectCode)) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $this->subject_code]);
        }
        if(isset($this->tma_medium_code) && !empty($this->tma_medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->tma_medium_code]);
        }
        //  echo "hi";exit;
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }
}
