<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\BulkTransaction;
/**
 * Description of BulkTransactionSearch
 *
 * @author HP
 */
class BulkTransactionSearch extends BulkTransaction
{

    public $from_date;
    public $to_date;
    public $is_consumed;
    public $createdBy;
    
    public function rules()
    {
        return [
            [['transaction_id', 'gateway_id', 'is_consumed'], 'safe'],
            [['type', 'bank_type', 'from_date', 'to_date', 'status'], 'string'],
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['transaction_id','gateway_id','from_date', 'to_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'gateway_id'  => 'cleanEncodeUTF8',
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'gateway_id'  => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'gateway_id'  => 'cleanEncodeUTF8',
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'gateway_id'  => 'cleanEncodeUTF8'                        
                    ]
                ]
            ]
        ];
    }
    
    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = BulkTransaction::find();
        $dataProvider = new ActiveDataProvider([
                        'query' => $query,
                        'sort' => [
                            'attributes' => [
                                'type',
                                'status'
                            ],
                        ],
                        'pagination' => [
                            'pageSize' => Yii::$app->params['paginationLimit']
                        ]
                    ]);
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'transaction_id' => $this->transaction_id,
            'gateway_id' => $this->gateway_id,
            'type' => $this->type,
            'status' => $this->status,
            'is_consumed' => $this->is_consumed
        ]);
        
        if (isset($this->from_date) && !empty($this->from_date)) {
            $query->andFilterWhere(['>=', 'bulk_transaction.created_on', strtotime(date('Y-m-d H:i:s', strtotime($this->from_date)))]);
        }
        if (isset($this->to_date) && !empty($this->to_date)) {
            $query->andFilterWhere(['<=', 'bulk_transaction.created_on', strtotime(date('Y-m-d H:i:s', strtotime($this->to_date)))]);
        }

        if ($this->createdBy) {
            $query->andFilterWhere(['bulk_transaction.created_by' => $this->createdBy]);
        }
        
        $query->andFilterWhere(['like', 'bulk_transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'bulk_transaction.transaction_id', $this->transaction_id]);
        $query->andFilterWhere(['like', 'bulk_transaction.gateway_id', $this->gateway_id]);
        
        return $dataProvider;
    }
}
