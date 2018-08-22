<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Transaction;
/**
 * Description of TransactionSearch
 *
 * @author Nitish Mallick
 */
class TransactionSearch extends Transaction
{   
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['student_id', 'created_on', 'modified_on'], 'integer'],
            [['transaction_id', 'type', 'status', 'amount', 'response' ,'requested_data', 'is_processed', 'beanstalk_job_id', 'failed_msg'], 'safe'],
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
        $query = Transaction::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => ['attributes' => [
                    'transaction_id',
                    'student_id',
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
            'student_id' => $this->student_id,
            'type' => $this->type,
            'status' => $this->status,
        ]);
        $query->andFilterWhere(['like', 'transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'transaction.transaction_id', $this->transaction_id]);

        return $dataProvider;
    }
}
