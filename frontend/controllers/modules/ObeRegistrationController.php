<?php

namespace frontend\controllers\modules;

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
use frontend\controllers\AppController;

/**
 * Description of ObeRegistrationController
 *
 * @author Nitish Mallick
 */
class ObeRegistrationController extends AppController
{

    private $studentId = 0;
    private $_studentModel = NULL;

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
                    'get-nepia-study-center', 'submit-subject-confirm-date', 'get-exam-center-calendar'
                ]
            ],
            'access' => [
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['home', 'basic-detail', 'study-center', 'document-upload', 'review', 'exam-dates', 'book-exam-date', 'exam', 'exam-registration'],
                'rules' => [
                    [
                        'actions' => ['home', 'basic-detail', 'exam', 'exam-registration'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['home', 'basic-detail', 'optional-detail', 'subject', 'exam-center', 'study-center',
                            'document-upload', 'review', 'exam-dates', 'book-exam-date', 'get-exam-center-calendar'],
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
        }
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == Student::PAY_STATUS_PAID && $this->_studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES && in_array($action->id, ['basic-detail'])) {
            return $this->redirect(['/registration/exam-dates']);
        }
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == Student::PAY_STATUS_PAID && !in_array($action->id, ['basic-detail', 'review', 'hall-ticket', 'id-card', 'document-upload', 'short-fee', 'home', 'locate-study-center',
                    'check-admission-status', 'resolve', 'exam-dates', 'book-exam-date', 'get-state', 'get-district', 'get-district-for-calendar', 'get-exam-center', 'submit-subject-confirm-date', 'get-exam-center-calendar', 'exam-center-seats', 'get-pincode'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        return $parentAction;
    }

    public function actionIndex()
    {
        if (!empty(Yii::$app->request->get('stream_code'))) {
            Yii::$app->session->set('stream_code', Yii::$app->request->get('stream_code'));
        }
        if (!empty(Yii::$app->request->get('block_code'))) {
            Yii::$app->session->set('block_code', Yii::$app->request->get('block_code'));
        }
        if (!empty(Yii::$app->request->get('is_special_category'))) {
            Yii::$app->session->set('is_special_category', Yii::$app->request->get('is_special_category'));
        }
        if (empty(Yii::$app->session->get('stream_code')) || empty(Yii::$app->session->get('block_code'))) {
            return $this->redirect(['home']);
        }

        $model = new \frontend\models\RegistrationForm;
        if (!empty(Yii::$app->session->get('course_code')) || !empty(Yii::$app->session->get('state_code'))) {
            $model->resetStateData();
        }
        $model->stream_code = Yii::$app->session->get('stream_code');
        $model->block_code = Yii::$app->session->get('block_code');
        if (Yii::$app->session->has('is_special_category') && !empty(Yii::$app->session->get('is_special_category'))) {
            $model->is_special_category = Yii::$app->session->get('is_special_category');
        }
        $model->block_code = Yii::$app->session->get('block_code');
        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {

                if (Yii::$app->session->get('stream_code') < Stream::STREAM_3CODE) {
                    $model->existing_learner = 0;
                    $model->enrolment_no = NULL;
                }
                if (Yii::$app->session->get('is_special_category') != Student::SPECIAL_CATEGORY_NEPIA) {
                    $model->command_id = NULL;
                }

                if (Yii::$app->session->get('stream_code') == Stream::STREAM_3CODE && $model->course_code == \common\models\Course::SENIOR_SECONDARY) {
                    Yii::$app->session->set('stream_code', Stream::STREAM_4CODE);
                }
                else if (Yii::$app->session->get('stream_code') == Stream::STREAM_4CODE && $model->course_code == \common\models\Course::SECONDARY) {
                    Yii::$app->session->set('stream_code', Stream::STREAM_3CODE);
                }

                if (Yii::$app->session->get('stream_code') >= Stream::STREAM_3CODE) {

                    $blockCode = \common\models\Block::getActiveBlock(Yii::$app->session->get('stream_code'));
                    if (empty($blockCode)) {
                        throw new \components\exceptions\AppException('Block Date data not found !!');
                    }
                    Yii::$app->session->set('block_code', $blockCode);
                }

                Yii::$app->session->set('state_code', $model->state_code);
                Yii::$app->session->set('identity_type', $model->identity_type);
                Yii::$app->session->set('identity_no', $model->identity_no);
                Yii::$app->session->set('course_code', $model->course_code);
                Yii::$app->session->set('existing_learner', $model->existing_learner);
                Yii::$app->session->set('enrolment_no', $model->enrolment_no);
                Yii::$app->session->set('filled_state', 1);
                Yii::$app->session->set('is_special_category', $model->is_special_category);
                Yii::$app->session->set('command_id', $model->command_id);
                Yii::$app->session->set('other_identity_name', $model->other_identity_name);
                return $this->redirect(['basic-detail']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('index', ['model' => $model]);
    }

    public function actionBasicDetail()
    {
        if (Yii::$app->student->isGuest && empty(Yii::$app->session->get('stream_code'))) {
            return $this->redirect(['home']);
        }
        if (Yii::$app->student->isGuest && empty(Yii::$app->session->get('course_code')) || Yii::$app->student->isGuest && empty(Yii::$app->session->get('state_code'))) {
            return $this->redirect(['index']);
        }
        if (!Yii::$app->student->isGuest && $this->_studentModel->pay_status == Student::PAY_STATUS_PAID && !Student::isAppliedForChange($this->_studentModel->id)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }

        $model = new \frontend\models\RegistrationForm;
        if (!empty($this->_studentModel->guid)) {
            $model->loadBasicDetails();
            $model->loadAddressDetails($this->studentId);
        }
        else {
            $model->permanent_state = Yii::$app->session->get('state_code');
            $model->stream_code = Yii::$app->session->get('stream_code');
            $model->block_code = Yii::$app->session->get('block_code');
            $model->state_code = Yii::$app->session->get('state_code');
            $model->identity_type = Yii::$app->session->get('identity_type');
            $model->identity_no = Yii::$app->session->get('identity_no');
            $model->course_code = Yii::$app->session->get('course_code');
            $model->existing_learner = Yii::$app->session->get('existing_learner');
            $model->enrolment_no = Yii::$app->session->get('enrolment_no');
            $model->is_special_category = Yii::$app->session->get('is_special_category');
            $model->command_id = Yii::$app->session->get('command_id');
            $model->other_identity_name = Yii::$app->session->get('other_identity_name');
            $model->academic_year = \common\models\AcademicYear::getActiveAcademicYearCode($model->stream_code);
            if ($model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA || $model->is_special_category == Student::SPECIAL_CATEGORY_JAIL) {
                $model->email_verified = 1;
                $model->mobile_verified = 1;
                $model->ex_serviceman = 0;
            }

            if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                $model->loadExistingData();
            }
        }
        if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $model->scenario = RegistrationForm::SCENARIO_EXISTING_LEARNER;
        }
        else {
            $model->scenario = RegistrationForm::SCENARIO_OBE_REGISTRATION;
        }
        $model->form_step = !Yii::$app->student->isGuest ? $this->_studentModel->form_step : 0;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->validateBasicDetail()) {
                $model->postBasicDetails();
                return $this->redirect(['subject']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $this->render('_basic-detail', ['model' => $model, 'courseCode' => Yii::$app->session->get('course_code')]);
    }
    
    public function actionSubject()
    {
        $StudentGuid = $this->_studentModel->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(['optional-detail']);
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
        $model->scenario = RegistrationForm::SCENARIO_OBE_SUBJECT;
        $model->is_toc = 0;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->previous_marksheet = UploadedFile::getInstance($model, 'previous_marksheet');
            if ($model->validate() && $model->validateSubject($this->_studentModel)) {
                $model->postSubjectDetail($this->studentId);
                return $this->redirect(['resolve']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_subject', ['model' => $model]);
    }

    public function actionResolve()
    {
        if ($this->_studentModel->stream_code >= 3) {
            return $this->redirect(['exam-center']);
        }
        else {
            return $this->redirect(['study-center']);
        }
    }

    public function actionStudyCenter()
    {
        if ($this->_studentModel->stream_code > 2) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action !!');
        }
        if ($this->_studentModel->form_step < 3) {
            return $this->redirect(['subject']);
        }

        $model = new \frontend\models\RegistrationForm;
        $model->loadStudyCenter($this->studentId);
        $model->scenario = RegistrationForm::SCENARIO_SIXTH_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($this->_studentModel->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) {
                $model->loadNepiaData();
            }
            if ($model->validate()) {
                $model->postStudyCenter();
                if ($this->_studentModel->is_special_category != Student::SPECIAL_CATEGORY_NEPIA) {
                    \common\models\StudentStudyCenter::checkStudyCenterData();
                }
                return $this->redirect(['document-upload']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_study-center', ['model' => $model]);
    }

    public function actionDocumentUpload()
    {
        if ($this->_studentModel->form_step < 4) {
            return $this->redirect(['resolve']);
        }

        if ($this->_studentModel->existing_learner == 1) {
            return $this->redirect(['exam-center']);
        }

        $model = new \frontend\models\RegistrationForm;
        $model->loadUploads();
        $model->scenario = \frontend\models\RegistrationForm::SCENARIO_DOCUMENT_UPLOAD;
        $data = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $docStatus = \common\models\StudentDocument::getDocumentStatus($this->studentId);
//        print"<pre>";var_dump($docStatus);die;
        $documentComments = \common\models\StudentDocument::getStudentDocumentComment($this->studentId);
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->loadUploads();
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

            if ($model->validate() && $model->validateUploads() && $model->UploadFiles()) {
                $model->postDocumentUpload();
                return $this->redirect(['review']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_document-upload', [
                    'model' => $model,
                    'studentDocuments' => $studentDocuments,
                    'documentComments' => $documentComments,
                    'docStatus' => $docStatus
        ]);
    }

    public function actionReview()
    {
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
        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($this->studentId);
        $studentDocuments = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($this->studentId);
        $studentAddress = \common\models\StudentAddress::getStudentAddress($this->studentId);
        if ($this->_studentModel->pay_status != 1) {
            $fees = \common\models\StudentFee::calculateStudentFees($this->studentId);
        }
        $studentFees = \common\models\StudentFee::getStudentFees($this->studentId);
        return $this->render('_review', [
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
        if (!empty($params['email'])) {
            $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? $otpLogModel->id : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0
        ];
    }

    public function actionValidateOtp()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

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
                }
                else {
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
    
    public function actionAddStudent()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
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
                return [
                    'status' => $result,
                    'message' => 'Student Unique check failed. There is already a student exists with same Name, Father\'s Name, Mother\'s Name, Date of birth and Gender.'
                ];
            }
        }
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
    
    public function actionSubmitStudyCenter()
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

}
