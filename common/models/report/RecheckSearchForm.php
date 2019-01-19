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
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type'], 'string'],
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
                ->innerJoin('student_fee', 'student.id = student_fee.student_id')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere(['IN', 'application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]]);

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'transaction.type' => $this->type,
            'student.regional_code' => $this->regional_code,
        ]);        
        
        if (!empty($this->type) || !empty($this->group_by_payment)) {
            $selectParams[] = 'transaction.type AS payee_bank';
            $query->innerJoin('transaction', 'transaction.student_id = student.id');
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
