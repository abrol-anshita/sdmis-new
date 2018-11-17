<?php

namespace common\models\report;

use Yii;
/**
 * Description of AccountSearchForm
 *
 * @author Pawan
 */
class AccountSearchForm extends \yii\base\Model
{

    public $regional_code;
    public $course_code;
    public $stream_code;
    public $block_code;
    public $from_date;
    public $to_date;
    public $type;
    public $module;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['from_date', 'to_date'], 'required'],
            [['type', 'module', 'from_date', 'to_date'], 'string'],
            [['stream_code', 'block_code', 'course_code', 'regional_code'], 'integer'],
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

        $query = \common\models\Student::find()
                ->select([
                    'regional.name AS regionalName',
                    'student.stream_code', 'student.block_code', 'student.course_code',
                    'transaction.type AS payee_bank',
                    'student_fee.module AS account_head',
                   // new \yii\db\Expression("MONTHNAME(FROM_UNIXTIME(transaction.modified_on)) AS month"),
                    new \yii\db\Expression("MONTHNAME(CONVERT_TZ(FROM_UNIXTIME(transaction.modified_on),'+00:00','+05:30')) AS month"),
                    new \yii\db\Expression("SUM(transaction.amount) AS amount")
                ])
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('transaction', 'transaction.student_id = student.id')
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->where("transaction.status = 'PAID'");

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'student.block_code' => $this->block_code,
            'student.course_code' => $this->course_code,
            'student.stream_code' => $this->stream_code,
            'transaction.type' => $this->type,
            'student_fee.module' => $this->module,
            'student.regional_code' => $this->regional_code
        ]);
        
        if(Yii::$app->user->hasMakerRole()) {
           $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
        }
        
        
        if ( !empty($this->from_date)) {
            $query->andWhere('transaction.modified_on >= :fromTimestamp', [':fromTimestamp' => strtotime($this->from_date)]);
        }
        else {
            $this->from_date = date('d-m-Y', strtotime("-1 months", time()));
            $query->andWhere('transaction.modified_on >= :fromTimestamp', [':fromTimestamp' => strtotime("-1 months", time())]);
        }

        if ( !empty($this->to_date)) {
            $query->andWhere('transaction.modified_on < :toTimestamp', [':toTimestamp' => strtotime($this->to_date)]);
        }
        else {
           $this->to_date = date('d-m-Y'); 
           $query->andWhere('transaction.modified_on < :toTimestamp', [':toTimestamp' => time()]);
        }

        $query->groupBy(['regional.name', 'student.stream_code', 'student.block_code', 'student.course_code', 'transaction.type', 'student_fee.module', new \yii\db\Expression("MONTHNAME(FROM_UNIXTIME(transaction.modified_on))")])
                ->orderBy("SUM(transaction.amount) DESC")
                ->asArray();
        
        //echo $query->createCommand()->rawSql; die;
        
        return $query->all();
    }

}
