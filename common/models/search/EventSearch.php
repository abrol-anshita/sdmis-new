<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\MstEvent;
use yii\data\ActiveDataProvider;

/**
 * Description of EventSearch
 *
 * 
 */
class EventSearch extends Model
{
    public $name;
    public $status;
    public $type;
    public $start_date;
    public $end_date;
    
    public function rules()
    {
        return [
            ['status', 'integer'],
            ['name', 'string'],
            ['type', 'string'],
            [['created_on','start_date', 'end_date'], 'safe']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','start_date', 'end_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'start_date'  => 'cleanEncodeUTF8',
                        'end_date'  => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'start_date'  => 'cleanEncodeUTF8',
                        'end_date'  => 'cleanEncodeUTF8'
                    ]
                ]
            ]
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
        $query = MstEvent::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'is_active' => $this->status
        ]);
        $query->andFilterWhere(['like', 'mst_event.name', $this->name]);
        $query->andFilterWhere(['mst_event.type' => $this->type]);

        if(!empty($this->start_date)){
            $startDate = date("Y-m-d", strtotime($this->start_date));
            $query->andWhere('mst_event.start_date >= :startDate', [':startDate' => $startDate]);
        }
        
        if(!empty($this->end_date)){
            $endDate = date("Y-m-d", strtotime($this->end_date));
            $query->andWhere('mst_event.end_date <= :endDate', [':endDate' => $endDate]);
        }
        
        return $dataProvider;
    }
}
