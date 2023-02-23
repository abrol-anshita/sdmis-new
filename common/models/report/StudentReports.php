<?php

namespace common\models\report;

use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\StudentFee;
use common\models\Course;
use common\models\Medium;
use common\models\StudyCenter;
use common\models\StudentSubject;
use common\models\User;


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
class StudentReports extends Model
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
    public $selection_type;
    public $selection_wise;
    public $stream_arr;
    public $active = 1;
    public $is_not = 0;
    public $result_correction_status;
    public $username;
    public $request_id;
    public $result_correction_type;
    public $rc_from_date;
    public $rc_to_date;
    const WHOLE = 'complete';
    const STREAM_WISE  = 'stream';
    const CATEGORY_WISE = 'category';
    const RELIGION_WISE = 'religion';
    const REGION_WISE = 'region';
    const MEDIUM_WISE = 'medium';
    const NATIONAL_STATE_WISE = 'state';
    const INTERNATIONAL_STATE_WISE = 'in_state';  
    const DISABILITY_WISE = 'disability';
    const REGION_WISE_STUDY_CENTER = 'region_study_center';
    const REGION_STATE_WISE_STUDY_CENTER = 'region_state_study_center';
    const AGE_RANGE_WISE = 'age_range';
    const COURSE = 'course';
    const GENDER = 'gender';
    const COURSE_GENDER = 'course_gender';
    const SUBJECT_WISE = 'subject';
    const NATIONAL_COUNTRY_CODE = 91;
    const NOT_APPLICABLE = 33;

    public function rules()
    {
        return [
            [['state_code', 'district_code', 'course_code', 'regional_code', 'study_center_id', 'subject_code', 'is_practical',
            'academic_year_code', 'stream__block_code', 'exam_type', 'is_special_category', 'block_code', 'religion_id', 
                'social_class_id', 'disability_id', 'eservice_id', 'eservice_status','result_correction_status','stream_arr','request_id','result_correction_type'], 'integer'],
            [['sort', 'sort_type', 'enrollment_no', 'from_date', 'to_date','rc_from_date', 'rc_to_date', 'stream_code', 'selection_type', 'selection_wise','username','result_correction_type'], 'string']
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
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =6 THEN student_eservice.`id` END) total_forwarded"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =3 THEN student_eservice.`id` END) total_verified"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =1 THEN student_eservice.`id` END) total_approved"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =2 THEN student_eservice.`id` END) total_rejected"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =4 THEN student_eservice.`id` END) total_reverified"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =5 THEN student_eservice.`id` END) total_finalverified"),
            new \yii\db\Expression("COUNT(CASE WHEN student_eservice.`status` =9 THEN student_eservice.`id` END) total_suspended"),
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
         //echo $query->createCommand()->getRawSql();die;
        return $query->asArray()->all();
    }
    
    public function searchResultCorrectionStatus($params = [])
    {
        $selectOptions = [
                new \yii\db\Expression("CASE WHEN student_result_correction.`status` = 0 THEN 'Not Processed'
                        WHEN student_result_correction.`status` = 1 THEN 'Verified'
                        WHEN student_result_correction.`status` = 2 THEN 'Forwarded'
                        WHEN student_result_correction.`status` = 3 THEN 'Verified by SE'
                        WHEN student_result_correction.`status` = 4 THEN 'Assigned'
                        WHEN student_result_correction.`status` = 5 THEN 'Document Required'
                        WHEN student_result_correction.`status` = 6 THEN 'Rejected'
                        WHEN student_result_correction.`status` = 7 THEN 'Closed' END")
            ];
        $selectParams = [
            new \yii\db\Expression("CASE WHEN student_result_correction.`status` = 0 THEN 'Not Processed'
                        WHEN student_result_correction.`status` = 1 THEN 'Verified'
                        WHEN student_result_correction.`status` = 2 THEN 'Forwarded'
                        WHEN student_result_correction.`status` = 3 THEN 'Verified by SE'
                        WHEN student_result_correction.`status` = 4 THEN 'Assigned'
                        WHEN student_result_correction.`status` = 5 THEN 'Document Required'
                        WHEN student_result_correction.`status` = 6 THEN 'Rejected'
                        WHEN student_result_correction.`status` = 7 THEN 'Closed' END request_status"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 1 THEN student_id END) Practical_Marks_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 2 THEN student_id END) TMA_Internal_Marks_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 3 THEN student_id END) TOC_Subjects_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 4 THEN student_id END) Marked_Absent_In_Theory"),
            ];
            $this->load($params);
            $query = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_result_correction', 'student.id = student_result_correction.student_id')
                    
                ->groupBy($selectOptions);
                
            
             //echo $query->createCommand()->getRawSql();die;
            return $query->asArray()->all();
    }
    
    public function searchResultCorrectionRegionalCentre($params = [],$queryParams)
    {
        $selectOptions = [
                'regional.code',
                new \yii\db\Expression("CASE WHEN student_result_correction.`status` = 0 THEN 'Not Processed'
                        WHEN student_result_correction.`status` = 1 THEN 'Verified'
                        WHEN student_result_correction.`status` = 2 THEN 'Forwarded'
                        WHEN student_result_correction.`status` = 3 THEN 'Verified by SE'
                        WHEN student_result_correction.`status` = 4 THEN 'Assigned'
                        WHEN student_result_correction.`status` = 5 THEN 'Document Required'
                        WHEN student_result_correction.`status` = 6 THEN 'Rejected'
                        WHEN student_result_correction.`status` = 7 THEN 'Closed' END")
            ];
       $selectParams = [
            new \yii\db\Expression("CONCAT(regional.code, ' - ', regional.`name`) region"),
            new \yii\db\Expression("CASE WHEN student_result_correction.`status` = 0 THEN 'Not Processed'
                        WHEN student_result_correction.`status` = 1 THEN 'Verified'
                        WHEN student_result_correction.`status` = 2 THEN 'Forwarded'
                        WHEN student_result_correction.`status` = 3 THEN 'Verified by SE'
                        WHEN student_result_correction.`status` = 4 THEN 'Assigned'
                        WHEN student_result_correction.`status` = 5 THEN 'Document Required'
                        WHEN student_result_correction.`status` = 6 THEN 'Rejected'
                        WHEN student_result_correction.`status` = 7 THEN 'Closed' END request_status"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 1 THEN student_id END) Practical_Marks_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 2 THEN student_id END) TMA_Internal_Marks_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 3 THEN student_id END) TOC_Subjects_Not_Included_in_Result"),
            new \yii\db\Expression("COUNT(CASE WHEN result_correction_id = 4 THEN student_id END) Marked_Absent_In_Theory"),            
              ]; 
            $this->load($params);
            $this->load($queryParams);
            $query = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('student_result_correction', 'student.id = student_result_correction.student_id')
                ->innerJoin('study_center', 'student.study_center_id = study_center.id')
                ->innerJoin('regional', 'study_center.regional_center_code= regional.code')
                ->groupBy($selectOptions);
            
            if (!empty($this->result_correction_status)) {
            $query->andWhere('student_result_correction.status = :studentResultCorrectionStatus', [':studentResultCorrectionStatus' => $this->result_correction_status]);
                }
                
            if (!empty($this->regional_code)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }
             //echo $query->createCommand()->getRawSql();die;
            return $query->asArray()->all();
    }
    public function searchResultCorrectionUser($params = [],$queryParams = null)
    {
        $selectParams = [
            'user.firstname',
            'user.lastname',
            'result_correction.title',
            new \yii\db\Expression("DATE(FROM_UNIXTIME(student_result_correction.`created_on`))request_date"),
            'student.name',
            'student.enrollment_no',
            'student_result_correction.subject_code',
            'student_result_correction.request_id',
            'student_result_correction.assigned_user_id',
            new \yii\db\Expression("CASE WHEN student_result_correction.`status` = 0 THEN 'Not Processed'
                        WHEN student_result_correction.`status` = 1 THEN 'Verified'
                        WHEN student_result_correction.`status` = 2 THEN 'Forwarded'
                        WHEN student_result_correction.`status` = 3 THEN 'Verified by SE'
                        WHEN student_result_correction.`status` = 4 THEN 'Assigned'
                        WHEN student_result_correction.`status` = 5 THEN 'Document Required'
                        WHEN student_result_correction.`status` = 6 THEN 'Rejected'
                        WHEN student_result_correction.`status` = 7 THEN 'Closed' END request_status"),
            ];
        $this->load($params);
        $this->load($queryParams);
        $query = \common\models\Student::find()
                 ->select($selectParams)
                ->innerJoin('student_result_correction', 'student.id = student_result_correction.student_id')
                ->innerJoin('result_correction','student_result_correction.result_correction_id = result_correction.id')
                ->innerJoin('user','assigned_user_id = user.id ');
        
        $username = $this->username;
        $name = preg_split("/[^\w]*([\s]+[^\w]*|$)/", $username, -1, PREG_SPLIT_NO_EMPTY);
        //print_r($name);die;
        if (!empty($name[0])) {
            $query->andWhere('user.firstname = :userFirstName', [':userFirstName' => $name[0]]);
                }
        
        if (!empty($name[1])) {
            $query->andWhere('user.lastname = :userLastName', [':userLastName' => $name[1]]);
                }        
                
        if (!empty($this->request_id)) {
            $query->andWhere('student_result_correction.request_id = :requestId', [':requestId' => $this->request_id]);
                }
                
        if (!empty($this->result_correction_status)) {
            $query->andWhere('student_result_correction.status = :studentResultCorrectionStatus', [':studentResultCorrectionStatus' => $this->result_correction_status]);
                }
        
        if (!empty($this->result_correction_type)) {
            $query->andWhere('student_result_correction.result_correction_id = :resultCorrectionType', [':resultCorrectionType' => $this->result_correction_type]);
                }        
                
        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
                }
        
        if (!empty($this->rc_from_date)) {
            $query->andWhere('student_result_correction.created_on >= :fromDate', [':fromDate' => strtotime($this->rc_from_date)]);
        }
        if (!empty($this->rc_to_date)) {
            $query->andWhere('student_result_correction.created_on <= :toDate', [':toDate' => strtotime($this->rc_to_date)]);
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
        //echo $query->createCommand()->getRawSql();die;
            return $query->asArray()->all();
    }
    public function getReportsByDropdown()
    {
        return [
            StudentReports::WHOLE => 'Aggregate',
            StudentReports::STREAM_WISE => 'Stream Wise',
            StudentReports::CATEGORY_WISE => 'Category Wise',
            StudentReports::RELIGION_WISE => 'Religion Wise',
            StudentReports::MEDIUM_WISE => 'Medium Wise',
            StudentReports::DISABILITY_WISE => 'Disability Wise',
            StudentReports::NATIONAL_STATE_WISE => 'National State Wise', 
            StudentReports::INTERNATIONAL_STATE_WISE => 'International State Wise', 
            StudentReports::AGE_RANGE_WISE => 'Age Range Wise',
            StudentReports::SUBJECT_WISE => 'Subject Wise',
        ];
    }
    
    public function getReportWiseDropdown()
    {
        return [
            StudentReports::COURSE => 'Course Wise',
            StudentReports::GENDER => 'Gender Wise',
            StudentReports::COURSE_GENDER => 'Course Gender Wise',            
        ];
    }
    
    public function getCourseWiseDropdown()
    {
        return [
            Course::SECONDARY => 'Secondary',
            Course::SENIOR_SECONDARY => 'Sr Secondary',
        ];
    }

        public function getSerachStudyCenterDropdown()
    {
        return [
            StudentReports::REGION_WISE_STUDY_CENTER => 'Region Wise Study Center',
            StudentReports::REGION_STATE_WISE_STUDY_CENTER => 'Region State Wise Study Center'
        ];
    }

    public function getStudentReports($params)
    {
        $this->load($params);
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        if($this->selection_type == StudentReports::SUBJECT_WISE_SECONDARY || $this->selection_type == StudentReports::SUBJECT_WISE_SR_SECONDARY){
            $report = $this->getStudentSubjectCourseWise();
            return $report;
        }
        $groupBy = '';
        $query = Student::find();
        $selectCols = [
            new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male"),
            new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female"),
            new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male"),
            new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female"),
        ];
        if($this->selection_type == StudentReports::STREAM_WISE){
            $groupBy = [
                'student.stream_code'
            ];
            $selectCols[] = 'stream.name AS stream';
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy = [
                'student.social_class_id'
            ];
            $selectCols[] = 'list_type.name AS category';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy = [
                'student.religion_id'
            ];
            $selectCols[] = 'list_type.name AS religion';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::REGION_WISE){
            $groupBy = [
                'student.regional_code'
            ];
            $selectCols[] = new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region");
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy = [
                'student.medium_code'
            ];
            $selectCols[] = 'medium.name AS medium';
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::STATE_WISE){
            $groupBy = [
                'student.state_code'
            ];
            $selectCols[] = 'state.name AS state';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->groupBy($groupBy);
        }

        
        
                $query->select($selectCols);
                $query->where('academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code])
                ->andWhere('student.pay_status = :paid', [':paid' => $this->active]);
 //       echo $query->createCommand()->getRawSql(); die;
        return $query->asArray()->all();
    }
    
    private function getStudentSubjectCourseWise()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = \common\models\StudentSubject::find()
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->groupBy('subjectName');
        $selectCols = [
            new \yii\db\Expression("count(CASE WHEN student.gender = 'male' THEN 1 END) male"),
            new \yii\db\Expression("count(CASE WHEN student.gender = 'female' THEN 1 END) female"),
            new \yii\db\Expression("CONCAT(subject.code, '-', subject.name) subjectName"),
            
            
        ];
        $mediums = Medium::getStudyMediumDropdown();
        foreach ($mediums as $key => $value) {
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN medium_code = {$key} THEN 1 END) {$value}");
        }
        
        $query->select($selectCols)
                ->where('academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code])
                ->andWhere('student.pay_status = :paid', [':paid' => $this->active]);
        if($this->selection_type == StudentReports::SUBJECT_WISE_SECONDARY){
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $secondary ]);
        }elseif($this->selection_type == StudentReports::SUBJECT_WISE_SR_SECONDARY){
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $sen_secondary ]);
        }
        echo $query->createCommand()->getRawSql(); die;
        return $query->asArray()->all();
        
    }
    
    public function getStudyCenterListCount($params)
    {
        $academic = StudyCenter::CATEGORY_ACADEMIC;
        $vocational = StudyCenter::CATEGORY_VOCATIONAL;
        $obe = StudyCenter::CATEGORY_OBE;
        $jail = StudyCenter::TYPE_IS_JAIL;
        $minority = StudyCenter::TYPE_IS_SPQEM;
        $this->load($params);
        $selectCols = [
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$academic} THEN study_center.code END) acTotal"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$academic} AND study_center.study_center_type = {$jail} THEN study_center.code END) acJail"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$academic} AND study_center.study_center_type = {$minority} THEN study_center.code END) acMinority"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$vocational} THEN study_center.code END) vocTotal"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$vocational} AND study_center.study_center_type = {$jail} THEN study_center.code END) vocJail"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$vocational} AND study_center.study_center_type = {$minority} THEN study_center.code END) vocMinority"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$obe} THEN study_center.code END) obeTotal"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$obe} AND study_center.study_center_type = {$jail} THEN study_center.code END) obeJail"),
            new \yii\db\Expression("count(CASE WHEN study_center.category = {$obe} AND study_center.study_center_type = {$minority} THEN study_center.code END) obeMinority"),
        
        ];
        $query = StudyCenter::find()
                ->innerJoin('regional', 'regional.code = study_center.regional_center_code')
                ->where('study_center.is_active = :active', [':active' => $this->active])
                ->groupBy('study_center.regional_center_code');
        
        if($this->selection_type == StudentReports::REGION_STATE_WISE_STUDY_CENTER){
            $selectCols[] = 'state.name AS state';
            $query->innerJoin('state', 'state.code = study_center.state_code');
        }
        
        $query->select($selectCols);
