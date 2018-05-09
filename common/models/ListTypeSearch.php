<?php


namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ListType;
/**
 * Description of ListTypeSearch
 *
 * @author Pawan Kumar
 */
class ListTypeSearch extends ListType
{
    public $search;
    public $type;
    
    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['search', 'type'], 'string'],
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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
        $query = ListType::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $query->andFilterWhere(['like', 'list_type.name', $this->search]);;
        $query->orderBy(['created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
