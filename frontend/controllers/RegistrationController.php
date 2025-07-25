<?php

namespace frontend\controllers;

use Yii;
use frontend\models\RegistrationForm;
use common\models\caching\ModelCache;
use yii\web\UploadedFile;
use common\models\Student;
use common\models\Stream;
use common\models\OtpLogs;
use yii\helpers\ArrayHelper;
use common\models\BlockDate;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\ExamBlockDate;
use common\models\StudentSubject;
use common\models\StudentAddress;
use common\models\Course;
use common\models\location\State;
use common\models\StudyCenter;
use common\models\Transaction;
use yii\helpers\Url;
use components\Helper;
use components\Security;


/**
 * Description of RegistrationController
 *
 * @author Pawan Kumar
 */
class RegistrationController extends AppController
{

    private $studentId = 0;
    private $_studentModel = NULL;
    private $_studentProfile = NULL;
    public $attempts = 5; // allowed 5 attempts
    public $counter;

    use \frontend\controllers\traits\EserviceTrait;

    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => [
                    'check-existing-student', 'get-district', 'get-district-for-calendar', 'send-otp', 'validate-otp', 're-send-otp', 'get-guidlines',
                    'get-board-detail', 'get-state', 'get-pincode', 'get-exam-center', 'submit-study-center',
                    'remove-study-center', 'check-study-center-status', 'check-student-data', 'check-subject',
                    'get-nepia-study-center', 'submit-subject-confirm-date', 'get-exam-center-calendar', 'delete-study-center'
                ]
            ],
            'access' => [
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['home', 'basic-detail', 'study-center', 'document-upload', 'review', 'exam-dates', 'book-exam-date', 'exam', 'exam-registration'],
                'rules' => [
                    [
                        'actions' => ['home', 'basic-detail', 'exam', 'exam-registration','get-study-medium'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['home', 'basic-detail', 'optional-detail', 'subject', 'exam-center', 'study-center',
                            'document-upload', 'review', 'exam-dates', 'book-exam-date', 'get-exam-center-calendar', 'delete-study-center', 'save-post-office'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
            if (Student::isStudentTransactionPending($this->studentId) && in_array($action->id, ['basic-detail', 'optional-detail', 'subject', 'study-center', 'document-upload'])) {
                throw new \components\exceptions\AppException('You are not allowed to perform this action  due to pending payment', 403);
            }
            $this->_studentProfile = \common\models\StudentProfile::findByStudentId($this->studentId,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
        }
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == Student::PAY_STATUS_PAID && $this->_studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES && in_array($action->id, ['basic-detail'])) {
            return $this->redirect(['/registration/exam-dates']);
        }
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == Student::PAY_STATUS_PAID && !in_array($action->id, ['basic-detail', 'review', 'hall-ticket', 'id-card', 'document-upload', 'short-fee', 'home', 'locate-study-center',
                    'check-admission-status', 'resolve', 'exam-dates', 'book-exam-date', 'get-state', 'get-district', 'get-district-for-calendar', 'get-exam-center', 'submit-subject-confirm-date', 'get-exam-center-calendar', 'exam-center-seats', 'get-pincode', 'get-guidlines', 'verify-application', 'recheck-reval', 'public-exam-recheck-reval', 'practical-hall-ticket','tma'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        return $parentAction;
    }

    public function actionHome()
    {
        if (Yii::$app->session->has('stateList')) {
            Yii::$app->session->remove('stateList');
        }

        return $this->render('home');
    }

    public function actionSelectType()
    {
        if (empty(Yii::$app->request->get('stream_code')) || empty(Yii::$app->request->get('block_code'))) {
            return $this->redirect(['home']);
        }

        $streamCode = Yii::$app->request->get('stream_code');
        $blockCode = Yii::$app->request->get('block_code');

        $model = new \frontend\models\RegistrationForm;
        $token = null;
        $aiType = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
            $aiType = $aiUserInfo['aiType'];

            $model->scenario = RegistrationForm::SCENARIO_SELECT_AI_TYPE;
            if (Yii::$app->request->isPost) {
                $model->load(Yii::$app->request->post());
                
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => $streamCode, 'block_code' => $blockCode, 'selectedCategory' => $model->selected_category,'token' => $token]) );
            }
        }
       
        return $this->render('partials/_select-type', [
                    'model' => $model,
                    'studyCentreType' => $aiType
        ]);
    }

    public function actionIndex()
    {        
        if(Yii::$app->request->get('stream_code') == Stream::STREAM_3CODE){
            // throw new \components\exceptions\AppException('New Registrations for ON Demand is not open yet.');
        }
       // print_r(Yii::$app->request->get());exit;
        if (empty(Yii::$app->request->get('stream_code')) || empty(Yii::$app->request->get('block_code'))) {
            return $this->redirect(['home']);
        }
       
        $blockCode = \common\models\Block::getActiveBlock(Yii::$app->request->get('stream_code'));
        
        $academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode(Yii::$app->request->get('stream_code'));
        
        if (empty($blockCode) || $blockCode != Yii::$app->request->get('block_code')) {
            throw new \components\exceptions\AppException('Registration for Stream ' . Yii::$app->request->get('stream_code') . ' Block ' . substr(Yii::$app->request->get('block_code'), -1) . ' is closed now!!');
        }

        $model = new \frontend\models\RegistrationForm;
        $model->setStateData();

        if (Yii::$app->session->has('indexList')) {
            Yii::$app->session->remove('indexList');
        }
        
        $token = null;
        $countryCode = null;
        $selectedCategory = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
            $countryCode = $aiUserInfo['country_code'];
            if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_SPQEM || $aiUserInfo['aiType'] == StudyCenter::TYPE_IS_ITI){
                $selectedCategory = Yii::$app->request->get('selectedCategory');
            }
        }

        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if (Yii::$app->request->isPost) {
           
            
            $model->load(Yii::$app->request->post());
            if($blockCode != $model->block_code){
                throw new \components\exceptions\AppException('Registration for Stream ' . Yii::$app->request->get('stream_code') . ' Block ' . substr(Yii::$app->request->get('block_code'), -1) . ' is closed now!!');
            }
            if ($model->validate()) {
                $stateModel = State::findByCode($model->state_code);
                if(!empty($token) && $stateModel['country_code'] != $countryCode){
                    throw new \components\exceptions\AppException('Invalid state selected');
                }
              
                $model->setIndexData();
                return $this->redirect(\components\Helper::buildUrl('basic-detail', ['token' => $token, 'selectedCategory' => $selectedCategory]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('index', ['model' => $model, 'token' => $token, 'countryCode' => $countryCode,'academic_year_code' => $academic_year_code, 'selectedCategory' => $selectedCategory]);
    }

    public function actionBasicDetail()
    {
        $indexList = Yii::$app->session->get('indexList');
        if (Yii::$app->student->isGuest && empty($indexList['stream_code'])) {
            return $this->redirect(['home']);
        }
        if ((Yii::$app->student->isGuest && empty($indexList['course_code'])) || (Yii::$app->student->isGuest && empty($indexList['state_code']))) {
            return $this->redirect(['index']);
        }
        if (!Yii::$app->student->isGuest && $this->_studentModel->pay_status == Student::PAY_STATUS_PAID && !Student::isAppliedForChange($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }        
        
        $model = new \frontend\models\RegistrationForm;
        $skipOtpCategories = $model->checkSkipOtp();
        $model->validate_otp = 1;
        
        $courseCode = null;
           // Basic Check for AI registration
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        $model->is_ai_register = Student::IS_AI_REGISTER_NO;
        $model->is_special_category = $indexList['is_special_category'] ?? '';
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
            $model->is_ai_register = Student::IS_AI_REGISTER_YES;

            if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_JAIL){
                $model->is_special_category = Student::SPECIAL_CATEGORY_JAIL;
            }
            else if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_CORRECTIONHOME){
                $model->is_special_category = Student::SPECIAL_CATEGORY_CORRECTION_HOME;
            }
            else if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_SPQEM){
                $selectedCategory = Yii::$app->request->get('selectedCategory');

                if($selectedCategory == Student::SPECIAL_CATEGORY_SPQEM){
                    $model->is_special_category = Student::SPECIAL_CATEGORY_SPQEM;
                }
                else if($selectedCategory == Student::SPECIAL_CATEGORY_GENERAL){
                    $model->is_special_category = Student::SPECIAL_CATEGORY_GENERAL;
                }
            }
            else if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_ITI){
                $selectedCategory = Yii::$app->request->get('selectedCategory');

                if($selectedCategory == Student::SPECIAL_CATEGORY_ITI){
                    $model->is_special_category = Student::SPECIAL_CATEGORY_ITI;
                }
                else if($selectedCategory == Student::SPECIAL_CATEGORY_GENERAL){
                    $model->is_special_category = Student::SPECIAL_CATEGORY_GENERAL;
                }
            }
            
            else if($aiUserInfo['aiType'] == StudyCenter::TYPE_IS_JAIL){
                $model->is_special_category = Student::SPECIAL_CATEGORY_JAIL;
            }
           // print_r($model->is_special_category);exit;
            $userConnection = \common\models\UserConnection::findByStudyCenterId($aiUserInfo['studyCenterId']);
            if(!empty($userConnection)) {
                $model->created_by = $userConnection['user_id'];
            }
        }
        $indexList['is_special_category'] = $model->is_special_category;
        if (!empty($this->_studentModel->guid)) {
            $courseCode = $this->_studentModel->course_code;
            $model->loadBasicDetails();
            $model->loadAddressDetails($this->studentId);
            $model->loadAgniveerBatchId($this->studentId);
        } else {
            //echo "kkk";exit;
            $courseCode = $indexList['course_code'];
            if(!empty($token)){
                $indexList['token'] = $token;
            }
            $model->setBasicDetailAttributes($indexList);
        }
        
        if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $model->scenario = RegistrationForm::SCENARIO_EXISTING_LEARNER;
        }else {
            $model->scenario = RegistrationForm::SCENARIO_SECOND_STEP;
        }
        if(is_array($indexList) && in_array($indexList['is_special_category'], $skipOtpCategories)){
            $params['is_special_category'] = $indexList['is_special_category'];
            $model->validate_otp = 0;
        }
         $agniveerCategories = [
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,
                     Student:: SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE];
       if(in_array($model->is_special_category,$agniveerCategories)){
            if(isset($indexList['token']) && !empty($indexList['token'])){
                $model->mobile_no = Student::generateMobileNumber($model->is_special_category);
                $model->email = $model->mobile_no.'@nios.ac.in';
            }

            $model->category = \common\models\ListType::GENERAL_CATEGORY;
            $model->ex_serviceman = 0;
            $model->disability = \common\models\ListType::DISABILITY_NOT_APPLICABLE;
            $model->orphan = \common\models\ListType::ORPHAN_NOT_APPLICABLE;;
            $model->guardian_name = 'na';
            $model->study_medium = \common\models\Medium::ENGLISH;
            $model->part_admission = \common\models\ListType::PART_ADMISSION_NO;
            $model->previous_qualification = \common\models\ListType::PREV_QUAL_X;
            if($model->course_code == Course::SECONDARY){
                $model->previous_qualification = \common\models\ListType::PREV_QUAL_IX;
            }
            $model->previous_qualification_status = 1;
        }
        
        $model->form_step = !Yii::$app->student->isGuest ? $this->_studentModel->form_step : 0;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if (empty($model->guid)) {
                if($model->validate_otp == 0){
                    // $model->mobile_no = Student::generateMobileNumber($model->is_special_category);
                    // //$model->mobile_no = '1111111110';
                    // $model->email = $model->mobile_no.'@nios.ac.in';
                }
            }
           
            if ($model->validate() && $model->validateBasicDetail()) {
                $model->postBasicDetails();               
//                if (!Yii::$app->student->isGuest && $this->_studentModel->pay_status == Student::PAY_STATUS_PAID && Student::isAppliedForChange($this->_studentModel->id)) {
//                    return $this->redirect(['review']);
//                }
                if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                    return $this->redirect(['exam-center']);
                } 
                
                if(in_array($model->is_special_category, $agniveerCategories)){
                    return $this->redirect(\components\Helper::buildUrl('subject', ['token' => $token]));
                }

                return $this->redirect(\components\Helper::buildUrl('optional-detail', ['token' => $token]));
            }
            
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        // var_dump($token);die;
        return $this->render('_basic-detail', ['model' => $model, 'courseCode' => $courseCode, 'validateOtp' => $model->validate_otp, 'token' => $token]);
    }

    public function actionOptionalDetail()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if ($this->_studentModel->form_step < 1) {
            return $this->redirect(['basic-detail']);
        }
        if ($this->_studentModel->existing_learner == 1) {
            return $this->redirect(['basic-detail']);
        }
        
        $StudentGuid = $this->_studentModel->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(['/auth/login']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty($StudentGuid)) {
            $model->loadOptionalDetail($StudentGuid);
        }
        $model->scenario = RegistrationForm::SCENARIO_THIRD_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $model->postOptionalDetail();
                return $this->redirect(\components\Helper::buildUrl('subject', ['token' => $token]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('_optional-detail', ['model' => $model, 'token' => $token]);
    }

    public function actionSubject()
    {
        if (Student::isStudentTransactionPending(Yii::$app->student->identity->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action  due to pending payment', 403);
        }
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        
        if ($this->_studentModel->form_step < 2 ) {
            //return $this->redirect(['optional-detail']);            
            return $this->redirect(\components\Helper::buildUrl('optional-detail', ['token' => $token]));     
        }       
        $StudentGuid = $this->_studentModel->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(\components\Helper::buildUrl('optional-detail', ['token' => $token]));
           // return $this->redirect(['optional-detail']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty($StudentGuid)) {
            $model->loadSubjectDetail($StudentGuid);
        }
        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_2CODE, Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            $model->not_stream_one = 1;
        }
        else {
            $model->not_stream_one = 0;
        }
        $courseModel = \common\models\Course::findByCode($this->_studentModel->course_code);
        $model->scenario = RegistrationForm::SCENARIO_FOURTH_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->previous_marksheet = UploadedFile::getInstance($model, 'previous_marksheet');
            if ($model->validate() && $model->validateSubject($this->_studentModel)) {
                $model->postSubjectDetail($this->studentId); 
                
                return $this->redirect(\components\Helper::buildUrl('resolve', ['token' => $token]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_subject', ['model' => $model, 'token'=> $token, 'courseModel'=>$courseModel]);
    }

    public function actionResolve()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
       
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if($this->_studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE){
            $this->_saveDefaultStudyCentrePreference();
            return $this->redirect(\components\Helper::buildUrl('document-upload', ['token' => $token]));
        }
        else if ($this->_studentModel->stream_code >= 3) {
            Yii::$app->session->set('exam_center_on_demand_calendar_notification',true); 
            return $this->redirect(['exam-center']);
        }
        else {
            return $this->redirect(\components\Helper::buildUrl('study-center', ['token' => $token]));
           // return $this->redirect(['study-center']);
        }
    }

    public function actionHomeNotifications()
    {
        return $this->render('home-notifications');
    }

    public function actionExamCenter()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if (!Student::isOndemandEligible($this->studentId)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }
        if (!Student::isEligibleForExam($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not eligible for On Demand Examination !!');
        }
        if ($this->_studentModel->form_step < 3) {
           // return $this->redirect(['subject']);
            return $this->redirect(\components\Helper::buildUrl('subject', ['token' => $token]));
        }
        $StudentGuid = $this->_studentModel->guid;

        $model = new \frontend\models\RegistrationForm;
        $model->loadExamCenter($this->studentId);
        $model->validateExamCenter($this->_studentModel);
        $model->scenario = RegistrationForm::SCENARIO_FIFTH_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $model->postExamCenter();
                if ($this->_studentModel->existing_learner == 1) {
                    //return $this->redirect(['review']);
                    return $this->redirect(\components\Helper::buildUrl('review', ['token' => $token]));
                }
                //return $this->redirect(['document-upload']);
                return $this->redirect(\components\Helper::buildUrl('document-upload', ['token' => $token]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_exam-center', ['model' => $model, 'token' => $token]);
    }

    //Saving Default Study Centre
    private function _saveDefaultStudyCentrePreference(){
        $studyCenterId = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id);
        if(empty($studyCenterId)){
            $record = new \common\models\StudentStudyCenter();
            $record->student_id = $this->_studentModel->id;
            $record->study_center_id = \common\models\StudyCenter::AIRFORCE_STUDY_CENTER;
            $record->perference = 1;
           if (!$record->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($record->errors));
            }
            
        }
        $student = \common\models\Student::findByGuid($this->_studentModel->guid, [
                    'resultFormat' => 'object',
            ]);
            $student->regional_code = \common\models\Regional::REGION_CODE_107;
            $student->form_step = 4;
            if (!$student->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($student->errors));
            }
        return true;
    }
    
    public function actionStudyCenter()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if ($this->_studentModel->stream_code > 2) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }
        if ($this->_studentModel->form_step < 3) {
           // return $this->redirect(['subject']);
            return $this->redirect(\components\Helper::buildUrl('subject', ['token' => $token]));
        }

        if ($this->_studentModel->pay_status == \common\models\Student::PAY_STATUS_PAID && $this->_studentModel->application_status != \common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
            throw new \components\exceptions\AppException("You are not allowed to perform this action");
        }
        
        $model = new \frontend\models\RegistrationForm;
        $studentAddress = StudentAddress::getStudentAddress($this->studentId);
        if (empty($studentAddress)) {
            return $this->redirect(\components\Helper::buildUrl('basic-detail', ['token' => $token]));
            //return $this->redirect(['basic-detail']);
        }
        $model->loadStudyCenter($this->studentId);
        $model->scenario = RegistrationForm::SCENARIO_SIXTH_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($this->_studentModel->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) {
                $model->loadNepiaData();
            }
            if (in_array($this->_studentModel->is_special_category, [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY])) {
                    $type = StudyCenter::getAgniveerType()[$this->_studentModel->is_special_category];
                   $model->loadAgniveerData($type);
            }
            if ($model->validate()) {
                $model->postStudyCenter();
                if ($this->_studentModel->is_special_category != Student::SPECIAL_CATEGORY_NEPIA) {
                    \common\models\StudentStudyCenter::checkStudyCenterData();
                }
                
               // return $this->redirect(['document-upload']);
                return $this->redirect(\components\Helper::buildUrl('document-upload', ['token' => $token]));
            }else{
                print_r($model->errors);exit;
            }
                
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_study-center', ['model' => $model, 'token' => $token]);
    }

    public function actionDocumentUpload()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if ($this->_studentModel->form_step < 4) {
            //return $this->redirect(['resolve']);
            return $this->redirect(\components\Helper::buildUrl('resolve', ['token' => $token]));
        }

        if ($this->_studentModel->existing_learner == 1) {
            //return $this->redirect(['exam-center']);
            return $this->redirect(\components\Helper::buildUrl('exam-center', ['token' => $token]));
        }

        $model = new \frontend\models\RegistrationForm;
        $model->loadUploads();
        $model->scenario = \frontend\models\RegistrationForm::SCENARIO_DOCUMENT_UPLOAD;
        $data = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $docStatus = \common\models\StudentDocument::getDocumentStatus($this->studentId);
