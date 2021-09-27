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
    
    public function rules()
    {
        return [
            ['status', 'integer'],
            ['name', 'string'],
            ['type', 'string']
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
        
        $query->andFilterWhere([
            'is_active' => $this->status
        ]);
        $query->andFilterWhere(['like', 'mst_event.name', $this->name]);
        $query->andFilterWhere(['mst_event.type' => $this->type]);
        
        return $dataProvider;
    }
}
