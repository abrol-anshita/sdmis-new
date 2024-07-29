<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Transaction;
use common\models\CscRefundTransaction;
/**
 * Description of AcademicYearSearch
 *
 * @author Azam
 */
class RefundSummarySearch extends Model
{  
    public $transaction_id;
    public $gateway_id;
    public $refund_date;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['transaction_id', 'gateway_id', 'refund_date'], 'string'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['transaction_id', 'gateway_id','refund_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'transaction_id' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'refund_date' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'transaction_id' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'refund_date' => 'cleanEncodeUTF8',
                    ]
                ]
            ]
        ];
    }
    
    public function search($params)
    {
        $query = Transaction::find()
                ->where('transaction.is_consumed = :isConsumed', [':isConsumed' => Transaction::IS_CONSUMED_REFUND])
                ->andwhere('transaction.type = :type', [':type' => Transaction::PAYMENT_TYPE_CSC]);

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
        
        $query->orderBy(['id' => SORT_DESC]);
        $query->andFilterWhere([
            'transaction.transaction_id' => $this->transaction_id,
            'transaction.gateway_id' => $this->gateway_id,
        ]);
        
        if(!empty($this->refund_date)){
            $query->andFilterWhere(['like', 'transaction.refund_date', date('Y-m-d', strtotime($this->refund_date))]);
        }
        
        return $dataProvider;
    }
    
    public function searchOtherTransaction($params)
    {
        $query = CscRefundTransaction::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query->orderBy(['id' => SORT_DESC]);
        $query->andFilterWhere([
            'csc_refund_transaction.transaction_id' => $this->transaction_id,
            'csc_refund_transaction.gateway_id' => $this->gateway_id,
        ]);
        
        $query->andFilterWhere(['like', 'csc_refund_transaction.created_on', strtotime($this->refund_date)]);

        return $dataProvider;
    }
    
    
}
