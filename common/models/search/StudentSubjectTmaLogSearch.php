<?php

namespace common\models\search;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentSubjectTmaLog;

class StudentSubjectTmaLogSearch extends StudentSubjectTmaLog
{

    public $student_id;
    public $from_date;
    public $to_date;
    public $subject_code;
    public $status;
    public $name;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id','subject_code','status'], 'integer'],
            [['created_on', 'from_date', 'to_date',], 'safe'],
            [['name'], 'string'],
            
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','from_date','to_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'from_date' => 'cleanEncodeUTF8',
                        'to_date' => 'cleanEncodeUTF8'
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'from_date' => 'cleanEncodeUTF8',
                        'to_date' => 'cleanEncodeUTF8'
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
        $query = StudentSubjectTmaLog::find()
        ->where('student_subject_tma_log.status = :status', [':status' => \common\models\StudentSubjectTmaLog::TMA_UPLOAD]);
    
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
            'attributes' => [
                'created_on',
            ],
            'defaultOrder' => [ 'created_on' => SORT_DESC ],
            ]
        ]);

        $this->load($params);

        $query->innerJoin('student', 'student_subject_tma_log.student_id = student.id');
        $query->innerJoin('subject', 'student_subject_tma_log.subject_code = subject.code');
        
        if (!empty($this->from_date)) {
            $fromDate = strtotime($this->from_date);
            $query->andWhere('student_subject_tma_log.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }

        if (!empty($this->to_date)) {
            $toDate = strtotime($this->to_date);
            $query->andWhere('student_subject_tma_log.created_on <= :toDate', [':toDate' => $toDate]);
        }
        
        // grid filtering conditions
        $query->andFilterWhere([
            
            // 'student_id' => $this->student_id,
            'subject_code' => $this->subject_code,
        ]);

        $query->andFilterWhere(['like', 'student.name', $this->name]);
        
        return $dataProvider;
    }
}