<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\Student;
use yii\data\ActiveDataProvider;
use common\models\DeletedPaidStudent;
use common\models\StudentStudyCenter;
use common\models\Stream;
use common\models\Subject;

/**
 * Description of StudentSearch
 *
 * @author Pawan Kumar
 */
class StudentSearch extends \common\models\Student
{

    public $name;
    public $father_name;
    public $mother_name;
    public $email;
    public $mobile_no;
    public $state_code;
    public $course_code;
    public $stream_code;
    public $reference_no;
    public $medium_code;
    public $enrollment_no;
    public $status;
    public $from_date;
    public $to_date;
    public $is_existing_learner;
    public $is_toc = NULL;
    public $regional_code;
    public $study_center_id;
    public $publisher_download_date;
    public $is_books_sent;
    public $pay_status;
    public $application_status;
    public $exam_from_date;
    public $exam_to_date;
    public $aadhaar_number;
    public $transaction_id;
    public $transaction_date;
    public $previous_board;
    public $short_fee;
    public $part_admission;
    public $admin_action;
    public $doc_status;
    public $admission_type;
    public $academic_year_code;
    public $nodal_center;
    public $verified_by;
    public $approved_by;
    public $applied_eservice;
    public $result_status;
    public $master_name;
    public $e_service_id;
    public $marksheet_received;
    public $form_step;
    public $admission_category;
    public $is_deleted;
    public $religion_id;
    public $is_special_category;
    public $trade_id;
    public $subject_code;
    public $tmaMarksAwarded;
    public $theoryMarksAwarded;
    public $practicalMarksAwarded;
    public $is_appear;

    public $paid = FALSE;
    public $approved = FALSE;
    public $unpaid = FALSE;
    public $examFeePaid = FALSE;
    public $isNodal = FALSE;
    public $recheckFeePaid = FALSE;
    public $ooscUnpaid = FALSE;
    public $vos_pay_status = FALSE;
    public $agniveer = FALSE;

    public $registered_for_exam = 0; // filter - show all
    const IS_REGISTERED_FOR_EXAM_YES = 1; // filter - show Yes
    const IS_REGISTERED_FOR_EXAM_NO = 2; // filter - show No

    public $page_size;

    const SHORT_FEE_PAID = 1;
    const SHORT_FEE_UNPAID = 2;

    const DOC_REUPLOADED_YES = 1;
    const NO_DOCUMENT_YES = 2;

    const APPLIED_ESERVICE_YES = 1;
    const APPLIED_ESERVICE_NO = 2;

    const IS_NEPIA = 1;
    const IS_JAIL = 2;
    const IS_APPLIED_ESERVICE = 3;
    const IS_UPGRADED = 4;
    const IS_SPQEM = 5;
    const IS_ITI = 6;
    const IS_OBE = 7;
    const IS_GENERAL = 8;
    const IS_ORMAS = 9;
    const IS_UN_WOMEN = 10;
    const IS_DELHI_GOVT = 11;
    const IS_SSSLSG = 12;
    const IS_TEJASWINI = 13;