//        print"<pre>";var_dump($docStatus);die;
        $documentComments = \common\models\StudentDocument::getStudentDocumentComment($this->studentId);
        if ($this->_studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
            $model->isPrevMarksheetUpload = 1;
        }
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->loadUploads();
            if ($this->_studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
                $model->isPrevMarksheetUpload = 1;
            }
            $model->category_certificate = UploadedFile::getInstance($model, 'category_certificate');
            $model->disability_certificate = UploadedFile::getInstance($model, 'disability_certificate');
            $model->ex_serviceman_certificate = UploadedFile::getInstance($model, 'ex_serviceman_certificate');
            $model->photo = UploadedFile::getInstance($model, 'photo');
            $model->identity_document = UploadedFile::getInstance($model, 'identity_document');
            $model->signature = UploadedFile::getInstance($model, 'signature');
            $model->birth_certificate = UploadedFile::getInstance($model, 'birth_certificate');
            $model->previous_qualification_certificate = UploadedFile::getInstance($model, 'previous_qualification_certificate');
            $model->correspondence_certificate = UploadedFile::getInstance($model, 'correspondence_certificate');
            $model->other_certificate = UploadedFile::getInstance($model, 'other_certificate');
            $model->x_certificate = UploadedFile::getInstance($model, 'x_certificate');
            $model->previous_marksheet = UploadedFile::getInstance($model, 'previous_marksheet');
            $model->approval_letter_from_force = UploadedFile::getInstance($model, 'approval_letter_from_force');

            if ($model->validate() && $model->validateUploads() && $model->UploadFiles()) {
                $model->postDocumentUpload();
                //return $this->redirect(['review']);
                return $this->redirect(\components\Helper::buildUrl('review', ['token' => $token]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_document-upload', [
                    'model' => $model,
                    'studentDocuments' => $studentDocuments,
                    'documentComments' => $documentComments,
                    'docStatus' => $docStatus,
                    'token' => $token
        ]);
    }

    public function actionReview()
    {        
        Yii::$app->db->createCommand("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))")->execute();
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if ($this->_studentModel->form_step < 5) {
            return $this->redirect(['document-upload']);
        }
        $subjects = \common\models\StudentSubject::getStudentSubject($this->studentId, [
                    'notToc' => 1
        ]);
        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($this->studentId, [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($this->studentId);
        $studentExamCentes = \common\models\StudentExamOndemand::getSelectedCenters($this->studentId);
        if ($this->_studentModel->pay_status == Student::PAY_STATUS_PAID) {
            $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($this->studentId);
        }
        $studentDocuments = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($this->studentId);
        $studentAddress = \common\models\StudentAddress::getStudentAddress($this->studentId);
        if ($this->_studentModel->pay_status != 1) {
            if($this->_studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC){
                $fees = \common\models\StudentFee::calculateStudentFees($this->studentId);
            }elseif($this->_studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $fees = \common\models\StudentFee::calculateInternationalStudentFees($this->studentId);
            }
        }
        $formativeSubjectData = [];
        $summativeSubjectData = [];
        $studentFees = \common\models\StudentFee::getStudentFees($this->studentId);
        
        if($this->_studentModel->stream_code == Stream::STREAM_1CODE){
            $formativeSubjectData = \common\models\Student::getFormativeSubjects($this->_studentModel->enrollment_no);
        }
        $summativeSubjectData = \common\models\Student::getSummativeSubjects($this->_studentModel->enrollment_no);
        
        return $this->render('_review', [
                    'subjects' => $subjects,
                    'studentPreviousSubjects' => $studentPreviousSubjects,
                    'studentStudyCentes' => $studentStudyCentes,
                    'studentExamCentes' => $studentExamCentes,
                    'studentDocuments' => $studentDocuments,
                    'studentFees' => $studentFees,
                    'studentTransaction' => $studentTransaction,
                    'studentAddress' => $studentAddress,
                    'token' => $token,
                    'formativeSubjectData' => $formativeSubjectData,
                    'summativeSubjectData' => $summativeSubjectData
        ]);
    }

    public function actionGetRegional()
    {
        if (Yii::$app->request->isAjax) {
            $state = Yii::$app->request->post()['state'];
            if (empty($state)) {
                throw new \components\exceptions\AppException('state not found');
            }
            $params = [
                'stateCode' => $state
            ];
            $regionals = \common\models\Regional::getRegionalCenterDropdown($params);
            $str = '';
            if (!empty($regionals)) {
                $str .= "<option value=''>Select Regional</option>";
                foreach ($regionals as $key => $regional) {
                    $str .= "<option value='" . $key . "'>" . $regional . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select Regional</option>";
            }
        }
        return $str;
    }

    public function actionGetDistrict()
    {
        if (Yii::$app->request->isAjax) {
            $state = Yii::$app->request->post()['state'];
            if (empty($state)) {
                throw new \components\exceptions\AppException('state not found');
            }
            $params = [
                'stateCode' => $state
            ];
            $districts = \common\models\location\District::getDistrictDropdown($params);
            $str = '';
            if (!empty($districts)) {
                $str .= "<option value=''>Select District</option>";
                foreach ($districts as $key => $district) {
                    $str .= "<option value='" . $key . "'>" . $district . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select District</option>";
            }
        }
        return $str;
    }

    public function actionGetDistrictForCalendar()
    {
        if (Yii::$app->request->isAjax) {
            $state = Yii::$app->request->post()['state'];
            if (empty($state)) {
                throw new \components\exceptions\AppException('state not found');
            }
            $params = [
                'stateCode' => $state,
                'joinExamCenter' => true
            ];
            $districts = \common\models\location\District::getDistrictDropdown($params);
            $str = '';
            if (!empty($districts)) {
                $str .= "<option value=''>Select District</option>";
                foreach ($districts as $key => $district) {
                    $str .= "<option value='" . $key . "'>" . $district . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select District</option>";
            }
        }
        return $str;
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
                    //'mobileOtp' => $sendOtp['mobileOtp'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
        ]);
    }

    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);
            \Yii::$app->session->remove('bruteForce');
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
            \Yii::$app->session->remove('bruteForce');
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? base64_encode($otpLogModel->id) : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? base64_encode($mobileOtpModel->id) : 0,
            //'mobileOtp' => $mobileOtpModel->otp
        ];
    }

    public function actionValidateOtp()
    {
        if (Yii::$app->request->isAjax) {

            if($this->bruteForceCheck()) {
                throw new \components\exceptions\AppException('Oops! You have exceeded the limit to perform this action.');
            }
            $postData = Yii::$app->request->post();
            // print_r($postData);die;
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $data = [];
            if (!empty($postData['emailOtp'])) {
                $emailOtpId = Security::cryptoAesDecrypt($postData['emailOtpId'],Yii::$app->params['hashKey']);
                $params = [
                    'id' => base64_decode($emailOtpId),
                    'otp' => Security::cryptoAesDecrypt($postData['emailOtp'],Yii::$app->params['hashKey']),
                    'type' => \common\models\OtpLogs::EMAIL_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    Yii::$app->session->set('email_otp_validate', base64_decode($emailOtpId));
                    $data['emailValidated'] = 1;
                }
                else {
                    $data['emailValidated'] = 0;
                }
            }

            if (!empty($postData['mobileOtp'])) {
                $mobileOtpId = Security::cryptoAesDecrypt($postData['mobileOtpId'],Yii::$app->params['hashKey']);
                $params = [
                    'id' => base64_decode($mobileOtpId),
                    'otp' => Security::cryptoAesDecrypt($postData['mobileOtp'],Yii::$app->params['hashKey']),
                    'type' => \common\models\OtpLogs::MOBILE_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    Yii::$app->session->set('mobile_otp_validate', base64_decode($mobileOtpId));
                    $data['mobileValidated'] = 1;
                }
                else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }

    public function actionReSendOtp()
    {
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

    public function actionGetBoardDetail()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['board'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $boardDetail = \common\models\Board::findByCode($postData['board']);
            if (!empty($boardDetail)) {
                return [
                    'status' => 1,
                    'boardDetail' => $boardDetail
                ];
            }

            return [
                'status' => 0
            ];
        }
    }

    public function actionGetState()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['country'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'countryCode' => $postData['country']
            ];
            if (!empty($postData['showStudyCenter']) && $postData['showStudyCenter'] == 1) {
                $params ['isStudyCenterState'] = 1;
            }

            $states = \common\models\location\State::getStateDropdown($params);
            $str = '';
            if (!empty($states)) {
                $str .= "<option value=''>Select State/UT</option>";
                foreach ($states as $key => $state) {
                    $str .= "<option value='" . $key . "'>" . $state . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select State/UT</option>";
            }

            return $str;
        }
    }

    public function actionGetExamCenter()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['district'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
//            $district = \common\models\location\District::findByCode($postData['district']);
//            if (empty($district['region_code'])) {
//                throw new \components\exceptions\AppException('No region code found for this district !!');
//            }
            $params = [
                'districtCode' => $postData['district']
            ];
            $examCenters = \common\models\ExamCenter::getExamCenterDropdown($params);
            $districtModel = \common\models\location\District::findByCode($postData['district']);
//            if ($districtModel['state_code'] == \common\models\location\State::TELANGANA_STATE) {
//                $studentAddress = \common\models\StudentAddress::findByStudentId($this->studentId, [
//                            'addressType' => \common\models\StudentAddress::TYPE_PERMANENT
//                ]);
//                if (!empty($studentAddress) && $studentAddress['state_code'] != \common\models\location\State::TELANGANA_STATE) {
//                    $examCenters = [];
//                }
//            }
            $str = '';
            if (!empty($examCenters)) {
                $str .= "<option value=''>Select Exam Center</option>";
                foreach ($examCenters as $key => $examCenter) {
                    $str .= "<option value='" . $key . "'>" . $examCenter . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select Exam Center</option>";
            }

            return $str;
        }
    }

    public function actionGetExamCenterCalendar()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['examCenterId'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $examCenterDetail = \common\models\ExamCenter::findByCode($postData['examCenterId']);
            if (empty($examCenterDetail['seats_available'])) {
                throw new \components\exceptions\AppException('No seats available for this center!!');
            }

            // // commented below as functionality updated: kept only for record Can be deleted later
            // $examCenterDates = \common\models\ExamCenterCalendar::getExamDates($postData['examCenterId'], [
            //             // 'seat' => $examCenterDetail['seats_available'] //  NOTE:: params were not used inside getExamDates(), seat param passed had no use
            // ]);
            
            $studentExamDates = [];
            // NOTE:: to show calendar dates on which the subject is permitted to
            // IMPORTANT:: INNER JOIN as only dates for Exam Center which have subject mapped will show 
            $examCenterDatesParams['joinExamCenterCalendarDetail'] = 'innerJoin';
            if (!empty($this->_studentModel->id)) {
                $studentExamDates = \common\models\StudentExamOndemand::getStudentExamDates($postData['examCenterId']);

                if(!empty($postData['subjectCode'])){
                    // subject specific - used at the time of rebook                 
                    $examCenterDatesParams['examCenterCalendarDetailSubjectCode'] = $postData['subjectCode'];

                } else {

                    // removing dates of all applied subject so they don't show  
                    $appliedSubjects = \yii\helpers\ArrayHelper::getColumn(\common\models\StudentExamOndemand::findByStudentId($this->studentId, [
                        'resultCount' => 'all'
                    ]), 'subject_code');
                    $studentSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId, [
                            'notToc' => true
                    ]);
                    $studentSubjects = array_keys($studentSubjects);
                    $examCenterDatesParams['examCenterCalendarDetailSubjectCode'] = array_diff($studentSubjects, $appliedSubjects);
                }
    
                // getting already set exam dates 
                $examOnDemandDates = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
                    'selectCols' => ['proposed_date'],
                    'resultCount' => 'all'
                ]);
                
                if(!empty($examOnDemandDates)){
                    $examOnDemandDates =  \yii\helpers\ArrayHelper::getColumn($examOnDemandDates,'proposed_date',false) ;
                    $examCenterDatesParams['notInDate'] = $examOnDemandDates;
                }
            }

            $examCenterDates = \common\models\ExamCenterCalendar::getExamDates($postData['examCenterId'], $examCenterDatesParams);

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (!empty($examCenterDates)) {

                $month = BlockDate::ON_DEMAND_CALENDAR_START_MONTH;
                $year = BlockDate::ON_DEMAND_CALENDAR_START_YEAR;
                if (!empty($postData['month'])) {
                    $month = (int) $postData['month'];
                    if ($month > BlockDate::MAX_MONTH) {
                        $month = $month - BlockDate::MAX_MONTH;
                        $year += 1;
                    }
                }
                if (!empty($studentExamDates) && empty($postData['month'])) {
                    foreach ($studentExamDates as $key => $val)
                        break;
                    $year = date("Y", strtotime($key));
                    $month = date("n", strtotime($key));
                    if ($year > date("Y")) {
                        $postData['month'] = $month + BlockDate::MAX_MONTH;
                    }
                }
                $prevMonth = !empty($postData['month']) ? ((int) $postData['month'] - 1) : ($month - 1);
                $nextMonth = !empty($postData['month']) ? ((int) $postData['month'] + 1) : ($month + 1);

                $seats = $examCenterDetail['seats_available'];
                $calendar = $this->renderPartial('partials/_calendar', [
                    'month' => (int) $month,
                    'year' => $year,
                    'examCenterDates' => $examCenterDates,
                    'studentExamDates' => $studentExamDates,
                    'examCenterId' => $postData['examCenterId'],
                    'nextMonth' => $nextMonth,
                    'prevMonth' => $prevMonth,
                    'studentModel' => $this->_studentModel,
                ]);
                $selectedExamDates = $this->renderPartial('partials/_selected-exam-dates', [
                    'studentId' => $this->studentId
                ]);
                return [
                    'status' => 1,
                    'calendar' => $calendar,
                    'selectedExamDates' => $selectedExamDates
                ];
            }
            else {
                return [
                    'status' => 0
                ];
            }
        }
    }

    public function actionGetMainSubject()
    {
        if (Yii::$app->request->isAjax) {
            $examCenterId = Yii::$app->request->post('examCenterId');
            $date = Yii::$app->request->post('date');

            $appliedSubjects = [];
            $subjects = \common\models\StudentSubject::getStudentSubject($this->studentId, [
                        'notToc' => true
            ]);
            
            $appliedSubjects = \yii\helpers\ArrayHelper::getColumn(\common\models\StudentExamOndemand::findByStudentId($this->studentId, [
                                'resultCount' => 'all'
                            ]), 'subject_code');
            
            $list = [];
            $examCenterCalendarSubjects = \common\models\ExamCenterCalendar::findByExamCenterCode($examCenterId, [
                'selectCols' => ['exam_center_calendar_detail.subject_code'],
                'date' => $date,
                'notInExamCenterCalendarDetailSubjectCode' => $appliedSubjects,
                'joinExamCenterCalendarDetail' => 'innerJoin',
                'resultCount' => 'all'
            ]);

            $examCenterCalendarSubjects = !empty($examCenterCalendarSubjects) ? \yii\helpers\ArrayHelper::getColumn($examCenterCalendarSubjects,'subject_code',false) : [];

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if(!empty($examCenterCalendarSubjects)){
                foreach ($subjects as $key => $subject) {
                    if (!in_array($key, $appliedSubjects) && in_array($key, $examCenterCalendarSubjects)) {
                        $list[$key] = $subject;
                    }
                }
            }
            if (!empty($list)) {
                return [
                    'status' => 1,
                    'modal' => $this->renderPartial('partials/_subject_modal', ['list' => $list])
                ];
            }

            return [
                'status' => 0
            ];
        }
    }

    public function actionSubmitMainSubject()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData)) {
            throw new \components\exceptions\AppException('Invalid Args supplied !!');
        }
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $proposeDate =  date('Y-m-d', strtotime($postData['date']));
        $currentDate = date('Y-m-d');

        // Note: current six plus days commented as dates are mapped now 
        // if ($this->_studentModel->existing_learner === Student::IS_EXISTING_LEARNER_YES) {
        //     $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['existing.learner.exam.date']));
        // }
        // else {
        //     $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['nonexisting.learner.exam.date']));
        // }

        $examCenterCalendarData = \common\models\ExamCenterCalendar::findByExamCenterCode($postData['centerId'], [
            'joinExamCenterCalendarDetail' => 'innerJoin',
            'date' => $proposeDate
        ]);
        if (empty($examCenterCalendarData)) {
            return [
                'status' => 0,
                'message' => 'You can not select this date'
            ];
        }

        if ($examCenterCalendarData['seats_available'] <= $examCenterCalendarData['seats_consume']) {
            return [
                'status' => 0,
                'message' => 'No seats are vacant in this date. please select some other date'
            ];
        }

        if ($proposeDate < $currentDate) {
            return [
                'status' => 0,
                'message' => 'Selected date could not be less then current date !!'
            ];
        }

        // Note: current six plus days commented as dates are mapped now 
        // if ($proposeDate < $currentDatePlusDays) {
        //     return [
        //         'status' => 0,
        //         'message' => 'You can not select this date'
        //     ];
        // }
        $params = [
            'studentId' => $this->studentId,
            'examCenterCode' => $postData['centerId'],
            'subjectCode' => $postData['subjectCode'],
            'proposeDate' => $proposeDate,
        ];
        $isSaved = (new \common\models\StudentExamOndemand)->saveRecord($params);
        if ($isSaved) {
            return [
                'status' => 1,
                'message' => 'subject saved !!'
            ];
        }

        return [
            'status' => 0,
            'message' => 'subject saved !!'
        ];
    }

    public function actionDeleteMainSubject()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData)) {
            throw new \components\exceptions\AppException('Invalid Args supplied !!');
        }
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $id = Yii::$app->security->validateData($postData['id'], Yii::$app->params['hashKey']);
        $model = \common\models\StudentExamOndemand::findById($id, [
                    'studentId' => $this->studentId,
                    'resultFormat' => 'object'
        ]);
        $studentId = $model->student_id;
        $params = [
            'subjectCode' => $model->subject_code,
            'resultStatus' => StudentSubject::IS_ELIGIBLE_FOR_CHANGE
        ];
        if (!empty($model) && $model->delete()) {
            StudentSubject::changeResultStatus($studentId, $params);
            return [
                'status' => 1,
                'message' => 'subject Removed !!'
            ];
        }
        return [
            'status' => 0,
            'message' => 'subject saved !!'
        ];
    }

    public function actionCheckExamCenterStatus()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $examSubjects = \common\models\StudentExamOndemand::findByStudentId($this->studentId, [
                        'resultCount' => 'all'
            ]);
            if (!empty($examSubjects)) {
                return [
                    'status' => 1
                ];
            }
            return [
                'status' => 0
            ];
        }
    }

    public function actionGetStudyCenter()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $postData = Yii::$app->request->post();
            if (empty($postData) && empty($postData['district'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $studyCenters = \common\models\StudyCenter::findByDistrictCode($postData['district']);
            if (!empty($studyCenters)) {
                return [
                    'status' => 1,
                    'studyCenterlist' => $this->renderPartial('partials/_study_center_list', ['studyCenters' => $studyCenters])
                ];
            }
            return [
                'status' => 0,
                'message' => 'No study centers found for this district'
            ];
        }
    }

    public function actionGetNepiaStudyCenter()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $studyCenters = \common\models\StudyCenter::findByCommandId($this->_studentModel->command_id);
            if (!empty($studyCenters)) {
                return [
                    'status' => 1,
                    'studyCenterlist' => $this->renderPartial('partials/_study_center_list', ['studyCenters' => $studyCenters])
                ];
            }
            return [
                'status' => 0,
                'message' => 'No study centers found for this district'
            ];
        }
    }
    
    public function actionGetAgniveerStudyCenter()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $studyCenters = \common\models\StudyCenter::findBySpecialCategory($this->_studentModel->is_special_category);
            if (!empty($studyCenters)) {
                return [
                    'status' => 1,
                    'studyCenterlist' => $this->renderPartial('partials/_study_center_list', ['studyCenters' => $studyCenters])
                ];
            }
            return [
                'status' => 0,
                'message' => 'No study centers found for this category'
            ];
        }
    }

    public function actionSubmitStudyCenter()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $postData = Yii::$app->request->post();
            if (empty($postData) && empty($postData['code']) && empty($postData['pref'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $isPrefExist = \common\models\StudentStudyCenter::findByStudentId($this->studentId, [
                        'perference' => $postData['pref'],
                        'existOnly' => true
            ]);
            if ($isPrefExist) {
                return [
                    'status' => 0,
                    'message' => 'You have already selected this preference !!'
                ];
            }
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($this->studentId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'studyCenterId' => $postData['code']
            ]);
            $studyCenterSeat = \common\models\StudyCenterSeat::find()->where([
                        'study_center_id' => $postData['code'],
                        'stream_code' => $this->_studentModel->stream_code,
                        'block_code' => $this->_studentModel->block_code
                    ])->one();
            if (empty($studyCenterSeat)) {
                return [
                    'status' => 0,
                    'message' => 'No Seats are available in this Study Center !!'
                ];
            }
            $newPreference = 0;
            if (!empty($studentStudyCenter)) {
                $studentStudyCenter->perference = $postData['pref'];
                $newPreference = 0;
            }
            else {
                $studentStudyCenter = new \common\models\StudentStudyCenter;
                $studentStudyCenter->student_id = $this->studentId;
                $studentStudyCenter->study_center_id = $postData['code'];
                $studentStudyCenter->perference = $postData['pref'];
                $newPreference = 1;
            }
            if ($newPreference == 1) {
                $count = \common\models\StudentStudyCenter::findByStudentId($this->studentId, [
                            'countOnly' => true,
                ]);
                if ($count == 3) {
                    return [
                        'status' => 0,
                        'message' => 'You can apply in maximum of 3 Study Centers!!'
                    ];
                }
            }
            if ($studentStudyCenter->save()) {
                return [
                    'status' => 1,
                    'message' => 'Preference saved successfully'
                ];
            }
            return [
                'status' => 0,
                'message' => 'Something went wrong while saving the preference !!'
            ];
        }
    }

    public function actionRemoveStudyCenter()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $postData = Yii::$app->request->post();
            if (empty($postData) && empty($postData['code']) && empty($postData['pref'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($this->studentId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'studyCenterId' => $postData['code']
            ]);
            if (!empty($studentStudyCenter)) {
                if ($studentStudyCenter->delete()) {
                    return [
                        'status' => 1,
                        'message' => 'Preference deleted successfully'
                    ];
                }
            }
            return [
                'status' => 0,
                'message' => 'Something went wrong while deleting the preference !!'
            ];
        }
    }

    public function actionCheckStudyCenterStatus()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $postData = Yii::$app->request->post();
            $totalStudyCenter = $postData['totalAi'];
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId($this->studentId, [
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
            if (empty($studentStudyCenter)) {
                return [
                    'status' => 0,
                    'message' => 'Please select all 3 preferences'
                ];
            }
            if ($totalStudyCenter >= 3 && count($studentStudyCenter) < 3) {
                return [
                    'status' => 0,
                    'message' => 'Please select all 3 preferences'
                ];
            }

            if ($totalStudyCenter < 3 && count($studentStudyCenter) != $totalStudyCenter) {
                return [
                    'status' => 0,
                    'message' => 'Please select all the preferences'
                ];
            }
            return [
                'status' => 1
            ];
        }
    }

    public function actionHallTicket()
    {
     // throw new \components\exceptions\AppException('Hall ticket will be available on 30-09-2020');
        if (empty($this->_studentModel->guid)) {
            return $this->redirect(['/auth/login']);
        }

        $studentId = $this->_studentModel->id;
//        $studentFeeModel = StudentFee::findByStudentId($studentId, [
//                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
//                    'module' => StudentFee::MODULE_SHORT_FEE,
//                    'payStatus' => StudentFee::STATUS_UNPAID
//        ]);
//       
//        // Restricting Hall Ticket of the students who have penfing short fee
//        if(isset($studentFeeModel) && !empty($studentFeeModel)){
//            throw new \components\exceptions\AppException('Short Fee payment is pending. Please pay to download Hall Ticket.',401);
//        }
        
        $data = Student::hallTicket($this->_studentModel);
        $this->layout = false;
        return $this->render('@common/views/receipt/hall-ticket', [
                    'examOnDemandModel' => $data['onDemand'],
                    'photo' => $data['photo'],
                    'studentModel' => $this->_studentModel,
                    'qrAction' => '/search/qrcode'
        ]);
    }

    public function actionPracticalHallTicket()
    {
        if (empty($this->_studentModel->guid)) {
            return $this->redirect(['/auth/login']);
        }

        $data = Student::practicalHallTicket($this->_studentModel);
        $this->layout = false;
        return $this->render('@common/views/receipt/practical-hall-ticket', [
                    'examOnDemandModel' => $data['onDemand'],
                    'photo' => $data['photo'],
                    'studentModel' => $this->_studentModel,
                    'qrAction' => '/search/qrcode'
        ]);
    }

    public function actionIdCard()
    {
        if (empty($this->_studentModel->guid)) {
            return $this->redirect(['/auth/login']);
        }

        $data = Student::idCard($this->_studentModel);

        $this->layout = false;
        return $this->render('@common/views/receipt/id-card', [
                    'document' => $data['document'],
                    'subjects' => $data['subjects'],
                    'model' => $this->_studentModel,
                    'qrAction' => '/search/qrcode'
        ]);
    }

    public function actionGetPincode()
    {
        if (Yii::$app->request->isAjax) {
            $postParams = Yii::$app->request->post();
            if (empty($postParams['stateCode'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $stateModel = \common\models\location\State::findByCode($postParams['stateCode']);
            if (!empty($stateModel)) {
                return $stateModel['pincode'];
            }
            return '';
        }
    }

    public function actionCheckStudentData()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['email']) || empty($postData['mobile'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $student = \common\models\Student::findByUsername($postData['email']);
            $studentCount = \common\models\Student::findByMobileNo($postData['mobile'], [
                        'countOnly' => 1,
                        'resultCount' => 'all'
            ]);
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (!empty($student)) {
                $data = [
                    'existEmail' => 1,
                    'mobileCount' => $studentCount
                ];
                return $data;
            }
            return $data = [
                'existEmail' => 0,
                'mobileCount' => $studentCount
            ];
        }
    }

    public function actionLocateStudyCenter()
    {
        $studyCenterData = [];
        $model = new \frontend\models\LocateStudyCenter;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $params = [
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ];
            if ($model->category) {
                $params['studyCenterCategory'] = $model->category;
            }
            if ($model->country_code) {
                $params['countryCode'] = $model->country_code;
            }
            if (!empty($model->state_code)) {
                $params['stateCode'] = $model->state_code;
            }
            if (!empty($model->regional_code)) {
                $params['regionalCenterCode'] = $model->regional_code;
            }
            if (!empty($model->district_code)) {
                $params['districtCode'] = $model->district_code;
            }
            if (!empty($model->study_center_type)) {
                $params['studyCenterType'] = $model->study_center_type;
            }
            if (!empty($model->code)) {
                $params['code'] = $model->code;
            }
            if ($model->status == \common\models\StudyCenter::STATUS_ACTIVE) {
                $params['isActive'] = $model->status;
            }

            if ($model->status != "" && $model->status == \common\models\StudyCenter::STATUS_INACTIVE) {
                $params['isNotActive'] = true;
            }
            if ($model->status == \common\models\StudyCenter::STATUS_DISACCREDITED) {
                $params['isDisaccredited'] = $model->status;
            }
            
            if ($model->renewal_from_date) {
                $params['renewalFromDate'] = $model->renewal_from_date;
                
            }
            if ($model->renewal_to_date) {
                $params['renewalToDate'] = $model->renewal_to_date;
            }
            if ($model->accreditation_from_date) {
                $params['accreditationFromDate'] = $model->accreditation_from_date;
            }
            if ($model->accreditation_to_date) {
                $params['accreditationToDate'] = $model->accreditation_to_date;
            }

            if ($model->study_medium_code) {
                $params['joinWithStudyCenterMedium'] = 'innerJoin';
                $params['medium'] = $model->study_medium_code;
            }
            
            if (!empty($model->stream_code)) {
                if (strlen($model->stream_code) > 1) {
                    $arr = str_split($model->stream_code);
                    $params['stream_code'] = $arr[0];
                    $params['block_code'] = $model->stream_code;
                }
                else {
                    $params['stream_code'] = $model->stream_code;
                }
            }
            $studyCenterData = \common\models\StudyCenter::buildStudyCenterData($params);
            return $this->render('_locate_study_center', [
                        'model' => $model,
                        'studyCenterData' => $studyCenterData
            ]);
        }
        return $this->render('_locate_study_center', [
                    'model' => $model,
                    'studyCenterData' => $studyCenterData
        ]);
    }

    public function actionCheckAdmissionStatus()
    {
        $model = new \frontend\models\CheckStatus();
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate() &&
                $model->validateForm()) {

            $params = [];
            $studentData = [];
            $params['isDeleted'] = 0;
            if ($model->reference_no) {
                $params['referenceNo'] = $model->reference_no;
            }
            if ($model->email) {
                $params['emailId'] = $model->email;
            }
            if ($model->enrollment_no) {
                $params['enrollmentNumber'] = $model->enrollment_no;
            }

            $studentModel = \common\models\Student::findByKeys($params);

            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('No student found with the given details !!', 404);
            }
            $studyCenter = '';
            if(!empty($studentModel['study_center_id'])){
                $studyCenter = \common\models\StudyCenter::findById($studentModel['study_center_id']);
            }
            $studentData['studyCentre'] = (!empty($studyCenter)) ? $studyCenter['code'] . '-' . $studyCenter['name'] : '' ;
            $studentData['applicationStatus'] = \common\models\Student::getApplicationStatusNameById($studentModel);
            $studentData['applicationRcComment'] = $studentModel['application_status'] == 0 ? 'Verification is in process' : '';
            $studentData['documentComments'] = \common\models\StudentDocument::getStudentDocumentComment($studentModel['id']);
            $studentData['comments'] = \common\models\Notification::getStudentOtherComments($studentModel['id']);
            $studentProfileModel = \common\models\StudentProfile::findByStudentId($studentModel['id']);
            $subjects = \common\models\StudentSubject::findByStudentId($studentModel['id'], [
                'selectCols' => ['student_subject.*', 'subject.name', 'subject.is_vocational'],
                'notToc' => 1,
                'joinWithSubject' => 'innerJoin',
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            
            $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($studentModel['id']);
            $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($studentModel['id']);
            $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($studentModel['id'], [
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
            $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($studentModel['id']);
//            echo "<pre>"; print_r($subjects); die;
            return $this->render('partials/_application-status', [
                        'studentData' => $studentData,
                        'studentModel' => $studentModel,
                        'studentProfileModel' => $studentProfileModel,
                        'subjects' => $subjects,
                        'studentStudyCentes' => $studentStudyCentes,
                        'studentExamCentes' => $studentExamCentes,
                        'studentPreviousSubjects' => $studentPreviousSubjects,
                        'studentTransaction' => $studentTransaction
            ]);
        }
        return $this->render('_check_admission_status', [
                    'model' => $model
        ]);
    }

    public function actionCheckSubject()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['subjectCode'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $subjectDetail = \common\models\Subject::findByCode($postData['subjectCode']);
            if (!empty($subjectDetail)) {
                return [
                    'status' => 1,
                    'isPractical' => $subjectDetail['is_practical'] ? true : false
                ];
            }

            return [
                'status' => 0,
                'isPractical' => false,
            ];
        }
    }

    public function actionShortFee()
    {
        $shortFee = \common\models\StudentFee::findByStudentId($this->studentId, [
                    'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
                    'payStatus' => 0
        ]);

        if (empty($shortFee)) {
            throw new \components\exceptions\AppException('No Short Fee found !!', 404);
        }

        $comments = \common\models\Notification::find()
                ->where(['student_id' => $this->studentId])
                ->andWhere('student_document_id IS NULL')
                ->all();

        return $this->render('_view-short-fee', [
                    'shortFee' => $shortFee,
                    'comments' => $comments
        ]);
    }

    public function actionCheckExistingStudent()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['enrollmentNo']) || empty($postData['enrollmentNo'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            if (empty($postData['courseCode']) || empty($postData['courseCode'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $student = \common\models\ExistingStudent::checkValidity($postData);
            if ($student == 0) {
                return [
                    'status' => 0,
                    'message' => 'Invalid Enrollment Number'
                ];
            }

            if ($student == 2) {
                return [
                    'status' => 2,
                    'message' => 'You have already registered with this enrollment number, Please login and complete your application'
                ];
            }
            if ($student == 1) {
                return [
                    'status' => 1
                ];
            }
        }
    }

    public function actionExamDates()
    {
        if (Yii::$app->student->isGuest) {
            return $this->redirect(['home']);
        }

        if (!Student::isOndemandEligible($this->_studentModel->id) || $this->_studentModel->pay_status != Student::PAY_STATUS_PAID || !in_array($this->_studentModel->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }

        if (!Student::isEligibleForExam($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not eligible for On Demand Examination!!');
        }
        
        // Condition for ODE Consent
        // $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($this->_studentModel->id, [
        //     'isConsent' => \common\models\StudentExamSubjectApril20::IS_CONSENT_YES,
        //     'existOnly' => true
        // ]);
        
        // if(!$studentExamSubjects){
        //     throw new \components\exceptions\AppException('You have not provided consent for On Demand Examinations');
        // }
        // Condition for ODE Consent

        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($this->studentId);
        $existingSubject = $this->_getExistingSubject();
        $studentSubject = \common\models\StudentSubject::getStudentSubject($this->studentId, [
                    'onDemand' => 1,
                    'notToc' => true,
                    'notResultBlocked' => true
        ]);
        $studentSubjectsResult = \common\models\StudentSubject::getSubjectResult($this->studentId, [
                    'notResultBlocked' => true,
                    'notToc' => true,
                    'resultStatus' => \common\models\StudentSubject::IS_RESULT_PASS,
                    'resultCount' => ModelCache::RETURN_ALL
        ]);

        // update existingSubject
        foreach ($existingSubject as $code => $text) {

            foreach ($studentExamCentes as $record) {
                if ($record['subject_code'] == $code) {
                    unset($existingSubject[$code]);
                    continue;
                }
            }

            foreach ($studentSubject as $subjectCode => $subjectName) {
                if ($subjectCode == $code)
                    unset($existingSubject[$code]);
            }
        }

        // update studentSubject
        foreach ($studentSubject as $code => $text) {
            foreach ($studentExamCentes as $record) {
                if ($record['subject_code'] == $code)
                    unset($studentSubject[$code]);
            }
        }

        Yii::$app->session->set('exam_center_on_demand_calendar_notification',true); 

        return $this->render('exam-dates', [
                    'existingSubject' => $existingSubject,
                    'studentSubject' => $studentSubject,
                    'studentExamCentes' => $studentExamCentes,
                    'studentSubjectsResult' => $studentSubjectsResult
        ]);
    }

    public function actionBookExamDate($subjectCode)
    {
        if (!Student::isOndemandEligible($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }
        if (!Student::isEligibleForExam($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not eligible for On Demand Examination!!');
        }
        
        // Condition for ODE Consent
        // $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($this->_studentModel->id, [
        //     'isConsent' => \common\models\StudentExamSubjectApril20::IS_CONSENT_YES,
        //     'subjectCode' => $subjectCode,
        //     'existOnly' => true
        // ]);

        // if(!$studentExamSubjects){
        //     throw new \components\exceptions\AppException('You have not provided consent for On Demand Examinations for '.$subjectCode. "-" . \common\models\Subject::getName($subjectCode));
        // }
        // Condition for ODE Consent
        
//        if($this->_studentModel->is_nta){
//            $publicExamSubjects = StudentExamSubject::findByStudentId($this->studentId, [
//                'resultCount' => ModelCache::RETURN_ALL
//            ]);
//            
//            if(empty($publicExamSubjects)){
//                throw new \components\exceptions\AppException('You are not eligible for On Demand Examination as you have not applied for public exam '. Yii::$app->params['public.exam.label']);
//            }
//            $examSubjects = ArrayHelper::getColumn($publicExamSubjects, 'subject_code');
//            
//            if(!in_array($subjectCode, $examSubjects)){
//                throw new \components\exceptions\AppException('You can not select this subject as you have not selected it for public exam '. Yii::$app->params['public.exam.label']);
//            }
//        }

        $examOnDemandData = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
                    'subjectCode' => $subjectCode
        ]);
        $existingSubject = $this->_getExistingSubject();
        $studentSubject = \common\models\StudentSubject::getStudentSubject($this->studentId, [
                    'onDemand' => 1
        ]);

        if (empty($examOnDemandData) && !array_key_exists($subjectCode, $existingSubject) && !array_key_exists($subjectCode, $studentSubject)) {
            throw new \components\exceptions\AppException('Invalid SubjectCode !!');
        }

        $subjectModel = \common\models\Subject::findByCode($subjectCode);

        if ($subjectModel['on_demand'] != \common\models\Subject::IS_ON_DEMAND_YES) {
            throw new \components\exceptions\AppException('This subject is not eligible for on demand examination');
        }

        $model = new \frontend\models\RegistrationForm;
        $model->loadExamCenter($this->studentId);
        // Yii::$app->session->set('exam_center_on_demand_calendar_notification',true); 
        return $this->render('book-exam-date', ['model' => $model, 'subjectCode' => $subjectCode]);
    }

    public function actionSubmitSubjectConfirmDate()
    {
        if (!Student::isOndemandEligible($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }
        if (!Student::isEligibleForExam($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not eligible for On Demand Examination!!');
        }
        
        $postData = Yii::$app->request->post();
        if (empty($postData)) {
            throw new \components\exceptions\AppException('Invalid Args supplied !!');
        }
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $proposeDate = date('Y-m-d', strtotime($postData['date']));
        $currentDate = date('Y-m-d');
        // Note: current six plus days commented as dates are mapped now 
        // if ($this->_studentModel->existing_learner === Student::IS_EXISTING_LEARNER_YES) {
        //     $currentDatePlusSixDays = date('Y-m-d', strtotime(Yii::$app->params['existing.learner.exam.date']));
        // }
        // else {
        //     $currentDatePlusSixDays = date('Y-m-d', strtotime(Yii::$app->params['nonexisting.learner.exam.date']));
        // }

        $examCenterCalendarData = \common\models\ExamCenterCalendar::findByExamCenterCode($postData['centerId'], [
                    'date' => $proposeDate
        ]);

        if (empty($examCenterCalendarData)) {
            return [
                'status' => 0,
                'message' => 'Exam Centre: You cannot select this date !!'
            ];
        }

        $allMappedDates = \common\models\ExamCenterCalendar::getAllMappedDates($postData['centerId'],[
            'examCenterCalendarDetailSubjectCode' => $postData['subjectCode']
        ]);
        if(!in_array($proposeDate,$allMappedDates)){
            return [
                'status' => 0,
                'message' => 'Exam Centre: Selected date is Invalid !!'
            ];
        }

        $examOnDemandModels = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
                    'resultCount' => ModelCache::RETURN_ALL,
                    'subjectCode' => $postData['subjectCode'],
                    'confirmDateIsNotNull' => true
        ]);

        if (!empty($examOnDemandModels)) {
            foreach ($examOnDemandModels as $key => $examOnDemandModel) {
                $confirmMonthYear = substr($examOnDemandModel['confirm_date'], 0, 7);
                $proposedMonthYear = substr($proposeDate, 0, 7);
                if ($proposedMonthYear == $confirmMonthYear) {
                    $lastDate = date("Y-m-t", strtotime($examOnDemandModel['confirm_date']));
                    $lastDay = substr($lastDate, -2);
                    $confirmDay = substr($examOnDemandModel['confirm_date'], -2);
                    $proposeDay = substr($proposeDate, -2);
                    if ($proposeDay < $confirmDay) {
                        return [
                            'status' => 0,
                            'message' => 'You can\'t select back date for this subject.'
                        ];
                    }
                    if ($confirmDay <= \common\models\ExamOnDemand::BLOCK_DAYS && $proposeDay <= \common\models\ExamOnDemand::BLOCK_DAYS) {
                        return [
                            'status' => 0,
                            'message' => 'You can\'t select this subject, as you have already gave exam for this subject in present ODE block.'
                        ];
                    }

                    if ($confirmDay > \common\models\ExamOnDemand::BLOCK_DAYS && $proposeDay > \common\models\ExamOnDemand::BLOCK_DAYS) {
                        return [
                            'status' => 0,
                            'message' => 'You can\'t select this subject, as you have already gave exam for this subject in present ODE block.'
                        ];
                    }
                }
//                $days = \components\Helper::getDaysBetweenTwoDates($examOnDemandModel['confirm_date'], $proposeDate);
//                if(!empty($days) && $days <= \common\models\ExamOnDemand::BLOCK_DAYS){
//                    return [
//                        'status' => 0,
//                        'message' => 'You can\'t select this subject, as you have already gave exam for this subject in present ODE block.'
//                    ];
//                }
            }
        }


        $examOnDemandData = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
                    'subjectCode' => $postData['subjectCode'],
                    'confirmIsNull' => true
        ]);

        $type = '';
        if (empty($examOnDemandData)) {
            $examOnDemandData = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
                        'subjectCode' => $postData['subjectCode'],
                        'orderBy' => ['proposed_date' => SORT_DESC]
            ]);

            $existingSubject = $this->_getExistingSubject();
            $studentSubject = \common\models\StudentSubject::getStudentSubject($this->studentId);
            if (empty($examOnDemandData) && !array_key_exists($postData['subjectCode'], $existingSubject) && !array_key_exists($postData['subjectCode'], $studentSubject)
            ) {
                return [
                    'status' => 0,
                    'message' => 'Invalid Subject'
                ];
            }

            if (!empty($examOnDemandData)) {
                $recordDate = strtotime($examOnDemandData['proposed_date']);
                $firstDate = strtotime(date('Y-m-01')); // hard-coded '01' for first day
                $lastDate = strtotime(date('Y-m-t'));
                $midDate = strtotime(date('Y-m-15'));

                $blockFlag = true;
                if ($recordDate >= $firstDate && $recordDate <= $midDate && strtotime($proposeDate) >= $firstDate && strtotime($proposeDate) <= $midDate) {
                    $blockFlag = FALSE;
                }
                if ($recordDate >= $midDate && $recordDate <= $lastDate && strtotime($proposeDate) >= $midDate && strtotime($proposeDate) <= $lastDate) {
                    $blockFlag = FALSE;
                }

                if (!$blockFlag) {
                    return [
                        'status' => 0,
                        'message' => "You can't select same block date!"
                    ];
                }

                $type = \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK;
            }
            else {
                $type = \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK;
            }
        }
        else {
            $type = \common\models\ExamOnDemand::TYPE_CONFIRMED;
        }
        
        
        if ($examCenterCalendarData['seats_available'] <= $examCenterCalendarData['seats_consume']) {
            return [
                'status' => 0,
                'message' => 'No seats are vacant in this date. please select some other date'
            ];
        }

        if ($proposeDate < $currentDate) {
            return [
                'status' => 0,
                'message' => 'Selected date could not be less then current date !!'
            ];
        }

        // Note: current six plus days commented as dates are mapped now 
        // if ($proposeDate <= $currentDatePlusSixDays) {
        //     return [
        //         'status' => 0,
        //         'message' => 'After Six Days: You can not select this date'
        //     ];
        // }
       
        $params = [
            'proposeDate' => $proposeDate,
            'examCenterCode' => $postData['centerId'],
            'subjectCode' => $postData['subjectCode'],
            'studentId' => $this->studentId,
            // 'currentDatePlusSixDays' => $currentDatePlusSixDays
        ];
        
        // Condition for ODE Consent
//        $examOnDemandModels = \common\models\ExamOnDemand::findByStudentId($this->studentId, [
//                    'resultCount' => ModelCache::RETURN_ALL,
//                    'subjectCode' => $postData['subjectCode'],
//                    'confirmDateIsNotNull' => true
//        ]);
//        $activeBlockDate = BlockDate::getActiveExamBlock($this->_studentModel->stream_code);
//        if(!empty($examOnDemandModels)){
//            foreach ($examOnDemandModels as $key => $examOnDemandModel) {
//                if(!empty($examOnDemandModel['confirm_date']) 
//                        && ($examOnDemandModel['confirm_date'] >= $activeBlockDate['examStartDate'] && $examOnDemandModel['confirm_date'] <= $activeBlockDate['examExtensionDate'])){
//                    return [
//                        'status' => 0,
//                        'message' => 'You have already selected this subject on '. $examOnDemandModel['confirm_date']
//                    ];
//                }
//            }
//        }
        
        $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($this->_studentModel->id, [
            'isConsent' => \common\models\StudentExamSubjectApril20::IS_CONSENT_YES,
            'isPaid' => \common\models\StudentExamSubjectApril20::IS_PAID_YES,
            'subjectCode' => $postData['subjectCode'],
            
        ]);

        if(!empty($studentExamSubjects)){
            \common\models\ExamOnDemand::addReappearRecord($this->_studentModel->id, $params);
            return [
                'status' => 0,
                'message' => 'subject saved !!'
            ];
        }
        // Condition for ODE Consent
//
//        $studentFreeSubject = \common\models\StudentFreeExamSubject::findByStudentId($this->_studentModel->id, [
//            'subjectCode' => $postData['subjectCode'],
//        ]);
//        
//        if(!empty($studentFreeSubject)){
//            $type = \common\models\ExamOnDemand::TYPE_RE_APPEAR;
//            Yii::$app->session->set($this->studentId . '-' . \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK . '-data', $params);
//            Yii::$app->session->set($this->studentId . '-student-fee-module-type', $type);
//            return \common\models\ExamOnDemand::saveFreeSubjects($params);
//        }
         
         
        if (\yii\helpers\ArrayHelper::isIn($type, [\common\models\ExamOnDemand::TYPE_RE_APPEAR, \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK])) {
            Yii::$app->session->set($this->studentId . '-' . \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK . '-data', $params);
            Yii::$app->session->set($this->studentId . '-student-fee-module-type', $type);

            return [
                'status' => 1,
                'type' => \common\models\ExamOnDemand::TYPE_RE_APPEAR,
                'modal' => $this->renderPartial('partials/_rebook_payment_method_modal'),
                'message' => 'subject saved !!'
            ];
        }

        if ($type == \common\models\ExamOnDemand::TYPE_CONFIRMED) {
            return \common\models\ExamOnDemand::confirmedExamDate($params);
        }

        return [
            'status' => 0,
            'message' => 'subject saved !!'
        ];
    }

    /**
     * private function get existing subjects
     * @return type
     */
    private function _getExistingSubject()
    {
        if ($this->_studentModel->existing_learner == Student::IS_EXISTING_LEARNER_NO) {
            return [];
        }

        $params = [];
        $params['courseCode'] = $this->_studentModel->course_code;
        $params['enrollmentNo'] = $this->_studentModel->enrollment_no;
        $params['studentId'] = $this->_studentModel->id;
        return \common\models\Subject::getExistingLearnerSubject($params);
    }

    public function actionAddStudent()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }

            //process to check for email/Mobile OTP Bypass start
            if(!Yii::$app->session->get('email_otp_validate')) {
                throw new \components\exceptions\AppException("Sorry, Email OTP not validate.");
            }
            
            if(!Yii::$app->session->get('mobile_otp_validate')) {
                throw new \components\exceptions\AppException("Sorry, Mobile OTP not validate.");
            }
            
            $logOtpEmail = OtpLogs::findById(Yii::$app->session->get('email_otp_validate'), ['sentTo' => $postData['email'], 'isVerified' => OtpLogs::VERIFIED]);
            $logOtpMobile = OtpLogs::findById(Yii::$app->session->get('mobile_otp_validate'), ['sentTo' => $postData['mobile'], 'isVerified' => OtpLogs::VERIFIED]);
            
            if($logOtpEmail == null || $logOtpMobile == null) {
                throw new \components\exceptions\AppException("Sorry, OTP not validate.");
            }
    
            if($logOtpEmail != null) {
                $to_time = time();
                $from_time = $logOtpEmail['modified_on'];
                if(round(abs($to_time - $from_time) / 60,2) > 1) {
                    throw new \components\exceptions\AppException("Sorry, Email OTP timestamp missmatch.");
                }
            }
            if($logOtpMobile != null) {
                $to_time = time();
                $from_time = $logOtpMobile['modified_on'];
                if(round(abs($to_time - $from_time) / 60,2) > 1) {
                    throw new \components\exceptions\AppException("Sorry, Mobile OTP timestamp missmatch.");
                }
            }
            Yii::$app->session->remove('email_otp_validate');
            Yii::$app->session->remove('mobile_otp_validate');
            //process to check for email/Mobile OTP Bypass ends

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $result = Student::registerStudent($postData);
            if ($result == 0) {
                return [
                    'status' => $result,
                    'message' => 'Something Went wrong while saving the data'
                ];
            }
            if ($result == 1) {
                return [
                    'status' => $result,
                    'message' => 'This email is already registered. Please register by using a different email address'
                ];
            }
            if ($result == 2) {
                return [
                    'status' => $result,
                    'message' => ''
                ];
            }

            if ($result == 3) {
                $nameParams = [
                    'name' => strtolower($postData['name']),
                    'motherName' => strtolower($postData['mname']),
                    'fatherName' => strtolower($postData['fname']),
                    'dob' => date('Y-m-d', strtotime($postData['dob'])),
                    'gender' => strtolower($postData['gender']),
                ];
                $newStudentDataString = \components\Helper::convertParamsToString($nameParams);
                $studentModel = Student::findByMasterName($newStudentDataString, [
                    'courseCode' => $postData['courseCode'],
                    // 'existOnly' => true,
                    'isDeleted' => false,
                ]);
                
                $html = $this->renderPartial('partials/_duplicate-student-modal', [                    
                    'studentModel' => $studentModel,
                ]);

                return [
                    'status' => $result,
                    'message' => $html
                    // 'message' => 'Student Unique check failed. There is already a student exists with same Name, Father\'s Name, Mother\'s Name, Date of birth and Gender.'
                ];
            }
        }
    }

    public function actionExamCenterSeats()
    {

        $model = new \frontend\models\RegistrationForm;
        Yii::$app->session->set('exam_center_on_demand_calendar_notification',true); 
        return $this->render('_exam-center-seats', ['model' => $model]);
    }

    public function actionExam()
    {
        if(!Yii::$app->session->has('exam_fee_notification') && (!Yii::$app->session['exam_fee_notification'])){
            //throw new \components\exceptions\AppException('Oops!! Invalid Request');
        }
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        if (empty($activeExamBlock)) {
            Yii::$app->session->remove('exam_fee_notification');
            throw new \components\exceptions\AppException('Oops!! Exam Fee is closed');
        }
        
        // temporary for RW cases
//        $activeExamBlock['academicYearCode'] = 2023;
//        $activeExamBlock['blockCode'] = 12;
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if (Yii::$app->request->isPost) {
            
            
            $model->load(Yii::$app->request->post());
//            $publicExamResult = \common\models\StudentSubjectRecheck::getResult($model->enrolment_no, true, false);
//            if (empty($publicExamResult['data'])) {
//                throw new \components\exceptions\AppException("No Public Exam Result for RW found with enrollment no {$model->enrolment_no} !!");
//            }
            
            
            $studentModel = \common\models\Student::findByKeys([
                        'enrolmentNo' => $model->enrolment_no,
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        ]);
            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('No student found!!');
            }
            $result = Student::checkPublicExamEligibilty($studentModel);
            
            $result = \common\models\ExistingStudent::checkValidityExam([
                        'enrollmentNo' => $model->enrolment_no
            ]);
            if ($result['status'] == 0 && !empty($result['studentGuid'])) {
                Yii::$app->session->remove('exam_fee_notification');
                return $this->redirect(['/home/pay-exam-fee', 'guid' => $result['studentGuid']]);
            }
            if ($result['status'] == 1) {
                Yii::$app->session->remove('exam_fee_notification');
                Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
                return $this->redirect(['exam-registration', 'type' => Student::EXAM_REGISRTATION]);
            }
            $this->setErrorMessage($result['message']);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'type' => Student::EXAM_REGISRTATION,
                    'activeExamBlock' => $activeExamBlock
        ]);
    }

    public function actionExamFa()
    {
        $activeExamBlock = BlockDate::getActiveFAExamBlock(Stream::STREAM_1CODE);
        if (empty($activeExamBlock)) {
           throw new \components\exceptions\AppException('Oops!! Exam Fee is closed');
        }
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());

            $result = \common\models\ExistingStudent::checkValidityExamFa([
                        'enrollmentNo' => $model->enrolment_no
            ]);

            if ($result['status'] == 0 && !empty($result['studentGuid'])) {
                return $this->redirect(['/home/pay-exam-fee', 'guid' => $result['studentGuid'], 'isFaExam' => 1]);
            }
            if ($result['status'] == 1) {
                Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
                return $this->redirect(['exam-registration', 'type' => Student::EXAM_REGISRTATION]);
            }
            $this->setErrorMessage($result['message']);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'type' => Student::EXAM_REGISRTATION_FA,
                    'activeExamBlock' => $activeExamBlock
        ]);
    }

    
    public function actionExamRegistration($type)
    {
        $enrollmentNo = Yii::$app->session->get('enrollmentNo');
        if (empty($enrollmentNo)) {
            throw new \components\exceptions\AppException('Enrollment number can not be empty');
        }
        $model = new \frontend\models\RegistrationForm;
        $model->loadExistingExamData($enrollmentNo);
        $model->scenario = RegistrationForm::SCENARIO_EXISTING_LEARNER;
        $model->existing_learner = Student::IS_EXISTING_LEARNER_YES;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->validateBasicDetail()) {
                $model->postBasicDetailsExam();
                if ($type == Student::EXAM_REGISRTATION) {
                    return $this->redirect(['/home/pay-exam-fee', 'guid' => $this->_studentModel->guid]);
                }
                if ($type == Student::RECHECK_REGISRTATION) {
                    return $this->redirect(['/home/view-recheck-fee', 'guid' => $this->_studentModel->guid]);
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('exam/_basic-detail-exam', ['model' => $model, 'courseCode' => Yii::$app->session->get('course_code')]);
    }

   public function actionExamFeeReceipt($fa = null)
    {
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
      //  print_r($activeExamBlock);exit;
        // Added for time being
        //  $activeExamBlock = [
        //      'academicYearCode' => 2025,
        //      'blockCode' => 11,
        //      'examStartDate' => '2024-11-21',
        //      'examEndDate' => '2025-05-31',
        //      'examExtensionDate' => '2025-03-31',
        //  ];
        if (empty($activeExamBlock)) {
             throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
        $isFa = !empty($fa)? "1": "";
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $studentModel = \common\models\Student::findByKeys([
                        'enrollmentNumber' => $model->enrolment_no
            ]);
            if (empty($studentModel)) {
                $this->setErrorMessage('No student found with the enrollment no- ' . $model->enrolment_no);
                return $this->refresh();
            }
            $examSubjects = StudentExamSubject::findByStudentId($studentModel['id'], [
                        'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
                        'resultCount' => ModelCache::RETURN_ALL,
                        'joinWithSubject' => 'innerJoin',
                        'orderBy' => ['subject.name' => SORT_ASC],
                        'academicYearCode' => $activeExamBlock['academicYearCode'],
                        'blockCode' => $activeExamBlock['blockCode'],
                        'isFa' => isset($fa)? $fa :0
            ]);
            if (empty($examSubjects)) {
                $this->setErrorMessage('You have not submitted the exam subjects.');
                return $this->refresh();
            }
            $isExamFeePaid = StudentFee::checkStudentFeeStatus(['studentId' => $studentModel['id'], 'module' => StudentFee::MODULE_EXAM_FEE, 'isFa' => $isFa]);
            if (empty($isExamFeePaid)) {
                $this->setErrorMessage('You have not paid the exam fee.');
                return $this->refresh();
            }
           // print_r($activeExamBlock);exit;
            $studentExamFee = StudentFee::getStudentExamFeeByStudentId($studentModel['id'], [
                       'createdOn' => strtotime($activeExamBlock['examStartDate']),
                       'isFaExam' => $isFa,
            ]);
            
            if (empty($studentExamFee)) {
                $this->setErrorMessage('No exam fee found.');
                return $this->refresh();
            }
            
            $transactions = \common\models\Transaction::findByStudentId($studentModel['id'], [
                        'studentFeeId' => $studentExamFee['feeIds'],
                        'payStatus' => \common\models\Transaction::TYPE_STATUS_PAID,
                        'resultCount' => ModelCache::RETURN_ALL,
            ]);
                        
            return $this->render('@common/views/receipt/_exam-fee-receipt.php', [
                        'studentModel' => $studentModel,
                        'studentFee' => $studentExamFee,
                        'subjects' => $examSubjects,
                        'transactions' => $transactions,
                        'type' => Student::EXAM_REGISRTATION,
                        'isFaExam' => $isFa
            ]);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'receipt' => true,
                    'type' => Student::EXAM_REGISRTATION,
                    'activeExamBlock' => $activeExamBlock
        ]);
    }

    public function actionRecheckReval()
    {
      // throw new \components\exceptions\AppException('Recheck/Re-evaluation is now closed!!');
        if(!Yii::$app->student->isGuest){
            return $this->redirect(['/home/pay-recheck-fee', 'guid' => $this->_studentModel->guid]);
        }
        
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $studentModel = \common\models\Student::findByEnrollment($model->enrolment_no);

            if (!empty($studentModel)) {
                return $this->redirect(['/home/pay-recheck-fee', 'guid' => $studentModel['guid']]);
            }
            Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
            return $this->redirect(['exam-registration', 'type' => Student::RECHECK_REGISRTATION]);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'type' => Student::RECHECK_REGISRTATION,
                    'onDemand' => true
        ]);
    }

    public function actionPublicExamRecheckReval()
    {

       // throw new \components\exceptions\AppException('Recheck/Re-evaluation of public exam is now closed!!');

        
        if(!Yii::$app->student->isGuest){
            return $this->redirect(['/home/pay-public-exam-recheck', 'guid' => $this->_studentModel->guid]);
        }
        
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $studentModel = \common\models\Student::findByEnrollment($model->enrolment_no);

            if (!empty($studentModel)) {
                return $this->redirect(['/home/pay-public-exam-recheck', 'guid' => $studentModel['guid']]);
            }
            Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
            return $this->redirect(['exam-registration', 'type' => Student::PE_RECHECK_REGISRTATION]);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'type' => Student::PE_RECHECK_REGISRTATION,
        ]);
    }

    public function actionTma()
    {        
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $studentModel = \common\models\Student::findByEnrollment($model->enrolment_no);

            if (!empty($studentModel)) {
                return $this->redirect(['/home/pay-tma-fee', 'guid' => $studentModel['guid']]);
            }
            Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
            return $this->redirect(['exam-registration', 'type' => Student::TMA_REGISRTATION]);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'type' => Student::TMA_REGISRTATION
        ]);
    }

    public function actionTmaReceipt()
    {
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $studentModel = \common\models\Student::findByKeys([
                        'enrollmentNumber' => $model->enrolment_no
            ]);
            if (empty($studentModel)) {
                $this->setErrorMessage('No student found with the enrollment no- ' . $model->enrolment_no);
                return $this->refresh();
            }
            $tmaSubjects = \common\models\StudentSubject::findByStudentId($studentModel['id'], [
                        'selectCols' => ['student_subject.*', 'subject.name as subjectName'],
                        'resultCount' => ModelCache::RETURN_ALL,
                        'joinWithSubject' => 'innerJoin',
                        'isTma' => \common\models\StudentSubject::IS_TMA_YES,
                        'orderBy' => ['subject.name' => SORT_ASC]
            ]);
            if (empty($tmaSubjects)) {
                $this->setErrorMessage('You have not submitted any TMA subjects.');
                return $this->refresh();
            }
            $tmaFeeStatusPaid = StudentFee::checkStudentFeeStatus([
                        'studentId' => $studentModel['id'],
                        'module' => StudentFee::MODULE_TMA_FEE
            ]);

            if (empty($tmaFeeStatusPaid)) {
                $this->setErrorMessage('You have not paid the TMA fee.');
                return $this->refresh();
            }
            $studentTmaFee = StudentFee::getStudentTmaFeeByStudentId($studentModel['id']);
            if (empty($studentTmaFee)) {
                $this->setErrorMessage('No TMA fee found.');
                return $this->refresh();
            }
            $transaction = \common\models\Transaction::findByStudentId($studentModel['id'], [
                        'studentFeeId' => $studentTmaFee['id'],
                        'payStatus' => \common\models\Transaction::TYPE_STATUS_PAID,
            ]);

            return $this->render('@common/views/receipt/tma_receipt.php', [
                        'studentModel' => $studentModel,
                        'studentFee' => $studentTmaFee,
                        'subjects' => $tmaSubjects,
                        'transaction' => $transaction
            ]);
        }
        return $this->render('exam/_registration', [
                    'model' => $model,
                    'receipt' => true,
                    'type' => Student::TMA_REGISRTATION
        ]);
    }

    public function actionGetGuidlines()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData['service'])) {
            throw new \components\exceptions\AppException('Invalid Args supplied !!');
        }
        $guidlines = \common\models\MessageTemplate::getDocumentGuidLines($postData['service']);
        if (!empty($guidlines)) {
            return \components\Helper::outputJsonResponse([
                        'status' => 1,
                        'modal' => $this->renderAjax('partials/_guidlines-modal', [
                            'guidlines' => $guidlines
                        ]),
            ]);
        }
        return \components\Helper::outputJsonResponse([
                    'status' => 0,
                    'guidlines' => NULL,
        ]);
    }
    
    private function _validateAiRegistration()
    {
        $token = Yii::$app->request->get('token');
        if (!empty($token)) {

            $userModel = \common\models\User::findByToken($token);
            if (empty($userModel) || $userModel['api_auth_token_expiry'] < time()) {
                throw new \components\exceptions\AppException('Sorry, Token has been exipred. Please try again', 403);
            }

            $connection = \common\models\UserConnection::findByUserId($userModel['id'], ['notNullstudyCenterId' => true]);
            if (empty($connection)) {
                throw new \components\exceptions\AppException("Invalid argument passed.", 403);
            }
            
            $studyCenterModel = \common\models\StudyCenter::findById($connection['study_center_id']);

            // if($studyCenterModel['country_code'] == \common\models\location\Country::INDIA_COUNTRY && $studyCenterModel['study_center_type'] != \common\models\StudyCenter::TYPE_OOSC){
            //     throw new \components\exceptions\AppException("Study Center country code is India.", 403);
            // }

            return [
                'id' => $userModel['id'],
                'guid' => $userModel['guid'],
                'token' => $userModel['api_auth_token'],
                'expiry' => $userModel['api_auth_token_expiry'],
                'studyCenterId' => $connection['study_center_id'],
                'country_code' => $studyCenterModel['country_code'],
                'aiType' => $studyCenterModel['study_center_type'],
            ];
        }

        return false;
    }
    
    public function actionVerifyPassword($block_code,$special_category)
    {
        if (empty($block_code)) {
            throw new \components\exceptions\AppException("Invalid argument passed.", 403);
        }
        $model = new \frontend\models\RegistrationForm;
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
        }
        $model->scenario = RegistrationForm::SCENARIO_PASSWORD_VERIFICATION;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            
            if($special_category == Student::SPECIAL_CATEGORY_TEJASVINI && $model->project_password == RegistrationForm::PROJECT_PASSWORD_TEJASWINI ){
                 return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }
            
            if($special_category == Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA && $model->project_password == RegistrationForm::PROJECT_JEU_PASSWORD ){
                 return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }
            
            if($special_category == Student::SPECIAL_CATEGORY_SSSLSG && $model->project_password == RegistrationForm::PROJECT_PASSWORD){
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }
            
            if($special_category == Student::SPECIAL_CATEGORY_CORRECTION_HOME && $model->project_password == RegistrationForm::PROJECT_CH_PASSWORD){
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }

            if($special_category == Student::SPECIAL_CATEGORY_OOSC && $model->project_password == RegistrationForm::PROJECT_PASSWORD){
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }

            if($special_category == Student::SPECIAL_CATEGORY_KARNATAKA_GRAM_PANCHAYAT_PROJECT && $model->project_password == RegistrationForm::PROJECT_PASSWORD_KARNATAKA){
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }
            
            
            $this->setErrorMessage('Your Password does not match with Project Registration Password. Please contact the Project Administrator for any queries.');
        }
        
        return $this->render('partials/_verify-password', [
                    'model' => $model
        ]);
    }
    
    
    public function actionVerifyApplication()
    {
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if($model->enrolment_no == $this->_studentProfile->nta_application_no){
                return $this->redirect(['exam-dates']);
            }
            
            $this->setErrorMessage('Your NEET/JEE Application number does not matches with NIOS application number. Please contact the administrator for any queries.');
        }
        
        return $this->render('partials/_verify-application', [
                    'model' => $model
        ]);
    }
    
    public function actionDeleteStudyCenter()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['guid'])){
            throw new \components\exceptions\AppException('guid can\'t be empty');
        }
        
        $studentModel = Student::findByGuid($postData['guid'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($studentModel)){
            throw new \components\exceptions\AppException('invalid guid');
        }
        
        $studentStudyCenters = \common\models\StudentStudyCenter::findByStudentId($studentModel->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        
        if(empty($studentStudyCenters)){
            return \components\Helper::outputJsonResponse([
                'success' => 0
            ]);
        }
        
        foreach ($studentStudyCenters as $key => $studentStudyCenter) {
            $studentStudyCenter->delete();
        }
        
        $studentModel->study_center_country = NULL;
        $studentModel->study_center_state = NULL;
        $studentModel->study_center_district = NULL;
        $studentModel->save(true, ['study_center_country', 'study_center_state', 'study_center_district']);
        
        return \components\Helper::outputJsonResponse([
            'success' => 1
        ]);
    }

    public function actionSavePostOffice() 
    {
        $postoffice = Yii::$app->request->post('postoffice');
        $postOfficeDetails = Yii::$app->session->get('postOfficeDetails');
        
        if (!is_array($postOfficeDetails)) {
            throw new \components\exceptions\AppException('Oops! Some error occurred. Please try again');
        }
        $postOfficeDetailJSON = '';
        foreach($postOfficeDetails as $postOfficeDetail) {
            if ($postOfficeDetail['Name'] == $postoffice) {
                $postOfficeDetailJSON = json_encode($postOfficeDetail);
                break;
            }
        }
        
        if (empty($postOfficeDetailJSON)) {
            throw new \components\exceptions\AppException('Oops! Post office not found');
        }

        $resp = Student::updateStudentNearestPostOffice(Yii::$app->student->id, $postOfficeDetailJSON); 
        
        return \components\Helper::outputJsonResponse([
            'success' => $resp
        ]);
    }

    private function bruteForceCheck()
    {           
        return Yii::$app->session->get('bruteForce') >= $this->attempts;
    }

    public function actionGetStudyMedium()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $aiCodeEnc = Yii::$app->request->post('code');
        if (!isset($aiCodeEnc) || empty($aiCodeEnc)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $aiCode = Security::cryptoAesDecrypt($aiCodeEnc, Yii::$app->params['hashKey']);

        $studyCentreModel = StudyCenter::findByCode($aiCode,[
            'isActive' => ModelCache::IS_ACTIVE_YES,
        ]);

        $studyMediums = \common\models\StudyCenterMedium::findByStudyCenterId($studyCentreModel['id'], [
            'forceCache' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL,
            'mediumName' => true,
            'selectCols' =>array('study_center_id', 'study_medium_code', 'medium.name')
        ]);
        $list = [];
        foreach ($studyMediums as $key => $medium) {
            $list[$medium['study_medium_code']] = $medium['name'];
        }
        
        $template = $this->renderPartial('/api/_dropdown.php', ['dropdownArr' => $list, 'prompt' => 'Select Study Medium']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
        
    }

}
