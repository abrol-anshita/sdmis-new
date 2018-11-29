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
    public $from_date;
    public $to_date;
    public $disablity;
    public $gender;
    public $social_category;
    public $account_head;
    public $type;
    public $group_by_month;
    public $group_by_course;
    public $group_by_regional;
    public $group_by_payment;
    public $group_by_account_head;
    public $group_by_gender;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['from_date', 'to_date', 'gender', 'account_head', 'type'], 'string'],
            [['stream_code', 'block_code', 'course_code', 'regional_code', 'group_by_regional', 'disablity', 'social_category', 'group_by_month', 'group_by_course', 'group_by_payment', 'group_by_account_head', 'group_by_gender'], 'integer'],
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
            'student.stream_code', 'student.block_code', 'student.course_code', 'student.gender', 'student.social_class_id',
            'transaction.type AS payee_bank',
            'student_fee.module AS account_head',
            new \yii\db\Expression("SUM(transaction.amount) AS amount")
        ];

        $query = \common\models\Student::find()
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('transaction', 'transaction.student_id = student.id')
                ->where("transaction.status = 'PAID'");

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'student.course_code' => $this->course_code,
            'student.stream_code' => $this->stream_code,
            'transaction.type' => $this->type,
            'student_fee.module' => $this->account_head,
            'student.regional_code' => $this->regional_code,
            'student.gender' => $this->gender,
            'student.social_class_id' => $this->social_category
        ]);

        if (!empty($this->disablity)) {
            $query->andWhere("student.disablity_id IS NOT NULL");
        }
        //is_toc
        if (Yii::$app->user->hasMakerRole()) {
            $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
        }

        if (!empty($this->from_date)) {
            $query->andWhere('transaction.modified_on >= :fromTimestamp', [':fromTimestamp' => strtotime($this->from_date)]);
        }

        if (!empty($this->to_date)) {
            $query->andWhere('transaction.modified_on <= :toTimestamp', [':toTimestamp' => strtotime($this->to_date)]);
        }

        $groupBy = $orderBy = [];
        if (!empty($this->group_by_month)) {
            $selectParams[] = new \yii\db\Expression("MONTHNAME(CONVERT_TZ(FROM_UNIXTIME(transaction.modified_on),'+00:00','+05:30')) AS month");
            $groupBy[] = new \yii\db\Expression("MONTHNAME(CONVERT_TZ(FROM_UNIXTIME(transaction.modified_on),'+00:00','+05:30'))");
            $orderBy['transaction.modified_on'] = SORT_ASC;
        }

        if (!empty($this->group_by_course)) {
            $groupBy[] = 'course_code';
        }

        if (!empty($this->regional_code) || !empty($this->group_by_regional)) {
            $selectParams[] = 'regional.name AS regionalName';
            $orderBy['student.regional_code'] = SORT_ASC;
            $query->innerJoin('regional', 'regional.code = student.regional_code');
        }
        
        if (!empty($this->group_by_regional)) {
            $groupBy[] = 'student.regional_code';
        }
        
        if (!empty($this->group_by_payment)) {
            $groupBy[] = 'transaction.type';
        }
        
        if (!empty($this->group_by_account_head)) {
          //  $groupBy[] = 'student_fee.module';
        }
        
        if (!empty($this->group_by_gender)) {
            $groupBy[] = 'student.gender';
        }
        
        if(!empty($orderBy)) {
            $query->orderBy($orderBy);
        }

       return $query->select($selectParams)
                        ->groupBy($groupBy)
                        ->asArray()
                        ->all();
    }

    public static function accountHeadArr($key = NULL)
    {
        $list = [
            \common\models\StudentFee::MODULE_REGISTRATION => 'Registration',
            \common\models\StudentFee::MODULE_EXAM_FEE => 'Exams',
            \common\models\StudentFee::MODULE_E_SERVICES => 'Eservices'
        ];

        return !empty($key) ? $list[$key] : $list;
    }

}