//        echo $query->createCommand()->getRawSql(); die;
        return $query->asArray()->all();
    }
    
    public function getNewReport($params)
    {
        $this->load($params);
        if(empty($this->selection_type)){
            $this->selection_type = StudentReports::WHOLE;
        }
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
            'block.name as block',
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),
            
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.regional_code',
                'student.stream_code',
                'student.block_code',
                //'student.social_class_id',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.regional_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'student.block_code' => SORT_ASC,
//                'student.social_class_id' => SORT_ASC,
            ];
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy[] ='student.social_class_id';
            $orderBy['student.social_class_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy[] = 'student.religion_id';
            $orderBy['student.religion_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy[] = 'student.medium_code';
            $selectCols[] = 'medium.name AS addName';
            $orderBy['student.medium_code'] = SORT_ASC;
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $groupBy[] = 'student_address.state_code';
            $orderBy['state.name'] = SORT_ASC;
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('student_address', 'student_address.student_id = student.id');
            $query->innerJoin('state', 'state.code = student_address.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $groupBy[] = 'student_address.state_code';
            $orderBy['state.name'] = SORT_ASC;
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('student_address', 'student_address.student_id = student.id');
            $query->innerJoin('state', 'state.code = student_address.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $groupBy[] = 'student.disability_id';
            $orderBy['student.disability_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.disability_id');
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::AGE_RANGE_WISE){
            $groupBy[] = new \yii\db\Expression("CASE WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 0 AND 13 THEN 'upto 13'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 14 AND 20 THEN '14-20'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 21 AND 25 THEN '21-25'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 26 AND 30 THEN '26-30'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 31 AND 35 THEN '31-35'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 36 AND 40 THEN '36-40'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 41 AND 45 THEN '41-45'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 46 AND 50 THEN '46-50'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) >50 THEN 'above 50' END");
            $selectCols[] = new \yii\db\Expression("CASE WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 0 AND 13 THEN 'upto 13'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 14 AND 20 THEN '14-20'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 21 AND 25 THEN '21-25'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 26 AND 30 THEN '26-30'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 31 AND 35 THEN '31-35'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 36 AND 40 THEN '36-40'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 41 AND 45 THEN '41-45'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 46 AND 50 THEN '46-50'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) >50 THEN 'above 50' END addName");
            $orderBy['addName'] = SORT_ASC;
            $query->groupBy($groupBy);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
            
        
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->innerJoin('block', 'block.code = student.block_code');
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere(['IN', 'student.application_status', [
                Student::APPLICATION_STATUS_APPROVED, 
                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]]);
        
//         echo $query->createCommand()->getRawSql(); die;
        
        $records = $query->asArray()->all();
        $arr = '';
        if(!empty($records)){
            if($this->selection_wise == StudentReports::COURSE){
                $arr = $this->getCourseWiseRecords($records);
            }
            if($this->selection_wise == StudentReports::GENDER){
                $arr = $this->getGenderWiseRecords($records);
            }
            if($this->selection_wise == StudentReports::COURSE_GENDER){
                $arr = $this->getCourseGenderWiseRecords($records);
            }
            
        }
        return $arr;
    }
    
    public function getNewReportObe($params)
    {
        $this->load($params);
        if(empty($this->selection_type)){
            $this->selection_type = StudentReports::WHOLE;
        }
        $levelA = Course::OBE_LEVEL_A;
        $levelB = Course::OBE_LEVEL_B;
        $levelC = Course::OBE_LEVEL_C;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
            'block.name as block',
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),
            
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.regional_code',
                'student.stream_code',
                'student.block_code',
                //'student.social_class_id',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.regional_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'student.block_code' => SORT_ASC,
//                'student.social_class_id' => SORT_ASC,
            ];
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy[] ='student.social_class_id';
            $orderBy['student.social_class_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy = 'student.religion_id';
            $orderBy['student.religion_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy = 'student.medium_code';
            $selectCols[] = 'medium.name AS addName';
            $orderBy['student.medium_code'] = SORT_ASC;
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $groupBy = 'student.disability_id';
            $orderBy['student.disability_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.disability_id');
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::AGE_RANGE_WISE){
            $groupBy = new \yii\db\Expression("CASE WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 0 AND 13 THEN 'upto 13'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 14 AND 20 THEN '14-20'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 21 AND 25 THEN '21-25'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 26 AND 30 THEN '26-30'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 31 AND 35 THEN '31-35'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 36 AND 40 THEN '36-40'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 41 AND 45 THEN '41-45'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 46 AND 50 THEN '46-50'
                            WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) >50 THEN 'above 50' END");
            $selectCols[] = new \yii\db\Expression("CASE WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 0 AND 13 THEN 'upto 13'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 14 AND 20 THEN '14-20'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 21 AND 25 THEN '21-25'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 26 AND 30 THEN '26-30'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 31 AND 35 THEN '31-35'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 36 AND 40 THEN '36-40'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 41 AND 45 THEN '41-45'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) BETWEEN 46 AND 50 THEN '46-50'
                                WHEN ROUND(DATEDIFF(DATE(FROM_UNIXTIME(student.created_on)), date_of_birth)/365, 0) >50 THEN 'above 50' END addName");
            $orderBy['addName'] = SORT_ASC;
            $query->groupBy($groupBy);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$levelA} THEN 1 END) level_A");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$levelB} THEN 1 END) level_B");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$levelC} THEN 1 END) level_C");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$levelA} THEN 1 END) lvl_a_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$levelA} THEN 1 END) lvl_a_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$levelB} THEN 1 END) lvl_b_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$levelB} THEN 1 END) lvl_b_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$levelC} THEN 1 END) lvl_c_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$levelC} THEN 1 END) lvl_c_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
            
        
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->innerJoin('block', 'block.code = student.block_code');
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere(['IN', 'student.application_status', [
                Student::APPLICATION_STATUS_APPROVED, 
                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]]);
        
