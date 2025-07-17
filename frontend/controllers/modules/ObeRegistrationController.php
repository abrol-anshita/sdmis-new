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
use yii\helpers\Url;
use components\Helper;
use components\Security;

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
                    'get-nepia-study-center', 'submit-subject-confirm-date', 'get-exam-center-calendar', 'delete-study-center'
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
                            'document-upload', 'review', 'exam-dates', 'book-exam-date', 'get-exam-center-calendar', 'delete-study-center'],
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
        if (empty(Yii::$app->request->get('stream_code')) || empty(Yii::$app->request->get('block_code'))) {
            return $this->redirect(['home']);
        }

        $blockCode = \common\models\Block::getActiveBlock(Yii::$app->request->get('stream_code'));
        if (empty($blockCode) || $blockCode != Yii::$app->request->get('block_code')) {
            throw new \components\exceptions\AppException('Registration for Stream ' . Yii::$app->request->get('stream_code') . ' Block ' . substr(Yii::$app->request->get('block_code'), -1) . ' is closed now!!');
        }

        $model = new \frontend\models\RegistrationForm;
        $model->setStateData();

        if (Yii::$app->session->has('indexList')) {
            Yii::$app->session->remove('indexList');
        }

        $model->is_ai_register = Student::IS_AI_REGISTER_NO;
        $token = null;
        $countryCode = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
            $model->is_ai_register = Student::IS_AI_REGISTER_YES;
            $countryCode = $aiUserInfo['country_code'];
        }

        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $stateModel = \common\models\location\State::findByCode($model->state_code);
                if (!empty($token) && $stateModel['country_code'] != $countryCode) {
                    throw new \components\exceptions\AppException('Invalid state selected');
                }
                $model->setIndexData();
                return $this->redirect(['basic-detail','token' => $token]);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('index', ['model' => $model, 'token' => $token]);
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
        $model->is_special_category = $indexList['is_special_category'] ?? '';
        $skipOtpCategories = $model->checkSkipOtp();
        $model->validate_otp = 1;
        $indexList['is_special_category'] = $model->is_special_category;
        if (!empty($this->_studentModel->guid)) {
            $model->loadBasicDetails();
            $model->loadAddressDetails($this->studentId);
        }
        else {
            $model->setBasicDetailAttributes($indexList);
        }
        
           // Basic Check for AI registration
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        $model->is_ai_register = Student::IS_AI_REGISTER_NO;
        if (!empty($aiUserInfo)) {
            $token = $aiUserInfo['token'];
            $model->is_ai_register = Student::IS_AI_REGISTER_YES;
            $userConnection = \common\models\UserConnection::findByStudyCenterId($aiUserInfo['studyCenterId']);
            if(!empty($userConnection)) {
                $model->created_by = $userConnection['user_id'];
            }
        }
        if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $model->scenario = RegistrationForm::SCENARIO_EXISTING_LEARNER;
        }
        else {
            $model->scenario = RegistrationForm::SCENARIO_OBE_REGISTRATION;
        }
        if(in_array($indexList['is_special_category'], $skipOtpCategories)){
            $params['is_special_category'] = $indexList['is_special_category'];
            $model->validate_otp = 0;
        }
        $model->form_step = !Yii::$app->student->isGuest ? $this->_studentModel->form_step : 0;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if (empty($model->guid)) {
                if($model->validate_otp == 0){
                   // $model->mobile_no = Student::generateMobileNumber($model->is_special_category);
                    //$model->mobile_no = '1111111110';
                    //$model->email = $model->mobile_no.'@nios.ac.in';
                }
            }
            $isCourseChanged = !empty($this->_studentModel) && ($model->course_code != $this->_studentModel->course_code) ? true : false;

            $redirectUrl = 'subject';
            if ($isCourseChanged && $model->course_code == \common\models\Course::SECONDARY) {
                $model->stream_code = Stream::STREAM_1CODE;
                $model->block_code = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
                $model->is_special_category = 0;
               
                $redirectUrl = '/registration/optional-detail';
            }

            if ($model->validate() && $model->validateBasicDetail()) {
                $model->postBasicDetails();
                return $this->redirect(\components\Helper::buildUrl($redirectUrl, ['token' => $token]));
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $this->render('_basic-detail', ['model' => $model, 'token' => $token,  'validateOtp' => $model->validate_otp,'courseCode' => Yii::$app->session->get('course_code')]);
    }

    public function actionSubject()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        $StudentGuid = $this->_studentModel->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(\components\Helper::buildUrl('optional-detail', ['token' => $token]));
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
                 return $this->redirect(\components\Helper::buildUrl('study-center', ['token' => $token]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_subject', ['model' => $model, 'token' => $token]);
    }

    public function actionStudyCenter()
    {
        $token = null;
        $aiUserInfo = $this->_validateAiRegistration();
        if (!empty($aiUserInfo) && !empty($this->_studentModel)) {
            $token = $aiUserInfo['token'];
        }
        if ($this->_studentModel->form_step < 3) {
            return $this->redirect(\components\Helper::buildUrl('subject', ['token' => $token]));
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
                return $this->redirect(\components\Helper::buildUrl('document-upload', ['token' => $token]));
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
            return $this->redirect(\components\Helper::buildUrl('study-center', ['token' => $token]));
        }

        $model = new \frontend\models\RegistrationForm;
        $model->loadUploads();
        $model->isDisabilityUpload = 1;
        $model->scenario = \frontend\models\RegistrationForm::SCENARIO_DOCUMENT_UPLOAD;
        $data = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $docStatus = \common\models\StudentDocument::getDocumentStatus($this->studentId);
//        print"<pre>";var_dump($docStatus);die;
        $documentComments = \common\models\StudentDocument::getStudentDocumentComment($this->studentId);
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->loadUploads();
            $model->isDisabilityUpload = 1;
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
        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($this->studentId);
        $studentDocuments = \common\models\StudentDocument::getDocuments($this->studentId);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($this->studentId);
        $studentAddress = \common\models\StudentAddress::getStudentAddress($this->studentId);
        if ($this->_studentModel->pay_status != 1) {
            $fees = \common\models\StudentFee::calculateObeFee($this->studentId);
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
                    'studentAddress' => $studentAddress,
                     'token' => $token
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
            'emailOtpId' => !empty($otpLogModel->id) ? base64_encode($otpLogModel->id) : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? base64_encode($mobileOtpModel->id) : 0,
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

    public function actionDeleteStudyCenter()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData['guid'])) {
            throw new \components\exceptions\AppException('guid can\'t be empty');
        }

        $studentModel = Student::findByGuid($postData['guid'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('invalid guid');
        }

        $studentStudyCenters = \common\models\StudentStudyCenter::findByStudentId($studentModel->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => ModelCache::RETURN_ALL
        ]);

        if (empty($studentStudyCenters)) {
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
            
            if($studyCenterModel['country_code'] == \common\models\location\Country::INDIA_COUNTRY){
                //throw new \components\exceptions\AppException("Study Center country code is India.", 403);
            }

            return [
                'id' => $userModel['id'],
                'guid' => $userModel['guid'],
                'token' => $userModel['api_auth_token'],
                'expiry' => $userModel['api_auth_token_expiry'],
                'studyCenterId' => $connection['study_center_id'],
                'country_code' => $studyCenterModel['country_code'],
            ];
        }

        return false;
    }
    
    public function actionVerifyPassword($block_code, $special_category)
    {
        if (empty($block_code)) {
            throw new \components\exceptions\AppException("Registration is Closed yet");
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
                return $this->redirect(Url::toRoute(['/modules/obe-registration/index', 'stream_code' => Stream::STREAM_5CODE, 'block_code' => $block_code,  'is_special_category' => $special_category,'token' => $token]) );
            }
            
            if($special_category == Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA && $model->project_password == RegistrationForm::PROJECT_JEU_PASSWORD ){
                return $this->redirect(Url::toRoute(['/modules/obe-registration/index', 'stream_code' => Stream::STREAM_5CODE, 'block_code' => $block_code,  'is_special_category' => $special_category,'token' => $token]) );
            }
            
            if($special_category == Student::SPECIAL_CATEGORY_SSSLSG && $model->project_password == RegistrationForm::PROJECT_PASSWORD){
                return $this->redirect(Url::toRoute(['/modules/obe-registration/index', 'stream_code' => Stream::STREAM_5CODE, 'block_code' => $block_code,  'is_special_category' => $special_category,'token' => $token]) );
            }

            if($special_category == Student::SPECIAL_CATEGORY_CORRECTION_HOME && $model->project_password == RegistrationForm::PROJECT_CH_PASSWORD){
                return $this->redirect(Url::toRoute(['/modules/obe-registration/index', 'stream_code' => Stream::STREAM_5CODE, 'block_code' => $block_code,  'is_special_category' => $special_category,'token' => $token]) );
            }

            if($special_category == Student::SPECIAL_CATEGORY_OOSC && $model->project_password == RegistrationForm::PROJECT_PASSWORD){
                return $this->redirect(Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $block_code, 'is_special_category' => $special_category,'token' => $token]) );
            }
            
            $this->setErrorMessage('Your Password does not match with Project Registration Password. Please contact the Project Administrator for any queries.');
        }

        return $this->render('partials/_verify-password', [
                    'model' => $model
        ]);
    }




public function actionObe()
    {
        return $this->render('obe');
    }
	public function actionOosc()
    {
        return $this->render('oosc');
    }
}