    public $studentDocumentStatus;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'father_name', 'mother_name', 'email', 'reference_no', 'enrollment_no', 'mobile_no', 'from_date', 'to_date', 'publisher_download_date', 'exam_from_date', 'exam_to_date', 'aadhaar_number', 'transaction_id', 'transaction_date', 'master_name','tmaMarksAwarded','theoryMarksAwarded','practicalMarksAwarded',], 'string'],
            [['course_code', 'stream_code', 'state_code', 'medium_code', 'is_existing_learner', 'is_toc', 'is_deleted', 'status', 
                'regional_code', 'study_center_id', 'is_books_sent', 'application_status', 'pay_status', 
                'registered_for_exam',
                'previous_board', 'short_fee','part_admission', 'doc_status', 'admission_type', 'academic_year_code', 
                'verified_by', 'approved_by', 'applied_eservice', 'result_status', 'e_service_id', 'marksheet_received', 'form_step', 'admission_category', 'vos_pay_status','religion_id','is_special_category','page_size','trade_id','subject_code','is_appear'], 'integer']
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
    public function search($params, $isArray = false)
    {

        $query = Student::find()
            ->innerJoin('student_profile', 'student_profile.student_id = student.id')
            ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        if (isset($params['selectCols'])) {
            $colsTemp = $params['selectCols'];
            if(!empty($params['selectCols']) && is_array($params['selectCols'])) {

                // student data that is shifted to student_profile table
                $studentProfileArray = [
                    'guardian_name',
                    'disadvantage_group_id',
                    'mother_tongue_id',
                    'nationality_id',
                    'religion_id',
                    'father_edu_qualification_id',
                    'mother_edu_qualification_id',
                    'residence_place_id',
                    'geographical_area_id',
                    'employment_id',
                    'extra_curricular_id',
                    'annual_family_income_id',
                    'economically_backward_class_id',
                    'is_books_sent',
                    'is_books_received',
                    'books_received_response_date',
                    'publisher_download_date',
                    'publishers_comments',
                    'dispatch_date',
                    'book_status',
                    'post_office',
                    'tracking_no',
                    'is_nta',
                    'nta_application_no'
                ];
                $skippedCols = [
                    'id'
                ];
                $cols = [];
                foreach ($colsTemp as $value) {
                    if(in_array($value, $skippedCols)) {
                        continue;
                    }
                    if($value == 'father_educational_qualification_id') {
                        $value = 'father_edu_qualification_id As father_educational_qualification_id';
                    }
                    if($value == 'mother_educational_qualification_id') {
                        $value = 'mother_edu_qualification_id As father_educational_qualification_id';
                    }
                    if (in_array($value, $studentProfileArray)) {
                        $cols[] = 'student_profile.' . $value; 
                    } else {
                        $cols[] = $value;
                    }
                }
            }
            $query->select($cols);
        }
        $this->load($params);
        $pageLimit = Yii::$app->params['paginationLimitStudent'];
        if (!empty($this->page_size)) {
            $pageLimit = $this->page_size;
            Yii::$app->session->set("_pageSize", $pageLimit);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageLimit
            ],
            'sort' => [
                'attributes' => [
                    'student.application_status',
                    'student_profile.religion_id',
                    'student.created_on',
                    'student.reference_no',
                    'student.name',
                    'student.father_name',
                    'student.mother_name',
                    'student.stream_code',
                    'student.course_code',
                    'student.medium_code',
                    'student.enrollment_no',
                    'student.email',
                    'student.mobile_no',
                    'student.state_code' => [
                        'asc' => ['state.name' => SORT_ASC],
                        'desc' => ['state.name' => SORT_DESC],
                    ],
                ],
                'defaultOrder' => ['student.created_on' => SORT_DESC],
            ]
        ]);

        if(!empty($params['joinStudentDocument']) && in_array($params['joinStudentDocument'],['leftJoin','innerJoin','rightJoin'])) {
            $query->{$params['joinStudentDocument']}('student_document', 'student_document.student_id = student.id');
            $query->groupBy('student.id');
        }

        $query->andFilterWhere([
            'student.academic_year_code' => $this->academic_year_code,
            'student.course_code' => $this->course_code,
            'student.block_code' => $this->block_code,
            //            'student.state_code' => $this->state_code,
            'student.medium_code' => $this->medium_code,
            'student.existing_learner' => $this->is_existing_learner,
            'student_profile.is_books_sent' => $this->is_books_sent,
            'student.pay_status' => $this->pay_status,
            'student.application_status' => $this->application_status,
            'student.mobile_no' => $this->mobile_no,
            'student.previous_board' => $this->previous_board,
            'student.part_admission' => $this->part_admission,
            'student.verified_by' => $this->verified_by,
            'student.approved_by' => $this->approved_by,
            'student.marksheet_received' => $this->marksheet_received,
            'student.form_step' => $this->form_step,
            'student.admission_type' => $this->admission_category,
            'student.is_special_category' => $this->is_special_category,
        ]);

        if (!empty($this->stream_code)) {
            if (strlen($this->stream_code) > 1) {
                $arr = str_split($this->stream_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream_code
                ]);
            } else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }

        if ($this->paid) {
            $query->andWhere('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_PAID]);
        }
        if ($this->unpaid) {
            $query->andWhere('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_UNPAID]);
        }

        if (isset($this->short_fee) && $this->short_fee == self::SHORT_FEE_PAID) {
            $query->innerJoin('student_fee', 'student_fee.student_id = student.id');
            $query->andWhere('student_fee.status != :feeStatus', [':feeStatus' => \common\models\StudentFee::STATUS_UNPAID]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_SHORT_FEE]);
        }
        if (!empty($this->verified_by)) {
            //            $query->innerJoin('student_activity', 'student_activity.student_id = student.id');
            //            $query->andWhere('student_activity.user_by = :userBy', [':userBy' => $this->verified_by]); 
        }

        if (!empty($this->state_code)) {
            $query->innerJoin('student_address', 'student_address.student_id = student.id');
            $query->andWhere('student_address.state_code = :stateCode', [':stateCode' => $this->state_code]);
        }

        if (!empty($this->approved_by)) {
            //            $query->innerJoin('student_activity', 'student_activity.student_id = student.id');
            //            $query->andWhere('student_activity.user_by = :userBy', [':userBy' => $this->approved_by]); 
        }

        if (isset($this->doc_status) && $this->doc_status == self::DOC_REUPLOADED_YES) {
            $query->innerJoin('student_document', 'student_document.student_id = student.id');
            $query->andWhere(
                'student_document.is_approved = :docStatus',
                [':docStatus' => \common\models\StudentDocument::IS_RE_UPLOADED]
            );
            $query->groupBy('student_document.student_id');
        }

        if (isset($this->applied_eservice) && $this->applied_eservice == self::APPLIED_ESERVICE_YES) {
            $query->innerJoin('student_eservice', 'student_eservice.student_id = student.id');
            $query->groupBy('student_eservice.student_id');
        }
        if (!empty($this->result_status)) {
            $query->andWhere('student.is_result = :resultStatus', [':resultStatus' => $this->result_status]);
        }

        if (isset($this->doc_status) && $this->doc_status == self::NO_DOCUMENT_YES) {
            $query->leftJoin('student_document', 'student_document.student_id = student.id');
            $query->andWhere('student_document.student_id IS NULL');
        }

        if (isset($this->short_fee) && $this->short_fee == self::SHORT_FEE_UNPAID) {
            $query->innerJoin('student_fee', 'student_fee.student_id = student.id');
            $query->andWhere('student_fee.status = :feeStatus', [':feeStatus' => \common\models\StudentFee::STATUS_UNPAID]);
            $query->andWhere('student_fee.module = :feeModule', [':feeModule' => \common\models\StudentFee::MODULE_SHORT_FEE]);
        }

        if ($this->approved) {
            $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_SPQEM) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_SPQEM]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_NEPIA) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_NEPIA]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_JAIL) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_JAIL]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_ITI) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_ITI]);
        }
        //            if (!empty($this->admission_type) && $this->admission_type == self::IS_OBE) {
        //                $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_OBE]);
        //            }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_GENERAL) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_GENERAL]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_ORMAS) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_ORMAS]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_UN_WOMEN) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_UN_WOMEN]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_DELHI_GOVT) {
            $query->andWhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_DELHI_GOVT]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_SSSLSG) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_SSSLSG]);
        }
        if (!empty($this->admission_type) && $this->admission_type == self::IS_TEJASWINI) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_TEJASVINI]);
        }
        if (!empty($this->religion_id)) {
            $query->andWhere('student_profile.religion_id = :isreligionId', [':isreligionId' => $this->religion_id]);
        }
        if (isset($this->is_toc) && $this->is_toc != null) {
            $query->andWhere('student.is_toc = :isToc', [':isToc' => $this->is_toc]);
        }

        if (isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('student.created_on >= :fromDate', [':fromDate' => strtotime(date('Y-m-d H:i:s', strtotime($this->from_date)))]);
        }

        if (isset($this->to_date) && !empty($this->to_date)) {
            $query->andWhere('student.created_on <= :toDate', [':toDate' => strtotime(date('Y-m-d 23:59:59', strtotime($this->to_date)))]);
        }

        if (!empty($this->e_service_id)) {
            $query->innerJoin('student_eservice', 'student_eservice.student_id = student.id');
            $query->andWhere('student_eservice.eservice_id = :eServiceId', [':eServiceId' => $this->e_service_id]);
        }
        if (
            Yii::$app->user->hasMPDDRole()
            || Yii::$app->user->hasAdmissionVerifierRole()
            || Yii::$app->user->hasAdmissionApproverRole()
        ) {
            $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andWhere('student.reference_no IS NOT NULL ');
        }

        if (
            Yii::$app->user->hasAdmissionVerifierRole()
            || Yii::$app->user->hasAdmissionApproverRole()
        ) {

            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (empty($userConnectionModel) || empty($userConnectionModel['stream'])) {
                throw new \components\exceptions\AppException('No streams are assigned to you. Please contact the administrator');
            }
            $stream = explode(',', $userConnectionModel['stream']);
            $query->andFilterWhere(['in', 'student.stream_code', $stream]);
        }

        if (Yii::$app->user->hasAccountantRole()) {
            if ($this->unpaid) {
                $query->andWhere('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_UNPAID]);
            } else {
                $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            }
        }




        if (Yii::$app->user->hasAccountantRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->transaction_id) || !empty($this->transaction_date)) {
                $query->innerJoin('transaction', 'transaction.student_id = student.id');
            }
            if (!empty($this->transaction_id)) {
                $query->andFilterWhere([
                    'or',
                    ['like', 'transaction.transaction_id', $this->transaction_id],
                    ['like', 'transaction.gateway_id', $this->transaction_id],
                ]);
            }
            if (!empty($this->transaction_date)) {
                $query->andWhere(new \yii\db\Expression('FROM_UNIXTIME(transaction.created_on,"%Y-%m-%d")') . '= :createdAt', [':createdAt' => date('Y-m-d', strtotime($this->transaction_date))]);
            }
        }

        if (Yii::$app->user->hasRegionalCenterRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }

            //            if ($this->unpaid) {
            //                $query->andWhere('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_UNPAID]);
            //            }
            //            else {
            //               $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);  
            //            }
        }

        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }


            if (!empty($this->examFeePaid)) {
                $query->innerJoin('student_fee', 'student.id = student_fee.student_id');
                $query->andWhere('student_fee.status =:examFeeStatus', ['examFeeStatus' => \common\models\StudentFee::STATUS_PAID]);
                $query->andWhere('student_fee.module =:module', ['module' => \common\models\StudentFee::MODULE_EXAM_FEE]);
            }

            if (!empty($this->recheckFeePaid)) {
                $query->innerJoin('student_fee', 'student.id = student_fee.student_id');
                $query->andWhere('student_fee.status =:examFeeStatus', ['examFeeStatus' => \common\models\StudentFee::STATUS_PAID]);
                $query->andWhere('student_fee.module =:module', ['module' => \common\models\StudentFee::MODULE_RECHECK_FEE]);
            }
        }

        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if (!empty($this->admission_type) && $this->admission_type == self::IS_APPLIED_ESERVICE) {
                $query->innerJoin('student_fee', 'student.id = student_fee.student_id');
                $query->andWhere('student_fee.status =:feeStatus', ['feeStatus' => \common\models\StudentFee::STATUS_PAID]);
                $query->andWhere('student_fee.module =:module', ['module' => \common\models\StudentFee::MODULE_E_SERVICES]);
            }
            if (!empty($this->admission_type) && $this->admission_type == self::IS_UPGRADED) {
                $query->andWhere('student.course_code = :courseCode', [':courseCode' => \common\models\Course::SECONDARY]);
                $query->andWhere('student.parent_child_id IS NOT NULL');
            }
        }

        // registered_for_exam - only for OBE STREAM CODE 5 
        if (Yii::$app->user->can(\common\models\AuthItem::STUDY_CENTER_APPROVED) && $this->stream_code == \common\models\Stream::STREAM_5CODE) {
            if ($this->registered_for_exam == 1 || $this->registered_for_exam == 2) {
                if ($this->registered_for_exam == self::IS_REGISTERED_FOR_EXAM_YES) {
                    $query->andWhere('student.is_exam_fee =:isRegisteredForExam', [':isRegisteredForExam' => Student::EXAM_FEE_ELIGIBLE]);
                } else {
                    $query->andWhere('student.is_exam_fee IS NULL OR student.is_exam_fee=:isRegisteredForExam', [':isRegisteredForExam' => Student::EXAM_FEE_NOT_ELIGIBLE]);
                }
            }
        }

        if (Yii::$app->user->hasProjectManagerRole()) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_SSSLSG]);
            // $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_UNPAID]);
            $query->andFilterWhere(['student.form_step' => Student::FORM_STEP_FINAL_SUBMITTED]);
        }

        if (Yii::$app->user->hasProjectManagerJEURole()) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA]);
            // $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_UNPAID]);
            // $query->andFilterWhere(['student.form_step' => Student::FORM_STEP_FINAL_SUBMITTED]);
        }

        if ($this->ooscUnpaid == true) {
            $query->andwhere('student.is_special_category = :isSpecialCategory', [':isSpecialCategory' => Student::SPECIAL_CATEGORY_OOSC]);
            $query->andFilterWhere(['student.form_step' => Student::FORM_STEP_FINAL_SUBMITTED]);
            $query->andWhere('student.pay_status = :payStatus', [':payStatus' => Student::PAY_STATUS_UNPAID]);
        }

        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            $query->andFilterWhere([
                'or',
                ['student.stream_code' => Stream::STREAM_1CODE],
                ['student.stream_code' => Stream::STREAM_2CODE],
                ['student.stream_code' => Stream::STREAM_5CODE]
            ]);

            //  $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andFilterWhere(['student.existing_learner' => Student::IS_EXISTING_LEARNER_NO]);

            if (empty($this->admission_type) || ($this->admission_type != self::IS_NEPIA && $this->admission_type != self::IS_JAIL)) {
                $query->andWhere('student.is_nepia IS NULL OR student.is_nepia = :isNepia', [':isNepia' => Student::IS_NEPIA_NO]);
            }

            if ($this->approved) {
                $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            }
            // else {
            //     $query->andWhere('student.application_status != :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            // }

        }

        if (Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasAdmissionApproverRole()) {
        }

        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            $query->andFilterWhere([
                'or',
                ['student.stream_code' => Stream::STREAM_3CODE],
                ['student.stream_code' => Stream::STREAM_4CODE]
            ]);
            $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andFilterWhere(['student.existing_learner' => Student::IS_EXISTING_LEARNER_NO]);

            if ($this->approved) {
                $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            }
            // else {
            //     $query->andWhere('student.application_status != :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            // }  
        }

        if (Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole()) {
            $query->andFilterWhere([
                'or',
                ['student.stream_code' => Stream::STREAM_1CODE],
                ['student.stream_code' => Stream::STREAM_2CODE]
            ]);
            $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andFilterWhere(['student.is_nepia' => Student::IS_NEPIA_YES]);
            $query->andFilterWhere(['student.existing_learner' => Student::IS_EXISTING_LEARNER_NO]);

            if ($this->approved) {
                $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            }
            // else {
            //     $query->andWhere('student.application_status != :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            // }  
        }

        if (Yii::$app->user->hasTocManagerRole() && !empty($this->regional_code)) {
            $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
        }

        if (
            Yii::$app->user->hasOnDemandMakerRole()
            || Yii::$app->user->hasOnDemandCheckerRole()
            || Yii::$app->user->hasAdminRole()
            || Yii::$app->user->hasSubAdminRole()
        ) {

            if (isset($this->exam_from_date) && !empty($this->exam_from_date)) {
                $query->innerJoin('exam_on_demand', 'exam_on_demand.student_id = student.id');
                $query->andWhere('exam_on_demand.confirm_date >= :fromConfirmDate OR exam_on_demand.proposed_date >= :fromConfirmDate', [':fromConfirmDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
            }

            if (!empty($this->exam_from_date) && !empty($this->exam_to_date)) {
                $query->andWhere('exam_on_demand.confirm_date <= :toConfirmDate OR exam_on_demand.proposed_date <= :toConfirmDate', [':toConfirmDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
            }
            if (empty($this->exam_from_date) && !empty($this->exam_to_date)) {
                $query->innerJoin('exam_on_demand', 'exam_on_demand.student_id = student.id');
                $query->andWhere('exam_on_demand.confirm_date <= :toConfirmDate OR exam_on_demand.proposed_date <= :toConfirmDate', [':toConfirmDate' => date('Y-m-d', strtotime($this->exam_from_date))]);
            }
        }

        if ((Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasNodalCenterRole()) && !$this->agniveer) {
            if (!empty($this->unpaid) && Yii::$app->user->hasStudyCenterRole()) {
                $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_UNPAID]);
            } else {
                $query->andFilterWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            }

            // check study-center nodal
            if ($this->isNodal) {

                $query->andWhere('student.reference_no IS NOT NULL');
                $query->andFilterWhere(['student.existing_learner' => Student::IS_EXISTING_LEARNER_NO]);

                $studyCenterModel = \common\models\StudyCenter::findById($this->study_center_id);

                $query->innerJoin('student_study_center', 'student_study_center.student_id = student.id');
                $query->innerJoin('study_center', 'student_study_center.study_center_id = study_center.id');
                $query->andWhere('IFNULL(`student`.`study_center_id`, CASE WHEN student_study_center.perference = 1 THEN student_study_center.`study_center_id` END)');
                $query->andFilterWhere(['study_center.nodal_center_code' => $studyCenterModel['nodal_center_code']]);
                $query->groupBy('student.id');

                $query->andFilterWhere(['student.stream_code' => \common\models\Stream::STREAM_1CODE]);
            } else {
                if (!empty($this->unpaid) && Yii::$app->user->hasStudyCenterRole()) {
                    $query->andFilterWhere([
                        'or',
                        ['student.stream_code' => Stream::STREAM_1CODE],
                        ['student.stream_code' => Stream::STREAM_2CODE],
                        ['student.stream_code' => Stream::STREAM_5CODE]
                    ]);
                    $query->innerJoin('student_study_center', 'student_study_center.student_id = student.id');
                    $query->andWhere('student_study_center.study_center_id =:studyCenterId', [':studyCenterId' => $this->study_center_id]);
                    //$query->andWhere('student_study_center.perference =:perference', [':perference' => StudentStudyCenter::PREFERENCE_1]);
                } else {
                    $query->andFilterWhere([
                        'or',
                        ['student.stream_code' => Stream::STREAM_1CODE],
                        ['student.stream_code' => Stream::STREAM_2CODE],
                        ['student.stream_code' => Stream::STREAM_5CODE]
                    ]);
                    $query->andFilterWhere(['student.study_center_id' => $this->study_center_id]);
                }
            }
            if ($this->approved) {
                $query->andFilterWhere(['student.application_status' => Student::APPLICATION_STATUS_APPROVED]);
            }
        }

        if (!empty($this->study_center_id) && (!Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->hasNodalCenterRole())) {

            $studyCenterStudentIds = [];
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudyCenterId($this->study_center_id);
            if ($studentStudyCenter !== NULL) {
                $studyCenterStudentIds = \yii\helpers\ArrayHelper::getColumn($studentStudyCenter, 'student_id');

                $query->andFilterWhere([
                    'or',
                    ['student.study_center_id' => $this->study_center_id],
                    ['IN', 'student.id', $studyCenterStudentIds]
                ]);
            } else {
                $query->andFilterWhere([
                    'or',
                    ['student.study_center_id' => $this->study_center_id],
                ]);
            }
        }



        $query->andFilterWhere([
            'or',
            ['like', 'student.name', $this->name],
            ['like', 'student.master_name', $this->master_name],
        ]);

        if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasNodalCenterRole()) {
            if (isset($this->enrollment_no) && !empty($this->enrollment_no)) {
                $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
            }
        } else {
            if (isset($this->enrollment_no) && !empty($this->enrollment_no)) {
                $query->andWhere(['like', 'student.enrollment_no', $this->enrollment_no]);
            }
        }

        $query->andFilterWhere([
            'or',
            ['like', 'student.reference_no', $this->reference_no],
            ['like', 'student.email', $this->email],
            ['like', 'student.aadhaar_number', $this->aadhaar_number],
            ['like', 'student.father_name', $this->father_name],
            ['like', 'student.mother_name', $this->mother_name]
        ]);

        if ($this->vos_pay_status) {
            $query->andWhere('student.vos_pay_status = :vosPaid', [':vosPaid' => $this->vos_pay_status]);
        }


        if (isset($this->is_deleted) && $this->is_deleted == \common\models\caching\ModelCache::IS_DELETED_YES) {
            $query->andWhere('student.is_deleted = :isDeleted', [':isDeleted' => $this->is_deleted]);
        }

        if ($this->agniveer) {
            $selectParams = [
                'student_subject.id',
                'student.guid',
                'student.name',
                'enrollment_no',
                'student.email',
                'student.created_on',
                'student_subject.subject_code',
                'student_subject.tma_marks',
                'student_subject.theory_marks',
                'student_subject.practical_marks',
                'subject.name subjectName',
                'subject.tma_max_marks tmaMaxMarks',
                'subject.theory_max_marks theoryMaxMarks',
                'subject.practical_max_marks practMaxMarks',
                'subject.is_practical',
                'subject.is_vocational',
                'student_subject.is_appear',
                'student_subject.awd_status',
            ];

            $query->select($selectParams);
            $query->innerJoin('student_subject', 'student_subject.student_id = student.id');
            $query->innerJoin('subject', 'subject.code = student_subject.subject_code');
            $query->andWhere(['IN', 'student.is_special_category', [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY]]);
            $query->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
            $query->andWhere(['student.pay_status' => Student::PAY_STATUS_PAID]);
            $query->andWhere('subject.is_iti_toc !=:isItiToc', [':isItiToc' => Subject::IS_ITI_TOC]);

            $query->andFilterWhere([
                'student.trade_id' => $this->trade_id,
                'student.study_center_id' => $this->study_center_id,
                'student_subject.subject_code' => $this->subject_code,
            ]);

            if (!empty($this->regional_code)) {
                $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
            }
            if (!empty($this->study_center_id)) {
                $query->andWhere('student.study_center_id =:studyCentreCode', [':studyCentreCode' => $this->study_center_id]);
            }

            if (isset($this->tmaMarksAwarded) && in_array($this->tmaMarksAwarded, ['no', 'yes'])) {
                if ($this->tmaMarksAwarded == 'no') {
                    $query->andWhere('student_subject.tma_marks IS NULL');
                } else {
                    $query->andWhere('student_subject.tma_marks IS NOT NULL');
                }
            }

            if (isset($this->theoryMarksAwarded) && in_array($this->theoryMarksAwarded, ['no', 'yes'])) {
                if ($this->theoryMarksAwarded == 'no') {
                    $query->andWhere('student_subject.theory_marks IS NULL');
                } else {
                    $query->andWhere('student_subject.theory_marks IS NOT NULL');
                }
            }

            if (isset($this->practicalMarksAwarded) && in_array($this->practicalMarksAwarded, ['no', 'yes'])) {
                if ($this->practicalMarksAwarded == 'no') {
                    $query->andWhere('student_subject.practical_marks IS NULL');
                } else {
                    $query->andWhere('student_subject.practical_marks IS NOT NULL');
                }
            }

            if (empty($this->academic_year_code) || empty($this->course_code) || empty($this->stream_code)) {
                throw new \components\exceptions\AppException('Please select Academic Year, Stream Code and Course Code');
            }
        }

        // echo $query->createCommand()->getRawSql();die;

        if (isset($isArray) && !empty($isArray)) {
            return $query->asArray()->all();
        }

        return $dataProvider;
    }

    public function searchForVerifier($params)
    {

        $query = Student::find()
            ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        $query->andFilterWhere(['like', 'student.name', $this->name]);
        $query->orderBy(['student.created_on' => SORT_DESC]);

        return $dataProvider;
    }

    public function searchDeleted($params)
    {
        $query = DeletedPaidStudent::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'id' => $this->id,
            'stream_code' => $this->stream_code,
            'block_code' => $this->block_code,
            'course_code' => $this->course_code
        ]);

        $query->andFilterWhere([
            'AND',
            ['like', 'deleted_paid_student.name', $this->name],
            ['like', 'deleted_paid_student.reference_no', $this->reference_no],
            ['like', 'deleted_paid_student.email', $this->email],
            ['like', 'deleted_paid_student.mobile_no', $this->mobile_no],
        ]);

        return $dataProvider;
    }

    public static function admissionType()
    {
        return [
            self::IS_NEPIA => 'Is Nepia',
            self::IS_JAIL => 'Is Jail',
            self::IS_SPQEM => 'Is SPQEM',
            self::IS_ITI => 'Is ITI',
            self::IS_OBE => 'Is OBE',
            self::IS_APPLIED_ESERVICE => 'Applied E-Service',
            self::IS_UPGRADED => 'Upgrated 10 to 12',
            self::IS_GENERAL => 'Is General',
            self::IS_ORMAS => 'Is ORMAS',
            self::IS_UN_WOMEN => 'Is UN Women',
            self::IS_DELHI_GOVT => 'Is Delhi Govt.',
            self::IS_SSSLSG => 'Is SSSLSG.',
            self::IS_TEJASWINI => 'Is Tejaswini'

        ];
    }

    public static function getResultStatus()
    {
        return [
            Student::IS_RESULT_PASS => 'Passed',
            Student::IS_RESULT_PASS_ATTEMPTED => 'Passed Attempted',
            Student::IS_RESULT_FAIL => 'Failed',
            Student::IS_RESULT_FAIL_ATTEMPTED => 'Failed Attempted',
            Student::IS_RESULT_BLOCKED_YES => 'Blocked',
        ];
    }
}
