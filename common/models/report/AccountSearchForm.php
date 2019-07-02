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
    
    const ADMISSION_FEE_STREAM_11 = 1;
    const ADMISSION_FEE_STREAM_12 = 2;
    const ADMISSION_FEE_STREAM_2 = 3;
    const ADMISSION_FEE_STREAM_3 = 4;
    const ADMISSION_FEE_STREAM_4 = 5;
    const EXAM_FEE_APR_MAY = 6;
    const EXAM_FEE_OCT_NOV= 7;
    const DUPLICAET_IDENTITY_FEE= 8;
    const DATA_CORRECTION_FEE= 9;
    const CHANGE_SUBJECT_FEE = 10;
    const CHANGE_STUDY_CENTER_FEE =11;
    const CHANGE_EXAM_CENTRE_FEE  = 12;
    const ACCREDITATION_FEE=13;
    const TOC_FEE =14;
    const TMA_FEE  = 15;
    const RE_EVALUATION_FEE =16;
    const RE_CHECKING_FEE = 17;
    const SHORT_FEE = 18;
    const ONDEMAND_BOOK_FEE = 19;
    const ESERVICE_FEE = 20;
    
    public $sep_account_head;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['from_date', 'to_date', 'gender', 'account_head', 'sep_account_head', 'type'], 'string'],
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
            new \yii\db\Expression("SUM(student_fee.total_fee) AS amount")
        ];

        $query = \common\models\Student::find()
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('transaction', 'transaction.student_id = student_fee.student_id AND student_fee.id = transaction.student_fees_id')
                ->where("transaction.status = 'PAID'")
                ->andWhere('student_fee.status = :status', [':status' => \common\models\StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'student.application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->andWhere('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID]);

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'student.course_code' => $this->course_code,
            'student.stream_code' => $this->stream_code,
            'transaction.type' => $this->type,
            'student.regional_code' => $this->regional_code,
            'student.gender' => $this->gender,
            'student.social_class_id' => $this->social_category
        ]);
        
        if($this->account_head == self::ADMISSION_FEE_STREAM_11) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockCode', [':blockCode' => \common\models\Block::BLOCK_1CODE]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_REGISTRATION]);
        }
        else if($this->account_head == self::ADMISSION_FEE_STREAM_12) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockCode', [':blockCode' => \common\models\Block::BLOCK_2CODE]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_REGISTRATION]);
        }
        else if($this->account_head == self::ADMISSION_FEE_STREAM_2) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_2CODE]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_REGISTRATION]);
        }
        else if($this->account_head == self::ADMISSION_FEE_STREAM_3) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_3CODE]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_REGISTRATION]);
        }
        else if($this->account_head == self::ADMISSION_FEE_STREAM_4) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_4CODE]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_REGISTRATION]);
        }
        else if($this->account_head == self::EXAM_FEE_APR_MAY) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_EXAM_FEE]);
        }
        else if($this->account_head == self::EXAM_FEE_OCT_NOV) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_EXAM_FEE]);
        }
        else if($this->account_head == self::TMA_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_TMA_FEE]);
        }
        else if($this->account_head == self::RE_CHECKING_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_RECHECK_FEE]);
        }
        else if($this->account_head == self::RE_EVALUATION_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_RE_APPEAR]);
        }
        else if($this->account_head == self::SHORT_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_SHORT_FEE]);
        }
        else if($this->account_head == self::ONDEMAND_BOOK_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_ONDEMAND_BOOK]);
        }
        else if($this->account_head == self::ESERVICE_FEE) {
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_E_SERVICES]);
        }
        

        if (!empty($this->disablity)) {
            $query->andWhere("student.disablity_id IS NOT NULL");
        }
        //is_toc
        if (Yii::$app->user->hasMakerRole()) {
            $query->andWhere(['IN', 'student.stream_code', [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE]]);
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

        $groupBy = $orderBy = [];
        if (!empty($this->group_by_month)) {
            $selectParams[] = new \yii\db\Expression("MONTHNAME(CONVERT_TZ(FROM_UNIXTIME(transaction.created_on),'+00:00','+05:30')) AS month");
            $groupBy[] = new \yii\db\Expression("MONTHNAME(CONVERT_TZ(FROM_UNIXTIME(transaction.created_on),'+00:00','+05:30'))");
            $orderBy['transaction.created_on'] = SORT_ASC;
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
           $groupBy[] = 'student_fee.module';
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
            \common\models\StudentFee::MODULE_E_SERVICES => 'Eservices',
            \common\models\StudentFee::MODULE_RECHECK_FEE => 'Recheck',
            \common\models\StudentFee::MODULE_SHORT_FEE => 'Short Fee',
            \common\models\StudentFee::MODULE_ONDEMAND_BOOK => 'On Demand Book',
            \common\models\StudentFee::MODULE_RE_APPEAR => 'Re appear',
            \common\models\StudentFee::MODULE_TMA_FEE => 'Tma'
        ];

        return !empty($key) ? $list[$key] : $list;
    }
    
    public static function accountHeadList($key = NULL)
    {
        $list = [
            self::ADMISSION_FEE_STREAM_11 => 'Admission Fee Stream-1 (Block-1)',
            self::ADMISSION_FEE_STREAM_12 => 'Admission Fee Stream-1 (Block-2)',
            self::ADMISSION_FEE_STREAM_2 => 'Admission Fee Stream-2',
            self::ADMISSION_FEE_STREAM_3 => 'Admission Fee Stream-3',
            self::ADMISSION_FEE_STREAM_4 => 'Admission Fee Stream-4',
            self::EXAM_FEE_APR_MAY => 'Examination Fee', //(April/May)
          //  self::EXAM_FEE_OCT_NOV=> 'Examination Fee (October/November)',
         //   self::DUPLICAET_IDENTITY_FEE=> 'Duplicate Identity Card Fee',
         //   self::DATA_CORRECTION_FEE=> 'Data Correction Fee',
         //   self::CHANGE_SUBJECT_FEE => 'Change of Subject/Additional Fee',
         //   self::CHANGE_STUDY_CENTER_FEE => 'Change of Study Centre Fee',
          //  self::CHANGE_EXAM_CENTRE_FEE  => 'Change of Exam Centre Fee',
           // self::ACCREDITATION_FEE=> 'Accreditation Proccessing Fee',
          //  self::TOC_FEE => 'TOC Fee',
            
            self::TMA_FEE => 'TMA Fee',
            self::RE_EVALUATION_FEE => 'Re-evaluation Fee',
            self::RE_CHECKING_FEE => 'Re-checking',
            self::SHORT_FEE => 'Short Fee',
            self::ONDEMAND_BOOK_FEE => 'On Demand Book',
            self::ESERVICE_FEE => 'Eservice'
        ];

        return !empty($key) ? $list[$key] : $list;
    }

}
