<?php

namespace common\models\report;

use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\StudentFee;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of StudentReports
 *
 * @author Pankaj Pathak
 */
class StudentReports extends yii\base\Model
{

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
    public $religion_id;
    public $from_date;
    public $to_date;
    public $academic_year_code;
    public $stream__block_code;
    public $exam_type;
    public $social_class_id;
    public $disability_id;
    public $is_special_category;
    public $pagination;
    public $stream_code;
    public $block_code;
    public $eservice_id;
    public $eservice_status;

    public function rules()
    {
        return [
            [['state_code', 'district_code', 'course_code', 'regional_code', 'study_center_id', 'subject_code', 'is_practical',
            'academic_year_code', 'stream__block_code', 'exam_type', 'is_special_category', 'block_code', 'religion_id', 
                'social_class_id', 'disability_id', 'eservice_id', 'eservice_status'], 'integer'],
            [['sort', 'sort_type', 'enrollment_no', 'from_date', 'to_date', 'stream_code'], 'string']
        ];
    }

    public function searchRegionalCenterWise($params)
    {

        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'state.name stateName',
            'district.name districtName',
            'religion.name AS ReligionName',
            'social.name AS SocialName',
            'disability.name AS disabilityName',
            'subject.name AS SubjectName',
            'student.is_special_category',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            new \yii\db\Expression("COUNT(CASE WHEN student.course_code = {$secondary} THEN  student.`id` END) secondary"),
            new \yii\db\Expression("COUNT(CASE WHEN student.course_code = {$srSecondary} THEN  student.`id` END) seniorSecondary"),
            new \yii\db\Expression("COUNT(student.`id`) totalCount"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('state', 'state.code = study_center.state_code')
                ->innerJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('list_type AS religion', 'religion.id = student.religion_id')
                ->innerJoin('list_type AS social', 'social.id = student.social_class_id')
                ->innerJoin('list_type AS disability', 'disability.id = student.disability_id')
                ->innerJoin('student_subject', 'student_subject.student_id = student.id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_REGISTRATION])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'application_status', [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ]])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)"),
            new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name)")
        ]);
        if ($params != intval(1)) {

            $this->load($params);
            $countQuery = clone $query;
            $pages = new \yii\data\Pagination(['totalCount' => $countQuery->count()]);
            $records = $query->offset($pages->offset)
                    ->limit($pages->limit);

            $this->pagination = $pages;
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
            //echo $query->createCommand()->getRawSql();die;
        }
        else {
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
        if (!empty($this->religion_id)) {
            $query->andWhere('student.religion_id = :religionType', [':religionType' => $this->religion_id]);
        }
        if (!empty($this->social_class_id)) {
            $query->andWhere('student.social_class_id = :socialType', [':socialType' => $this->social_class_id]);
        }
        if (!empty($this->disability_id)) {
            $query->andWhere('student.disability_id = :disabilityType', [':disabilityType' => $this->disability_id]);
        }
        if (!empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code = :subjectName', [':subjectName' => $this->subject_code]);
        }
        if (!empty($this->is_special_category)) {
            $query->andWhere('student.is_special_category = :specialcategory', [':specialcategory' => $this->is_special_category]);
        }
        if (!empty($this->stream_code) && $this->stream_code == 'a') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockcode', [':blockcode' => \common\models\Block::STREAM_1BLOCK_1_CODE]);
        }
        elseif (!empty($this->stream_code) && $this->stream_code == 'b') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockcode', [':blockcode' => \common\models\Block::STREAM_1BLOCK_2_CODE]);
        }
        elseif (!empty($this->stream_code) && $this->stream_code == 'c') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_2CODE]);
        }
        else {
            $query->andWhere(['IN', 'student.stream_code', [
                    \common\models\Stream::STREAM_1CODE,
                    \common\models\Stream::STREAM_2CODE
            ]]);
        }

        return $query->asArray()->all();
    }

    public function searchRcWiseStudents($params)
    {
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'state.name stateName',
            'district.name districtName',
            'religion.name AS ReligionName',
            'social.name AS SocialName',
            'disability.name AS disabilityName',
            'subject.name AS SubjectName',
            'student.is_special_category',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            // new \yii\db\Expression("CONCAT(study_center.code,'-',study_center.name) AS studyCenterName"),
            new \yii\db\Expression("COUNT(CASE WHEN student.course_code = {$secondary} THEN  student.`id` END) secondary"),
            new \yii\db\Expression("COUNT(CASE WHEN student.course_code = {$srSecondary} THEN  student.`id` END) seniorSecondary"),
            new \yii\db\Expression("COUNT(student.`id`) totalCount"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('state', 'state.code = study_center.state_code')
                ->innerJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('list_type AS religion', 'religion.id = student.religion_id')
                ->innerJoin('list_type AS social', 'social.id = student.social_class_id')
                ->innerJoin('list_type AS disability', 'disability.id = student.disability_id')
                ->innerJoin('student_subject', 'student_subject.student_id = student.id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_REGISTRATION])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'application_status', [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ]])
                ->groupBy([
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name)")//,
        ]);
        if ($params != intval(1)) {

            $this->load($params);
            $countQuery = clone $query;
            $pages = new \yii\data\Pagination(['totalCount' => $countQuery->count()]);
            $records = $query->offset($pages->offset)
                    ->limit($pages->limit);

            $this->pagination = $pages;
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
            // echo $query->createCommand()->getRawSql();die;
        }
        else {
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
        if (!empty($this->religion_id)) {
            $query->andWhere('student.religion_id = :religionType', [':religionType' => $this->religion_id]);
        }
        if (!empty($this->social_class_id)) {
            $query->andWhere('student.social_class_id = :socialType', [':socialType' => $this->social_class_id]);
        }
        if (!empty($this->disability_id)) {
            $query->andWhere('student.disability_id = :disabilityType', [':disabilityType' => $this->disability_id]);
        }
        if (!empty($this->subject_code)) {
            $query->andWhere('student_subject.subject_code = :subjectName', [':subjectName' => $this->subject_code]);
        }
        if (!empty($this->is_special_category)) {
            $query->andWhere('student.is_special_category = :specialcategory', [':specialcategory' => $this->is_special_category]);
        }

        if (!empty($this->stream_code) && $this->stream_code == 'a') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockcode', [':blockcode' => \common\models\Block::STREAM_1BLOCK_1_CODE]);
        }
        elseif (!empty($this->stream_code) && $this->stream_code == 'b') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE]);
            $query->andWhere('student.block_code = :blockcode', [':blockcode' => \common\models\Block::STREAM_1BLOCK_2_CODE]);
        }
        elseif (!empty($this->stream_code) && $this->stream_code == 'c') {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_2CODE]);
        }
        else {
            $query->andWhere(['IN', 'student.stream_code', [
                    \common\models\Stream::STREAM_1CODE,
                    \common\models\Stream::STREAM_2CODE
            ]]);
        }
        // echo $query->createCommand()->getRawSql();die;
        return $query->asArray()->all();
    }

    public function searchSubjectWiseExamfee($params)
    {

        $selectParams = [
            'student.name AS studentname', 'student.enrollment_no AS enrollmentno', 'subject.name AS subjectname',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
        ];
        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('student_exam_subject', 'student_exam_subject.student_id = student.id')
                ->innerJoin('student_fee', 'student_fee.student_id = student.id')
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('study_center', 'study_center.id = student.study_center_id')
                ->innerJoin('state', 'state.code = study_center.state_code')
                ->innerJoin('district', 'district.code = study_center.district_code')
                ->innerJoin('subject', 'subject.code = student_exam_subject.subject_code')
                ->where('student_fee.module = :module', [':module' => StudentFee::MODULE_EXAM_FEE])
                ->andWhere('student_fee.status = :payStatus', [':payStatus' => StudentFee::STATUS_PAID])
                ->andWhere(['IN', 'application_status', [
                        Student::APPLICATION_STATUS_APPROVED,
                        Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ]])
                ->andWhere(['IN', 'student.stream_code', [
                \common\models\Stream::STREAM_1CODE,
                \common\models\Stream::STREAM_2CODE
        ]]);
        if ($params != intval(1)) {

            $this->load($params);
            $countQuery = clone $query;
            $pages = new \yii\data\Pagination(['totalCount' => $countQuery->count()]);
            $records = $query->offset($pages->offset)
                    ->limit($pages->limit);
            $this->pagination = $pages;
        }
        if (empty($this->sort)) {
            $query->orderBy([
                'student.name' => SORT_ASC,
            ]);
            // echo $query->createCommand()->getRawSql();die;
        }
        else {
            $query->orderBy([$this->sort => $this->sort_type == 4 ? SORT_ASC : SORT_DESC]);
        }
        if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
        //echo $query->createCommand()->getRawSql();die;
        return $query->asArray()->all();
    }

    public function searchEservice($params)
    {

        $selectParams = [
            'student.regional_code regional_center_code', 'regional.name regional_center',
            new \yii\db\Expression("COUNT(student_eservice.`id`) total_requests"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =0 THEN student_eservice.`id` END) total_pending"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =3 THEN student_eservice.`id` END) total_verified"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =1 THEN student_eservice.`id` END) total_approved"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =2 THEN student_eservice.`id` END) total_rejected"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =4 THEN student_eservice.`id` END) total_reverified"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =5 THEN student_eservice.`id` END) total_finalverified"),
        ];
        $this->load($params);
        $query = \common\models\StudentEservice::find()
                ->select($selectParams)
                ->innerJoin('student', 'student_eservice.student_id = student.id')
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->groupBy(['student.`regional_code`', 'regional.name']);
        if (!empty($this->eservice_id)) {
            $query->andWhere('student_eservice.eservice_id = :eserviceId', [':eserviceId' => $this->eservice_id]);
        }
        if (!empty($this->eservice_status)) {
            $query->andWhere('student_eservice.status = :eserviceStatus', [':eserviceStatus' => $this->eservice_status]);
        }
        if (!empty($this->from_date)) {
            $query->andWhere('student_eservice.modified_on >= :fromDate', [':fromDate' => strtotime($this->from_date)]);
        }
        if (!empty($this->to_date)) {
            $query->andWhere('student_eservice.modified_on <= :toDate', [':toDate' => strtotime($this->to_date)]);
        }
        if(!empty($this->from_date) && !empty($this->to_date)){
            $query->andWhere('student_eservice.status = :eserviceStatus', [':eserviceStatus' => \common\models\StudentEservice::STATUS_APPROVED]);
        }
        
        return $query->asArray()->all();
    }

}
