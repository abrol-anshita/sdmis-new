<?php

namespace common\models\report;

use Yii;
use common\models\Student;
use common\models\StudentFee;
use common\models\StudentRecheckSubject;
use common\models\AcademicYear;
use common\models\Stream;

/**
 * Description of PublicExamSearch
 *
 * @author Nitish Mallick
 */
class PublicExamSearch extends \yii\base\Model {

    public $regional_code;
    public $state_code;
    public $district_code;
    public $study_center_id;
    public $course_code;
    public $is_practical;
    public $sort;
    public $sort_type;
    public $subject_code;
    public $enrollment_no;
    public $from_date;
    public $to_date;
    public $academic_year_code;
    public $stream__block_code;
    public $exam_type;
    public $exam_date;
    public $block_code;
    public $stream_code;
    public $exam_from_date;
    public $exam_to_date;
    public $application_from_date;
    public $application_to_date;
    public $exam_year;
    public $exam_month;
    public $stream_block_code;
    public $recheck_type;

    const TYPE_EXAM_FEE = 1;
    const TYPE_TMA_FEE = 2;
    const TYPE_ADMISSION = 3;
    const TYPE_RECHECK_FEE = 4;
    const TYPE_REEVAL_FEE = 5;
    const TYPE_RECHECK_FEE_ON_DEMAND = 6;
    const TYPE_REEVAL_FEE_ON_DEMAND = 7;

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['state_code', 'district_code', 'course_code', 'regional_code', 'study_center_id', 'subject_code', 'is_practical',
            'academic_year_code', 'stream__block_code', 'exam_type', 'stream_code', 'exam_year', 'exam_month', 'stream_block_code', 'recheck_type'], 'integer'],
            [['sort', 'sort_type', 'enrollment_no', 'from_date', 'to_date', 'exam_date', 'block_code', 'exam_from_date', 
                'exam_to_date', 'application_from_date', 'application_to_date'], 'string']
        ];
    }

    public function searchRecheckRevalFee($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'regional.code AS region_code', 
            'regional.name AS region_name',
            'student.enrollment_no', 
            'subject.code AS subject_Code', 
            'subject.name AS subjectName',
            'student_subject_recheck.exam_date AS exam_date', 
            'student_subject_recheck.exam_block',
            'student_subject_recheck.exam_date AS examDate', 
            'student_subject_recheck.applied_date AS dateofapplication', 
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            'student_subject_recheck.exam_year'
        ];
        $this->load($params);
        
        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_subject_recheck', 'student_subject_recheck.student_id = student.id')
                ->innerJoin('subject', 'student_subject_recheck.subject_code = subject.code')
               // ->where('exam_year > 2021')
                ;
                

        if (empty($this->sort)) {
            $query->orderBy([
                'regional.code' => SORT_ASC,
                'exam_date' => SORT_ASC,
                'dateofapplication' => SORT_ASC,
                'subject.code' =>SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if (!empty($this->application_from_date)) {
            $query->andWhere('student_subject_recheck.applied_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->application_from_date))]);
        }
        if (!empty($this->application_to_date)) {
            $query->andWhere('student_subject_recheck.applied_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->application_to_date))]);
        }
        if (!empty($this->exam_from_date)) {
            $query->andWhere('student_subject_recheck.exam_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
        }
        if (!empty($this->exam_to_date)) {
            $query->andWhere('student_subject_recheck.exam_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->exam_to_date))]);
        }
        
        if (!empty($this->exam_type)) {
            $query->andWhere('student_subject_recheck.exam_type = :examType', [':examType' => $this->exam_type]);
        }
        
        if (!empty($this->recheck_type)) {
            $query->andWhere('student_subject_recheck.recheck_type = :recheckType', [':recheckType' => $this->recheck_type]);
        }
        
        if (!empty($this->exam_year)) {
            $query->andWhere('student_subject_recheck.exam_year = :examYear', [':examYear' => $this->exam_year]);
        }else{
            $query->andWhere('student_subject_recheck.exam_year = :examYear', [':examYear' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)]);
        }

        if (!empty($this->exam_month)) {
            $query->andWhere('student_subject_recheck.exam_block = :examBlock', [':examBlock' => $this->exam_month]);
        }
        
        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]);
        }

        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if (!empty($this->subject_code)) {
            $query->andWhere('student_subject_recheck.subject_code = :subject_code', [':subject_code' => $this->subject_code]);
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        //print_r($query->createCommand()->getRawSql());exit;
        return $report = $query->asArray()->all();
    }
    
    public function searchRecheckFee($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'regional.code AS region_code', 
            'regional.name AS region_name',
            'student.enrollment_no', 
            'subject.code AS subject_Code', 
            'subject.name AS subjectName',
            'student_recheck_subject.exam_date AS exam_date', 
            'student_recheck_subject.block_code',
            'DATE(FROM_UNIXTIME(transaction.created_on)) AS dateofapplication', 
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            'student_fee.academic_year_code',
            'account_head.Title AS AccountHead',
        ];
        $this->load($params);
        
        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('student_fee', 'student_fee.id=student_recheck_subject.student_fees_id')
                ->innerJoin('transaction', 'student_fee.id=transaction.student_fees_id')
                ->innerJoin('account_head', 'account_head.code=student_fee.account_sub_head')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_RECHECK])
                ->andWhere('transaction.status = :status', [':status' => \common\models\Transaction::TYPE_STATUS_PAID])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => StudentRecheckSubject::TYPE_PUBLIC_EXAM])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID]);

        if (empty($this->sort)) {
            $query->orderBy([
                'regional.code' => SORT_ASC,
                'exam_date' => SORT_ASC,
                'dateofapplication' => SORT_ASC,
                'subject.code' =>SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if (!empty($this->application_from_date)) {
            $query->andWhere('transaction.created_on >= :fromDate', [':fromDate' => strtotime($this->application_from_date)]);
        }
        if (!empty($this->application_to_date)) {
            $query->andWhere('transaction.created_on <= :toDate', [':toDate' => strtotime($this->application_to_date)]);
        }
        if (!empty($this->exam_from_date)) {
            $query->andWhere('student_recheck_subject.exam_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
        }
        if (!empty($this->exam_to_date)) {
            $query->andWhere('student_recheck_subject.exam_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->exam_to_date))]);
        }
        if (!empty($this->exam_year)) {
            $query->andWhere('student_recheck_subject.academic_year_code = :examYear', [':examYear' => $this->exam_year]);
        }
        if (!empty($this->exam_month)) {
            $blockCode = $this->exam_month == \common\models\PublicExamAttendance::APRIL_EXAM ? \common\models\Block::STREAM_1BLOCK_1_CODE : \common\models\Block::STREAM_1BLOCK_2_CODE;
            $query->andWhere('student_recheck_subject.block_code = :blockCode', [':blockCode' => $blockCode]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }

        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]);
        }

        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if (!empty($this->subject_code)) {
            $query->andWhere('student_recheck_subject.subject_code = :subject_code', [':subject_code' => $this->subject_code]);
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        //print_r($query->createCommand()->getRawSql());exit;
        return $report = $query->asArray()->all();
    }

    public function searchReevalFee($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'regional.code AS region_code', 
            'regional.name AS region_name',
            'student.enrollment_no', 
            'subject.code AS subject_Code', 
            'subject.name AS subjectName',
            'student_recheck_subject.exam_date AS exam_date', 
            'student_recheck_subject.block_code',
            'DATE(FROM_UNIXTIME(transaction.created_on)) AS dateofapplication', 
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            'student_fee.academic_year_code',
            'account_head.Title AS AccountHead',
            'student_fee.total_fee',
            'student_fee.other_details'
        ];
        $this->load($params);

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('student_fee', 'student_fee.id=student_recheck_subject.student_fees_id')
                 ->innerJoin('transaction', 'student_fee.id=transaction.student_fees_id')
                ->innerJoin('account_head', 'account_head.code=student_fee.account_sub_head')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_REVALUATE])
                ->andWhere('transaction.status = :status', [':status' => \common\models\Transaction::TYPE_STATUS_PAID])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => StudentRecheckSubject::TYPE_PUBLIC_EXAM])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID]);

        if (empty($this->sort)) {
            $query->orderBy([
                'regional.code' => SORT_ASC,
                'exam_date' => SORT_ASC,
                'dateofapplication' => SORT_ASC,
                'subject.code' =>SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if (!empty($this->application_from_date)) {
            $query->andWhere('transaction.created_on >= :fromDate', [':fromDate' => strtotime($this->application_from_date)]);
        }
        if (!empty($this->application_to_date)) {
            $query->andWhere('transaction.created_on <= :toDate', [':toDate' => strtotime($this->application_to_date)]);
        }
        if (!empty($this->exam_from_date)) {
            $query->andWhere('student_recheck_subject.exam_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
        }
        if (!empty($this->exam_to_date)) {
            $query->andWhere('student_recheck_subject.exam_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->exam_to_date))]);
        }
        if (!empty($this->exam_year)) {
            $query->andWhere('student_recheck_subject.academic_year_code = :examYear', [':examYear' => $this->exam_year]);
        }
        if (!empty($this->exam_month)) {
            $blockCode = $this->exam_month == \common\models\PublicExamAttendance::APRIL_EXAM ? \common\models\Block::STREAM_1BLOCK_1_CODE : \common\models\Block::STREAM_1BLOCK_2_CODE;
            $query->andWhere('student_recheck_subject.block_code = :blockCode', [':blockCode' => $blockCode]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }

        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]);
        }

        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if (!empty($this->subject_code)) {
            $query->andWhere('student_recheck_subject.subject_code = :subject_code', [':subject_code' => $this->subject_code]);
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        //print_r($query->createCommand()->getRawSql());exit;
        return $report = $query->asArray()->all();
    }

    public function searchRecheckFeeOnDemand($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'regional.code AS region_code', 
            'regional.name AS region_name',
            'student.enrollment_no', 
            'subject.code AS subject_Code', 
            'subject.name AS subjectName',
            'student_recheck_subject.exam_date AS exam_date', 
            'student_recheck_subject.block_code',
            'DATE(FROM_UNIXTIME(transaction.created_on)) AS dateofapplication', 
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            'student_fee.academic_year_code',
            'account_head.Title AS AccountHead',
        ];
        $this->load($params);
        
        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('student_fee', 'student_fee.id=student_recheck_subject.student_fees_id')
                 ->innerJoin('transaction', 'student_fee.id=transaction.student_fees_id')
                ->innerJoin('account_head', 'account_head.code=student_fee.account_sub_head')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_RECHECK])
                 ->andWhere('transaction.status = :status', [':status' => \common\models\Transaction::TYPE_STATUS_PAID])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => StudentRecheckSubject::TYPE_ONDEMAND_EXAM])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID]);

        if (empty($this->sort)) {
            $query->orderBy([
                'regional.code' => SORT_ASC,
                'exam_date' => SORT_ASC,
                'dateofapplication' => SORT_ASC,
                'subject.code' =>SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if (!empty($this->application_from_date)) {
            $query->andWhere('transaction.created_on >= :fromDate', [':fromDate' => strtotime($this->application_from_date)]);
        }
        if (!empty($this->application_to_date)) {
            $query->andWhere('transaction.created_on <= :toDate', [':toDate' => strtotime($this->application_to_date)]);
        }
        if (!empty($this->exam_from_date)) {
            $query->andWhere('student_recheck_subject.exam_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
        }
        if (!empty($this->exam_to_date)) {
            $query->andWhere('student_recheck_subject.exam_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->exam_to_date))]);
        }
        if (!empty($this->exam_year)) {
            $query->andWhere('student_recheck_subject.academic_year_code = :examYear', [':examYear' => $this->exam_year]);
        }
        if (!empty($this->exam_month)) {
            $blockCode = $this->exam_month == \common\models\PublicExamAttendance::APRIL_EXAM ? \common\models\Block::STREAM_1BLOCK_1_CODE : \common\models\Block::STREAM_1BLOCK_2_CODE;
            $query->andWhere('student_recheck_subject.block_code = :blockCode', [':blockCode' => $blockCode]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }

        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]);
        }

        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if (!empty($this->subject_code)) {
            $query->andWhere('student_recheck_subject.subject_code = :subject_code', [':subject_code' => $this->subject_code]);
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        print_r($query->createCommand()->getRawSql());exit;
        return $report = $query->asArray()->all();
    }

    public function searchReevalFeeOnDemand($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'regional.code AS region_code', 
            'regional.name AS region_name',
            'student.enrollment_no', 
            'subject.code AS subject_Code', 
            'subject.name AS subjectName',
            'student_recheck_subject.exam_date AS exam_date', 
            'student_recheck_subject.block_code',
            'DATE(FROM_UNIXTIME(transaction.created_on)) AS dateofapplication', 
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
            'student_fee.academic_year_code',
            'account_head.Title AS AccountHead',
            'student_fee.total_fee',
            'student_fee.other_details'
        ];
        $this->load($params);

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('student_fee', 'student_fee.id=student_recheck_subject.student_fees_id')
                  ->innerJoin('transaction', 'student_fee.id=transaction.student_fees_id')
                ->innerJoin('account_head', 'account_head.code=student_fee.account_sub_head')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_REVALUATE])
                ->andWhere('transaction.status = :status', [':status' => \common\models\Transaction::TYPE_STATUS_PAID])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => StudentRecheckSubject::TYPE_ONDEMAND_EXAM])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID]);

        if (empty($this->sort)) {
            $query->orderBy([
                'regional.code' => SORT_ASC,
                'exam_date' => SORT_ASC,
                'dateofapplication' => SORT_ASC,
                'subject.code' =>SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        
        if (!empty($this->application_from_date)) {
            $query->andWhere('transaction.created_on >= :fromDate', [':fromDate' => strtotime($this->application_from_date)]);
        }
        if (!empty($this->application_to_date)) {
            $query->andWhere('transaction.created_on <= :toDate', [':toDate' => strtotime($this->application_to_date)]);
        }
        if (!empty($this->exam_from_date)) {
            $query->andWhere('student_recheck_subject.exam_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
        }
        if (!empty($this->exam_to_date)) {
            $query->andWhere('student_recheck_subject.exam_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->exam_to_date))]);
        }
        if (!empty($this->exam_year)) {
            $query->andWhere('student_recheck_subject.academic_year_code = :examYear', [':examYear' => $this->exam_year]);
        }
        if (!empty($this->exam_month)) {
            $blockCode = $this->exam_month == \common\models\PublicExamAttendance::APRIL_EXAM ? \common\models\Block::STREAM_1BLOCK_1_CODE : \common\models\Block::STREAM_1BLOCK_2_CODE;
            $query->andWhere('student_recheck_subject.block_code = :blockCode', [':blockCode' => $blockCode]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }

        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollment_no', [':enrollment_no' => $this->enrollment_no]);
        }

        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if (!empty($this->subject_code)) {
            $query->andWhere('student_recheck_subject.subject_code = :subject_code', [':subject_code' => $this->subject_code]);
        }

        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        
        return $report = $query->asArray()->all();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchExamFee($params) 
    {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'state.name stateName', 'district.name districtName',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student.course_code = 2 THEN  student.`id` END) secondary"),
            new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student.course_code = 3 THEN  student.`id` END) seniorSecondary"),
            new \yii\db\Expression("COUNT(DISTINCT student.`id`) totalCount"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->leftJoin('regional', 'regional.code = student.regional_code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->leftJoin('state', 'state.code = study_center.state_code')
                ->leftJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_EXAM_FEE])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
            'state.name',
            'district.name',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name)")
        ]);
        $this->load($params);
        if(empty($this->academic_year_code) || empty($this->stream_block_code)){
            return [];
        }
        if($this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)){
            $query->innerJoin('student_exam_subject_archieve', 'student_exam_subject_archieve.student_id = student.id');
        }else{
            $query->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id');
        }
        if (empty($this->sort)) {
            $query->orderBy([
                'student.regional_code' => SORT_ASC,
                'study_center.state_code' => SORT_ASC,
                'study_center.district_code' => SORT_ASC,
                'student.study_center_id' => SORT_ASC,
                'student.course_code' => SORT_ASC,
                'totalCount' => SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }
        if (!empty($this->study_center_id)) {
            $query->andWhere('student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        
        if (!empty($this->academic_year_code) && $this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)) {
            $query->andWhere('student_exam_subject_archieve.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }else{
            $query->andWhere('student_exam_subject.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }
        
        if (!empty($this->stream_block_code)  && $this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)) {
            $query->andWhere('student_exam_subject_archieve.block_code = :blockCode', [':blockCode' => $this->stream_block_code]);
        }else{
            $query->andWhere('student_exam_subject.block_code = :blockCode', [':blockCode' => $this->stream_block_code]);
        }  
        return $query->asArray()->all();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchExamFeeSubjectWise($params) 
    {
        $this->load($params);
        $selectParams = [
            'state.name stateName',
            'state.code stateCode',
            'district.name districtName',
            'district.code districtCode',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            'regional.code regionalCode',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            'study_center.code studyCenterCode',
            new \yii\db\Expression("CONCAT(subject.code,'-',subject.name) AS subjectName"),
            'subject.code subjectCode',
        ];
        if($this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)){
            $selectParams[] = new \yii\db\Expression("COUNT(DISTINCT student_exam_subject_archieve.student_id) total");
        }else{
            $selectParams[] = new \yii\db\Expression("COUNT(DISTINCT student_exam_subject.student_id) total");
        }
        
        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('state', 'state.code = study_center.state_code')
                ->innerJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_EXAM_FEE])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
            'state.name',
            'district.name',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name)"),
            new \yii\db\Expression("CONCAT(subject.code,'-',subject.name)")
        ]);
        
        if(empty($this->academic_year_code) || empty($this->stream_block_code)){
            return [
                'subjectHeader' => [],
                'data' => []
            ];
        }
        
        if($this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)){
            $query->innerJoin('student_exam_subject_archieve', 'student_exam_subject_archieve.student_id = student.id');
            $query->innerJoin('subject', 'student_exam_subject_archieve.subject_code = subject.code');
        }else{
            $query->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id');
            $query->innerJoin('subject', 'student_exam_subject.subject_code = subject.code');
        }
        
        if (empty($this->sort)) {
            $query->orderBy([
                'student.regional_code' => SORT_ASC,
                'study_center.state_code' => SORT_ASC,
                'study_center.district_code' => SORT_ASC,
                'student.study_center_id' => SORT_ASC,
                'subject.code' => SORT_ASC,
                'total' => SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }
        if (!empty($this->study_center_id)) {
            $query->andWhere('student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        if (!empty($this->is_practical)) {
            $query->andWhere('subject.is_practical = :isPractical', [':isPractical' => $this->is_practical]);
        }
        
        if (!empty($this->academic_year_code) && $this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)) {
            $query->andWhere('student_exam_subject_archieve.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }else{
            $query->andWhere('student_exam_subject.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }
        
        if (!empty($this->stream_block_code)  && $this->academic_year_code != AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE)) {
            $query->andWhere('student_exam_subject_archieve.block_code = :blockCode', [':blockCode' => $this->stream_block_code]);
        }else{
            $query->andWhere('student_exam_subject.block_code = :blockCode', [':blockCode' => $this->stream_block_code]);
        }
        
        $data = $query->asArray()->all();
        return self::__buildData($data, self::TYPE_EXAM_FEE, [
                    'courseCode' => !empty($this->course_code) ? $this->course_code : NULL,
                    'isPractical' => $this->is_practical !== NULL ? $this->is_practical : NULL,
        ]);
    }

    public static function getSortDropDown($type) {
        $params = [
            'student.regional_code' => 'Regional Center',
            'student.course_code' => 'Course'
        ];
        if ($type == self::TYPE_EXAM_FEE) {
            $params['study_center.state_code'] = 'State';
            $params['study_center.district_code'] = 'District';
            $params['student.study_center_id'] = 'Study Center';
            $params['totalCount'] = 'Total Count';
        }
        if ($type == self::TYPE_TMA_FEE) {
            $params['student_subject.subject_code'] = 'Subject';
            $params['sf.modified_on'] = 'Fee Date';
        }
        if ($type == self::TYPE_RECHECK_FEE) {
            $params['student.regional_code'] = 'Regional Code';
            $params['subjectName'] = 'Subject Name';
            $params['region_name'] = 'Region Name';
            $params['student.enrollment_no'] = 'Enrollment No';
            $params['student_recheck_subject.block_code'] = 'Block Code';
            $params['exam_date'] = 'Exam Date';
            $params['dateofapplication'] = 'Date Of Application';
            $params['subject.code'] = 'Subject Code';
        }
        if ($type == self::TYPE_REEVAL_FEE) {
            $params['student.regional_code'] = 'Regional Code';
            $params['subjectName'] = 'Subject Name';
            $params['region_name'] = 'Region Name';
            $params['student.enrollment_no'] = 'Enrollment No';
            $params['student_recheck_subject.block_code'] = 'Block Code';
            $params['exam_date'] = 'Exam Date';
            $params['dateofapplication'] = 'Date Of Application';
            $params['subject.code'] = 'Subject Code';
        }
        return $params;
    }

    public static function getExamFeeHeader($type) {
        if ($type == self::TYPE_EXAM_FEE) {
            return [
                0 => 'Regional Center',
                1 => 'State',
                2 => 'District',
                3 => 'Study Center',
                4 => 'Secondary',
                4 => 'Senior Secondary',
                5 => 'Total Count',
            ];
        }
        if ($type == self::TYPE_TMA_FEE) {
            return [
                0 => 'Regional Center',
                1 => 'Course Name',
                2 => 'Subject Code',
                3 => 'Subject Name',
                4 => 'Enrollment No',
                5 => 'Fee Date',
                6 => 'Total Fee',
            ];
        }
        if ($type == self::TYPE_RECHECK_FEE) {
            return [
                0 => 'Region Code/Name',
                1 => 'Course Name',
                2 => 'Enrollment No',
                3 => 'Subject Code/Name',
                // 4 => 'Exam Date',
                4 => 'Exam Block',
                5 => 'Exam Month',
                6 => 'Date Of Application',
                7 => 'Academic Year',
                8 => 'Account Head'
            ];
        }
        if ($type == self::TYPE_REEVAL_FEE) {
            return [
                0 => 'Region Code/Name',
                1 => 'Course Name',
                2 => 'Enrollment No',
                3 => 'Subject Code/Name',
                // 4 => 'Exam Date',
                4 => 'Exam Block',
                5 => 'Exam Month',
                6 => 'Date Of Application',
                7 => 'Academic Year',
                8 => 'Account Head'
            ];
        }
        if ($type == self::TYPE_RECHECK_FEE_ON_DEMAND) {
            return [
                0 => 'Region Code/Name',
                1 => 'Course Name',
                2 => 'Enrollment No',
                3 => 'Subject Code/Name',
                4 => 'Exam Date',
                5 => 'Exam Block',
                6 => 'Exam Month',
                7 => 'Date Of Application',
                8 => 'Academic Year',
                9 => 'Account Head'
            ];
        }
        if ($type == self::TYPE_REEVAL_FEE_ON_DEMAND) {
            return [
                0 => 'Region Code/Name',
                1 => 'Course Name',
                2 => 'Enrollment No',
                3 => 'Subject Code/Name',
                4 => 'Exam Date',
                5 => 'Exam Block',
                6 => 'Exam Month',
                7 => 'Date Of Application',
                8 => 'Academic Year',
                9 => 'Account Head'
            ];
        }
    }

    public static function getRecheckRevalFeeHeader() {
            return [
                0 => 'Exam Year',
                1 => 'Exam Month',
                2 => 'RC',
                3 => 'Course',
                4 => 'Enrollment No',
                5 => 'Subject',
                6 => 'Exam Date',
                7 => 'Applied Date'
                ];
    }
        
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchTma($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'student.enrollment_no AS enrollmentNo', 'sf.modified_on AS feeDate', 'sf.total_fee AS totalFee',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CONCAT(subject.name,'-',subject.code) AS subjectName"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_subject', 'student_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id, student_fee.modified_on, student_fee.total_fee  FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 32 AND module = 'TMA_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_subject.subject_code = subject.code')
                ->where('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_PAID])
                ->andWhere('student_subject.is_tma = :isTma', [':isTma' => \common\models\StudentSubject::IS_TMA_YES])
                ->andWhere(['IN', 'application_status', [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
        $this->load($params);
        if (empty($this->sort)) {
            $query->orderBy([
                'student.regional_code' => SORT_ASC,
                'student.course_code' => SORT_ASC,
                'student.enrollment_no' => SORT_ASC,
                'student_subject.subject_code' => SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        if (!empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code = :subjectCode', [':subjectCode' => $this->subject_code]);
        }
        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        if (!empty($this->from_date) && empty($this->to_date)) {
            $from_date = strtotime($this->from_date . '00:00:00');
            $query->andWhere('sf.modified_on >= :fromDate', [':fromDate' => $from_date]);
        }
        if (!empty($this->from_date) && !empty($this->to_date)) {
            $from_date = strtotime($this->from_date . '00:00:00');
            $to_date = strtotime($this->to_date . '24:00:00');
            $query->andWhere('sf.modified_on >= :fromDate', [':fromDate' => $from_date]);
            $query->andWhere('sf.modified_on <= :toDate', [':toDate' => $to_date]);
        }
        if (empty($this->from_date) && !empty($this->to_date)) {
            $to_date = strtotime($this->to_date . '00:00:00');
            $query->andWhere('sf.modified_on <= :toDate', [':toDate' => $to_date]);
        }
        return $query->asArray()->all();
    }

    private function __buildData($data, $type, $params = []) {
        $list = [];
        $queryParams = [];
        $courseCode = !empty($params['courseCode']) ? $params['courseCode'] : NULL;
        $queryParams = !empty($params['isPractical']) ? ['isPractical' => \common\models\Subject::IS_PRACTICAL_YES] : [];
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode, $queryParams);
        if (empty($data)) {
            return [
                'subjectHeader' => $subjects,
                'data' => $list
            ];
        }
        if ($type == self::TYPE_EXAM_FEE || $type == self::TYPE_ADMISSION) {
            foreach ($data as $key => $value) {
                $list[$value['regionalCode'] . $value['stateCode'] . $value['districtCode'] . $value['studyCenterCode']]['regional'] = $value['regional'];
                $list[$value['regionalCode'] . $value['stateCode'] . $value['districtCode'] . $value['studyCenterCode']]['stateName'] = $value['stateName'];
                $list[$value['regionalCode'] . $value['stateCode'] . $value['districtCode'] . $value['studyCenterCode']]['districtName'] = $value['districtName'];
                $list[$value['regionalCode'] . $value['stateCode'] . $value['districtCode'] . $value['studyCenterCode']]['studyCenterName'] = $value['studyCenterName'];
                $list[$value['regionalCode'] . $value['stateCode'] . $value['districtCode'] . $value['studyCenterCode']]['subject'][$value['subjectCode']] = $value['total'];
            }
            if (!empty($list)) {
                foreach ($list as $keyMap => $listVal) {
                    foreach ($subjects as $subjectCode => $subject) {
                        if (!array_key_exists($subjectCode, $listVal['subject'])) {
                            $list[$keyMap]['subject'][$subjectCode] = '0';
                        }
                    }
                    ksort($list[$keyMap]['subject']);
                }
            }
            return [
                'subjectHeader' => $subjects,
                'data' => $list
            ];
        }
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchAdmissionCourseWise($params) {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'state.name stateName',
            'district.name districtName',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student.course_code = {$secondary} THEN  student.`id` END) secondary"),
            new \yii\db\Expression("COUNT(DISTINCT CASE WHEN student.course_code = {$srSecondary} THEN  student.`id` END) seniorSecondary"),
            new \yii\db\Expression("COUNT(DISTINCT student.`id`) totalCount"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->leftJoin('regional', 'regional.code = student.regional_code')
                ->leftJoin('study_center', 'study_center.id = student.study_center_id')
                ->leftJoin('state', 'state.code = study_center.state_code')
                ->leftJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_REGISTRATION])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'application_status', [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ]])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
            'state.name',
            'district.name',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name)")
        ]);
        $this->load($params);
        if (empty($this->sort)) {
            $query->orderBy([
                'student.regional_code' => SORT_ASC,
                'study_center.state_code' => SORT_ASC,
                'study_center.district_code' => SORT_ASC,
                'student.study_center_id' => SORT_ASC,
                'student.course_code' => SORT_ASC,
                'totalCount' => SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }
        if (!empty($this->study_center_id)) {
            $query->andWhere('student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        if (!empty($this->academic_year_code)) {
            $query->andWhere('student.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }
        if (!empty($this->stream__block_code)) {
            if (strlen($this->stream__block_code) > 1) {
                $arr = str_split($this->stream__block_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream__block_code
                ]);
            } else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }
        return $query->asArray()->all();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchAdmissionSubjectWise($params) {
        $selectParams = [
            'state.name stateName',
            'state.code stateCode',
            'district.name districtName',
            'district.code districtCode',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            'regional.code regionalCode',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            'study_center.code studyCenterCode',
            new \yii\db\Expression("CONCAT(subject.code,'-',subject.name) AS subjectName"),
            'subject.code subjectCode',
            new \yii\db\Expression("COUNT(DISTINCT student_subject.student_id) total"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('student_subject', 'student_subject.student_id = student.id')
                ->innerJoin('subject', 'student_subject.subject_code = subject.code')
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('state', 'state.code = study_center.state_code')
                ->innerJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_REGISTRATION])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'application_status', [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ]])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
            'state.name',
            'district.name',
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name)"),
            new \yii\db\Expression("CONCAT(subject.code,'-',subject.name)")
        ]);
        $this->load($params);
        if (empty($this->sort)) {
            $query->orderBy([
                'student.regional_code' => SORT_ASC,
                'study_center.state_code' => SORT_ASC,
                'study_center.district_code' => SORT_ASC,
                'student.study_center_id' => SORT_ASC,
                'subject.code' => SORT_ASC,
                'total' => SORT_ASC
            ]);
        } else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        if (!empty($this->state_code)) {
            $query->andWhere('study_center.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }
        if (!empty($this->district_code)) {
            $query->andWhere('study_center.district_code = :districtCode', [':districtCode' => $this->district_code]);
        }
        if (!empty($this->study_center_id)) {
            $query->andWhere('student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        if (!empty($this->course_code)) {
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }
        if (!empty($this->is_practical)) {
            $query->andWhere('subject.is_practical = :isPractical', [':isPractical' => $this->is_practical]);
        }
        if (!empty($this->academic_year_code)) {
            $query->andWhere('student.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }
        if (!empty($this->stream__block_code)) {
            if (strlen($this->stream__block_code) > 1) {
                $arr = str_split($this->stream__block_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream__block_code
                ]);
            } else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }
        $data = $query->asArray()->all();
        return self::__buildData($data, self::TYPE_ADMISSION, [
                    'courseCode' => !empty($this->course_code) ? $this->course_code : NULL,
                    'isPractical' => $this->is_practical !== NULL ? $this->is_practical : NULL,
        ]);
    }

}
