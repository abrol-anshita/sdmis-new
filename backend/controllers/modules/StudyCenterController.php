<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\UserConnection;
use common\models\caching\ModelCache;
use common\models\OtpLogs;
use common\models\StudyCenter;
use common\models\OtherFee;
use yii\web\UploadedFile;
use common\models\AuthItem;
/**
 * Description of StudyCenterController
 *
 * @author Amit Handa
 */
class StudyCenterController extends StudentController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_STUDY_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasStudyCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];
        $this->regionalCode = $userConnectionModel['regional_code'];
        
    
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_APPROVED)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        
        if(!empty($studyCenterModel['is_nodal']))
        {
            $this->isNodal = TRUE;
        }
        
        $this->approved = TRUE;
        $this->isObeStudyCentre = $studyCenterModel['category'] == StudyCenter::CATEGORY_OBE ? TRUE : FALSE;
        return parent::actionIndex();
    }
    
    /**
     * Dispatch Study Material
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStudyMaterialDispatch()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_MATERIAL_DISPATCH)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        if ((!isset($studyCenterModel['is_nodal']) || empty($studyCenterModel['is_nodal']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $this->isNodal = $studyCenterModel['is_nodal'];
        return parent::actionIndex();
    }
    
    public function actionStudyCenterList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            
            $studyCenterModel = StudyCenter::findById($this->studyCenterId);
            if ((!isset($studyCenterModel['is_nodal']) || empty($studyCenterModel['is_nodal']))) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            
            $model = new \common\models\search\StudyCenterSearch;
            $model->id = $this->studyCenterId;
            $model->nodal_center_code = $studyCenterModel['nodal_center_code'];
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('study-center', [
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * student count for pcp screen
     * @return type
     */
    public function actionPcpScheduleStudentCount()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_PCP_SCHEDULE_STUDENT_COUNT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        Yii::$app->db->createCommand("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))")->execute();

        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        
        $params = [
            'studyCenterCode' => $studyCenterModel['code'],
            'regionalCode' => $studyCenterModel['regional_center_code'],
        ];
       
        $totalStudents = \common\models\Student::getStudentsCountForPcp($params);
        
        $nonFunctionalCentres = \common\models\PcpStudyCentreAllocation::getStudyCentreByPcp($this->studyCenterId);
       
        foreach($totalStudents as $key => $val){
                $mappedParams = [
                'inStudyCentreIds' => $nonFunctionalCentres,
                'regionalCode' => $studyCenterModel['regional_center_code'],
                'subjectCode' => $val['subject_code'],
                'mediumCode' => $val['medium_code'],
                'courseCode' => $val['course_code']
                ];
                $mappedStudents = \common\models\Student::getMappedStudentsCountForPcp($mappedParams);
                if(empty($mappedStudents)){
                     $totalStudents[$key]['mappedStudents'] = 0;
                }else{
                    $totalStudents[$key]['mappedStudents'] = $mappedStudents['Totalstudents'];
                }
           
           
        }
        // print_r($totalStudents);die;
        
