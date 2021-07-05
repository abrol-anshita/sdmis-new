<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OtherTransaction;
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
            [['reference_id', 'created_on', 'modified_on'], 'integer'],
            [['transaction_id', 'type', 'status', 'amount', 'response' ,'requested_data', 'is_processed', 'beanstalk_job_id', 'failed_msg'], 'safe'],
            [['from_date', 'to_date'], 'string']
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
        $query = OtherTransaction::find()
                ->where('status != :isCreated', [':isCreated' => OtherTransaction::TYPE_STATUS_FOR_CREATED]);
                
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
        
        $this->load($params);
        
        $query->andFilterWhere([
            'reference_id' => $this->reference_id,
            'type' => $this->type,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'other_transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'other_transaction.transaction_id', $this->transaction_id]);
        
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
}
