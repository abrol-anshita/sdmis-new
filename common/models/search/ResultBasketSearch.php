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
    public $result_stats_id;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['result_stats_id'], 'integer', 'required'],
            [['enrollment'], 'string']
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
        $query = \common\models\ResultBasket::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'RESULT_STATS_ID' => $this->result_stats_id
        ]);
        
       $query->andFilterWhere(['like', 'OLROLL', $this->enrollment]);

        return $dataProvider;
    }

}
