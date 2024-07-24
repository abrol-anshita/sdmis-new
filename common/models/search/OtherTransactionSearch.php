<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OtherTransaction;
use common\models\OtherTransactionRefund;
/**
 * Description of TransactionSearch
 *
 * @author Nitish Mallick
 */
class OtherTransactionSearch extends OtherTransaction
{   

    public $from_date;
    public $to_date;

    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['reference_id', 'created_on', 'modified_on', 'is_consumed'], 'integer'],
            [['transaction_id', 'type', 'status', 'amount', 'response' ,'requested_data', 'is_processed', 'beanstalk_job_id', 'failed_msg'], 'safe'],
            [['from_date', 'to_date'], 'string']
        ];
    }
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['transaction_id','amount']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'amount'  => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'transaction_id'  => 'cleanEncodeUTF8',                       
                        'amount'  => 'cleanEncodeUTF8'                        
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
        $query = OtherTransaction::find();
                // ->where('status != :isCreated', [':isCreated' => OtherTransaction::TYPE_STATUS_FOR_CREATED]);
                
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'transaction_id','reference_id','type','status','amount','is_processed','failed_msg', 'created_on'
                    
                ],
                'defaultOrder' => ['created_on' => SORT_DESC],

            ]
        ]);
        
        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }
        $query->andFilterWhere([
            'reference_id' => $this->reference_id,
            'type' => $this->type,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'other_transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'other_transaction.transaction_id', $this->transaction_id]);
        $query->andFilterWhere(['is_consumed' => $this->is_consumed]);

        // echo $query->createCommand()->getRawSql();die;
        
        return $dataProvider;
    }

    public function aiSearch($params)
    {
        $query = OtherTransaction::find()
                
                ->where('reference_id = :studyCenterId', [':studyCenterId' => $this->reference_id]);
                
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => ['attributes' => [
                    'transaction_id',
                    'reference_id',
                    'type',
                    'status',
                    'amount',
                    'is_processed',
                    'failed_msg',
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
            ]
        ]);
        //print_r($this);die;
        $this->load($params);
        
        $query->andFilterWhere([
            'reference_id' => $this->reference_id,
            'type' => $this->type,
            'status' => $this->status,
        ]);

        if(!empty($this->from_date)){
            $query->andWhere('other_transaction.created_on >=:fromDate', [':fromDate' => strtotime($this->from_date)]);
        }
        
        if(!empty($this->to_date)){
            $query->andWhere('other_transaction.created_on <=:toDate', [':toDate' => strtotime($this->to_date)]);
        }

        $query->andFilterWhere(['like', 'other_transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'other_transaction.transaction_id', $this->transaction_id]);
        //echo $query->createCommand()->getRawSql(); die;
        return $dataProvider;
    }

    public function refundSearch($params)
    {
        $query = OtherTransactionRefund::find();
        $query->innerJoin('other_transaction', 'other_transaction.id = other_transaction_refund.other_transaction_id');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            // 'transaction.student_id' => $this->student_id,
            'other_transaction.type' => $this->type,
            'other_transaction_refund.status' => $this->status,
            'other_transaction.is_consumed' => $this->is_consumed
        ]);
        
        if(!empty($this->from_date)){
            $query->andWhere('other_transaction_refund.created_on >=:fromDate', [':fromDate' => strtotime($this->from_date)]);
        }
        
        if(!empty($this->to_date)){
            $query->andWhere('other_transaction_refund.created_on <=:toDate', [':toDate' => strtotime($this->to_date)]);
        }
        
        $query->andFilterWhere(['like', 'other_transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'other_transaction.other_transaction_id', $this->transaction_id]);
        $query->andFilterWhere(['like', 'other_transaction.gateway_id', $this->gateway_id]);

        return $dataProvider;
    }
}