//        $params = [
//            'inStudyCentreIds' => $nonFunctionalCentres,
//            'regionalCode' => $studyCenterModel['regional_center_code'],
//            'blockCode' => $pcpBatchModel->block_code,
//            'courseCode' => $pcpBatchModel->course_code,
//            'mediumCode' => $pcpBatchModel->medium_code,
//            'subjectCode' => $pcpBatchModel->subject_code,
//            'academicYearCode' => $pcpBatchModel->academic_year_code
//        ];
//        $totalStudents = \common\models\Student::getStudentsIdsForPcp($params);
        
        return $this->render('pcp-student-count', [
            'totalStudents' => $totalStudents
        ]);
    }
    
    /**
     * Edit profile
     * @return type
     */
    public function actionEditProfile() 
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_EDIT_PROFILE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        
        if ($userConnection !== NULL) {
            $model = new \backend\models\StudyCenterEditProfileForm;
            $model->getStudyCenter($userConnection['study_center_id']);
        }
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {    
                $this->setSuccessMessage('Exam Center updated successfully.');
                return $this->render('edit-profile', ['model' => $model]);
            }
            
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('edit-profile', ['model' => $model]);
    }
    
    public function actionCheckStudyCenterData() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['email']) || empty($postData['mobile'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $email = \common\models\StudyCenter::findByEmail($postData['email'], ['isEmailVerified' => true]);
            $mobile = \common\models\StudyCenter::findByMobileNo($postData['mobile'], ['isMobileVerified' => true]);
            
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'existEmail' => (!empty($email)) ? 1 :0,
                'existMobile' => (!empty($mobile)) ? 1 : 0
            ];
            
            
        }
    }
    
    public function actionSendOtp()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData['name'])) {
            throw new \components\exceptions\AppException('Oops! Name can not be empty.');
        }

        if (empty($postData['mobile'])) {
            throw new \components\exceptions\AppException('Oops! Mobile number can not be empty.');
        }

        if (empty($postData['email'])) {
            throw new \components\exceptions\AppException('Oops! Email can not be empty.');
        }

        try {
            $sendOtp = $this->generateAndSendOtp($postData);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'modal' => $this->renderAjax('partials/_otp_modal'),
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
        ]);
    }
    
    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
        Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);

        // Send OTP in mobile
        $mobileOtpModel = OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
        \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);

        return [
            'emailOtpId' => !empty($otpLogModel->id) ? $otpLogModel->id : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0
        ];
    }
    
    public function actionValidateOtp() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            
            $studyCenterModel = StudyCenter::findByGuid($postData['guid'], ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $data = [];
            if (!empty($postData['emailOtp'])) {
                $params = [
                    'id' => $postData['emailOtpId'],
                    'otp' => $postData['emailOtp'],
                    'type' => \common\models\OtpLogs::EMAIL_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                
                if ($validateOtp) {
                    $data['emailValidated'] = 1;
                    
                    $otpModel = \common\models\OtpLogs::findByOtpIdAndOtp(['id' => $postData['emailOtpId']]);
                    
                    $studyCenterModel->email = $otpModel['sent_to'];
                    $studyCenterModel->is_email_verified = 1;
                    $studyCenterModel->modified_on = time();
                    $studyCenterModel->modified_by = Yii::$app->user->id;
                    $studyCenterModel->save(TRUE, ['email', 'is_email_verified', 'modified_by', 'modified_on']);
                } else {
                    $data['emailValidated'] = 0;
                }
            }

            if (!empty($postData['mobileOtp'])) {
                $params = [
                    'id' => $postData['mobileOtpId'],
                    'otp' => $postData['mobileOtp'],
                    'type' => \common\models\OtpLogs::MOBILE_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    $data['mobileValidated'] = 1;
                    
                    $otpModel = \common\models\OtpLogs::findByOtpIdAndOtp(['id' => $postData['mobileOtpId']]);
                    $studyCenterModel->mobile_no = $otpModel['sent_to'];
                    $studyCenterModel->is_mobile_verified = 1;
                    $studyCenterModel->modified_on = time();
                    $studyCenterModel->modified_by = Yii::$app->user->id;
                    $studyCenterModel->save(TRUE, ['mobile_no', 'is_mobile_verified', 'modified_by', 'modified_on']);
                } else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }

    public function actionReSendOtp() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $sendOtp = $this->generateAndSendOtp($postData);
            if ($sendOtp['status'] == 1) {
                return [
                    'status' => 1,
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully !!'
                ];
            }

            return [
                'status' => 0,
                'message' => 'Oops!! can\'t sent OTP right now. Please try after sometimes'
            ];
        }
    }
    
    /**
     * batch summary
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionBatch()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_BATCH)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = new \common\models\search\PcpBatchSearch;
            $model->study_center_id = $this->studyCenterId;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('batch', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * Calendar
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCalendar()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_CALENDAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = new \common\models\search\PcpCalendarSearch;
            $model->study_center_id = $this->studyCenterId;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('calendar', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * Calendar
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCalendarExport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_CALENDAR_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = new \common\models\search\PcpCalendarSearch;
            $model->study_center_id = $this->studyCenterId;
            $params = [];
            $params = \Yii::$app->request->queryParams;
            $params['selectCols'] = ['pcp_calendar.id', 'pcp_batch.id as pcp_batch_id', 'pcp_batch.academic_year_code', 'pcp_batch.block_code', 'pcp_batch.course_code', 'pcp_batch.medium_code', 'pcp_batch.subject_code', 'pcp_batch.name', 'pcp_calendar.date', 'pcp_calendar.start_time', 'pcp_calendar.end_time', 'pcp_calendar.tutor_name'];
            $records = $model->search($params, true);
            
            //lists
            $courses = \common\models\Course::getCourseDropdown();
            $years = \common\models\AcademicYear::getAcademicYearDropdown();
            $blocks = \common\models\Stream::getStreamDropdown([
                        'showBlock' => TRUE,
                        'forceCache' => TRUE,
                        'cacheTime' => \common\components\caching\base\Cache::CACHE_FOR_1DAY
                    ]);
            $mediums = \common\models\Medium::getStudyMediumDropdown();
            $subjects = \common\models\Subject::getSubjectDropdown();
            
            $output = "";
            $filename = "student_".time().'.csv';
            $headerFields = ['YEAR','BLOCK','COURSE','MEDIUM','SUBJECT','BATCH','TUTOR NAME','DATE','TIME','STUDENT COUNT'];

            for ($f = 0; $f < count($headerFields); $f++):
                $output .= '"' . $headerFields[$f] . '",';
            endfor;
            $output .="\r\n";

            $i = 1;
            $ids = '';
            foreach($records as $data) {
                
                $block = isset($blocks[$data['block_code']]) ? $blocks[$data['block_code']] : '';
                $course = isset($courses[$data['course_code']]) ? $courses[$data['course_code']] : '';
                $medium = isset($mediums[$data['medium_code']]) ? $mediums[$data['medium_code']] : '';
                $subject = isset($subjects[$data['subject_code']]) ? $subjects[$data['subject_code']] : '';
                $studentCount = \common\models\PcpBatchStudent::getTotalStudent(['pcpBatchId' => $data['pcp_batch_id']]);
                
                $output .= '"'.$data['academic_year_code'].'",';
                $output .= '"'.$block.'",';
                $output .= '"'.$course.'",';
                $output .= '"'.$medium.'",';
                $output .= '"'.$subject.'",';
                $output .= '"'.$data['name'].'",';
                $output .= '"'.$data['tutor_name'].'",';
                $output .= '"'.date('d-m-Y', strtotime($data['date'])).'",';
                $output .= '"'.$data['start_time'].'-'.$data['end_time'].'",';
                $output .= '"'.$studentCount.'",';
                
                $output .= "\r\n";
                $i++;
            }
            
            $filename = 'pcp_' . time() . '.csv';

            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename='.$filename);
            echo $output;die;
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * Print Calendar
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCalendarPrint()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_CALENDAR_PRINT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $this->layout = 'public-report';
        
        try {
            $model = new \common\models\search\PcpCalendarSearch;
            $model->study_center_id = $this->studyCenterId;
            $params = [];
            $params = \Yii::$app->request->queryParams;
            $params['selectCols'] = ['pcp_calendar.id', 'pcp_batch.id as pcp_batch_id', 'pcp_batch.academic_year_code', 'pcp_batch.block_code', 'pcp_batch.course_code', 'pcp_batch.medium_code', 'pcp_batch.subject_code', 'pcp_batch.name', 'pcp_calendar.date', 'pcp_calendar.start_time', 'pcp_calendar.end_time', 'pcp_calendar.tutor_name'];
            $records = $model->search($params, true);
            
            //lists
            $courses = \common\models\Course::getCourseDropdown();
            $years = \common\models\AcademicYear::getAcademicYearDropdown();
            $blocks = \common\models\Stream::getStreamDropdown([
                        'showBlock' => TRUE,
                        'forceCache' => TRUE,
                        'cacheTime' => \common\components\caching\base\Cache::CACHE_FOR_1DAY
                    ]);
            $mediums = \common\models\Medium::getStudyMediumDropdown();
            $subjects = \common\models\Subject::getSubjectDropdown();
            
            foreach($records as $key => $data) {
                
                $block = isset($blocks[$data['block_code']]) ? $blocks[$data['block_code']] : '';
                $course = isset($courses[$data['course_code']]) ? $courses[$data['course_code']] : '';
                $medium = isset($mediums[$data['medium_code']]) ? $mediums[$data['medium_code']] : '';
                $subject = isset($subjects[$data['subject_code']]) ? $subjects[$data['subject_code']] : '';
                $studentCount = \common\models\PcpBatchStudent::getTotalStudent(['pcpBatchId' => $data['pcp_batch_id']]);
                
                $output[$key]['year'] = $data['academic_year_code'];
                $output[$key]['block'] = $block;
                $output[$key]['course'] = $course;
                $output[$key]['medium'] = $medium;
                $output[$key]['subject'] = $subject;
                $output[$key]['name'] = $data['name'];
                $output[$key]['tutor'] = $data['tutor_name'];
                $output[$key]['date'] = date('d-m-Y', strtotime($data['date']));
                $output[$key]['time'] = $data['start_time'].'-'.$data['end_time'];
                $output[$key]['count'] = $studentCount;
            }
            
            return $this->render('calendar-print', [
                'records' => $output
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    

    public function actionPaymentHistory()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_PAYMENT_HISTORY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new \common\models\search\OtherTransactionSearch;
        $model->reference_id = $this->studyCenterId;
        $dataProvider = $model->aiSearch(\Yii::$app->request->queryParams);
        return $this->render('payment-history', [
                    'studyCenterId' =>$this->studyCenterId,
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionPaymentReceipt($transactionId)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_PAYMENT_RECEIPT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $paymentDetails = \common\models\OtherTransaction::findById($transactionId, [
            'selectCols' => ['other_transaction.*', 'other_fee.module'],
            'joinOtherFee' => 'leftJoin'
        ]);
        if(empty($paymentDetails)){
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if(!empty($responseMode['mode'])){
            $paymentDetails['payment_mode'] = \common\models\OtherTransaction::getPaymentModeName($responseMode['mode']);
        }else{
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        $studyCenterDetails = StudyCenter::findById($paymentDetails['reference_id'],
                ['selectCols' => ['code', 'name']]
        );
        return $this->renderPartial('@common/views/receipt/_payment-receipt', [
            'paymentDetails' => $paymentDetails,
            'studyCenterDetails' => $studyCenterDetails
        ]);
    }

    public function actionViewPaymentHistoryDetails($transactionId)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_VIEW_PAYMENT_HISTORY_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = \common\models\OtherTransaction::getTransactionsById($transactionId);
        return $this->render('view-payment-history-details.php', ['model' => $model]);
    }

    public function actionUpdateTransaction($transactionId)
    {
        $otherTransaction = \common\models\OtherTransaction::findById($transactionId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($otherTransaction)){
            throw new \components\exceptions\AppException('Invalid transaction Id');
        }
        
        try{
            $otherTransaction->processScheduler($otherTransaction->id, $otherTransaction->type);
            $this->setSuccessMessage('Transaction has been successfully updated');
            
            return $this->redirect(Yii::$app->request->referrer);
            
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * Update country based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateCalendar($guid)
    {
        $model = $this->__validatePcpCalendarModel(['guid' => $guid], true);
      
        $success = 1;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $model->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        $htmlTemplate = $this->renderAjax('partials/_add_calendar_modal.php', [ 'model' => $model]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);        
    }
    
    public function actionPcpCreateBatch() {

        $model = new \backend\models\PcpBatchForm;
        $model->created_by = Yii::$app->user->id;
        $model->modified_by = Yii::$app->user->id;

        $params = \Yii::$app->request->queryParams;
        $model->study_center_id = (isset($params['study_center_id'])) ? $params['study_center_id'] : null;
        $model->academic_year_code = (isset($params['academic_year_code'])) ? $params['academic_year_code'] : null;
        $model->block_code = (isset($params['block_code'])) ? $params['block_code'] : null;
        $model->course_code = (isset($params['course_code'])) ? $params['course_code'] : null;
        $model->medium_code = (isset($params['medium_code'])) ? $params['medium_code'] : null;
        $model->subject_code = (isset($params['subject_code'])) ? $params['subject_code'] : null;
            
        $success = 1;
        if (\Yii::$app->request->isPost) {            
            $model->load(\Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $model->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        
        $searchModel = new \common\models\search\PcpBatchSearch;
        $searchModel->study_center_id = $model->study_center_id;
        $searchModel->academic_year_code = $model->academic_year_code;
        $searchModel->block_code = $model->block_code;
        $searchModel->course_code = $model->course_code;
        $searchModel->medium_code = $model->medium_code;
        $searchModel->subject_code = $model->subject_code;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        $htmlTemplate = $this->renderAjax('partials/_create_batch_modal.php', ['model' => $model, 'searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }
    
    /**
     * delete batch
     * @param type $guid
     * @return type
     * @throws \Exception
     */
    public function actionPcpBatchDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_PCP_BATCH_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->__validatePcpBatchModel(['guid' => $guid], TRUE);
            
            if($model !== NULL) {
                
                \common\models\PcpCalendar::deleteAll(['pcp_batch_id' => $model->id]);
                \common\models\PcpBatchStudent::deleteAll(['pcp_batch_id' => $model->id]);
                $model->delete();
            
                $this->setSuccessMessage('PCP Batch deleted successfully.');
            }
        }
        catch (\Exception $ex) {
            echo $ex->getMessage();
        }
        
        return $this->redirect(\yii\helpers\Url::toRoute(['modules/study-center/batch']));
    }
    
    /**
     * 
     * @return type
     */
    public function actionAddPcpCalendar($guid) 
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_ADD_PCP_CALANDER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $pcpBatchModel = $this->__validatePcpBatchModel(['guid' => $guid], TRUE);
        
        $model = new \backend\models\PcpCalendarForm;
        $model->created_by = Yii::$app->user->id;
        $model->modified_by = Yii::$app->user->id;
        $model->pcp_batch_id = $pcpBatchModel->id;
            
        $success = 1;
        if (\Yii::$app->request->isPost) {  
            $model->load(\Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $model->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        
        $htmlTemplate = $this->renderAjax('partials/_add_calendar_modal.php', ['model' => $model]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }
    
    /**
     * 
     * @return type
     */
    public function actionAddPcpStudent($guid) 
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_ADD_PCP_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $pcpBatchModel = $this->__validatePcpBatchModel(['guid' => $guid], TRUE);
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        
      
        
        $model = new \backend\models\PcpBatchStudentForm;
        $model->pcp_batch_id = $pcpBatchModel->id;
        
        if (\Yii::$app->request->isPost) {  
            $model->load(\Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $model->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        
        $nonFunctionalCentres = \common\models\PcpStudyCentreAllocation::getStudyCentreByPcp($this->studyCenterId, ['courseCode' => $pcpBatchModel->course_code]);
        $nonFunctionalCentres[] = $this->studyCenterId;
        
        $params = [
            'inStudyCentreIds' => $nonFunctionalCentres,
            'regionalCode' => $studyCenterModel['regional_center_code'],
            'blockCode' => $pcpBatchModel->block_code,
            'courseCode' => $pcpBatchModel->course_code,
            //'mediumCode' => $pcpBatchModel->medium_code,
            'subjectCode' => $pcpBatchModel->subject_code,
            'academicYearCode' => $pcpBatchModel->academic_year_code
        ];
        $totalStudents = \common\models\Student::getStudentsIdsForPcp($params);
        
      // print_r($totalStudents);exit;
        $pcpBatchParams['blockCode'] = $pcpBatchModel->block_code;
        $pcpBatchParams['courseCode'] = $pcpBatchModel->course_code;
        $pcpBatchParams['mediumCode'] = $pcpBatchModel->medium_code;
        $pcpBatchParams['resultCount'] = ModelCache::RETURN_ALL;
        $getBatches = \common\models\PcpBatch::findBySubjectCode($pcpBatchModel->subject_code, $pcpBatchParams);
        $batchIds = \yii\helpers\ArrayHelper::map($getBatches, 'id', 'id');
        $batchStudents = \common\models\PcpBatchStudent::findByBatchIds($batchIds, ['resultCount' => ModelCache::RETURN_ALL]);
        
        $studentList = \yii\helpers\ArrayHelper::map($totalStudents, 'id', 'name');
        $batchList = \yii\helpers\ArrayHelper::map($batchStudents, 'student_id', 'pcp_batch_id');
        
        $pendingStudents = $selectedStudents = [];
        $i = $j = 1;
        foreach ($studentList as $studentId => $studentName) {
            if(\yii\helpers\ArrayHelper::keyExists($studentId, $batchList)) {
                if($batchList[$studentId] == $pcpBatchModel->id) {
                    $selectedStudents[$studentId] = $i++.'. '. $studentName;
                }
            }
            else {
                $pendingStudents[$studentId] = $j++.'. '. $studentName;
            }
        }
        
        $success = 1;
        $htmlTemplate = $this->renderAjax('partials/_add_pcp_batch_student.php', ['model' => $model, 'selectedStudents' => $selectedStudents, 'pendingStudents' => $pendingStudents]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }
    
    /**
     * validate guid
     * @param type $params
     * @param type $isObject
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function __validatePcpBatchModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = \common\models\PcpBatch::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
    
    /**
     * delete calendar
     * @param type $guid
     * @return type
     * @throws \Exception
     */
    public function actionPcpCalendarDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_PCP_CALENDAR_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->__validatePcpCalendarModel(['guid' => $guid], TRUE);
            
            $model->delete();
            $this->setSuccessMessage('PCP Calendar deleted successfully.');
        }
        catch (\Exception $ex) {
            $this->setErrorMessage($ex->getMessage());
        }
        
        return $this->redirect(\yii\helpers\Url::toRoute(['modules/study-center/calendar']));
    }
    
    /**
     * get model guid
     * @param type $params
     * @param type $isObject
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function __validatePcpCalendarModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = \common\models\PcpCalendar::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
    
    public function actionRenewal(){
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_RENEWAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        
        
        $scParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $studyCenterModel = StudyCenter::findById($this->studyCenterId, $scParams);
        $isRequired = $studyCenterModel->renewal_required;
        if(!$isRequired){
            // throw new \components\exceptions\AppException("You are not eligible for this action");
        }

        return $this->redirect(['/study-center/other-login?guid='.$studyCenterModel->guid.'&link=1']);
        
   // \common\models\OtherFee::processAfterSuccessfullPayment();exit;
        $model = new \backend\models\RenewalForm;

        $renewalFees = \common\models\OtherFee::calculateRenewalFees($studyCenterModel);
        
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $referenceId = $this->studyCenterId;
                $params = [];
                // $renewalFees = \common\models\OtherFee::calculateRenewalFees();
                $otherFeeId = \common\models\OtherFee::addRenewalFees($renewalFees,$this->studyCenterId);
                $params['other_fee_id'] = $otherFeeId;
                $params['no_of_units'] = 1;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $renewalFees['totalFees'];
                //$params['fees'] = 1;
                $this->setSession($params);
                return $this->redirect(['/payment/payu-payment']);
            }else{
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
            
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('renewal-form', [
                    'model' => $model,
                    'renewalFees' => $renewalFees,
                    'studyCenterModel' => $studyCenterModel
        ]);
    }
    
    private function setSession($params)
    {
        if (!Yii::$app->session->getIsActive()) {
            Yii::$app->session->open();
        }
        Yii::$app->session['renewalFeeParams'] = $params;
        Yii::$app->session->close();
    }
    
    public function actionShortFee()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_SHORT_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $otherFeeModel = OtherFee::findByReferenceId($this->studyCenterId, [
                    'payStatus' => OtherFee::STATUS_UNPAID,
                    'module' => OtherFee::MODULE_SHORT_FEE
        ]);
        
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $params = [];
            $params['other_fee_id'] = $otherFeeModel['id'];
            $params['no_of_units'] = 1;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $otherFeeModel['total_fee'];
            $params['study_center_id'] = $this->studyCenterId;
            $params['isShortFee'] = 1;

            $this->setSession($params);
            return $this->redirect(['/payment/payu-payment']);
        }
        
        return $this->render('short-fee', [
            'otherFeeModel' => $otherFeeModel
        ]);
    }
    
    public function actionAccreditationSave()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_ACCREDITATION_SAVE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = StudyCenter::findById($this->studyCenterId,[
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $model->modified_by = Yii::$app->user->id;
        
        if (Yii::$app->request->isPost) {
           
            $postData = Yii::$app->request->post();
            $model->setScenario(StudyCenter::SCENARIO_ACCREDITATION);
    
            if ($model->load($postData) && $model->validate()) {
                $model->setAttribute('accreditation_date',date('Y-m-d',strtotime($model->accreditation_date)));
                $model->file = UploadedFile::getInstance($model, 'file');
                if(!empty($model->file)){
                    $model->accreditation_media_id = $model->saveMedia();
                }
                if(empty($model->accreditation_media_id)){
                    $this->setSuccessMessage('Media Id can not be blank');
                }
                if($model->save(false)){
                    
                    $this->setSuccessMessage('Data saved successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['accreditation-save']));
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('accreditation-save', ['model' => $model]);
    }
    
}