//         echo $query->createCommand()->getRawSql(); die;
        
        $records = $query->asArray()->all();
        $arr = '';
        if(!empty($records)){
            if($this->selection_wise == StudentReports::COURSE){
                $arr = $this->getObeCourseWiseRecords($records);
            }
            if($this->selection_wise == StudentReports::GENDER){
                $arr = $this->getGenderWiseRecords($records);
            }
            if($this->selection_wise == StudentReports::COURSE_GENDER){
                $arr = $this->getObeCourseGenderWiseRecords($records);
            }
            
        }
        return $arr;
    }
    
    public function getCourseWiseRecords($data)
    {
        $records = [];
        if(!empty($data)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($data as $key => $value) {
                    if(!empty($records['secondary'])){
                        $records['secondary'] = $records['secondary'] + $value['secondary'];
                    }else{
                        $records['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['sr_secondary'])){
                        $records['sr_secondary'] = $records['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['secondary'])){
                        $records['academicYear'][$value['academic']]['secondary'] = $records['academicYear'][$value['academic']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['sr_secondary'] = $records['academicYear'][$value['academic']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] =  $value['sr_secondary'];
                    }
                }
                return $records;
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($data as $key => $value) {
                    if(!empty($records['secondary'])){
                        $records['secondary'] = $records['secondary'] + $value['secondary'];
                    }else{
                        $records['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['sr_secondary'])){
                        $records['sr_secondary'] = $records['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['secondary'])){
                        $records['academicYear'][$value['academic']]['secondary'] = $records['academicYear'][$value['academic']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['sr_secondary'] = $records['academicYear'][$value['academic']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['block']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sr_secondary'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sr_secondary'] =  $value['sr_secondary'];
                    }
                }
                return $records;
            }
            if(empty($records)){
                foreach ($data as $key => $value) {
                    if(!empty($records['secondary'])){
                        $records['secondary'] = $records['secondary'] + $value['secondary'];
                    }else{
                        $records['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['sr_secondary'])){
                        $records['sr_secondary'] = $records['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['secondary'])){
                        $records['academicYear'][$value['academic']]['secondary'] = $records['academicYear'][$value['academic']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['sr_secondary'] = $records['academicYear'][$value['academic']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['sr_secondary'] =  $value['sr_secondary'];
                    }
                    
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sr_secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sr_secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sr_secondary'] =  $value['sr_secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] + $value['secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['secondary'] =  $value['secondary'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] + $value['sr_secondary'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sr_secondary'] =  $value['sr_secondary'];
                    }
                }
                return $records;   
            }
            
        }
    }
    public function getGenderWiseRecords($data)
    {
        $records = [];
        if(!empty($data)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($data as $key => $value) {
                    if(!empty($records['male'])){
                        $records['male'] = $records['male'] + $value['male'];
                    }else{
                        $records['male'] =  $value['male'];
                    }

                    if(!empty($records['female'])){
                        $records['female'] = $records['female'] + $value['female'];
                    }else{
                        $records['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['male'])){
                        $records['academicYear'][$value['academic']]['male'] = $records['academicYear'][$value['academic']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['female'])){
                        $records['academicYear'][$value['academic']]['female'] = $records['academicYear'][$value['academic']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] =  $value['female'];
                    }
                }
                return $records;
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($data as $key => $value) {
                    if(!empty($records['male'])){
                        $records['male'] = $records['male'] + $value['male'];
                    }else{
                        $records['male'] =  $value['male'];
                    }

                    if(!empty($records['female'])){
                        $records['female'] = $records['female'] + $value['female'];
                    }else{
                        $records['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['male'])){
                        $records['academicYear'][$value['academic']]['male'] = $records['academicYear'][$value['academic']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['female'])){
                        $records['academicYear'][$value['academic']]['female'] = $records['academicYear'][$value['academic']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['female'] =  $value['female'];
                    }
                }
                return $records;
            }
            if(empty($records)){
                foreach ($data as $key => $value) {
                    if(!empty($records['male'])){
                        $records['male'] = $records['male'] + $value['male'];
                    }else{
                        $records['male'] =  $value['male'];
                    }

                    if(!empty($records['female'])){
                        $records['female'] = $records['female'] + $value['female'];
                    }else{
                        $records['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['male'])){
                        $records['academicYear'][$value['academic']]['male'] = $records['academicYear'][$value['academic']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['female'])){
                        $records['academicYear'][$value['academic']]['female'] = $records['academicYear'][$value['academic']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['female'] =  $value['female'];
                    }
                    
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['female'] =  $value['female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] + $value['male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['male'] =  $value['male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] + $value['female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['female'] =  $value['female'];
                    }
                }
                return $records;   
            }
            
        }
    }
    public function getCourseGenderWiseRecords($data)
    {
        $records = [];
        if(!empty($data)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($data as $key => $value) {
                    if(!empty($records['sec_male'])){
                        $records['sec_male'] = $records['sec_male'] + $value['sec_male'];
                    }else{
                        $records['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['sec_female'])){
                        $records['sec_female'] = $records['sec_female'] + $value['sec_female'];
                    }else{
                        $records['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['sen_male'])){
                        $records['sen_male'] = $records['sen_male'] + $value['sen_male'];
                    }else{
                        $records['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['sen_female'])){
                        $records['sen_female'] = $records['sen_female'] + $value['sen_female'];
                    }else{
                        $records['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['sec_male'] = $records['academicYear'][$value['academic']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['sec_female'] = $records['academicYear'][$value['academic']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['sen_male'] = $records['academicYear'][$value['academic']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['sen_female'] = $records['academicYear'][$value['academic']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] =  $value['sen_female'];
                    }

                }
                return $records;
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($data as $key => $value) {
                    if(!empty($records['sec_male'])){
                        $records['sec_male'] = $records['sec_male'] + $value['sec_male'];
                    }else{
                        $records['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['sec_female'])){
                        $records['sec_female'] = $records['sec_female'] + $value['sec_female'];
                    }else{
                        $records['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['sen_male'])){
                        $records['sen_male'] = $records['sen_male'] + $value['sen_male'];
                    }else{
                        $records['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['sen_female'])){
                        $records['sen_female'] = $records['sen_female'] + $value['sen_female'];
                    }else{
                        $records['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['sec_male'] = $records['academicYear'][$value['academic']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['sec_female'] = $records['academicYear'][$value['academic']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['sen_male'] = $records['academicYear'][$value['academic']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['sen_female'] = $records['academicYear'][$value['academic']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['sen_female'] =  $value['sen_female'];
                    }

                }
                return $records;
            }
            if(empty($records)){
                foreach ($data as $key => $value) {
                    if(!empty($records['sec_male'])){
                        $records['sec_male'] = $records['sec_male'] + $value['sec_male'];
                    }else{
                        $records['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['sec_female'])){
                        $records['sec_female'] = $records['sec_female'] + $value['sec_female'];
                    }else{
                        $records['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['sen_male'])){
                        $records['sen_male'] = $records['sen_male'] + $value['sen_male'];
                    }else{
                        $records['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['sen_female'])){
                        $records['sen_female'] = $records['sen_female'] + $value['sen_female'];
                    }else{
                        $records['sen_female'] =  $value['sen_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['sec_male'] = $records['academicYear'][$value['academic']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['sec_female'] = $records['academicYear'][$value['academic']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['sen_male'] = $records['academicYear'][$value['academic']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['sen_female'] = $records['academicYear'][$value['academic']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['sen_female'] =  $value['sen_female'];
                    }

                    
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['sen_female'] =  $value['sen_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] + $value['sec_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_male'] =  $value['sec_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] + $value['sec_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sec_female'] =  $value['sec_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] + $value['sen_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_male'] =  $value['sen_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] + $value['sen_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['sen_female'] =  $value['sen_female'];
                    }
                }
                return $records;   
            }
            
        }
    }
    
    public function getObeCourseWiseRecords($data)
    {
        $records = [];
        if(!empty($data)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($data as $key => $value) {
                    if(!empty($records['level_A'])){
                        $records['level_A'] = $records['level_A'] + $value['level_A'];
                    }else{
                        $records['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['level_B'])){
                        $records['level_B'] = $records['level_B'] + $value['level_B'];
                    }else{
                        $records['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['level_C'])){
                        $records['level_C'] = $records['level_C'] + $value['level_C'];
                    }else{
                        $records['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_A'])){
                        $records['academicYear'][$value['academic']]['level_A'] = $records['academicYear'][$value['academic']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_B'])){
                        $records['academicYear'][$value['academic']]['level_B'] = $records['academicYear'][$value['academic']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_C'])){
                        $records['academicYear'][$value['academic']]['level_C'] = $records['academicYear'][$value['academic']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] =  $value['level_B'];
                    }
                    
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] =  $value['level_C'];
                    }
                }
                return $records;
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($data as $key => $value) {
                    if(!empty($records['level_A'])){
                        $records['level_A'] = $records['level_A'] + $value['level_A'];
                    }else{
                        $records['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['level_B'])){
                        $records['level_B'] = $records['level_B'] + $value['level_B'];
                    }else{
                        $records['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['level_C'])){
                        $records['level_C'] = $records['level_C'] + $value['level_C'];
                    }else{
                        $records['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_A'])){
                        $records['academicYear'][$value['academic']]['level_A'] = $records['academicYear'][$value['academic']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_B'])){
                        $records['academicYear'][$value['academic']]['level_B'] = $records['academicYear'][$value['academic']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_C'])){
                        $records['academicYear'][$value['academic']]['level_C'] = $records['academicYear'][$value['academic']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_A'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_A'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['block']]['level_B'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_B'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['block']]['level_C'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_C'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['level_C'] =  $value['level_C'];
                    }
                }
                return $records;
            }
            if(empty($records)){
                foreach ($data as $key => $value) {
                    if(!empty($records['level_A'])){
                        $records['level_A'] = $records['level_A'] + $value['level_A'];
                    }else{
                        $records['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['level_B'])){
                        $records['level_B'] = $records['level_B'] + $value['level_B'];
                    }else{
                        $records['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['level_C'])){
                        $records['level_C'] = $records['level_C'] + $value['level_C'];
                    }else{
                        $records['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_A'])){
                        $records['academicYear'][$value['academic']]['level_A'] = $records['academicYear'][$value['academic']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_B'])){
                        $records['academicYear'][$value['academic']]['level_B'] = $records['academicYear'][$value['academic']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['level_C'])){
                        $records['academicYear'][$value['academic']]['level_C'] = $records['academicYear'][$value['academic']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['level_C'] =  $value['level_C'];
                    }
                    
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_A'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_A'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_B'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_B'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_C'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_C'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_A'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_A'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_B'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_B'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_C'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_C'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['level_C'] =  $value['level_C'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] + $value['level_A'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_A'] =  $value['level_A'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] + $value['level_B'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_B'] =  $value['level_B'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] + $value['level_C'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['level_C'] =  $value['level_C'];
                    }
                }
                return $records;   
            }
            
        }
    }
    
    public function getObeCourseGenderWiseRecords($data)
    {
        $records = [];
        if(!empty($data)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($data as $key => $value) {
                    if(!empty($records['lvl_a_male'])){
                        $records['lvl_a_male'] = $records['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['lvl_a_female'])){
                        $records['lvl_a_female'] = $records['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['lvl_b_male'])){
                        $records['lvl_b_male'] = $records['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['lvl_b_female'])){
                        $records['lvl_b_female'] = $records['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['lvl_b_female'] =  $value['lvl_b_female'];
                    }

                    if(!empty($records['lvl_c_male'])){
                        $records['lvl_c_male'] = $records['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['lvl_c_female'])){
                        $records['lvl_c_female'] = $records['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }                    
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }
                    


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                }
                return $records;
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($data as $key => $value) {
                    if(!empty($records['lvl_a_male'])){
                        $records['lvl_a_male'] = $records['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['lvl_a_female'])){
                        $records['lvl_a_female'] = $records['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['lvl_b_male'])){
                        $records['lvl_b_male'] = $records['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['lvl_b_female'])){
                        $records['lvl_b_female'] = $records['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['lvl_c_male'])){
                        $records['lvl_c_male'] = $records['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['lvl_b_female'])){
                        $records['lvl_c_female'] = $records['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['lvl_c_female'] =  $value['lvl_c_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['regional'][$value['stream']]['streamCode'][$value['block']]['blockCode'][$value['region']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                }
                return $records;
            }
            if(empty($records)){
                foreach ($data as $key => $value) {
                    if(!empty($records['lvl_a_male'])){
                        $records['lvl_a_male'] = $records['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['lvl_a_female'])){
                        $records['lvl_a_female'] = $records['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['lvl_b_male'])){
                        $records['lvl_b_male'] = $records['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['lvl_b_female'])){
                        $records['lvl_b_female'] = $records['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['lvl_c_male'])){
                        $records['lvl_c_male'] = $records['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['lvl_c_female'])){
                        $records['lvl_c_female'] = $records['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['lvl_c_female'] =  $value['lvl_c_female'];
                    }


                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] + $value['lvl_a_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_male'] =  $value['lvl_a_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] + $value['lvl_a_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_a_female'] =  $value['lvl_a_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] + $value['lvl_b_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_male'] =  $value['lvl_b_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] + $value['lvl_b_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_b_female'] =  $value['lvl_b_female'];
                    }
                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] + $value['lvl_c_male'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_male'] =  $value['lvl_c_male'];
                    }

                    if(!empty($records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'])){
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] = $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] + $value['lvl_c_female'];
                    }else{
                        $records['academicYear'][$value['academic']]['addRecord'][$value['addName']]['regional'][$value['region']]['streamCode'][$value['stream']]['blockCode'][$value['block']]['lvl_c_female'] =  $value['lvl_c_female'];
                    }
                }
                return $records;   
            }
            
        }
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    public function getAcademicReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
        ];
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        $groupBy = [
                'student.academic_year_code',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
            ];
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
        //echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
            foreach ($records as $record){
                $arr[$record['academic']] = $record;
            }
        }
        return $arr;
    }
    
    public function getTotalReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [];
        if(empty($this->selection_wise)){
            $this->selection_wise = StudentReports::COURSE;
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }

        $query->select($selectCols);
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
        //echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
            foreach ($records as $record){
                $arr = $record;
            }
        }
        return $arr;
    }
    
    public function getSelectiontypeReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
        ];
        $groupBy = [
                'student.academic_year_code',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
            ];
        
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy[] ='student.social_class_id';
            $orderBy['student.social_class_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy = 'student.religion_id';
            $orderBy['student.religion_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy = 'student.medium_code';
            $selectCols[] = 'medium.name AS addName';
            $orderBy['student.medium_code'] = SORT_ASC;
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $groupBy = 'student.disability_id';
            $orderBy['student.disability_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.disability_id');
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
            $query->groupBy($groupBy);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
//        echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['addName']] = $record;
                }
        }
        return $arr;
    }
    
    public function getRegionalReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),            
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.regional_code',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.regional_code' => SORT_ASC,
            ];
        if($this->selection_type == StudentReports::STREAM_WISE){
            $selectCols[] = 'stream.name as stream';
            $selectCols[] = 'block.name as block';
            $groupBy[] = 'student.stream_code';
            $groupBy[] = 'student.block_code';
            $orderBy['student.stream_code'] = SORT_ASC;
            $orderBy['student.block_code'] = SORT_ASC;
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->innerJoin('block', 'block.code = student.block_code');
        }
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy[] ='student.social_class_id';
            $orderBy['student.social_class_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy = 'student.religion_id';
            $orderBy['student.religion_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy = 'student.medium_code';
            $selectCols[] = 'medium.name AS addName';
            $orderBy['student.medium_code'] = SORT_ASC;
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $groupBy = 'student.disability_id';
            $orderBy['student.disability_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.disability_id');
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
            $query->groupBy($groupBy);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
        //echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['region']] = $record;
                }
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['stream']][$record['block']][$record['region']] = $record;
                }
            }
            if(empty($arr)){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['addName']][$record['region']] = $record;
                }
            }
        }
        return $arr;
    }
    
    public function getStreamReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.stream_code',
                'student.regional_code',    
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'studenT.regional_code' => SORT_ASC,
            ];
        if($this->selection_type != StudentReports::STREAM_WISE){
            $query->innerJoin('regional', 'regional.code = student.regional_code');                 
        }
        if($this->selection_type == StudentReports::STREAM_WISE){
            $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.stream_code',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
            ];
        }
        if($this->selection_type == StudentReports::CATEGORY_WISE){
            $groupBy[] ='student.social_class_id';
            $orderBy['student.social_class_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.social_class_id');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::RELIGION_WISE){
            $groupBy = 'student.religion_id';
            $orderBy['student.religion_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.religion_id');
            $query->groupBy($groupBy);
        }
        
        if($this->selection_type == StudentReports::MEDIUM_WISE){
            $groupBy = 'student.medium_code';
            $selectCols[] = 'medium.name AS addName';
            $orderBy['student.medium_code'] = SORT_ASC;
            $query->innerJoin('medium', 'medium.code = student.medium_code');
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::INTERNATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code <> :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::NATIONAL_STATE_WISE){
            $groupBy = 'student.state_code';
            $selectCols[] = 'state.name AS addName';
            $query->innerJoin('state', 'state.code = student.state_code');
            $query->andWhere('state.country_code = :national', [":national" => StudentReports::NATIONAL_COUNTRY_CODE]);
            $query->groupBy($groupBy);
        }
        if($this->selection_type == StudentReports::DISABILITY_WISE){
            $groupBy = 'student.disability_id';
            $orderBy['student.disability_id'] = SORT_ASC;
            $selectCols[] = 'list_type.name AS addName';
            $query->innerJoin('list_type', 'list_type.id = student.disability_id');
            $query->andWhere('student.disability_id != :notApplicable', [':notApplicable' => StudentReports::NOT_APPLICABLE ]);
            $query->groupBy($groupBy);
        }
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->innerJoin('stream', 'stream.code = student.stream_code');
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
        //echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['region']][$record['stream']] = $record;
                }
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['stream']] = $record;
                }
            }
            if(empty($arr)){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['addName']][$record['region']][$record['stream']] = $record;
                }
            }
            
        }
        return $arr;
    }
    
    public function getblockReportData()
    {
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
            'block.name as block',
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.stream_code',
                'student.block_code',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'student.block_code' =>SORT_ASC,
            ];
        if($this->selection_type != StudentReports::STREAM_WISE){
            $selectCols[] =  new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region");  
            $groupBy[] = 'student.regional_code';
            $orderBy['student.regional_code'] = SORT_ASC;
            $query->innerJoin('regional', 'regional.code = student.regional_code');                 
        }
        
        if($this->selection_wise == StudentReports::COURSE){
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$secondary} THEN 1 END) secondary");
            $selectCols[] = new \yii\db\Expression("count(CASE WHEN student.course_code =  {$sen_secondary} THEN 1 END) sr_secondary");
            
        }
        if($this->selection_wise == StudentReports::GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        }
        if($this->selection_wise == StudentReports::COURSE_GENDER){
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$secondary} THEN 1 END) sec_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$secondary} THEN 1 END) sec_female");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' AND student.course_code =  {$sen_secondary} THEN 1 END) sen_female");
            
        }

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        
            $query->innerJoin('block', 'block.code = student.block_code');
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere('student.application_status = :approved', [':approved' => $this->active]);
        
        //echo $query->createCommand()->getRawSql(); die;
        $records = $query->asArray()->all();
        $arr = [];
        if(!empty($records)){
            if($this->selection_type == StudentReports::WHOLE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['region']][$record['stream']][$record['block']] = $record;
                }
            }
            if($this->selection_type == StudentReports::STREAM_WISE){
                foreach ($records as $record){
                    $arr[$record['academic']][$record['stream']][$record['block']] = $record;
                }
            }    
        }
        return $arr;
    }

    public function getStudentSubjectWiseReport($params)
    {
        $this->load($params);
        $secondary = Course::SECONDARY;
        $sen_secondary = Course::SENIOR_SECONDARY;
        $query = Student::find();
        $selectCols = [
            'student.academic_year_code as academic',
            'stream.name as stream',
            'block.name as block',
            new \yii\db\Expression("CONCAT(regional.code, '-' ,regional.name) AS region"),
            
        ];
        $groupBy = [
                'student.academic_year_code',
                'student.regional_code',
                'student.stream_code',
                'student.block_code',
                //'student.social_class_id',
            ];
        $orderBy = [
                'student.academic_year_code' => SORT_ASC,
                'student.regional_code' => SORT_ASC,
                'student.stream_code' => SORT_ASC,
                'student.block_code' => SORT_ASC,
//                'student.social_class_id' => SORT_ASC,
            ];
       
        
        
            $groupBy[] ='subject.code';
            $orderBy['subject.code'] = SORT_ASC;
            $selectCols[] = new \yii\db\Expression("CONCAT(subject.code, '-' ,subject.name) AS addName");
            $query->innerJoin('student_subject', 'student_subject.`student_id` = student.id');
            $query->innerJoin('subject', 'subject.code = student_subject.`subject_code`');
            $query->andWhere('student_subject.is_transfer_of_credit = :isTransfer', [':isTransfer' => $this->is_not]);
            $query->groupBy($groupBy);
       
        
        
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'male' THEN 1 END) male");
            $selectCols[] =  new \yii\db\Expression("count(CASE WHEN gender = 'female' THEN 1 END) female");
            
        

        if(!empty($this->academic_year_code)){
            $academicYearCode = implode("','", $this->academic_year_code);
            
            $query->andWhere( "student.academic_year_code IN ('{$academicYearCode}') ");
        }
        if(!empty($this->regional_code)){
            $regionalCode = implode("','", $this->regional_code);
            $query->andWhere("student.regional_code IN ('{$regionalCode}')");
        }
        if(!empty($this->stream_arr)){
            $streamCode = implode("','", $this->stream_arr);
            $query->andWhere("student.stream_code IN ('{$streamCode}')");
        }
        if(!empty($this->subject_code)){
            $subjectCode = implode("','", $this->subject_code);
            $query->andWhere("student_subject.subject_code IN ('{$subjectCode}')");
        }
        if(!empty($this->course_code)){
            $query->andWhere('student.course_code= :CourseCode', [":CourseCode" => $this->course_code]);
        }
        
            $query->innerJoin('regional', 'regional.code = student.regional_code');
            $query->innerJoin('block', 'block.code = student.block_code');
            $query->innerJoin('stream', 'stream.code = student.stream_code');
            $query->groupBy($groupBy);
            $query->orderBy($orderBy);
        $query->select($selectCols);
        $query->andWhere(['IN', 'student.application_status', [
                Student::APPLICATION_STATUS_APPROVED, 
                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]]);
        
//         echo $query->createCommand()->getRawSql(); die;
        
        $records = $query->asArray()->all();
        
            
          
                $arr = $this->getGenderWiseRecords($records);
            
            

        return $arr;
    }
}
