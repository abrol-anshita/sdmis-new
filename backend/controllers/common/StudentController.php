<?php

namespace backend\controllers\common;

use Yii;
use common\models\caching\ModelCache;
use yii\helpers\Json;
use common\models\Student;
use common\models\Stream;
use common\models\Permission;
use common\models\StudentActivity;
use common\models\StudentStudyCenter;
use components\Security;
use common\models\AccountHead;
use common\models\StudentFee;
use common\models\StudentPreviousSubject;
use common\models\StudentSubject;
use common\models\Transaction;
use yii\data\ActiveDataProvider;
use common\models\AuthItem;
use common\models\Course;
use common\models\StudyCenter;
use common\models\LogUnmask;
use common\models\User;
use common\models\LogAwdStudentSubject;
use common\models\StudentDocument;
use components\exceptions\AppException;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \backend\controllers\AdminController
{
    protected $regionalCode = NULL;
    protected $studyCenterId = NULL;
    protected $verifierId = NULL;
    protected $approverId = NULL;
    protected $subjectExpertId = NULL;

    protected $paid = FALSE;
    protected $approved = FALSE;
    protected $unpaid = FALSE;
    protected $examFeePaid = FALSE;
    protected $ooscUnpaid = FALSE;
    protected $isNodal = FALSE;
    protected $recheckFeePaid = FALSE;
    protected $isSpecialCategory = NULL;
    protected $agniveer = FALSE;

    protected $isObeStudyCentre = FALSE;

    use \backend\controllers\traits\StudentTrait;
    use \backend\controllers\traits\StudentPhotoTrait;
    use \backend\controllers\traits\StudentExportTrait;
    use \backend\controllers\traits\StudentAttendanceTrait;
    use \backend\controllers\traits\StudentActivityTrait;
    use \backend\controllers\traits\StudentMessageTrait;
    use \backend\controllers\traits\StudentStudyCenterTrait;
    use \backend\controllers\traits\StudentTmaTrait;
    use \backend\controllers\traits\StudentResultEntryTrait;
    use \backend\controllers\traits\StudentDeleteTrait;


    public function beforeAction($action)
    {
        //This is use in ajax calls

        // $openActions = ['index', 'paid', 'unpaid', 'exam-fee-paid', 'recheck-fee-paid', 'export', 'view-details', 'deleted-index', 'restore-deleted-student', 'comment', 'change-is-consumed', 'bulk-payment', 'bulk-payment-select-student-subjects', 'bulk-payment-exam-fee', 'schedule', 'call-student', 'verify-student-digi-locker', 'change-subject-toc', 'student-video-screen', 're-register-student', 'clear-cache', 'download-address', 'attendance', 'activity', 'all-activity', 'activity-report', 'send-message', 'send-email', 'tma-student-subject-list', 'tma-mapped-student-subject-list', 'rc-and-ai-wise-re-allocate-tma', 're-allocation', 'allocate-tma', 're-allocate-rma', 'bulk-un-allocate-student-tma', 'result-entry', 'result-summary', 'unpaid-delete'];
        // // $authorizedActions = ['posc-unpaid', 'notification', 'add-short-fee', 'update', 'update-student-basic-details', 'delete', 'document', 'reject-admission', 'un-reject-admission', 'reject-application', 'bulk-confirm-admission', 'verify-admission', 'allocate-center', 'hall-ticket', 'id-card', 'print-form', 'view-transaction', 'change-password', 'cancel-verification', 'qrcode', 'auto-login', 'queue-transaction', 'queue-reference', 'update-book-status', 'document-archive', 'change-block', 'bulk-id-card', 'delete-subject', 'get-user', 'assign-user', 'marksheet-status-update', 'delete-short-fee', 'approve-reject-video', 'secrecy', 'toc', 'admission-export', 'photo-export', 'export-student', 'load-study-center-modal', 'find-study-center', 'save-study-center', 'delete-study-center', 'preference', 'tma-list', 'tma-archived-list', 'tma-received-list', 'tma-archived-received-list', 'tma-late-ree-received-list', 'is-tma-checked', 'update-tma-marks', 'bulk-freeze-tma', 'bulk-receive-tma', 'export-previous-tma', 'export-late-tma', 'tma-report', 'tma-previous-report', 'tma-late-report', 'gma-marks', 'tma-student-re-allocation-subject-list', 'get-subject-expert-data', 'export-allocated-and-unevaluated-tma', 'result-details', 'obe-result-report', 'obe-result-export'];
        // $allowActions = [];
        // if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()) {
        //     $allowActions = ['approved', 'unpaid', 'paid', 'export', 'view-details', 'load-study-center-modal', 'find-study-center', 'save-study-center', 'delete-study-center', 'update-tma-marks','call-student','verify-student-digi-locker','rc-and-ai-wise-re-allocate-tma','tma-student-re-allocation-subject-list','re-allocation','re-allocate-tma','get-subject-expert-data','get-study-center','allocated-and-un-evaluated-tma','bulk-un-allocate-student-tma','queue-transaction','schedule', 'verify-admission', 'reject-application', 'allocate-center', 'attendance','add-short-fee','delete-short-fee'];
        // }

        // if (Yii::$app->user->hasRegionalCenterRole() ) {
        //     $allowActions = ['approved', 'unpaid', 'paid', 'export', 'view-details','allocated-and-un-evaluated-tma','bulk-un-allocate-student-tma','rc-and-ai-wise-re-allocate-tma','tma-student-re-allocation-subject-list','re-allocation','re-allocate-tma','get-subject-expert-data','get-study-center','queue-transaction','schedule'];
        // }

        // if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
        //     array_push($allowActions, 'paid', 'approved', 'toc', 'view-details', 'queue-reference','verify-student-digi-locker','queue-transaction','schedule', 'verify-admission', 'allocate-center');
        // }

        // if (Yii::$app->user->hasAdmissionVerifierRole()) {
        //     array_push($allowActions, 'paid', 'approved', 'view-details');
        // }

        // if (Yii::$app->user->hasStudyCenterProjectRole()) {
        //     array_push($allowActions,'notification','document', 'reject-application', 'verify-admission');
        // }


        // if (Yii::$app->user->hasAdmissionApproverRole()) {
        //     array_push($allowActions, 'paid', 'approved', 'admission-export', 'view-details');
        // }

        // if (Yii::$app->user->hasMakerRole() 
        //         || Yii::$app->user->hasOnDemandMakerRole() 
        //         || Yii::$app->user->hasOnDemandCheckerRole()
        //         || Yii::$app->user->hasVerifierRole()) {
        //     $allowActions[] = 'send-email';
        //     $allowActions[] = 'send-message';
        //     $allowActions[] = 'admission-export';
        // }

        // if (Yii::$app->user->hasStudentEserviceMakerRole() || Yii::$app->user->hasStudentEserviceVerifierRole() || Yii::$app->user->hasStudentEserviceApproverRole()
        //     || Yii::$app->user->hasAsstSSSRole()
        //     || Yii::$app->user->hasSOSSSRole()  || Yii::$app->user->hasJDSSSRole()
        //     || Yii::$app->user->hasResultCorrectionVeRole()
        //         || Yii::$app->user->hasDdEvaluationRole()
        //         || Yii::$app->user->hasRCellStaffRole() || Yii::$app->user->hasSpotEvaluationCentreRole()) {
        //     $allowActions = ['view-details','verify-student-digi-locker', 'call-student','schedule'];
        // }

        // if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasRcExaminationRole() ||
        // Yii::$app->user->hasAllRcExaminationRole() || Yii::$app->user->hasProjectManagerRole()) {
        //     $allowActions = ['approved', 'paid','unpaid', 'oosc-unpaid', 'register-student','allocate-tma', 'update-tma-marks', 'bulk-freeze-tma', 'tma-report', 'export-tma', 'bulk-receive-tma','verify-student-digi-locker', 'call-student','is-tma-checked','queue-transaction', 'schedule', 'tma-received-list', 'tma-archived-received-list', 'tma-late-fee-received-list', 'tma-recieved-rc-ai', 'tma-list', 'tma-archived-list', 'tma-late-fee-list', 'result-summary',];
        // }

        // if (Yii::$app->user->hasNodalCenterRole()) {
        //     $allowActions = ['paid', 'bulk-id-card', 'qrcode','call-student','schedule'];
        // }

        // if (Yii::$app->user->hasSubjectExpertRole()) {
        //     $allowActions = ['tma-marks', 'tma-listing'];
        // }

        // if ( Yii::$app->user->hasStudyCenterRole()) {
        //     array_push($allowActions, 'allocated-and-un-evaluated-tma', 'bulk-un-allocate-student-tma', 'payment-history', 'study-material-dispatch', 'study-center-list', 'pcp-schedule-student-count', 'batch', 'calendar', 'edit-profile', 'renewal', 'accreditation-save', 'tma-student-subject-list', 'tma-mapped-student-subject-list', 'bulk-payment', 'bulk-payment-select-student-subjects', 'bulk-payment-exam-fee', 'view-details','result-entry','result-summary','result-details','obe-result-report','index');
        // }

        // if (Yii::$app->user->hasNodalCenterRole() || Yii::$app->user->hasStudyCenterRole()) {
        //     $allowActions[] = 'send-email';
        //     $allowActions[] = 'send-message';
        // }

        // if (Yii::$app->user->hasMediaUserRole()) {
        //     $allowActions = ['student-video-screen', 'approve-reject-video'];
        // }

        // if(Yii::$app->user->hasAccountantRole()){
        //     $allowActions = ['paid', 'unpaid', 'view-details','schedule'];
        // }

        // if(Yii::$app->user->hasNepiaCheckerRole()){
        //     $allowActions = ['paid', 'approved', 'view-details', 'schedule', 'notification', 'document', 'reject-application', 'verify-admission', 'document-archive', 'add-short-fee'];
        // }

        // if(Yii::$app->user->hasNepiaMakerRole()){
        //     $allowActions = ['paid', 'approved', 'view-details', 'schedule', 'notification', 'document', 'reject-application', 'verify-admission', 'document-archive', 'add-short-fee', 'allocate-center', 'cancel-verification', 'queue-reference', 'print-form', 'view-transaction', 'queue-transaction'];
        // }

        // if(Yii::$app->user->hasProjectManagerJEURole() || Yii::$app->user->hasProjectManagerRole()){
        //     array_push($allowActions, 'index', 'approved', 'unpaid', 'paid', 'view-details', 'bulk-payment', 'bulk-payment-select-student-subjects', 'bulk-payment-exam-fee');
        // }

        // // print_r($allowActions);die;

        // if (Yii::$app->user->hasTocManagerRole()){
        //     $allowActions = ['index', 'view-details'];
        // }
        // array_push($allowActions, 'comment', 'activity', 'all-activity', 'activity-report');

        // if (Yii::$app->user->hasMPDDRole()) {
        //     array_push($allowActions, 'index');
        // }
        // if (Yii::$app->user->hasDevRole()){
        //     $allowActions = ['index', 'view-details', 'deleted-index'];
        // }
        // // echo $action->id;die;
        // //  print_r($allowActions);die;
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     // if (Yii::$app->controller->id == "student" && 
        //     if (!\yii\helpers\ArrayHelper::isIn($action->id, $allowActions) && \yii\helpers\ArrayHelper::isIn($action->id, $openActions)) {
        //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        //     }
        // }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        try {
            $model = new \common\models\search\StudentSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $model->paid = $this->paid;
            $model->approved = $this->approved;
            $model->unpaid = $this->unpaid;
            $model->examFeePaid = $this->examFeePaid;
            $model->ooscUnpaid = $this->ooscUnpaid;
            $model->isNodal = $this->isNodal;
            $model->recheckFeePaid = $this->recheckFeePaid;
            $model->verified_by = $this->verifierId;
            $model->approved_by = $this->approverId;
            $model->agniveer = $this->agniveer;
            $model->is_special_category = $this->isSpecialCategory;

            $requestParams = \Yii::$app->request->queryParams;
            $requestParams['selectCols'] = array(
                'student.id',
                'student.pay_status',
                'student.guid',
                'student.name',
                'student.father_name',
                'reference_no',
                'enrollment_no',
                'student.email',
                'student.mobile_no',
                'student.block_code',
                'student.course_code',
                'student_profile.is_books_sent',
                'student.created_on',
                'student.is_special_category',
                'student.academic_year_code',
                'student.is_exam_fee',
                'student.admission_type',
                'student.stream_code',
                'student.application_status',
                'student_profile.religion_id',
                'student.medium_code',
                'student_profile.is_books_received',
                'student_profile.books_received_response_date',
                'student_profile.tracking_no',
                'student.trade_id',
                'student.identity_no',
                'student.identity_type',
                'student.trade_id'
                // new \yii\db\Expression("
                //   GROUP_CONCAT(student_document.is_approved) AS studentDocumentStatus
                // ")
            );

            // $requestParams['joinStudentDocument'] = 'leftJoin';

            if (empty($requestParams['StudentSearch'])) {
                $academicYearModel = \common\models\AcademicYear::findOngoingAcademicYear();
                if (!empty($academicYearModel)) {
                    $requestParams['StudentSearch']['academic_year_code'] =  $academicYearModel['code'];
                }
            }

            if (Yii::$app->user->hasRegionalCenterRole()) {
                $model->regional_code = Yii::$app->user->getRegionalCentres();

                if (!empty($model->regional_code)) {
                    $requestParams['StudentSearch']['regional_code'] =  $model->regional_code;
                }
            }
            //print_r($requestParams);die;

            $dataProvider = [];
            $renderView = !$this->approved ? 'index' : 'approved';
            if ((!$this->agniveer) ||  ($this->agniveer && $this->showAgniveerData($requestParams))) {
                $dataProvider = $model->search($requestParams);
            }

            $renderViewData = [
                'searchModel' => $model,
                'dataProvider' => $dataProvider,
                'isObeStudyCentre' => $this->isObeStudyCentre
            ];

            if ($this->agniveer) {
                $renderView = 'agniveer';
            }

            return $this->render($renderView, $renderViewData);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * return true if required filters selected for agniveer data to show
     * @return boolean 
     */
    private function showAgniveerData($requestParams)
    {
        return !empty($requestParams['StudentSearch']['academic_year_code']) &&
            !empty($requestParams['StudentSearch']['stream_code']) &&
            !empty($requestParams['StudentSearch']['course_code']);
    }

    public function actionPaid()
    {
        if (!Yii::$app->user->can(AuthItem::PAID_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->paid = TRUE;
        return $this->actionIndex();
    }

    public function actionUnpaid()
    {
        if (!Yii::$app->user->can(AuthItem::UNPAID_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->unpaid = TRUE;
        return $this->actionIndex();
    }

    public function actionOoscUnpaid()
    {
        if (!Yii::$app->user->can(AuthItem::OOSC_UNPAID)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->ooscUnpaid = TRUE;
        $this->unpaid = TRUE;
        return $this->actionIndex();
    }

    public function actionExamFeePaid()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_FEE_PAID)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->examFeePaid = TRUE;
        return $this->actionIndex();
    }

    public function actionRecheckFeePaid()
    {
        if (!Yii::$app->user->can(AuthItem::RECHECK_FEE_PAID)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->recheckFeePaid = TRUE;
        return $this->actionIndex();
    }

    public function actionDownload()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_DATA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new \common\models\search\StudentSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $searchParams = \Yii::$app->request->queryParams;
            $studentData = $model->search($searchParams, TRUE);

            $mappingFields = [
                'reference_no' => 'REFERENCE',
                'name' => 'NAME',
            ];

            $filename = "student_" . time() . '.csv';
            if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                $mappingFields = [
                    'reference_no' => 'REFERENCE',
                    'name' => 'NAME',
                ];
            }

            $headerFields = $columns = [];
            foreach ($mappingFields as $key => $field) {
                $headerFields[] = $field;
                $columns[] = $key;
            }

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    for ($j = 0; $j < count($columns); $j++) {
                        $output .= '"' . $student[$columns[$j]] . '",';
                    }
                    $output .= "\r\n";
                }
            }

            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionExport()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_DATA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new \common\models\search\StudentSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $searchParams = \Yii::$app->request->queryParams;
            $records = $model->search($searchParams, TRUE);

            $output = "";
            $filename = "student_" . time() . '.csv';
            if (YII::$app->user->hasMPDDRole()) {
                $headerFields = ['REGION', 'ENROL', 'ENROL_N', 'NAME', 'FNAME', 'MNAME', 'GNAME', 'ADD1', 'ADD2', 'ADD3', 'STATE', 'DISTT', 'PIN', 'COURSE', 'MEDIUM', 'AINO1', 'RC_CODE', 'Subject1', 'Subject2', 'Subject3', 'Subject4', 'Subject5', 'AddSubject1', 'AddSubject2', 'DownDate'];

                for ($f = 0; $f < count($headerFields); $f++):
                    $output .= '"' . $headerFields[$f] . '",';
                endfor;
                $output .= "\r\n";

                $stateData = \components\Helper::buildModelData(\common\models\location\State::getAll(['selectCols' => ['code','name']]),'code');
                $districtData = \components\Helper::buildModelData(\common\models\location\District::getAll(['selectCols' => ['code','name']]),'code');
                $coursesData = \components\Helper::buildModelData(\common\models\Course::getAll(['selectCols' => ['code','name']]),'code');
                
                // echo "<pre>";
                // print_r($records);
                // // print_r($subjects);
                // die;
                
                $i = 1;
                $ids = '';
                $studentIds = \yii\helpers\ArrayHelper::getColumn($records,'id',false);
                $subjects = \common\models\StudentSubject::getStudentSubject($studentIds);
                $studentStudyCenterIds = \yii\helpers\ArrayHelper::getColumn($records,'study_center_id',false);
                // echo "<pre>";
                $studentStudyCenterIds = array_unique($studentStudyCenterIds);
                
                $studyCenters = \common\models\StudyCenter::getAll(['selectCols' => ['id','code'],'id' => $studentStudyCenterIds]);
                // echo '------------------------------------------';
                // print_r($studyCenters);
                $studyCenters = \components\Helper::buildModelData($studyCenters,'id');
               
                // echo "<pre>";
                // print_r($studyCenters);
                // // print_r($subjects);
                // die;
                foreach ($records as $data) {

                    // $subjects = \common\models\StudentSubject::getStudentSubject($data->id);
                    $studyCenter = (isset($data->studyCenter->code)) ? $data->studyCenter->code : '';

                    if (empty($data->publisher_download_date)) {
                        $ids .=  "'" . $data->id . "', ";
                    }

                    $state = !empty( $stateData[$data->state_code] ) ? $stateData[$data->state_code] : '' ;
                    $district = !empty( $coursesData[$data->district_code] ) ? $coursesData[$data->district_code] : '' ;
                    $course = !empty( $districtData[$data->course_code] ) ? $districtData[$data->course_code] : '' ;

                    $output .= '"' . $data->regional_code . '",';
                    $output .= '"' . $data->reference_no . '",';
                    $output .= '"' . $data->enrollment_no . '",';
                    $output .= '"' . $data->name . '",';
                    $output .= '"' . $data->father_name . '",';
                    $output .= '"' . $data->mother_name . '",';
                    $output .= '"",';
                    $output .= '"' . $data->house_number . '",';
                    $output .= '"' . $data->street . '",';
                    $output .= '"' . $data->village . '",';
                    $output .= '"' . $state . '",';
                    $output .= '"' . $district . '",';
                    $output .= '"' . $data->pincode . '",';
                    $output .= '"' . $course . '",';
                    $output .= '"' . $data->medium_code . '",';
                    $output .= '"' . $studyCenter . '",';
                    $output .= '"' . $data->regional_code . '",';

                    // foreach ($subjects as $key => $subject) {
                    //     $output .= '"' . $subject . '",';
                    // }

                    $output .= ( '",' . implode(',"', $subjects) . '",' );

                    for ($i = count($subjects); $i < 7; $i++) {
                        $output .= '"",';
                    }

                    $output .= '"' . date('d-m-Y') . '",';
                    $output .= "\r\n";
                    $i++;
                }

                $ids = rtrim($ids, ", ");
                if (!empty($ids)) {
                    \common\models\StudentProfile::updateAll(['publisher_download_date' => date('Y-m-d')], "student_id IN ({$ids})");
                }

                $filename = 'publisher_' . time() . '.csv';
            }

            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            Yii::$app->end();
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionViewDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_STUDENT_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);
        $formativeSubjectData = [];
        $summativeSubjectData = [];
        if($model->stream_code == Stream::STREAM_1CODE){
            $formativeSubjectData = \common\models\Student::getFormativeSubjects($model->enrollment_no);
        }
        $summativeSubjectData = \common\models\Student::getSummativeSubjects($model->enrollment_no);
        return $this->render('view_details', [
            'model' => $model,
            'formativeSubjectData' => $formativeSubjectData,
            'summativeSubjectData' => $summativeSubjectData
        ]);
    }

    public function actionNotification()
    {
        if (!Yii::$app->user->can(AuthItem::SEND_MESSAGE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if ((!isset($postParams['studentGuid']) || empty($postParams['studentGuid']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        if (!isset($postParams['reason']) || empty($postParams['reason'])) {
            throw new \components\exceptions\AppException('Oops! Document rejection reason can not be empty.');
        }

        // if (!Yii::$app->user->hasMakerRole() 
        //         && !Yii::$app->user->hasOnDemandMakerRole() 
        //         && !Yii::$app->user->hasSubAdminRole() 
        //         && !Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasVerifierRole() 
        //         && !Yii::$app->user->hasOnDemandCheckerRole()
        //         && !Yii::$app->user->hasNepiaMakerRole()
        //         && !Yii::$app->user->hasNepiaCheckerRole()
        //         && !Yii::$app->user->hasAdmissionVerifierRole()
        //         && !Yii::$app->user->hasAdmissionApproverRole()
        //         && !Yii::$app->user->hasStudyCenterProjectRole()
        //         ) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }

        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);

        try {

            $model->application_status = Student::APPLICATION_STATUS_DOC_REQUIRED;
            if ($model->save(TRUE, ['application_status'])) {
                $data = [
                    'student_id' => $model->id,
                    'message' => $postParams['reason'],
                    'type' => \common\models\Notification::TYPE_DOC_REQUIRED,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->id,
                    'application_status' => $model->application_status,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                    'user_by' => Yii::$app->user->id
                ]);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionAddShortFee($guid, $type = [])
    {
        if (!Yii::$app->user->can(AuthItem::ADD_SHORT_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);

        $feeModel = new \backend\models\ShortFee;
        $feeModel->student_id = $model->id;
        $feeModel->stream_code = $model->stream_code;

        $studentFeeModel = \common\models\StudentFee::findByStudentId($model->id, [
            'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
            'payStatus' => 0
        ]);

        if (!empty($studentFeeModel)) {
            $feeModel->amount = $studentFeeModel['total_fee'];
            $feeModel->account_head = $studentFeeModel['account_head'];
            if ($feeModel->account_head == AccountHead::TYPE_PUBLIC_EXAMINATION) {
                $feeModel->public_exam_month = substr($studentFeeModel['account_sub_head'], 3, 2);
                $feeModel->short_fee_type = substr($studentFeeModel['account_sub_head'], 5, 1);
            }
            if ($feeModel->account_head == AccountHead::TYPE_E_SERVICES) {
                $feeModel->e_service = (substr($studentFeeModel['account_sub_head'], 3, 1) == 0) ? substr($studentFeeModel['account_sub_head'], 4, 1) : substr($studentFeeModel['account_sub_head'], 3, 2);
                $feeModel->short_fee_type = substr($studentFeeModel['account_sub_head'], 5, 1);
            }
            if ($feeModel->account_head == AccountHead::TYPE_RESULT) {
                $feeModel->result_account_sub_head = $studentFeeModel['account_sub_head'];
            }
        }

        if (Yii::$app->request->isPost) {
            if ($feeModel->load(Yii::$app->request->post()) && $feeModel->validate() && $feeModel->save()) {
                $this->setSuccessMessage('Short fee Added successfully.');
                return $this->redirect(['view-details', 'guid' => $guid]);
            }
        }

        return $this->render('short_fee', [
            'model' => $feeModel,
            'saved' => 0,
            'type' => $type
        ]);
    }

    public function actionUpdate($guid)
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!\Yii::$app->user->hasAdminRole() 
        //         && !\Yii::$app->user->hasSubAdminRole() 
        //         && !\Yii::$app->user->hasOnDemandMakerRole()
        //         && !\Yii::$app->user->hasMakerRole()
        //         && !\Yii::$app->user->hasNodalCenterRole()
        //         && !\Yii::$app->user->hasProjectManagerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }

        $studentModel = $this->findByModel($guid);
        if (!\Yii::$app->user->hasAdminRole() && !\Yii::$app->user->hasSubAdminRole()) {
            if ($studentModel->pay_status == Student::PAY_STATUS_UNPAID || $studentModel->existing_learner == 1) {
                throw new \components\exceptions\AppException("Oops! You cannot update student basic information.");
            }
        }

        //        if (in_array($studentModel->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED, Student::APPLICATION_STATUS_REJECTED])) {
        //            throw new \components\exceptions\AppException("Oops! You cannot update student basic information.");
        //        }

        $model = new \backend\models\BasicDetailForm;
        $model->attributes = $studentModel->attributes;
        $model->scenario = \backend\models\BasicDetailForm::SCENARIO_UPDATE_PAID;

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $postParams['BasicDetailForm']['date_of_birth'] = date('Y-m-d', strtotime($postParams['BasicDetailForm']['date_of_birth']));
            if ($model->load($postParams) && $model->validate() && $model->save()) {
                $model->saveStudentActivityLog($studentModel, $postParams['BasicDetailForm']);
                $this->setSuccessMessage('Student basic details has been updated successfully.');
                return $this->redirect(['view-details', 'guid' => $guid]);
            }
        }
        $model->date_of_birth = date('d-m-Y', strtotime($studentModel->date_of_birth));
        return $this->render('update', [
            'model' => $model,
            'studentModel' => $studentModel
        ]);
    }

    public function actionUpdateStudentBasicDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_STUDENT_BASIC_DETAIL) && !\Yii::$app->user->hasProjectManagerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $studentModel = $this->findByModel($guid);

        $model = new \backend\models\BasicDetailForm;
        $model->attributes = $studentModel->attributes;
        $model->scenario = \backend\models\BasicDetailForm::SCENARIO_UPDATE_UNPAID;
        if (Yii::$app->request->isPost) {
            try {
                $postParams = Yii::$app->request->post();
                $postParams['BasicDetailForm']['date_of_birth'] = date('Y-m-d', strtotime($postParams['BasicDetailForm']['date_of_birth']));
                if ($model->load($postParams) && $model->validate() && $model->save()) {
                    $model->saveStudentActivityLog($studentModel, $postParams['BasicDetailForm']);
                    $this->setSuccessMessage('Student basic details has been updated successfully.');
                    return $this->redirect(['view-details', 'guid' => $guid]);
                } else {
                    $error = '';
                    foreach ($model->errors as $key => $inner) {
                        foreach ($inner as $val) {
                            $error .= $val . " ";
                        }
                    }
                    $this->setErrorMessage($error);
                }
            } catch (\Exception $ex) {
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        return $this->redirect(['view-details', 'guid' => $guid]);
    }


    public function actionDeleteUnpaid($guid)
    {
        //$postData = Yii::$app->request->post();

        if (empty($guid)) {
            throw new \components\exceptions\AppException('Missing Required Parameters.');
        }
        
        if (!Yii::$app->user->can(AuthItem::STUDENT_UNPAID_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['selectCols'] = ['id', 'guid', 'pay_status'];
        $model = Student::findByGuid($guid, $params);
        if($model['pay_status'] == Student::PAY_STATUS_PAID){
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        Student::deleteSingle($model['id']);
        $this->setSuccessMessage('Record Deleted Successfully');
        return $this->redirect(Yii::$app->request->referrer);
        
    }

    public function actionUpdateQualification($guid)
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_STUDENT) || !\Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $studentModel = $this->findByModel($guid);

        $model = new \backend\models\BasicDetailForm;
        $model->attributes = $studentModel->attributes;
        $model->scenario = \backend\models\BasicDetailForm::SCENARIO_UPDATE_QUALIFICATION;

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            if ($studentModel->part_admission == 0 && $postParams['BasicDetailForm']['part_admission'] == 1) {
                if ($studentModel->course_code == Course::SECONDARY && $studentModel->is_toc == 1) {
                    throw new AppException('You can not update part admission if student has TOC');
                }
                if (count($studentModel->studentSubjects) > 4) {
                    throw new AppException('Maximum subjects allowed for part admission are 4');
                    return $this->redirect(['view-details', 'guid' => $guid]);
                }
            }
            if ($model->load($postParams) && $model->validate() && $model->save()) {
                $model->saveStudentActivityLog($studentModel, $postParams['BasicDetailForm']);
                $this->setSuccessMessage('Student basic details has been updated successfully.');
                return $this->redirect(['view-details', 'guid' => $guid]);
            }
        }
        return $this->render('update', [
            'model' => $model,
            'studentModel' => $studentModel
        ]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::DELETE_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = $this->findByModel($guid);
        if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $childStudentModel = Student::findByParentChildId($model->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if (!empty($childStudentModel)) {
                    $childStudentModel->parent_child_id = NULL;
                    $childStudentModel->save(true, ['parent_child_id']);
                }
                $model->getAllStudentRelatedData($model);
                $model->delete();
                $this->setSuccessMessage('Student deleted successfully.');
                $transaction->commit();
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['student/index']));
        }
        if ($model->pay_status == \common\models\Student::PAY_STATUS_PAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $allDummyData = $model->getAllStudentRelatedData($model); //Getting data of all related models   
                // save data in deleted_paid_student table
                $deletedPaidStudent = new \common\models\base\DeletedPaidStudent;
                $deletedPaidStudent->setAttributes($model->getAttributes(), false);
                $deletedPaidStudent->data = Json::encode($allDummyData); // json encode them
                $deletedPaidStudent->created_by = Yii::$app->user->identity->id; // json encode them
                $deletedPaidStudent->save();

                $model->delete();
                $transaction->commit();
                $this->setSuccessMessage('Student deleted successfully.');
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['student/index']));
        }
    }

    public function actionDeletedIndex()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_DELETE_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new \common\models\search\StudentSearch;
            $dataProvider = $model->searchDeleted(\Yii::$app->request->queryParams);
            return $this->render('deleted_student', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider
            ]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionRestoreDeletedStudent($id)
    {
        if (!Yii::$app->user->can(AuthItem::RESTORE_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->request->isPost) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $studentModel = new \common\models\Student;
                $deletedPaidStudentData =  \common\models\DeletedPaidStudent::getDataForRestore($id);

                $studentModel->setAttributes($deletedPaidStudentData['studentData'], false);
                $studentModel->beanstalk_job_id = NULL;
                if (empty($studentModel->is_special_category)) {
                    $studentModel->is_special_category = 0;
                }
                if (empty($studentModel->command_id)) {
                    $studentModel->command_id = 0;
                }
                if (empty($studentModel->is_self_certificate)) {
                    $studentModel->is_self_certificate = 0;
                }
                if (empty($studentModel->is_army_ward)) {
                    $studentModel->is_army_ward = 0;
                }
                if (empty($studentModel->same_as_permanent_address)) {
                    $studentModel->same_as_permanent_address = 0;
                }

                if (empty($studentModel->persuing_pilot_licence)) {
                    $studentModel->persuing_pilot_licence = 0;
                }

                if (empty($studentModel->aadhaar_number)) {
                    $studentModel->aadhaar_number = NULL;
                }

                if (empty($studentModel->is_exserviceman)) {
                    $studentModel->is_exserviceman = 0;
                }
                if ($studentModel->validate() && $studentModel->save()) {
                    $result = \common\models\DeletedPaidStudent::restoreRelatedData($deletedPaidStudentData);
                    // After restore, the record should be removed from deleted_paid_student table
                    if ($result == true) {
                        \Yii::$app->db->createCommand()->delete('deleted_paid_student', ['id' => $id])->execute();
                    }
                    $transaction->commit();
                    $this->setSuccessMessage('Student restored successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['student/deleted-index']));
                }
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($studentModel, ['header' => '']));
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
    }

    public function actionDocument()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_STUDENT_DOCUMENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if ((!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) || (!isset($postParams['mediaId']) || empty($postParams['mediaId']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        if (isset($postParams['approved']) && !$postParams['approved'] && empty($postParams['reason'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        // if (!Yii::$app->user->hasMakerRole() 
        //            && !Yii::$app->user->hasOnDemandMakerRole()
        //            && !Yii::$app->user->hasSubAdminRole()
        //            && !Yii::$app->user->hasAdminRole()
        //            && !Yii::$app->user->hasVerifierRole()
        //            && !Yii::$app->user->hasOnDemandCheckerRole()
        //            && !Yii::$app->user->hasNepiaCheckerRole()
        //            && !Yii::$app->user->hasNepiaMakerRole()
        //            && !Yii::$app->user->hasAdmissionVerifierRole()
        //            && !Yii::$app->user->hasAdmissionApproverRole()) {
        //    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        // }

        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);
        if ($model->application_status == Student::APPLICATION_STATUS_APPROVED || $model->application_status == Student::APPLICATION_STATUS_REJECTED || $model->application_status == Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('Oops! Your admission has been already approved. so you can not approve/reject this document.');
        }

        $mediaModel = \common\models\Media::findById($postParams['mediaId']);
        if ($mediaModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = [
            'mediaId' => $mediaModel['id'],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ];

        $documentModel = \common\models\StudentDocument::findByStudentId($model->id, $queryParams);
        if ($documentModel === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student document doesn't exist or deleted.");
        }

        // On Demand maker or RC checker can not approve rejected document.
        if ($documentModel->is_approved == \common\models\StudentDocument::IS_REJECTED_YES) {
            if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasNepiaCheckerRole()) {
                throw new \components\exceptions\AppException("Oops! You are trying to access document already rejected.");
            }
        }

        $documentModel->is_approved = (isset($postParams['approved']) && $postParams['approved']) ? \common\models\StudentDocument::IS_APPROVED_YES : \common\models\StudentDocument::IS_REJECTED_YES;
        $documentModel->modified_by = Yii::$app->user->id;
        $documentModel->modified_on = time();
        if ($documentModel->save(TRUE, ['is_approved', 'modified_by', 'modified_on'])) {
            if (isset($postParams['approved']) && !$postParams['approved']) {
                $data = [
                    'student_id' => $model->id,
                    'student_document_id' => $documentModel['id'],
                    'message' => $postParams['reason'],
                    'type' => \common\models\Notification::TYPE_DOC_REJECTED,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);
            }
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    /**
     * block Admission Paramentaly due to improper activity & duplicate application
     * 
     */
    public function actionRejectAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::REJECT_ADM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['guid']) || empty($postParams['guid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update student doesn't exist.");
        }

        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = $this->findByModel($postParams['guid']);
        $this->__validateAccess($model);

        if ($model->application_status == Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException("Oops! Student has been already rejected.");
        }

        try {

            if (
                $model->application_status == Student::APPLICATION_STATUS_APPROVED
                || $model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ) {
                Student::rejectAdmission($model->id, $model);
            } elseif (
                $model->application_status !== Student::APPLICATION_STATUS_APPROVED
                || $model->application_status !== Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ) {
                $model->application_status = Student::APPLICATION_PERMANENTLY_REJECTED;
                $model->save(TRUE, ['application_status']);
            }

            $message = !empty($postParams['message']) ? $postParams['message'] : 'Admission rejected.';

            $data = [
                'student_id' => $model->id,
                'type' => \common\models\Notification::TYPE_REJECT_ADMISSION,
                'message' => $message,
                'user_created_by' => Yii::$app->user->id
            ];
            (new \common\models\Notification)->saveNotification($data);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    /**
     * Un-reject admissions | Set the application state to pending.
     */
    public function actionUnRejectAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::UNREJECT_ADM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update student doesn't exist.");
        }

        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);

        if ($model->application_status == Student::APPLICATION_STATUS_PENDING) {
            throw new \components\exceptions\AppException("Oops! Student has been already pending.");
        }

        try {
            if ($model->application_status == Student::APPLICATION_STATUS_REJECTED || $model->application_status == Student::APPLICATION_PERMANENTLY_REJECTED) {
                $model->application_status = Student::APPLICATION_STATUS_PENDING;
                $model->save(TRUE, ['application_status']);
            }

            $message = !empty($postParams['message']) ? $postParams['message'] : 'Admission Un-rejected.';

            $data = [
                'student_id' => $model->id,
                'type' => \common\models\Notification::TYPE_UNREJECT_ADMISSION,
                'message' => $message,
                'user_created_by' => Yii::$app->user->id
            ];
            (new \common\models\Notification)->saveNotification($data);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    /**
     * Reject Application due to missing documents or fees
     * Sending notification to student regrading this
     * 
     * @return string
     * @throws \components\exceptions\AppException
     */
    public function actionRejectApplication()
    {
        if (!Yii::$app->user->can(AuthItem::REJECT_ADM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update student doesn't exist.");
        }

        if (!isset($postParams['reason']) || empty($postParams['reason'])) {
            throw new \components\exceptions\AppException("Student reject admission reason can not be empty.");
        }


        // if (!Yii::$app->user->hasMakerRole() 
        //            && !Yii::$app->user->hasOnDemandMakerRole()
        //            && !Yii::$app->user->hasSubAdminRole()
        //            && !Yii::$app->user->hasAdminRole()
        //            && !Yii::$app->user->hasVerifierRole()
        //            && !Yii::$app->user->hasOnDemandCheckerRole()
        //            && !Yii::$app->user->hasNepiaMakerRole()
        //            && !Yii::$app->user->hasNepiaCheckerRole()
        //            && !Yii::$app->user->hasStudyCenterProjectRole()
        //         ) {
        //    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        // }


        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);
        if ($model->application_status == Student::APPLICATION_STATUS_REJECTED || $model->application_status == Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This admission has been already rejected.');
        }

        if ($model->application_status == Student::APPLICATION_STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This admission has been already approved. so you can not reject this admission.');
        }

        try {
            $model->application_status = Student::APPLICATION_STATUS_REJECTED;
            if ($model->save(TRUE, ['application_status'])) {
                $data = [
                    'student_id' => $model->id,
                    'type' => \common\models\Notification::TYPE_REJECT_ADMISSION,
                    'message' => $postParams['reason'],
                    'user_created_by' => Yii::$app->user->id
                ];
                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->id,
                    'application_status' => $model->application_status,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                    'user_by' => Yii::$app->user->id
                ]);
                \common\models\ExamOnDemand::IncreaseSeatAfterRejection($model->id);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionBulkConfirmAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_CONFIRMATION_ADMISSION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $status = Student::APPLICATION_STATUS_APPROVED;
        if (isset($postParams['type']) && $postParams['type'] == 'provisionalConfirm') {
            $status = Student::APPLICATION_STATUS_PROVISIONAL_APPROVED;
        }

        if (
            !Yii::$app->user->hasAdminRole()
            && !Yii::$app->user->hasOnDemandMakerRole()
            && !Yii::$app->user->hasSubAdminRole()  && !Yii::$app->user->hasProjectManagerRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $messages = [];
        $studentsData = Student::findById($postParams['students'], [
            'selectCols' => [
                'student.*',
                new \yii\db\Expression("
                    GROUP_CONCAT(student_document.is_approved) AS studentDocumentStatus
                ")
            ],
            'joinStudyDocument' => 'leftJoin',
            'groupBy' => [
                'student.id'
            ],
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        // getting list of found ids to compare 
        $foundIds = \yii\helpers\ArrayHelper::getColumn(\yii\helpers\ArrayHelper::toArray($studentsData), 'id', false);

        // comparing found ids with sent ids to get ids not found
        $nonExistingIds = array_diff($postParams['students'], $foundIds);
        foreach ($nonExistingIds as $studentId) {
            $messages[] = "Student ID -$studentId doesn't exist.";
        }

        foreach ($studentsData as $studentModel) {
            if (Yii::$app->user->hasOnDemandMakerRole() && \yii\helpers\ArrayHelper::isIn($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE])) {
                $messages[] = "Student :- $studentModel->name can not generate enrollment number due to invalid access.";
                continue;
            }

            if (!empty($studentModel->studentDocumentStatus) && in_array(StudentDocument::IS_REJECTED_YES, explode(',', $studentModel->studentDocumentStatus))) {
                $messages[] = "Student :- $studentModel->name cannot assign enrollment due to rejected documents.";
                continue;
            }

            if (Yii::$app->user->hasOnDemandMakerRole() && $studentModel->application_status !== Student::APPLICATION_STATUS_VERIFIED) {
                $messages[] = "Student :- $studentModel->name cannot assign enrollment due to unverified admission.";
                continue;
            }

            if (\yii\helpers\ArrayHelper::isIn($studentModel->application_status, [Student::APPLICATION_STATUS_REJECTED, Student::APPLICATION_PERMANENTLY_REJECTED])) {
                $messages[] = "Student :- $studentModel->name admission has been already rejected.";
                continue;
            }

            if (\yii\helpers\ArrayHelper::isIn($studentModel->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                $messages[] = "Student :- $studentModel->name admission has been already approved.";
                continue;
            }

            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $studentModel->assignEnrollment($status);
                (new StudentActivity)->saveLog([
                    'student_id' => $studentModel->id,
                    'application_status' => $status,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                    'user_by' => Yii::$app->user->id
                ]);
                $transaction->commit();
            } catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student :- $studentModel->name raised error:-" . $ex->getMessage();
                continue;
            }
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionVerifyAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::VERIFY_ADM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        // if (!Yii::$app->user->hasMakerRole() 
        //            && !Yii::$app->user->hasOnDemandMakerRole()
        //            && !Yii::$app->user->hasSubAdminRole()
        //            && !Yii::$app->user->hasAdminRole()
        //            && !Yii::$app->user->hasVerifierRole()
        //            && !Yii::$app->user->hasOnDemandCheckerRole()
        //            && !Yii::$app->user->hasNepiaMakerRole()
        //            && !Yii::$app->user->hasNepiaCheckerRole()
        //            && !Yii::$app->user->hasAdmissionVerifierRole()
        //            && !Yii::$app->user->hasAdmissionApproverRole()
        //           && !Yii::$app->user->hasStudyCenterProjectRole()) {
        //    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        // }

        //          if (!Yii::$app->user->hasStudyCenterRole() 
        //                   && !Yii::$app->user->hasOnDemandMakerRole()
        //                   && !Yii::$app->user->hasSubAdminRole()
        //                   && !Yii::$app->user->hasAdminRole()
        //                   && !Yii::$app->user->hasVerifierRole()
        //                   && !Yii::$app->user->hasOnDemandCheckerRole()
        //                   && !Yii::$app->user->hasNepiaMakerRole()
        //                   && !Yii::$app->user->hasNepiaCheckerRole()
        //                   && !Yii::$app->user->hasAdmissionVerifierRole()
        //                   && !Yii::$app->user->hasAdmissionApproverRole()) {
        //           throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        //        }

        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);

        //check student all document is approved or not
        if (\common\models\StudentDocument::isRejectedDocument($model->id)) {
            throw new \components\exceptions\AppException('Oops! Please approve student documents before verify admission.');
        }

        if ($model->application_status == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('Oops! Student admission has been already rejected.');
        }

        $blockDateModel = null;
        if (
            Yii::$app->user->hasVerifierRole()
            || Yii::$app->user->hasAdmissionVerifierRole()
            || Yii::$app->user->hasOnDemandCheckerRole()
            || Yii::$app->user->hasNepiaCheckerRole()
            || Yii::$app->user->hasStudyCenterProjectRole()
            || Yii::$app->user->hasMakerRole()
            || Yii::$app->user->hasAdmissionApproverRole()
            || Yii::$app->user->hasOnDemandMakerRole()
            || Yii::$app->user->hasSubAdminRole()
            || Yii::$app->user->hasAdminRole()
            || Yii::$app->user->hasNepiaMakerRole()
        ) {
            $blockDateModel = \common\models\BlockDate::findByStreamCode($model->stream_code, [
                'blockCode' => $model->block_code,
                'academicYearCode' => $model->academic_year_code
            ]);
        }

        $applicationStatus = '';
        if (
            Yii::$app->user->hasVerifierRole()
            || Yii::$app->user->hasAdmissionVerifierRole()
            || Yii::$app->user->hasOnDemandCheckerRole()
            || Yii::$app->user->hasNepiaCheckerRole()
            || Yii::$app->user->hasStudyCenterProjectRole()
        ) {
            if ($model->application_status == \common\models\Student::APPLICATION_STATUS_VERIFIED) {
                throw new \components\exceptions\AppException('Oops! Student admission has been already verified.');
            }

            $checkVerificationDate = \common\models\BlockDate::checkVerificationDate([
                'streamCode' => $model->stream_code,
                'blockCode' => $model->block_code,
                'academicYearCode' => $model->academic_year_code
            ], $blockDateModel);

            if (!$checkVerificationDate) {
                throw new \components\exceptions\AppException('Student verification is now closed  for stream-' . $model->stream_code . ' Block-' . substr($model->block_code, -1) . ' and Academic Year-' . $model->academic_year_code);
            }

            $applicationStatus = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        }

        if (
            Yii::$app->user->hasMakerRole()
            || Yii::$app->user->hasAdmissionApproverRole()
            || Yii::$app->user->hasOnDemandMakerRole()
            || Yii::$app->user->hasSubAdminRole()
            || Yii::$app->user->hasAdminRole()
            || Yii::$app->user->hasNepiaMakerRole()
        ) {

            $checkConfirmDate = \common\models\BlockDate::checkConfirmDate([
                'streamCode' => $model->stream_code,
                'blockCode' => $model->block_code,
                'academicYearCode' => $model->academic_year_code
            ], $blockDateModel);

            if (!$checkConfirmDate) {
                throw new \components\exceptions\AppException('Student approval is now closed  for stream-' . $model->stream_code . ' Block-' . substr($model->block_code, -1) . ' and Academic Year-' . $model->academic_year_code);
            }

            $currentDateTime = date('Y-m-d H:i:s');
            if (
                !Yii::$app->user->hasAdminRole()
                && $model->stream_code == Stream::STREAM_1CODE
                && $model->block_code == \common\models\Block::STREAM_1BLOCK_1_CODE
                && $model->academic_year_code == \common\models\AcademicYear::ACADEMIC_YEAR_2018
                && $currentDateTime > Stream::STREAM1_BLOCK1_ENDTIME
            ) {
                throw new \components\exceptions\AppException('Student approval is now closed  for stream-1 block-1');
            }

            if (
                !Yii::$app->user->hasOnDemandMakerRole()
                && in_array($model->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE]) && $postParams['status'] == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ) {
                $applicationStatus = \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED;
            } else {
                $applicationStatus = Student::APPLICATION_STATUS_APPROVED;
            }

            if ($model->application_status == $applicationStatus) {
                throw new \components\exceptions\AppException('Oops! Student admission has been already approved.');
            }
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            if ($applicationStatus == Student::APPLICATION_STATUS_APPROVED || $applicationStatus == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {

                //Generate Student Roll Number
                if (empty($model->enrollment_no) && \common\models\User::isMakerOrAdminRights()) {
                    $model->assignEnrollment($applicationStatus);

                    $message = 'Admission confirmed';
                    $type = \common\models\Notification::TYPE_CONFIRM_ADMISSION;
                    if ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                        $message = 'Admission provisionally confirmed';
                        $type = \common\models\Notification::TYPE_PROVISIONAL_CONFIRM_ADMISSION;
                    }

                    $data = [
                        'student_id' => $model->id,
                        'type' => $type,
                        'message' => isset($postParams['message']) && !empty($postParams['message']) ? $postParams['message'] : $message,
                        'user_created_by' => Yii::$app->user->id
                    ];
                    (new \common\models\Notification)->saveNotification($data);

                    (new StudentActivity)->saveLog([
                        'student_id' => $model->id,
                        'application_status' => $model->application_status,
                        'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                        'user_by' => Yii::$app->user->id
                    ]);
                }
            } else {
                $currentDateTime = date('Y-m-d H:i:s');
                if (
                    !Yii::$app->user->hasAdminRole()
                    && $model->stream_code == Stream::STREAM_1CODE
                    && $model->block_code == \common\models\Block::STREAM_1BLOCK_1_CODE
                    && $model->academic_year_code == \common\models\AcademicYear::ACADEMIC_YEAR_2018
                    && $currentDateTime > Stream::STREAM1_BLOCK1_ENDTIME
                ) {
                    throw new \components\exceptions\AppException('Student verification is now closed  for stream-1 block-1');
                }
                $model->application_status = $applicationStatus;
                if ($applicationStatus == \common\models\Student::APPLICATION_STATUS_VERIFIED) {
                    $model->approved_by = \common\models\User::getApprover($model->stream_code);
                }
                if ($model->save(TRUE, ['application_status', 'approved_by'])) {
                    $message = 'Admission Verified';
                    $type = \common\models\Notification::TYPE_VERIFIED_ADMISSION;

                    $data = [
                        'student_id' => $model->id,
                        'type' => $type,
                        'message' => isset($postParams['message']) && !empty($postParams['message']) ? $postParams['message'] : $message,
                        'user_created_by' => Yii::$app->user->id
                    ];
                    (new \common\models\Notification)->saveNotification($data);

                    (new StudentActivity)->saveLog([
                        'student_id' => $model->id,
                        'application_status' => $model->application_status,
                        'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                        'user_by' => Yii::$app->user->id
                    ]);

                    if (in_array($model->application_status, [Student::APPLICATION_STATUS_VERIFIED, Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                        $userModel = \common\models\User::findById(Yii::$app->user->id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                        $userModel->student_count -= 1;
                        $userModel->save(true, ['student_count']);
                    }
                }
            }

            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionAllocateCenter()
    {
        if (!Yii::$app->user->can(AuthItem::ALLOCATE_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }


        // if (!Yii::$app->user->hasMakerRole() 
        //            && !Yii::$app->user->hasAdmissionApproverRole()
        //            && !Yii::$app->user->hasOnDemandMakerRole()
        //            && !Yii::$app->user->hasSubAdminRole()
        //            && !Yii::$app->user->hasAdminRole()
        //            && !Yii::$app->user->hasNepiaMakerRole()) {
        //    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        // }

        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);

        //check student all document is approved or not
        if (\common\models\StudentDocument::isRejectedDocument($model->id)) {
            throw new \components\exceptions\AppException('Oops! Please approve student documents before confirm admission.');
        }

        // Student application already approved - throw exception
        if ($model->application_status == \common\models\Student::APPLICATION_STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! Student admission has been already approved.');
        }

        if ($model->application_status == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('Oops! Student admission has been already rejected.');
        }

        $responseData = [];
        try {

            if (empty($model->enrollment_no)) {
                $responseData = $model->assignEnrollment($model->application_status, TRUE);
            }

            $responseArr['success'] = 0;
            if (!empty($responseData)) {
                $responseArr['success'] = 1;
                $responseArr['studyCenter'] = '';
                if (!empty($responseData['studyCenterId'])) {
                    $studyCenter = \common\models\StudyCenter::findById($responseData['studyCenterId']);
                    if ($studyCenter !== NULL) {
                        $responseArr['studyCenter'] = $studyCenter['name'] . " (" . $studyCenter['code'] . ")";
                    }
                }
                if (!empty($responseData['enrollment'])) {
                    $responseArr['enrollment'] = $responseData['enrollment'];
                }
                if (!empty($responseData['error'])) {
                    $responseArr['success'] = 0;
                }
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse($responseArr);
    }

    public function findByModel($guid, $params = [])
    {
        $stdParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $stdParams['inStreamCode'] = [
                \common\models\Stream::STREAM_1CODE,
                \common\models\Stream::STREAM_2CODE,
                \common\models\Stream::STREAM_5CODE
            ];
        }

        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            $stdParams['inStreamCode'] = [
                \common\models\Stream::STREAM_3CODE,
                \common\models\Stream::STREAM_4CODE
            ];
        }

        if (Yii::$app->user->hasProjectManagerRole()) {
            $stdParams['isSpecialCategory'] = [
                Student::SPECIAL_CATEGORY_SSSLSG
            ];
        }

        if (Yii::$app->user->hasProjectManagerJEURole()) {
            $stdParams['isSpecialCategory'] = [
                Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA
            ];
        }

        $stdParams = \yii\helpers\ArrayHelper::merge($stdParams, $params);
        $model = \common\models\Student::findByGuid($guid, $stdParams);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $studentProfile = \common\models\StudentProfile::findByStudentId($model->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        // Remove unwanted data - one's that are not to be replaced with student profile data in the student data 
        $unwanted = [
            'id',
            'guid',
            'created_on',
            'modified_on' 
        ];
        foreach ($model->attributes as $key => $value) {
            if(in_array($key, $unwanted) ){
                continue;
            }
            if(isset($studentProfile->{$key}) ){
                $model->{$key} = $studentProfile->{$key};
            }
        }

        // updating the student profile data in the student data - that has different column names
        //$model->father_educational_qualification_id = $studentProfile->father_edu_qualification_id;
        //$model->mother_educational_qualification_id = $studentProfile->mother_edu_qualification_id;

        return $model;
    }

    public function actionHallTicket($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_HALL_TICKET)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);

        $data = Student::hallTicket($model);
        $this->layout = false;
        return $this->render('hall-ticket', [
            'model' => $model,
            'examOnDemandModel' => $data['onDemand'],
            'photo' => $data['photo']
        ]);
    }

    public function actionIdCard($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_ID_CARD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);

        $data = Student::idCard($model);
        $this->layout = false;
        return $this->render('id-card', [
            'model' => $model,
            'document' => $data['document'],
            'subjects' => $data['subjects'],
        ]);
    }

    /**
     *  NOTE: Add any new student column in __validateAccessSelectCols before using it in __validateAccess
     */
    private function __validateAccess($model)
    {
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
            return true;
        }
        // validation against Eservice Verifier * Eservice Maker
        if (Yii::$app->user->hasStudentEserviceVerifierRole() || Yii::$app->user->hasStudentEserviceMakerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
            if ((int)$model->regional_code !== (int)$this->regionalCode || $model->pay_status !== \common\models\Student::PAY_STATUS_PAID) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        } elseif (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { //Validation against regional verifier and maker
            if ((int)$model->regional_code !== (int)$this->regionalCode ) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        } elseif (Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasAdmissionApproverRole()) {
            //Validation against regional verifier and maker
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id, [
                'selectCols' => ['stream']
            ]);
            if (empty($userConnectionModel) || empty($userConnectionModel['stream'])) {
                throw new \components\exceptions\AppException('No streams are assigned to you. Please contact the administrator');
            }
            $stream = explode(',', $userConnectionModel['stream']);

            if ($model->pay_status !== \common\models\Student::PAY_STATUS_PAID && !in_array($model->stream_code, $stream)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        } elseif (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            if (!\yii\helpers\ArrayHelper::isIn($model->stream_code, [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE,]) || $model->pay_status !== \common\models\Student::PAY_STATUS_PAID) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        } elseif (Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole()) {
            if (!\yii\helpers\ArrayHelper::isIn($model->stream_code, [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_1CODE,]) || $model->pay_status !== \common\models\Student::PAY_STATUS_PAID || $model->is_nepia !== \common\models\Student::IS_NEPIA_YES) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        } elseif (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id, [
                'selectCols' => ['study_center_id']
            ]);
            if (empty($userConnectionModel) || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException('No study center are assigned to you. Please contact the administrator');
            }

            if ($model->study_center_id == $userConnectionModel['study_center_id']) {
                return true;
            }
            if (!$model->study_center_id) {
                $studentStudyCenter = StudentStudyCenter::findByStudentId($model->id);
                if (empty($studentStudyCenter)) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
            }
        }
        // elseif(Yii::$app->user->hasSpotEvaluationCentreRole() 
        //     || Yii::$app->user->hasRCellStaffRole() 
        //     || Yii::$app->user->hasDdEvaluationRole()
        //     || Yii::$app->user->hasResultCorrectionVeRole()
        //     || Yii::$app->user->hasProjectManagerJEURole()
        //     || Yii::$app->user->hasProjectManagerRole()
        //     || Yii::$app->user->hasJDSSSRole()
        //     || Yii::$app->user->hasSOSSSRole()
        //     || Yii::$app->user->hasTocManagerRole()
        //     || Yii::$app->user->hasStudentEserviceApproverRole()
        //     || Yii::$app->user->hasStudentEserviceMakerRole()
        //     || Yii::$app->user->hasStudentEserviceVerifierRole()
        //     || Yii::$app->user->hasAccountantRole()
        //     || Yii::$app->user->hasMPDDRole()
        //     || Yii::$app->user->hasAsstSSSRole()
        //     || Yii::$app->user->hasDevRole()
        // ) {
        //     return true;
        // }
        // else {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

    }

    public function actionPrintForm($guid)
    {
        if (!Yii::$app->user->can(AuthItem::PRINT_FORM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);

        $subjects = \common\models\StudentSubject::getStudentSubject($model->id, ['notToc' => true]);
        $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($model->id);
        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($model->id);
        $studentDocuments = \yii\helpers\ArrayHelper::map(\common\models\StudentDocument::getDocuments($model->id), 'type', 'cdn_path');
        $studentFees = \common\models\StudentFee::getStudentFeesByStudentId($model->id);
        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'isToc' => \common\models\StudentPreviousSubject::IS_TOC_YES
        ]);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($model->id, [
            // 'paidOnly' => true // previously only paid shown
            'createdTransactions' => true // all transactions to be shown with status and updated date
        ]);
        $studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
        return $this->renderAjax('@common/views/receipt/_print-form', [
            'student' => $model,
            'subjects' => $subjects,
            'studentPreviousSubjects' => $studentPreviousSubjects,
            'studentStudyCentes' => $studentStudyCentes,
            'studentExamCentes' => $studentExamCentes,
            'studentDocuments' => $studentDocuments,
            'studentFees' => $studentFees,
            'studentTransaction' => $studentTransaction,
            'studentAddress' => $studentAddress
        ]);
    }

    public function actionViewTransaction($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_TRANSACTION_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);

        if (!Yii::$app->user->hasAccountantRole() && !Yii::$app->user->hasAdminRole()  && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $params = [];
        $queryParams = \Yii::$app->request->queryParams;
        if (isset($queryParams['Transaction']['id']) && !empty($queryParams['Transaction']['id'])) {
            $params['likeTransactionId'] = $queryParams['Transaction']['id'];
        }
        if (isset($queryParams['Transaction']['date']) && !empty($queryParams['Transaction']['date'])) {
            $params['transactionDate'] = $queryParams['Transaction']['date'];
        }

        if ($model->pay_status == \common\models\Student::PAY_STATUS_PAID) {
            $transactionArr = \common\models\Transaction::getAllSuccessfulTransaction($model->id, $params);
        } else {
            $transactionArr = \common\models\Transaction::getFailedTransactionByStudentId($model->id, $params);
        }

        return $this->render('/common/student/_transaction-details', [
            'model' => $model,
            'transactions' => $transactionArr
        ]);
    }

    public function actionComment($guid)
    {
        if (!Yii::$app->user->can(AuthItem::COMMENT_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $comments = \common\models\Notification::getStudentOtherComments($model->id);

        return $this->render('comment', [
            'comments' => $comments
        ]);
    }

    public function actionChangePassword($guid)
    {
        if (!Yii::$app->user->can(AuthItem::CHANGE_PASSWORD_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $model = new \backend\models\ChangePasswordForm($guid);
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Student Password has been changed successfully.');
                return $this->redirect(['view-details', 'guid' => $guid]);
            } else {
                Yii::$app->session->setFlash('failed', 'Sorry, System cannot be allowed to use last 3 password again.');
            }
        }
        return $this->render('change_password', [
            'model' => $model,
            'guid' => $guid
        ]);
    }

    public function actionCancelVerification()
    {
        if (!Yii::$app->user->can(AuthItem::CANCEL_VERIFICATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        // if (!Yii::$app->user->hasMakerRole() 
        //            && !Yii::$app->user->hasOnDemandMakerRole()
        //            && !Yii::$app->user->hasSubAdminRole()
        //            && !Yii::$app->user->hasAdminRole()
        //            && !Yii::$app->user->hasNepiaMakerRole()) {
        //    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request')); 
        // }

        $modelParams = [
            'selectCols' => $this->modelSelectCols([
                'id',
                'application_status'
            ])
        ];
        $model = $this->findByModel($postParams['studentGuid'], $modelParams);
        $this->__validateAccess($model);

        $updateAttr = [];

        if (
            Yii::$app->user->hasMakerRole()
            || Yii::$app->user->hasOnDemandMakerRole()
            || Yii::$app->user->hasSubAdminRole()
            || Yii::$app->user->hasAdminRole()
            || Yii::$app->user->hasNepiaMakerRole()
        ) {

            if ($model->application_status !== Student::APPLICATION_STATUS_VERIFIED) {
                throw new \components\exceptions\AppException('Oops! Wrong Operation.');
            }

            if ($model->application_status === Student::APPLICATION_STATUS_PENDING) {
                throw new \components\exceptions\AppException('Oops! Student admission has been already pending.');
            }

            $model->application_status = Student::APPLICATION_STATUS_PENDING;
            $updateAttr = ['application_status'];
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($model->save(TRUE, $updateAttr)) {
                //Generate Student Roll Number
                if (
                    Yii::$app->user->hasMakerRole()
                    || Yii::$app->user->hasOnDemandMakerRole()
                    || Yii::$app->user->hasSubAdminRole()
                    || Yii::$app->user->hasAdminRole()
                    || Yii::$app->user->hasNepiaMakerRole()
                ) {

                    $message = 'Verification Cancelled';
                    $type = \common\models\Notification::TYPE_VERIFICATION_CANCELLED;

                    $data = [
                        'student_id' => $model->id,
                        'type' => $type,
                        'message' => isset($postParams['message']) && !empty($postParams['message']) ? $postParams['message'] : $message,
                        'user_created_by' => Yii::$app->user->id
                    ];
                    (new \common\models\Notification)->saveNotification($data);

                    (new StudentActivity)->saveLog([
                        'student_id' => $model->id,
                        'application_status' => $model->application_status,
                        'application_type' => StudentActivity::APPLICATION_TYPE_ADMISSION,
                        'user_by' => Yii::$app->user->id
                    ]);
                }
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionQrcode($params)
    {
        if (!Yii::$app->user->can(AuthItem::QR_CODE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (empty($params)) {
            return;
        }
        $text = "";
        $decrypt = Security::decrypt(Yii::$app->params['hashKey'], $params);
        $params = $decrypt->getData();
        $getParams = unserialize($params);

        foreach ($getParams as $key => $value) {
            $text .= "{$key}={$value}|";
        }
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $text);
        $text = $encrypt->getData();
        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());

        return $qrcode
            ->setText($text)
            ->setSize(130)
            ->setMargin(5)
            ->writeString();
    }

    public function actionAutoLogin($guid)
    {
        if (!Yii::$app->user->can(AuthItem::AUTO_LOGIN_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasProjectManagerRole() && !Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->hasProjectManagerJEURole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $model = $this->findByModel($guid);

        $valid = time() + (5 * 60); //5 min
        $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;

        Student::updateAll(['otp_token' => $token], 'id=:id', [':id' => $model->id]);

        $redirectUrl = Yii::$app->params['domain'] . '/auth/login?otp=' . $token . '&email=' . $model->email;
        return $this->redirect($redirectUrl);
    }

    public function actionQueueTransaction()
    {
        // if (!Yii::$app->user->hasSubAdminRole() || !Yii::$app->user->hasAdminRole() || !Yii::$app->user->hasMakerRole() || !Yii::$app->user->hasVerifierRole() || !Yii::$app->user->hasStudyCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::QUEUE_TRANSACTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($guid);

        //Find Student Transaction
        $transParams = [
            'selectCols' => 'id, type',
            'notPayStatus' => \common\models\Transaction::TYPE_STATUS_PAID,
            'isProcessed' => \common\models\Transaction::IS_NOT_PROCESS,
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $transactionModel = \common\models\Transaction::findByStudentId($model->id, $transParams);

        //        print "<pre>";
        //        print_r($transactionModel);die;
        if (!empty($transactionModel)) {
            foreach ($transactionModel as $transaction) {
                try {
                    $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $transaction['type']]);

                    \common\models\Transaction::updateAll([
                        'is_processed' => \common\models\Transaction::IS_READY_TO_PROCESS,
                        'beanstalk_job_id' => $beanstalkJobId
                    ], 'id=:id', [':id' => $transaction['id']]);
                } catch (\Exception $ex) {
                    continue;
                }
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        \common\models\Transaction::UpdateOndemandFailedTransactions($model->id);

        return \components\Helper::outputJsonResponse(['success' => 0]);
    }

    public function actionQueueReference()
    {
        if (!Yii::$app->user->can(AuthItem::QUEUE_REFERANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasMakerRole() 
        //         && !Yii::$app->user->hasOnDemandMakerRole() 
        //         && !Yii::$app->user->hasSubAdminRole() 
        //         && !Yii::$app->user->hasAdminRole() 
        //         && !Yii::$app->user->hasNepiaMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $success = 0;
        $model = $this->findByModel($guid);
        if (
            $model->pay_status == Student::PAY_STATUS_PAID
            && $model->reference_no == ""
            && !$model->existing_learner
            && $model->is_processed !== Student::IS_READY_TO_PROCESS
        ) {


            $beanstalkJobId = \common\models\BeanstalkJob::createStudentSchedulerJob(['studentData' => [$model->id]]);

            $model->is_processed = Student::IS_READY_TO_PROCESS;
            $model->beanstalk_job_id = $beanstalkJobId;
            $model->save(TRUE, ['is_processed', 'beanstalk_job_id']);
            $success = 1;
        }

        return \components\Helper::outputJsonResponse(['success' => $success]);
    }

    public function actionChangeIsConsumed()
    {
        $transactionId = Yii::$app->request->post('transactionId');
        $isConsumedStatus = Yii::$app->request->post('isConsumedStatus');
        if (empty($transactionId) || $isConsumedStatus == NULL) {
            return \components\Helper::outputJsonResponse(['success' => 0, 'message' => 'Invalid data.']);
        }
        $result = \common\models\Transaction::changeISConsumed($transactionId, $isConsumedStatus);
        if ($result) {
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        return \components\Helper::outputJsonResponse(['success' => 0, 'message' => 'Something went wrong while saving data']);
    }

    /**
     * update-book-status
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateBookStatus($guid)
    {

        // if (!Yii::$app->user->hasStudyCenterRole() 
        //         && !Yii::$app->user->hasMPDDRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $studentProfileModel = \backend\models\StudentBooksForm::getStudentProfile($guid);

        $success = 1;
        if (\Yii::$app->request->isPost) {
            $studentProfileModel->load(\Yii::$app->request->post());

            if ($studentProfileModel->validate() && $studentProfileModel->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $studentProfileModel->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        $htmlTemplate = $this->renderAjax('partials/_book_modal.php', ['model' => $studentProfileModel]);

        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }

    public function actionDocumentArchive($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_DOCUMENT_ARCHIVE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!\Yii::$app->user->hasAdminRole() 
        //         && !\Yii::$app->user->hasSubAdminRole() && !\Yii::$app->user->hasOnDemandMakerRole()
        //         && !\Yii::$app->user->hasMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }

        $studentModel = $this->findByModel($guid);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('invalid guid');
        }

        return $this->render('document-archive', [
            'model' => $studentModel
        ]);
    }

    /**
     * bulk id-card
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionChangeBlock()
    {
        if (
            !\Yii::$app->user->hasAdminRole()
            && !\Yii::$app->user->hasSubAdminRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $postData = Yii::$app->request->post();

        if (empty($postData['guid'])) {
            throw new \components\exceptions\AppException('guid can not be empty');
        }
        $studentModel = $this->findByModel($postData['guid']);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found with the guid-' . $postData['guid']);
        }
        if ($studentModel->stream_code != Stream::STREAM_1CODE) {
            throw new \components\exceptions\AppException('Block change is applicable for stream 1 block 1 unpaid student.');
        }
        if ($studentModel->block_code != \common\models\Block::BLOCK_1CODE) {
            throw new \components\exceptions\AppException('Block change is applicable for stream 1 block 1 unpaid student.');
        }
        if ($studentModel->pay_status != Student::PAY_STATUS_UNPAID) {
            throw new \components\exceptions\AppException('Block change is applicable for stream 1 block 1 unpaid student.');
        }
        $studentModel->block_code = \common\models\Block::BLOCK_2CODE;
        if ($studentModel->save(true, ['block_code'])) {
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        return \components\Helper::outputJsonResponse(['success' => 0, 'message' => 'Something went wrong while changing the block  code']);
    }

    // NOTE :: OPTIMIZATION IN PROGRESS
    public function actionBulkIdCard()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_ID_CARD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();

        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        // if (!Yii::$app->user->hasAdminRole()
        //         && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasNodalCenterRole() 
        //         && !Yii::$app->user->hasStudyCenterRole() ) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }
        $students = explode(',', $postParams['students']);

        $studentsData = Student::findById($students, [
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $foundIds = \yii\helpers\ArrayHelper::getColumn(\yii\helpers\ArrayHelper::toArray($studentsData), 'id', false); 
        $courseCodes = array_unique(
            \yii\helpers\ArrayHelper::getColumn(\yii\helpers\ArrayHelper::toArray($studentsData), 'course_code', false)
        );
        $nonExistingIds = array_diff($students, $foundIds);
        foreach ($nonExistingIds as $studentId) {
            $messages[] = "Student ID -$studentId doesn't exist.";
            continue;
        }

        $coursesData = $existingLearners = [];
        if(!empty($studentsData))
        {
            $coursesData = \common\models\Course::getAll([
                'selectCols' => ['code','name'],
                'code' => $courseCodes
            ]);

            $existingLearners = \yii\helpers\ArrayHelper::map($studentsData, 'id', 'existing_learner');
            $existingLearners = !empty($existingLearners) ? array_filter($existingLearners) : [];
            $existingLearnersIds = !empty($existingLearners) ? array_keys($existingLearners) : [];

            $studentEserviceModels = [];
            if (!empty($existingLearnersIds)) {
                $studentEserviceModels = \common\models\StudentEservice::findByStudentId($existingLearnersIds, [
                    'requestStatus' => \common\models\StudentEservice::STATUS_APPROVED,
                    'eserviceId' => \common\models\Eservice::IDENTITY_CARD
                ]);
                // $studentEserviceModels = \yii\helpers\ArrayHelper::map($student, 'id', 'existing_learner');
            }
            // if (!empty($model->existing_learner)) {
            //     $studentEserviceModel = \common\models\StudentEservice::findByStudentId($model->id, [
            //         'requestStatus' => \common\models\StudentEservice::STATUS_APPROVED,
            //         'eserviceId' => \common\models\Eservice::IDENTITY_CARD
            //     ]);

            //     if (empty($studentEserviceModel) || (!empty($studentPhotos[$model->id][StudentDocument::PHOTO]) && $studentPhotos[$model->id][StudentDocument::PHOTO] == \Yii::$app->params['student.default.photo'])) {
            //         $messages[] = "Student ID -$studentId is existing learner.";
            //         continue;
            //     }
            // }
        }


        $option['type'] = [
            \common\models\StudentDocument::SIGNATURE,
            \common\models\StudentDocument::PHOTO
        ];
        $studentPhotos = \common\models\StudentDocument::getStudentsPhotosForAttendance($studentsData, $option);
        

        $i = 0;
        $messages = $records = [];
        foreach ($studentsData as $model) {
            if (!\yii\helpers\ArrayHelper::isIn($model->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                $messages[] = "Student ID -$studentId admission not confirmed yet.";
                continue;
            }

            if (!empty($existingLearners[ $model->id ])) {
                $studentEserviceModel = \common\models\StudentEservice::findByStudentId($model->id, [
                    'requestStatus' => \common\models\StudentEservice::STATUS_APPROVED,
                    'eserviceId' => \common\models\Eservice::IDENTITY_CARD
                ]);

                if (empty($studentEserviceModel) || (!empty($studentPhotos[$model->id][StudentDocument::PHOTO]) && $studentPhotos[$model->id][StudentDocument::PHOTO] == \Yii::$app->params['student.default.photo'])) {
                    $messages[] = "Student ID -$studentId is existing learner.";
                    continue;
                }
            }

            $subjects = \common\models\StudentSubject::getStudentSubject($model->id, ['notToc' => true]);
            ksort($subjects);

            $params = [];
            if (!empty($model->reference_no)) {
                $params['RollNo'] = $model->reference_no;
            }
            if (!empty($model->course_code) && !empty($coursesData[ $model->course_code ])) {
                $params['Course'] = $coursesData[ $model->course_code ];
            }
            if (!empty($model->name)) {
                $params['Name'] = $model->name;
            }
            if (!empty($model->father_name)) {
                $params['FatherName'] = $model->father_name;
            }
            if (!empty($model->exam_center)) {
                $params['ExamCenterCode'] = $model->exam_center;
            }
            $params = serialize($params);
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $params);
            $params = $encrypt->getData();

            $studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);

            $records[$i]['subjects'] = $subjects;
            $records[$i]['qrParams'] = $params;
            $records[$i]['address'] = $studentAddress;
            $records[$i]['detail'] = $model->attributes;
            $records[$i]['detail']['courseName'] = !empty($coursesData[ $model->course_code ]) ? $coursesData[ $model->course_code ] : '';
            $records[$i]['studyCenter'] = !empty($model->study_center_id) ? $model->studyCenter->code . ', ' .
                $model->studyCenter->name . ', ' .
                $model->studyCenter->address1 . ' ' .
                $model->studyCenter->address2 . ' ' .
                $model->studyCenter->pincode : '';
            $records[$i]['regionalCenterName'] = $model->regionalCode->name;
            $records[$i]['regionalCenterAddress'] = $model->regionalCode->address;
            $i++;
        }

        $this->layout = false;
        return $this->render('bulk-id-card', [
            'records' => $records
        ]);
    }

    public function actionDeleteSubject()
    {
        if (!Yii::$app->user->can(AuthItem::DELETE_SUBJECTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $postParams = Yii::$app->request->post();

        if (empty($postParams['guid']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['guid']);

        $params = [
            'subjectCode' => $postParams['subjectCode']
        ];

        $studentSubject = \common\models\StudentSubject::findByStudentId($model->id, $params);
        if (empty($studentSubject)) {
            throw new \components\exceptions\AppException("Oops! You trying to delete student subject doesn't exist.");
        }

        if ($studentSubject['result'] == StudentSubject::IS_RESULT_PASS || $studentSubject['result'] == StudentSubject::IS_ATTEMPTED) {
            throw new \components\exceptions\AppException("Oops! Student is either pass or attempted for the exam.");
        }

        try {
            //Delete Student Study Center
            \common\models\StudentSubject::deleteAll('student_id =:studentId AND subject_code =:subjectCode', [
                ':studentId' => $model->id,
                ':subjectCode' => $postParams['subjectCode']
            ]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionGetUser()
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $postParams = Yii::$app->request->post();
        if (empty($postParams) || empty($postParams['type'])) {
            throw new \components\exceptions\AppException('Invalid arguments');
        }
        $roleId = $postParams['type'] == "Verifier" ? \common\models\Role::ROLE_ADMISSION_VERIFIER : \common\models\Role::ROLE_ADMISSION_APPROVER;
        $users = \common\models\User::findByRoleId($roleId, [
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        if (empty($users)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

        $template = $this->renderPartial('@backend/views/common/student/partials/_users', ['users' => $users]);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionAssignUser()
    {
        if (!Yii::$app->user->can(AuthItem::ASSIGN_USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $postParams = Yii::$app->request->post();

        if (empty($postParams) || empty($postParams['userId']) || empty($postParams['students']) || empty($postParams['type'])) {
            throw new \components\exceptions\AppException('Invalid arguments');
        }

        foreach ($postParams['students'] as $studentId) {
            $studentModel = Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($postParams['type'] == 'Verifier') {
                $studentModel->verified_by = $postParams['userId'];
                $studentModel->save(true, ['verified_by']);
            }
            if ($postParams['type'] == 'Approver') {
                $studentModel->approved_by = $postParams['userId'];
                $studentModel->save(true, ['approved_by']);
            }
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionMarksheetStatusUpdate()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $studentGuid = $postData['studentGuid'];
            $marksheetStatus = $postData['marksheetStatus'];
            $marksheetComment = $postData['marksheetComment'];
            try {
                $student = Student::findByGuid($studentGuid, [
                    'resultFormat' =>  ModelCache::RETURN_TYPE_OBJECT
                ]);
                $student->marksheet_received = $marksheetStatus;
                $student->save(true, ['marksheet_received']);

                $data = [
                    'student_id' => $student->id,
                    'message' => $marksheetComment,
                    'type' => \common\models\Notification::TYPE_MARKSHEET_RECEVIED,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);
            } catch (\Exception $ex) {
                throw new \components\exceptions\AppException($ex->getMessage());
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
    }

    public function actionBulkPayment()
    {
        // throw new \components\exceptions\AppException('Temporarily closed');
        if (!Yii::$app->user->can(AuthItem::BULK_PAYMENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();

        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException('You have not selected any students for bulk payment');
        }
        $students = explode(',', $postParams['students']);
        if (is_array($students) && count($students) > 0) {
            $studentModels = Student::findByKeys(['selectCols' => ['id', 'academic_year_code', 'block_code', 'admission_type', 'pay_status', 'form_step'], 'inIds' => $students, 'resultCount' => ModelCache::RETURN_ALL]);
            // echo '<pre>'; print_r($studentModels);die;
            foreach ($studentModels as $studentModel) {
                if ($studentModel['pay_status'] != 1 && $studentModel['form_step'] >= \ai\models\form\RegistrationForm::FORM_STEP_6) {
                    if ($studentModel['admission_type'] == Student::ADMISSION_TYPE_DOMESTIC) {
                        \common\models\StudentFee::calculateStudentFees($studentModel['id']);
                    } elseif ($studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN) {
                        \common\models\StudentFee::calculateInternationalStudentFees($studentModel['id']);
                    }
                }
            }
        }
        return $this->render('bulk-payment', ['students' => $students]);
    }

    public function actionRegForExam()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_APPROVED_STUDENT_REGISTER_FOR_EXAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->registerOrDeRegisterStudentsForExam();
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionDeRegForExam()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_APPROVED_STUDENT_REGISTER_FOR_EXAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->registerOrDeRegisterStudentsForExam(true);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    private function registerOrDeRegisterStudentsForExam($deRegister = false)
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException('You have not selected any students for bulk exam registration');
        }

        if (empty($postParams['yearCode'])) {
            throw new \components\exceptions\AppException('Invalid request');
        }

        $yearCode = $postParams['yearCode'];
        // check block date exam_valid_upto
        $blockDate = \common\models\BlockDate::findByStreamCode(\common\models\Stream::STREAM_5CODE, [
            'selectCols' => ['exam_valid_upto'],
            'academicYearCode' => $yearCode,
        ]);

        if (empty($blockDate['exam_valid_upto'])) {
            throw new \components\exceptions\AppException('Could not register for now. Please contact support.');
        }

        if (strtotime('now') > strtotime($blockDate['exam_valid_upto'])) {
            throw new \components\exceptions\AppException('Students of academic year ' . $yearCode . ' are not eligible for exam registration.');
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if (empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException('User is not a Study Center');
        }

        $failed = [];
        try {
            $students = $deRegister ? [$postParams['students'][0]] : $postParams['students']; // deRegister is only for single student 
            if (is_array($students) && count($students) > 0) {
                $studentModels = Student::findByKeys([
                    'inIds' => $students,
                    'academicYearCode' => $yearCode,
                    'studyCenterId' => $userConnectionModel['study_center_id'],
                    'streamCode' => \common\models\Stream::STREAM_5CODE,
                    'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                // $total = count($studentModels);
                $examRegisterationFlagValue = $deRegister ?  Student::EXAM_FEE_NOT_ELIGIBLE : Student::EXAM_FEE_ELIGIBLE;
                foreach ($studentModels as $studentModel) {
                    try {
                        if ($studentModel->is_exam_fee == $examRegisterationFlagValue) continue; // skip if alredy set
                        $studentModel->is_exam_fee = $examRegisterationFlagValue; // set for exam
                        if (!$studentModel->save()) {
                            throw new \components\exceptions\AppException($studentModel->getErrors());
                        }
                    } catch (\Exception $ex) {
                        $failed[$studentModel->id] = "Id " . $studentModel->id . ": " . $ex->getMessage();
                    }
                }
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        if (!empty($failed)) {
            $message = implode(',<br>', $failed);
            Yii::$app->session->setFlash('failed', $message);
        } else {
            Yii::$app->session->setFlash('success', ($deRegister ? "Student De-Registered From" : "Student(s) Registered For") . "  Exam Successfully.");
        }
    }

    public function actionBulkPaymentSelectStudentSubjects()
    {
        // throw new \components\exceptions\AppException('Temporarily closed');
        $postParams = Yii::$app->request->post();

        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException('You have not selected any students for bulk payment');
        }
        $students = explode(',', $postParams['students']);
        $studentAllEligibleSubjectsArr = [];
        $validStudents = [];
        if (is_array($students)) {
            foreach ($students as $key => $studentId) {
                $studentAllEligibleSubjects = StudentFee::getStudentAllEligibleSubjects($studentId);
                if (!$studentAllEligibleSubjects) {
                    continue;
                }
                $studentAllEligibleSubjectsArr[$studentId] = $studentAllEligibleSubjects;
                $validStudents[] = $studentId;
            }
        }
        if (!count($validStudents)) {
            throw new \components\exceptions\AppException('No exam fee pending for these students');
        }
        return $this->render('bulk-payment-select-student-subjects', ['students' => $validStudents, 'studentAllEligibleSubjectsArr' => $studentAllEligibleSubjectsArr]);
    }

    public function actionBulkPaymentExamFee()
    {
        // throw new \components\exceptions\AppException('Temporarily closed');
        if (!Yii::$app->user->can(AuthItem::BULK_PAYMENT_EXAM_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // throw new \components\exceptions\AppException('Temporarily closed');
        $postParams = Yii::$app->request->post();

        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException('You have not selected any students for bulk payment');
        }
        $students = $postParams['students'];
        $studentFeeIds = [];
        $validStudents = [];
        if (is_array($students)) {
            foreach ($students as $studentId => $selectedSubjects) {
                // print_r($selectedSubjects);die;
                $studentFeeId = StudentFee::getStudentExamFeeForSelectedEligibleSubjects($studentId, ['selectedSubjects' => $selectedSubjects]);
                if (!$studentFeeId) {
                    continue;
                }
                $studentFeeIds[] = $studentFeeId;
                $validStudents[] = $studentId;
            }
        }
        if (!count($studentFeeIds)) {
            throw new \components\exceptions\AppException('No exam fee pending for these students');
        }
        return $this->render('bulk-payment-exam-fee', ['students' => $validStudents, 'studentFeeIds' => $studentFeeIds]);
    }

    public function actionSchedule($transactionId)
    {
        if (!Yii::$app->user->can(AuthItem::SCHEDULE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $transactionModel = Transaction::findByTransactionId($transactionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($transactionModel)) {
            throw new \components\exceptions\AppException("Invalid Transaction");
        }

        try {
            $transactionObj = new Transaction();
            $result = $transactionObj->processScheduler($transactionModel->id, $transactionModel->type);
            if ($result == true) {
                $this->setSuccessMessage('Transaction has been updated successfully');
            } else {
                $this->setErrorMessage($transactionObj->schedulerJobError);
            }

            return $this->redirect(Yii::$app->request->referrer);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionCallStudent()
    {
        if (!Yii::$app->user->can(AuthItem::CALL_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($guid);
        // $params['call_to'] = str_pad($model->mobile_no,11,"0",STR_PAD_LEFT);
        $params['call_to'] = $model->mobile_no;
        if (empty(\Yii::$app->user->identity->mobile) || \Yii::$app->user->identity->mobile == '') {
            throw new \components\exceptions\AppException('Update Calling No');
        }
        // $params['calling_no'] = str_pad(\Yii::$app->user->identity->mobile,11,"0",STR_PAD_LEFT);
        $params['calling_no'] = \Yii::$app->user->identity->mobile;
        //$date = date('Y-m-d h:i:s a', time());
        $c2ccall = \components\C2CCall::getInstance();
        $c2ccall->callUser($params);
        // $easygo = \components\EasygoCall::getInstance();
        // if($date > \components\EasygoCall::$token_expiry){
        //     $easygo->_generateToken();
        // }

        // $easygo->callUser($params);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }



    public function actionDeleteShortFee($guid, $feeId)
    {
        if (!Yii::$app->user->can(AuthItem::DELETE_SHORT_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $feeId = Yii::$app->security->validateData($feeId, Yii::$app->params['hashKey']);
        if (!$feeId) {
            throw new \components\exceptions\AppException('Invalid fee details');
        }

        // if(!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $shortFee = StudentFee::findById($feeId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

        if ($shortFee->status == StudentFee::STATUS_UNPAID) {
            if ($shortFee->delete()) {
                $this->setSuccessMessage('Short fee Deleted successfully.');
            }
        }

        return $this->redirect('/student/view-details?guid=' . $guid);
    }

    public function actionVerifyStudentDigiLocker()
    {
        if (!Yii::$app->user->can(AuthItem::VERIFY_STUDENT_FROM_DIGILOCKER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $guid = Yii::$app->request->post('guid');
        $model = $this->findByModel($guid);
        // $this->__validateAccess($model);
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['format'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid format'));
        }
        if (!isset($postParams['api'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid api'));
        }

        if ($postParams['api'] == 'sscer') {
            if (!isset($postParams['x_passing_year']) || !is_numeric($postParams['x_passing_year'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid xth passing year'));
            } elseif ($postParams['x_passing_year'] < 2004) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Minimum xth passing year is 2004'));
            }
            if (!isset($postParams['x_roll_number']) || !is_numeric($postParams['x_roll_number'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid xth roll number'));
            }
            if (!isset($postParams['x_name']) || empty($postParams['x_name'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid xth name'));
            }
        } elseif ($postParams['api'] == 'hscer') {
            if (!isset($postParams['previous_year_of_passing']) || !is_numeric($postParams['previous_year_of_passing'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid XIIth passing year'));
            } elseif ($postParams['previous_year_of_passing'] < 2004) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Minimum XIIth passing year is 2004'));
            }
            if (!isset($postParams['previous_roll_number']) || !is_numeric($postParams['previous_roll_number'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid XIIth roll number'));
            }
            if (!isset($postParams['xii_name']) || empty($postParams['xii_name'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid XIIth name'));
            }
        } else {
            throw new \components\exceptions\AppException(Yii::t('app', 'Please provide valid api'));
        }

        $resp = $model->verifyStudentFromDigiLocker($postParams);
        if (Yii::$app->request->post('format') == 'xml') {
            header("Content-type:application/json");
            if (is_array($resp) && isset($resp['error'])) {
                echo json_encode([
                    'success' => 0,
                    'error' => $resp['error'] . ': ' . $resp['errorDescription']
                ]);
                exit;
            }
            $modalHtml = $this->renderPartial('/common/student/partials/_compare-digilocker-modal', [
                'model' => $model,
                'data' => $resp
            ]);

            echo json_encode([
                'success' => 1,
                'modalHtml' => $modalHtml
            ]);
            exit;
        }
        if (Yii::$app->request->post('format') == 'result') {
            header("Content-type:application/json");
            if (is_array($resp) && isset($resp['error'])) {
                echo json_encode([
                    'success' => 0,
                    'error' => $resp['error'] . ': ' . $resp['errorDescription']
                ]);
                exit;
            }

            $modalHtml = $this->renderPartial('/common/student/partials/_digilocker-result-modal', [
                'model' => $model,
                'data' => $resp
            ]);

            echo json_encode([
                'success' => 1,
                'modalHtml' => $modalHtml
            ]);
            exit;
        }
        if (is_array($resp) && isset($resp['error'])) {
            $this->setErrorMessage($resp['error'] . ': ' . $resp['errorDescription']);
            return $this->redirect('/student/view-details?guid=' . $guid);
        }

        header("Content-type:application/pdf");
        header("Content-Disposition:attachment;filename=marksheet.pdf");
        return $resp;
        // return $this->redirect('/student/view-details?guid=' . $guid);     
    }

    public function actionChangeSubjectToc()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $studentGuid = $postData['studentGuid'];
            $subjectCode = $postData['subjectCode'];
            $isToc = $postData['tocType'];
            $studentModel = Student::findByGuid($studentGuid);
            if (!empty($studentModel)) {
                $studentSubjectModel = StudentSubject::findByStudentId($studentModel['id'], ['subjectCode' => $subjectCode, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($studentSubjectModel)) {
                    if ($studentSubjectModel->result == StudentSubject::IS_RESULT_PASS) {
                        throw new \components\exceptions\AppException("This subject result is already declared");
                        //  return \components\Helper::outputJsonResponse(['success' => 1, 'message' => ""]);
                        die("dfshj");
                    }
                    if ($isToc > 0) {
                        $studentSubjectModel->is_transfer_of_credit = StudentPreviousSubject::IS_TOC_YES;
                    } else {
                        $studentSubjectModel->is_transfer_of_credit = StudentPreviousSubject::IS_TOC_NO;
                    }
                    $studentSubjectModel->save(true, ['is_transfer_of_credit']);
                }

                $studentPrevSubjectModel = StudentPreviousSubject::findByStudentId($studentModel['id'], ['subjectCode' => $subjectCode, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($studentPrevSubjectModel)) {
                    if ($isToc > 0) {
                        $studentPrevSubjectModel->is_transfer_of_credit = StudentPreviousSubject::IS_TOC_YES;
                    } else {
                        $studentPrevSubjectModel->is_transfer_of_credit = StudentPreviousSubject::IS_TOC_NO;
                    }
                    $studentPrevSubjectModel->save(true, ['is_transfer_of_credit']);
                }
            }
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionStudentVideoScreen()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_STUDENT_VIDEO_SCREEN)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\search\StudentDocumentSearch;
        $model->type = \common\models\StudentDocument::APP_VIDEO;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);
        //print_r(\Yii::$app->request->queryParams);exit;

        // $docParams = [
        //     'joinMedia' => TRUE,
        //     'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        // ];
        // $video =  \common\models\StudentDocument::getDocumentsByType(\common\models\StudentDocument::APP_VIDEO, $docParams);

        // $video = \common\models\StudentDocument::find()
        // ->where('student_document.type = :type', [':type' => \common\models\StudentDocument::APP_VIDEO]);
        // $params = \Yii::$app->request->queryParams;

        return $this->render('student_video_screen', [
            'dataProvider' => $dataProvider,
            'model' => $model

        ]);
    }

    public function actionApproveRejectVideo()
    {
        if (!Yii::$app->user->can(AuthItem::APPROVE_REJECT_VIDEO)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if ((!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) || (!isset($postParams['mediaId']) || empty($postParams['mediaId']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        if (isset($postParams['approved']) && !$postParams['approved'] && empty($postParams['reason'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }



        $model = $this->findByModel($postParams['studentGuid']);
        $this->__validateAccess($model);


        $mediaModel = \common\models\Media::findById($postParams['mediaId']);
        if ($mediaModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = [
            'mediaId' => $mediaModel['id'],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ];

        $documentModel = \common\models\StudentDocument::findByStudentId($model->id, $queryParams);
        if ($documentModel === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student video doesn't exist or deleted.");
        }

        if ($documentModel->is_approved == \common\models\StudentDocument::IS_REJECTED_YES) {

            throw new \components\exceptions\AppException("Oops! You are trying to access video already rejected.");
        }

        $documentModel->is_approved = (isset($postParams['approved']) && $postParams['approved']) ? \common\models\StudentDocument::IS_APPROVED_YES : \common\models\StudentDocument::IS_REJECTED_YES;
        $documentModel->modified_by = Yii::$app->user->id;
        $documentModel->modified_on = time();
        if ($documentModel->save(TRUE, ['is_approved', 'modified_by', 'modified_on'])) {
            $notificationType = $documentModel->is_approved == \common\models\StudentDocument::IS_APPROVED_YES ? \common\models\Notification::TYPE_VIDEO_APPROVED : \common\models\Notification::TYPE_VIDEO_REJECTED;
            $data = [
                'student_id' => $model->id,
                'student_document_id' => $documentModel['id'],
                'message' => $postParams['reason'],
                'type' => $notificationType,
                'user_created_by' => Yii::$app->user->id
            ];

            (new \common\models\Notification)->saveNotification($data);
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }


    // public function actionDeleteStudentVideoScreen($studentId, $mediaId)
    // {
    //     $queryParams = [
    //         'mediaId' => $mediaId,
    //         'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    //     ];
    //     $videoModel = \common\models\StudentDocument::findByStudentId($studentId, $queryParams);

    //     try {
    //         if(!empty($videoModel) && $videoModel->delete()){
    //             $this->setSuccessMessage('Student Video has been deleted successfully.');
    //         }
    //     }
    //     catch (\Exception $ex) {
    //         throw new \components\exceptions\AppException($ex->getMessage());
    //     }

    //     return $this->redirect(\yii\helpers\Url::toRoute(['student/student-video-screen']));
    // }

    public function actionReRegisterStudent()
    {
        if (!Yii::$app->user->can(AuthItem::RE_REGISTER_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $studentGuid = $postData['guid'];

            if (empty($studentGuid)) {
                throw new \components\exceptions\AppException("No student found with this guid");
            }

            $studentModel = Student::findByGuid($studentGuid, [
                'resultFormat' =>  ModelCache::RETURN_TYPE_OBJECT
            ]);

            //Checking student is elegible for re-register or not
            $activeAcademicYear = \common\models\AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
            $activeBlock = \common\models\Block::getActiveBlock($studentModel->stream_code);
            $yearDiff = $activeAcademicYear - $studentModel->academic_year_code;

            if ($yearDiff < 5) {
                throw new \components\exceptions\AppException("Student is not eligible for re-register.");
            }
            if ($yearDiff >= 5 && $activeBlock == $studentModel->block_code) {
                try {
                    $masterName = $studentModel->master_name;

                    //master name changed to allow student re-register
                    $newMasterName = '_' . $masterName;
                    $studentModel->master_name = $newMasterName;
                    $studentModel->save(true, ['master_name']);
                } catch (\Exception $ex) {
                    throw new \components\exceptions\AppException($ex->getMessage());
                }
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
        }
    }

    public function actionAgniveerStudents()
    {
        if (!Yii::$app->user->can(AuthItem::AGNIVEER_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (!Yii::$app->user->hasAdminRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasAgniveerVerifierRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }

                $studyCentreModal = StudyCenter::findById($userConnectionModel['study_center_id']);
                // if ($studyCentreModal['study_center_type'] != StudyCenter::TYPE_AGNIVEER_ARMY) {
                //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                // }
                if (!in_array($studyCentreModal['study_center_type'], [StudyCenter::TYPE_AGNIVEER_ARMY, StudyCenter::TYPE_AGNIVEER_NAVY])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }               

                $this->studyCenterId = $userConnectionModel['study_center_id'];
            }

            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }

                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }


        $awardEntryFormat = Yii::$app->params['awardEntryAgniveer'];
        $currentDate = date('Y-m-d');
        if ($currentDate < $awardEntryFormat['entry']['startDate'] || $currentDate > $awardEntryFormat['entry']['endDate']) {
            throw new \components\exceptions\AppException("Sorry, Award Entry(Agniveer) is Closed");
        }
        $this->agniveer = TRUE;
        return $this->actionIndex();
    }

    public function actionExportAgniveerData()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        try {
            if (!Yii::$app->user->hasAdminRole()) {
                $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                if (Yii::$app->user->hasStudyCenterRole()) {
                    if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                    }

                    $studyCentreModal = StudyCenter::findById($userConnectionModel['study_center_id']);
                    // if ($studyCentreModal['study_center_type'] != StudyCenter::TYPE_AGNIVEER_ARMY) {
                    //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                    // }
                    if (!in_array($studyCentreModal['study_center_type'], [StudyCenter::TYPE_AGNIVEER_ARMY, StudyCenter::TYPE_AGNIVEER_NAVY])) {
                        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                    }
                    $this->studyCenterId = $userConnectionModel['study_center_id'];
                }

                if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()) {
                    if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                    }
                    $this->regionalCode = $userConnectionModel['regional_code'];
                }
            }

            $this->agniveer = TRUE;
            $model = new \common\models\search\StudentSearch;
            $model->agniveer = $this->agniveer;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;

            $searchParams = \Yii::$app->request->queryParams;
            $studentData = $model->search($searchParams, TRUE);

            $filename = "agniveer_student_assessment_" . time() . '.csv';
            $headerFields = [
                0 => 'SR NO.',
                1 => 'NAME',
                2 => 'ENROLLMENT NO',
                3 => 'SUBJECT',
                4 => 'MARK ATTENDANCE',
                5 => 'MAX MARKS',
                6 => 'TMA MARKS',
                7 => 'THEORY MARKS',
                8 => 'PRACTICAL MARKS',
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";
            if (!empty($studentData)) {
                $count = 1;
                foreach ($studentData as $data) {
                    $output .= '"' . $count++ . '",';
                    $output .= '"' . $data['name'] . '",';
                    $output .= '"' . $data['enrollment_no'] . '",';
                    $output .= '"' . $data['subject_code'] . '-' . $data['subjectName'] . '",';
                    $output .= '"' . ($data['is_appear'] == StudentSubject::ABSENT_IN_BOTH ? 'Absent in Both' : ($data['is_appear'] == StudentSubject::ABSENT_IN_THEORY ? 'Absent in Theory' : ($data['is_appear'] == StudentSubject::ABSENT_IN_PRACTICAL ? 'Absent in Practical' : 'Please Select'))) . '",';
                    $output .= '"' . 'TMA-' . $data['tmaMaxMarks'] . ', TH-' . $data['theoryMaxMarks'] . ', Pr-' . $data['practMaxMarks'] . '",';
                    $output .= '"' . $data['tma_marks'] . '",';
                    $output .= '"' . $data['theory_marks'] . '",';
                    $output .= '"' . $data['practical_marks'] . '",';
                    $output .= "\r\n";
                }
            }

            $output .= "\r\n";
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionLogUnMaskDetails()
    {
        if (!Yii::$app->user->can(AuthItem::UN_MASK_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        try {

            $postData = Yii::$app->request->post();
            if (empty($postData['studentGuid']) || empty($postData['action'])) {
                throw new \components\exceptions\AppException('Oops! Data can not be empty.');
            }

            if (User::requireCodeVerification()) {
                $userSecretKey = Yii::$app->user->identity->google_secret_key; // get the key user has
                $userHasKey = !empty($userSecretKey) ? true : false; // check if user has key
                $authenticator = \Yii::$app->authenticator; // init authenticator 
                $showQrcode = false; // show if secret key not already present in user

                // if user has key 
                if ($userHasKey) {
                    // remove any if in session
                    Yii::$app->session->remove($this->unmaskSessionUserKey());
                } else {
                    $showQrcode = true;
                    $authenticator->setAction('unmask user detail');
                    // check in session if any exist
                    $userSecretKey = Yii::$app->session->get($this->unmaskSessionUserKey());
                }

                // if no user key with user and session then create new
                if (empty($userSecretKey)) {
                    $userSecretKey = $authenticator->secret; // generate new
                }

                // set as flash remove after access
                Yii::$app->session->set($this->unmaskSessionUserKey(), $userSecretKey); // remove after access

                // set in authenticator 
                $authenticator->setSecret($userSecretKey);

                $askCode = true;
                if (isset($postData['code'])) {
                    $authenticationCode = !empty($postData['code']) ? Security::cryptoAesDecrypt($postData['code'], Yii::$app->params['hashKey']) : null;
                    if (!empty($authenticationCode)) {

                        if ($authenticator->verifyCode($authenticationCode, $userSecretKey)) {
                            // if code verified, check if needs to be saved 
                            if (!$userHasKey) {
                                $userModel = User::findById(Yii::$app->user->id, [
                                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                                ]);

                                $userModel->google_secret_key = $userSecretKey;
                                if (!$userModel->save(true)) {
                                    Yii::$app->session->remove($this->unmaskSessionUserKey());
                                    throw new \components\exceptions\AppException('Code. Please try again.');
                                }
                            }
                            $askCode = false;
                        } else {
                            // if code Not verified 
                            throw new \components\exceptions\AppException('Invalid Code. Please try again.');
                        }
                    }
                } elseif ($showQrcode) {
                    // check if qr to be shown
                    $qrcodeUri = $authenticator->getQRCodeDataUri(); // uses the generated key in the qr code
                    return \components\Helper::outputJsonResponse([
                        'status' => 2,
                        'hasKey' => $userHasKey,
                        'uri' => base64_encode($qrcodeUri)
                    ]);
                }

                if ($askCode) {
                    return \components\Helper::outputJsonResponse([
                        'status' => 3,
                        'hasKey' => $userHasKey
                    ]);
                }
            }

            $studentGuid = Security::cryptoAesDecrypt($postData['studentGuid'], Yii::$app->params['hashKey']);
            $action = Security::cryptoAesDecrypt($postData['action'], Yii::$app->params['hashKey']);

            $studentModel = Student::findByGuid($studentGuid);
            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('Invalid Request.');
            }
            $maskedEmail = \components\Helper::emailMasking($studentModel['email']);

            if ((new LogUnmask)->saveLog(
                [
                    'student_id' => $studentModel['id'],
                    'action' => $action,
                ]
            )) {
                return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'email' => base64_encode($maskedEmail),
                    'mobile' => base64_encode($studentModel['mobile_no']),
                ]);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * sends a session key for unmask user secert key appended with user id
     * @return string - session key with user id
     */
    private function unmaskSessionUserKey()
    {
        return User::UNMASK_VERIFICATION_CODE_SESSION_KEY . '_' . Yii::$app->user->id;
    }

    public function actionBulkVerifyAgniveerAwardEntry()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_VERIFY_AGNIVEER_AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentSubjectIds']) || empty($postParams['studentSubjectIds'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $messages = [];
        foreach ($postParams['studentSubjectIds'] as $studentSubjectId) {

            $studentSubjectModel = StudentSubject::findById($studentSubjectId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($studentSubjectModel == NULL) {
                $messages[] = "Student Subject ID - $studentSubjectId doesn't exist.";
                continue;
            }

            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $studentSubjectModel->awd_status = StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED;
                $studentSubjectModel->awd_comments = null;
                $studentSubjectModel->awd_status_on = time();
                $studentSubjectModel->awd_status_by = Yii::$app->user->id;

                if ($studentSubjectModel->save(TRUE, ['awd_status', 'awd_comments', 'awd_status_on', 'awd_status_by'])) {
                    $data = [
                        'student_id' => $studentSubjectModel->student_id,
                        'subject_code' => $studentSubjectModel->subject_code,
                        'is_appear' => $studentSubjectModel->is_appear,
                        'theory_marks' => $studentSubjectModel->theory_marks,
                        'practical_marks' => $studentSubjectModel->practical_marks,
                        'tma_marks' => $studentSubjectModel->tma_marks,
                        'awd_status' => StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED,
                        'awd_comments' => null,
                        'awd_status_by' => Yii::$app->user->id,
                    ];
                    (new LogAwdStudentSubject)->saveLog($data);
                }
                $transaction->commit();
            } catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Subject ID :- $studentSubjectId raised error:-" . $ex->getMessage();
                continue;
            }
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionBulkRejectAgniveerAwardEntry()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_REJECT_AGNIVEER_AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentSubjectIds']) || empty($postParams['studentSubjectIds'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['message']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Student reject award entry reason can not be empty.");
        }

        $messages = [];
        foreach ($postParams['studentSubjectIds'] as $studentSubjectId) {

            $studentSubjectModel = StudentSubject::findById($studentSubjectId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($studentSubjectModel == NULL) {
                $messages[] = "Student Subject ID - $studentSubjectId doesn't exist.";
                continue;
            }
            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $studentSubjectModel->awd_status = StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED;
                $studentSubjectModel->awd_comments = $postParams['message'];
                $studentSubjectModel->awd_status_on = time();
                $studentSubjectModel->awd_status_by = Yii::$app->user->id;

                if ($studentSubjectModel->save(TRUE, ['awd_status', 'awd_comments', 'awd_status_on', 'awd_status_by'])) {
                    $data = [
                        'student_id' => $studentSubjectModel->student_id,
                        'subject_code' => $studentSubjectModel->subject_code,
                        'is_appear' => $studentSubjectModel->is_appear,
                        'theory_marks' => $studentSubjectModel->theory_marks,
                        'practical_marks' => $studentSubjectModel->practical_marks,
                        'tma_marks' => $studentSubjectModel->tma_marks,
                        'awd_status' => StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED,
                        'awd_comments' => $postParams['message'],
                        'awd_status_by' => Yii::$app->user->id,
                    ];
                    (new LogAwdStudentSubject)->saveLog($data);
                }
                $transaction->commit();
            } catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Subject ID :- $studentSubjectId raised error:-" . $ex->getMessage();
                continue;
            }
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionRejectAwardEntry()
    {
        if (!Yii::$app->user->can(AuthItem::REJECT_AGNIVEER_AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        $studentSubjectId = $postParams['studentId'];
        $subjectCode = $postParams['subjectCode'];
        $message = $postParams['message'];

        if (!isset($studentSubjectId) || empty($studentSubjectId)) {
            throw new \components\exceptions\AppException("Oops! You trying to reject student doesn't exist.");
        }
        if (!isset($subjectCode) || empty($subjectCode)) {
            throw new \components\exceptions\AppException("Oops! You trying to reject student doesn't exist.");
        }
        if (!isset($message) || empty($message)) {
            throw new \components\exceptions\AppException("Student reject award entry reason can not be empty.");
        }
        $studentSubjectModel = StudentSubject::findById($studentSubjectId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($studentSubjectModel)) {
            throw new \components\exceptions\AppException("Oops! No data found to reject this award entry.");
        }

        try {
            $transaction = \Yii::$app->db->beginTransaction();

            $studentSubjectModel->awd_status = StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED;
            $studentSubjectModel->awd_comments = $message;
            $studentSubjectModel->awd_status_on = time();
            $studentSubjectModel->awd_status_by = Yii::$app->user->id;

            if ($studentSubjectModel->save(TRUE, ['awd_status', 'awd_comments', 'awd_status_on', 'awd_status_by'])) {
                $data = [
                    'student_id' => $studentSubjectModel->student_id,
                    'subject_code' => $subjectCode,
                    'is_appear' => $studentSubjectModel->is_appear,
                    'theory_marks' => $studentSubjectModel->theory_marks,
                    'practical_marks' => $studentSubjectModel->practical_marks,
                    'tma_marks' => $studentSubjectModel->tma_marks,
                    'awd_status' => StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED,
                    'awd_comments' => $message,
                    'awd_status_by' => Yii::$app->user->id,
                ];
                (new LogAwdStudentSubject)->saveLog($data);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    public function actionAgniveerViewDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::AGNIVEER_VIEW_STUDENT_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $modelStudentSubject = StudentSubject::findByStudentId($model->id, [
            'selectCols' => [
                'student_subject.theory_marks',
                'student_subject.practical_marks',
                'student_subject.tma_marks'
            ],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        return $this->render('agniveer-view-details', [
            'model' => $model,
            'modelStudentSubject' => $modelStudentSubject
        ]);
    }

    // student select cols for __validateAccess function
    private function __validateAccessSelectCols($selectCols = [])
    {
        $validateAccessSelectCols = [
            'id',
            'is_nepia',
            'pay_status',
            'regional_code',
            'stream_code',
            'study_center_id'
        ];

        return \yii\helpers\ArrayHelper::merge($validateAccessSelectCols, $selectCols);
    }

    private function modelSelectCols($selectCols = [])
    {
        $modelDefault = ['id'];
        $modelselectCols = \yii\helpers\ArrayHelper::merge($modelDefault, $this->__validateAccessSelectCols());
        $modelselectCols = \yii\helpers\ArrayHelper::merge($modelselectCols, $selectCols);
        return $modelselectCols;
    }
}
