<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\RegionalCenter;

/**
 * Description of RegionalCenterSearch
 *
 * @author Pawan Kumar
 */
class RegionalCenterSearch extends RegionalCenter
{

    public $name;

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
            [['name'], 'string'],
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
        $query = RegionalCenter::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->andFilterWhere(['like', 'regional_center.name', $this->name]);
        $query->orderBy(['created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
