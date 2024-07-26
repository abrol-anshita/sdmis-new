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
    public $subjCode;
    public $stuEnroll;
    public $subject_expert_id;
    public $no_of_days;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['RCCode', 'AiCode','tma_medium_code', 'subjCode', 'stuEnroll', 'subject_expert_id','no_of_days'], 'integer']
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['stuEnroll']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'stuEnroll' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'stuEnroll' => 'cleanEncodeUTF8',
                    ]
                ]
            ]
        ];
    }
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
        
        $selectParams = [
            new \yii\db\Expression('student.enrollment_no AS stuEnroll'),
            'student_subject.student_id',
            'student.regional_code AS RCCode', 
            'regional.name AS RCName',
            'student.name AS name', 
            'student_subject.subject_code',
            'study_center.code AS AiCode',
            'study_center.name AS AiName',
            'subject.name subjectName',
            'student_subject.tma_medium_code',
            'medium.name mediumName',
            'student_subject.tma_allocated_date',
            'student_subject.subject_expert_id',
            'subject_expert.name AS subExpName'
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
            'sort' => [
                'attributes' => [
                    'name' => [
                        'asc' => ['name' => SORT_ASC],
                        'desc' => ['name' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    'AiCode' => [
                        'asc' => ['AiCode' => SORT_ASC],
                        'desc' => ['AiCode' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    'subjectName' => [
                        'asc' => ['subjectName' => SORT_ASC],
                        'desc' => ['subjectName' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    'mediumName' => [
                        'asc' => ['mediumName' => SORT_ASC],
                        'desc' => ['mediumName' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    'tma_allocated_date' => [
                        'asc' => ['tma_allocated_date' => SORT_ASC],
                        'desc' => ['tma_allocated_date' => SORT_DESC],
                        'default' => SORT_DESC
                    ],
                    'subExpName' => [
                        'asc' => ['subExpName' => SORT_ASC],
                        'desc' => ['subExpName' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    'RCCode'=> [
                        'asc' => ['RCCode' => SORT_ASC],
                        'desc' => ['RCCode' => SORT_DESC],
                        'default' => SORT_ASC
                    ],
                    
                ],
                
            ]
        ]);

        $query->innerJoin('student', 'student_subject.student_id = student.id');
        $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
        $query->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
        $query->innerJoin('subject_expert', 'student_subject.subject_expert_id = subject_expert.id');
        
        $query->groupBy(['student.enrollment_no','student_subject.subject_code','student_subject.tma_medium_code']);
        $query->orderBy(['RCCode' => SORT_ASC,
            'AiCode' => SORT_ASC,
            'stuEnroll' => SORT_ASC,
            'student_subject.subject_code' => SORT_ASC,
            'mediumName' => SORT_ASC,
            'student_subject.tma_allocated_date' => SORT_ASC,
            'subExpName' => SORT_ASC,
        ]);
        
        $query->select($selectParams);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }
        if (isset($this->RCCode) && !empty($this->RCCode)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->RCCode]);
        }
        if(isset($this->AiCode) && !empty($this->AiCode)){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->AiCode]);
        }

        if (isset($this->subjCode) && !empty($this->subjCode)) {
            $query->andWhere('student_subject.subject_code =:subjCode', [':subjCode' => $this->subjCode]);
        }
        if(isset($this->tma_medium_code) && !empty($this->tma_medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->tma_medium_code]);
        }

        if(isset($this->stuEnroll) && !empty($this->stuEnroll)){
            $query->andWhere('student.enrollment_no =:enrollmentNumber', [':enrollmentNumber' => $this->stuEnroll]);
        }

        if(isset($this->no_of_days) && !empty($this->no_of_days)){
                

            if(isset($this->no_of_days) && ($this->no_of_days == 1)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 10 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 2)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 20 DAY)');
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 10 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 3)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 30 DAY)');
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 20 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 4)){
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)');
               
            }

        }

        // if(isset($this->subExpName) && !empty($this->subExpName)){
        //     $query->andWhere('subject_expert.name =:name', [':name' => $this->subExpName]);
        // }
        //  echo "hi";exit;
        //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }

    public function export($params)
    {
        $this->load($params);
        $selectParams = [
            new \yii\db\Expression('CONCAT( student.regional_code , "-", regional.name ) AS RCName' ),
            new \yii\db\Expression('CONCAT( study_center.code , "-", study_center.name ) AS aiName' ),
            new \yii\db\Expression('student.enrollment_no AS stuEnroll'),
            'student.name AS name', 
            new \yii\db\Expression('CONCAT( student_subject.subject_code , "-", subject.name ) AS subjectName' ),
            'medium.name mediumName',
            'student_subject.tma_allocated_date',
            new \yii\db\Expression('DATEDIFF(CURDATE(), student_subject.tma_allocated_date) AS remaining_days '),
            new \yii\db\Expression('CONCAT( 
                subject_expert.name , 
                " - ", 
                CASE WHEN subject_expert.application_no IS NOT NULL THEN subject_expert.application_no ELSE "" END, 
                " - (" , 
                subjectExpertRegional.code , 
                "-", 
                subjectExpertRegional.name , ")" ,
                CASE WHEN subjectExpertStudyCenter.code IS NOT NULL THEN CONCAT( " - (" ,  subjectExpertStudyCenter.code , "-" , subjectExpertStudyCenter.name , ")" ) ELSE "" END  ) AS subExpName' ),
        ];

        $query = StudentSubject::find();
        $query->where('student_subject.tma_received = :isTmaReceived', [':isTmaReceived' => StudentSubject::TMA_UPLOADED_ONLINE]);
        $query->andWhere('student_subject.tma_allocation_status = :isTmaAllocated', [':isTmaAllocated' => StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED]);
        $query->andWhere('student_subject.tma_evaluation_status = :isTmaEvaluated', [':isTmaEvaluated' => StudentSubject::IS_TMA_EVALUATED_NO]);

        $query->innerJoin('student', 'student_subject.student_id = student.id');
        $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
        $query->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        $query->innerJoin('study_center', 'student.study_center_id = study_center.id');
        $query->innerJoin('subject_expert', 'student_subject.subject_expert_id = subject_expert.id');

        $query->leftJoin('regional as subjectExpertRegional', 'subjectExpertRegional.code = subject_expert.regional_code');
        $query->leftJoin('study_center as subjectExpertStudyCenter', 'subjectExpertStudyCenter.id = subject_expert.study_center_id');
        
        $query->groupBy(['student.enrollment_no','student_subject.subject_code','student_subject.tma_medium_code']);
        $query->orderBy([
            'student.regional_code' => SORT_ASC,
            'study_center.code' => SORT_ASC,
            'stuEnroll' => SORT_ASC,
            'student_subject.subject_code' => SORT_ASC,
            'mediumName' => SORT_ASC,
            'student_subject.tma_allocated_date' => SORT_ASC,
            'subject_expert.name' => SORT_ASC,
        ]);
        
        $query->select($selectParams);

        
        if (isset($this->RCCode) && !empty($this->RCCode)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->RCCode]);
        }
        if(isset($this->AiCode) && !empty($this->AiCode)){
            $query->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $this->AiCode]);
        }

        if (isset($this->subjCode) && !empty($this->subjCode)) {
            $query->andWhere('student_subject.subject_code =:subjCode', [':subjCode' => $this->subjCode]);
        }
        if(isset($this->tma_medium_code) && !empty($this->tma_medium_code)){
            $query->andWhere('student_subject.tma_medium_code =:mediumCode', [':mediumCode' => $this->tma_medium_code]);
        }

        if(isset($this->stuEnroll) && !empty($this->stuEnroll)){
            $query->andWhere('student.enrollment_no =:enrollmentNumber', [':enrollmentNumber' => $this->stuEnroll]);
        }

        if(isset($this->no_of_days) && !empty($this->no_of_days)){
                

            if(isset($this->no_of_days) && ($this->no_of_days == 1)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 10 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 2)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 20 DAY)');
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 10 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 3)){
                $query->andWhere('student_subject.tma_allocated_date > DATE_SUB(CURDATE(), INTERVAL 30 DAY)');
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 20 DAY)');
            }
            if(isset($this->no_of_days) && ($this->no_of_days == 4)){
                $query->andWhere('student_subject.tma_allocated_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)');
               
            }

        }

        //echo $query->createCommand()->rawSql;exit;
        return $query->asArray()->all();
    }
}
