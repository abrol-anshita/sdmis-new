<?php

namespace common\models\report;

use Yii;
/**
 * Description of RecheckSearchForm
 *
 * @author Amit Handa
 */
class RecheckSearchForm extends \yii\base\Model
{

    public $regional_code;
    public $type;
    public $group_by_payment;
    public $from_date;
    public $to_date;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type', 'from_date', 'to_date'], 'string'],
            [['regional_code', 'group_by_payment'], 'integer'],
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
        $selectParams = [
            'student.stream_code', 'student.block_code',
            new \yii\db\Expression("(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN 'RECHECK_FEE' END) feeType"),
            new \yii\db\Expression("COUNT(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN student_fee.student_id END) totalStudent"),
            new \yii\db\Expression("SUM(CASE WHEN student_fee.module = 'RECHECK_FEE' THEN total_fee END) amount"),
        ];

        $query = \common\models\Student::find()
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('transaction', 'transaction.student_id = student_fee.student_id AND student_fee.id = transaction.student_fees_id')
                ->where("transaction.status = 'PAID'")
                ->andWhere('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere('student_fee.status = :status', [':status' => \common\models\StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'student.application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->andWhere('student_fee.module = :module', [':module' => \common\models\StudentFee::MODULE_RECHECK_FEE]);

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'transaction.type' => $this->type,
            'student.regional_code' => $this->regional_code,
        ]);        
        
        if (!empty($this->type) || !empty($this->group_by_payment)) {
            $selectParams[] = 'transaction.type AS payee_bank';
        }
        
        $groupBy = $orderBy = [];
        if (!empty($this->regional_code) || !empty($this->group_by_regional)) {
            $selectParams[] = 'regional.name AS regionalName';
            $orderBy['student.regional_code'] = SORT_ASC;
            $query->innerJoin('regional', 'regional.code = student.regional_code');
        }
        
        if (!empty($this->group_by_payment)) {
            $groupBy[] = 'transaction.type';
        }
        
        if (!empty($this->from_date) && !empty($this->to_date)) {
            $fromDate = date('Y-m-d', strtotime($this->from_date));
            $toDate = date('Y-m-d', strtotime($this->to_date));
            $query->andWhere("DATE(FROM_UNIXTIME(transaction.`created_on`)) BETWEEN '{$fromDate}' AND '{$toDate}'");
        }

        if (!empty($this->from_date) && empty($this->to_date)) {
            $query->andWhere('transaction.created_on >= :fromTimestamp', [':fromTimestamp' => strtotime($this->from_date)]);
        }
        
        if (empty($this->from_date) && !empty($this->to_date)) {
            $query->andWhere('transaction.created_on <= :toTimestamp', [':toTimestamp' => strtotime($this->to_date)]);
        }
        
        if(empty($groupBy)) {
            $groupBy = ['student.stream_code', 'student.block_code'];
        }
        
        if(!empty($orderBy)) {
            $query->orderBy($orderBy);
        }
        
        $query->select($selectParams)->groupBy($groupBy);
        return $query->asArray()
                        ->all();
    }

}
