<?php

namespace common\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentConnection;

class StudentConnectionSearch extends StudentConnection
{

    public $student_id;
    public $student_name;
    public $from_date;
    public $to_date;
    public $type;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_name','type',], 'string'],
            [['created_on', 'from_date', 'to_date'], 'safe'],
            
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
                'attributes' => ['student_name','from_date','to_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_name' => 'cleanEncodeUTF8',
                        'from_date' => 'cleanEncodeUTF8',
                        'to_date' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_name' => 'cleanEncodeUTF8',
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
    public function search($params, $dataArr = false)
    {
        $query = StudentConnection::find();
            
        if ($dataArr) {
            $query->select(' student.name, '
                    . 'FROM_UNIXTIME(message_log.created_on) '
                    
            );
        }
    
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->innerJoin('student', 'student_connection.student_id = student.id');
        $query->innerJoin('message_log', 'student_connection.message_log_id = message_log.id');

        if (!empty($this->from_date)) {
            $fromDate = strtotime($this->from_date);
            $query->andWhere('message_log.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }

        if (!empty($this->to_date)) {
            $toDate = strtotime($this->to_date);
            $query->andWhere('message_log.created_on <= :toDate', [':toDate' => $toDate]);
        }

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            
            'type' => $this->type,
            'student_id' => $this->student_id,
           
        ]);

        $query->andFilterWhere(['like', 'student.name', $this->student_name]);

        if ($dataArr) {
            return $query->asArray()->all();
        }
        return $dataProvider;
    }
}