<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models\search;

use Yii;
use yii\data\ActiveDataProvider;
/**
 * Description of ResultBasketSearch
 *
 * @author Pawan
 */
class ResultBasketSearch extends \yii\base\Model
{
    public $enrollment;
    public $search;
    public $result_stats_id;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['result_stats_id'], 'integer'],
            [['enrollment', 'search'], 'string']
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
        $query = \common\models\ResultBasket::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'result_stats_id' => $this->result_stats_id,
            'olroll' => $this->enrollment
        ]);

        $query->andFilterWhere(['or',
            ['like', 'result_basket.name', $this->search],
            ['like', 'result_basket.fname', $this->search],
            ['like', 'result_basket.mname', $this->search]
        ]);

        return $dataProvider;
    }

}
