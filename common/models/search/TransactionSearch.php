<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Transaction;
use common\models\TransactionRefund;

/**
 * Description of TransactionSearch
 *
 * @author Nitish Mallick
 */
class TransactionSearch extends Transaction
{   
    public $from_date;
    public $to_date;
    public $regional_code;
    public $reference_no;
    public $enrollment_no;
    public $email;


    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['student_id', 'created_on', 'modified_on', 'is_consumed', 'regional_code'], 'integer'],
            [['transaction_id', 'type', 'status', 'amount', 'response' ,'requested_data', 'is_processed', 'beanstalk_job_id', 'failed_msg', 'gateway_id', 'is_consumed'], 'safe'],
            [['from_date', 'to_date', 'reference_no', 'enrollment_no', 'email'], 'string']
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
                'attributes' => ['reference_no','enrollment_no','email','transaction_id','gateway_id','amount','from_date', 'to_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'reference_no' => 'cleanEncodeUTF8',
                        'enrollment_no'  => 'cleanEncodeUTF8',
                        'email'  => 'cleanEncodeUTF8',
                        'transaction_id'  => 'cleanEncodeUTF8',
                        'gateway_id'  => 'cleanEncodeUTF8',
                        'amount'  => 'cleanEncodeUTF8',
                        'from_date'  => 'cleanEncodeUTF8',
                        'to_date'  => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'reference_no' => 'cleanEncodeUTF8',
                        'enrollment_no'  => 'cleanEncodeUTF8',
                        'email'  => 'cleanEncodeUTF8',
                        'transaction_id'  => 'cleanEncodeUTF8',
                        'gateway_id'  => 'cleanEncodeUTF8',
                        'amount'  => 'cleanEncodeUTF8',
                        'from_date'  => 'cleanEncodeUTF8',
                        'to_date'  => 'cleanEncodeUTF8'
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
        $query = Transaction::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => ['attributes' => [
                    'transaction_id',
                    'gateway_id',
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
        if (!$this->validate()) {
            return $dataProvider;
        }
        $query->andFilterWhere([
            'student_id' => $this->student_id,
            'type' => $this->type,
            'status' => $this->status,
            'is_consumed' => $this->is_consumed
        ]);
        
        if(!empty($this->from_date)){
            $query->andWhere('transaction.created_on >=:fromDate', [':fromDate' => strtotime($this->from_date)]);
        }
        
        if(!empty($this->to_date)){
            $query->andWhere('transaction.created_on <=:toDate', [':toDate' => strtotime($this->to_date)]);
        }
        
        if(!empty($this->regional_code)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if(!empty($this->reference_no)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.reference_no =:referenceNo', [':referenceNo' => $this->reference_no]);
        }
        
        if(!empty($this->enrollment_no)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.enrollment_no =:enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        
        if(!empty($this->email)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.email =:email', [':email' => $this->email]);
        }
        
        $query->andFilterWhere(['like', 'transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'transaction.transaction_id', $this->transaction_id]);
        $query->andFilterWhere(['like', 'transaction.gateway_id', $this->gateway_id]);

        return $dataProvider;
    }
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function refundSearch($params)
    {
        $query = TransactionRefund::find();
        $query->innerJoin('transaction', 'transaction.id = transaction_refund.transaction_id');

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
            'transaction.student_id' => $this->student_id,
            'transaction.type' => $this->type,
            'transaction_refund.status' => $this->status,
            'transaction.is_consumed' => $this->is_consumed
        ]);
        
        if(!empty($this->from_date)){
            $query->andWhere('transaction_refund.created_on >=:fromDate', [':fromDate' => strtotime($this->from_date)]);
        }
        
        if(!empty($this->to_date)){
            $query->andWhere('transaction_refund.created_on <=:toDate', [':toDate' => strtotime($this->to_date)]);
        }
        
        if(!empty($this->regional_code)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if(!empty($this->reference_no)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.reference_no =:referenceNo', [':referenceNo' => $this->reference_no]);
        }
        
        if(!empty($this->enrollment_no)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.enrollment_no =:enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        
        if(!empty($this->email)){
            $query->innerJoin('student', 'student.id = transaction.student_id');
            $query->andWhere('student.email =:email', [':email' => $this->email]);
        }
        
        $query->andFilterWhere(['like', 'transaction.amount', $this->amount]);
        $query->andFilterWhere(['like', 'transaction.transaction_id', $this->transaction_id]);
        $query->andFilterWhere(['like', 'transaction.gateway_id', $this->gateway_id]);

        return $dataProvider;
    }
}
