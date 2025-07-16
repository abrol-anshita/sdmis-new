<?php

namespace frontend\controllers;

use common\models\AcademicYear;
use common\models\base\DashboardNotificationLog;
use common\models\Block;
use common\models\caching\ModelCache;
use common\models\Course;
use common\models\ExistingStudent;
use common\models\search\VideoGallerySearch;
use common\models\search\LabPracticalSearch;
use common\models\Stream;
use common\models\Student;
use common\models\StudentExamSubject;
use common\models\StudentFee;
use common\models\StudentSubjectRecheck;
use common\models\StudentSubject;
use common\models\Subject;
use common\models\Transaction;
use components\AbcApi;
use components\exceptions\AppException;
use frontend\models\ExamFeeForm;
use Yii;
use yii\web\UploadedFile;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AppController
{

    private $studentId = 0;
    private $_studentModel = null;
    use \frontend\controllers\traits\MigrateStudentTrait;

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return \yii\helpers\ArrayHelper::merge(parent::behaviors(), [
            'access' => [
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['dashboard', 'print-form', 'fees', 'payment-receipt', 'view-exam-fee', 'pay-exam-fee'],
                'rules' => [
                    [
                        'actions' => ['fees', 'view-exam-fee', 'pay-exam-fee'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['dashboard', 'print-form', 'payment-receipt', 'fees', 'notification'
                            , 'view-exam-fee', 'pay-exam-fee', 'generate-reference-no', 'payment-scheduler', 'push-bleap-data'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionDashboard()
    {
        $this->sendMessage();
        Yii::$app->session->set('leaflet_notification', true);
        return $this->render('dashboard');
    }

    private function sendMessage()
    {
        $studentEservice = \common\models\StudentEservice::findByStudentId($this->studentId, [
            'eserviceId' => \common\models\Eservice::CHANGE_STREAM,
            'existOnly' => true,
        ]);
        if ($studentEservice && empty($this->_studentModel->reference_no)) {
            $this->setErrorMessage('Dear learner as you have applied for change of stream your previous form data has been cleared. So please fill your form correctly again.');
        }
    }

    public function actionPrintForm()
    {
        if ($this->_studentModel->pay_status !== Student::PAY_STATUS_PAID) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 401);
        }
        $subjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
        $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($this->studentId);
        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($this->studentId);
        $studentDocuments = \yii\helpers\ArrayHelper::map(\common\models\StudentDocument::getDocuments($this->studentId), 'type', 'cdn_path');
        $studentFees = \common\models\StudentFee::getStudentFees($this->studentId);
        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($this->studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $studentAddress = \common\models\StudentAddress::getStudentAddress($this->studentId);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($this->studentId);
        return $this->renderAjax('_print-form', [
            'subjects' => $subjects,
            'studentPreviousSubjects' => $studentPreviousSubjects,
            'studentStudyCentes' => $studentStudyCentes,
            'studentExamCentes' => $studentExamCentes,
            'studentDocuments' => $studentDocuments,
            'studentFees' => $studentFees,
            'studentAddress' => $studentAddress,
            'studentTransaction' => $studentTransaction,
        ]);
    }

    public function actionPaymentReceipt($transactionId)
    {
        $transactionId = Yii::$app->security->validateData($transactionId, Yii::$app->params['hashKey']);
        if (!$transactionId) {
            throw new \components\exceptions\AppException('Invalid payment details');
        }

        $paymentDetails = \common\models\Transaction::findById($transactionId, [
            'selectCols' => ['transaction.*', 'student_fee.module', 'student_fee.other_details'],
            'joinStudentFee' => 'leftJoin',
        ]);
        if (!empty($paymentDetails['other_details'])) {
            $otherDetails = json_decode($paymentDetails['other_details'], true);
            
            if (!empty($otherDetails['isFaExam'])) {
                $paymentDetails['isFaExam'] = $otherDetails['isFaExam'];
            }
        }
        if (empty($paymentDetails)) {
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if (!empty($responseMode['mode'])) {
            $paymentDetails['payment_mode'] = \common\models\Transaction::getPaymentModeName($responseMode['mode']);
        } else {
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        return $this->renderPartial('@common/views/receipt/payment-receipt', [
            'paymentDetails' => $paymentDetails,
            'studentModel' => $this->_studentModel,
            'otherDetails' => (!empty($paymentDetails['other_details']))?$otherDetails:''
        ]);
    }

    public function actionFees()
    {
        return $this->render('fees');
    }

    public function actionNotification()
    {
        $comments = \common\models\Notification::getStudentAllOtherComments($this->_studentModel->id);
        return $this->render('notification', [
            'comments' => $comments,
        ]);
    }

    public function actionRegionalCenter()
    {
        $regionalCenters = \common\models\Regional::find()->asArray()->all();
        return $this->render('regional-center', [
            'regionalCenters' => $regionalCenters,
        ]);
    }

    public function actionGenerateReferencNo()
    {
        if (!empty($this->_studentModel->reference_no)) {
            return false;
        }
        $studentModel = Student::findById($this->studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $studentModel->pay_status = 1;
        $studentModel->save(true, ['pay_status']);

        Student::generateReferenceNumber($this->studentId);
        $this->setSuccessMessage('Reference No has been generated successfully.');
        return $this->redirect(['dashboard']);
    }
    
    public function actionFinalSubmitWithReferenceNo()
    {
        if (!empty($this->_studentModel->reference_no)) {
            return false;
        }
        $studentModel = Student::findById($this->studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $studentModel->form_step = Student::FORM_STEP_FINAL_SUBMITTED;
        $studentModel->save(true, ['form_step']);

        Student::generateReferenceNumber($this->studentId);
        $this->setSuccessMessage('Form has been submitted successfully.');
        return $this->redirect(['dashboard']);
    }
    

    public function actionFinalSubmit()
    {
        $studentModel = Student::findById($this->studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $studentModel->form_step = Student::FORM_STEP_FINAL_SUBMITTED;
        $studentModel->save(true, ['form_step']);

        $this->setSuccessMessage('Form has been submitted successfully.');
        return $this->redirect(['dashboard']);
    }

    public function actionFirst()
    {
        return $this->render('first');
    }

    public function actionSecond()
    {
        return $this->render('second');
    }

    public function actionThird()
    {
        return $this->render('third');
    }

    public function actionError()
    {
        return $this->render('error');
    }

    public function actionAdmission()
    {
        return $this->render('admission');
    }

    public function actionExamResults()
    {
        return $this->render('exam-results');
    }

     public function actionSpqem()
    {
        return $this->render('spqem');
    }
    public function actionJail()
    {
        return $this->render('jail');
    }

    public function actionEServices()
    {
        $payStatus = $this->_studentModel->pay_status;
        if ($payStatus == \common\models\Student::PAY_STATUS_UNPAID) {
            throw new \components\exceptions\AppException('You are not allowed to access this url. ', 403);
        }

        $applicationStatus = $this->_studentModel->application_status;
        if ($applicationStatus == \common\models\Student::APPLICATION_STATUS_REJECTED || $applicationStatus == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('You are not allowed to access this url. ', 403);
        }
        $eservices = \common\models\Eservice::getAllEservices();
        return $this->render('e-service', [
            'eservices' => $eservices,
        ]);
    }

    public function actionNotificationDetail()
    {
        return $this->render('notification-detail');
    }

    public function actionNewsList()
    {
        return $this->render('news-list');
    }

    public function actionNewsDetail()
    {
        return $this->render('news-detail');
    }

    public function actionStudyMetrialDownload()
    {
        return $this->render('study-metrial-download');
    }

    public function actionMyDocument()
    {
        return $this->render('my-document');
    }

    public function actionMainHome()
    {
        return $this->render('main-home');
    }

    public function actionSuccess()
    {
        return $this->render('success');
    }

    public function actionThankyou()
    {
        return $this->render('thankyou');
    }

    public function actionThanks()
    {
        return $this->render('thanks');
    }

    public function actionVocalHome()
    {
        return $this->render('vocal-home');
    }

    public function actionProfileList()
    {
        return $this->render('profile-list');
    }

    public function actionHeadquarter()
    {
        return $this->render('headquarter');
    }

    public function actionQueryRelated()
    {
        return $this->render('query-related');
    }

    public function actionFeeRelatedQueries()
    {
        return $this->render('fee-related-queries');
    }

    public function actionFakeWebsiteLists()
    {
        return $this->render('fake-website-lists');
    }

    public function actionTechnicalSupport()
    {
        return $this->render('technical-support');
    }

    public function actionFaqs()
    {
        return $this->render('faqs');
    }

    public function actionVideoGallery()
    {
        $searchModel = new VideoGallerySearch;   
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('video-gallery', [
            'dataProvider' => $dataProvider,
            'model' => $searchModel,
            
        ]);
        
    }
    
    public function actionLabPractical()
    {
        $searchModel = new LabPracticalSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
       
        return $this->render('lab-practical', [
            'dataProvider' => $dataProvider,
            'model' => $searchModel,
        ]);
    }

    public function actionProDetail()
    {
        return $this->render('pro-detail');
    }

    public function actionNewHome()
    {
        return $this->render('new-home');
    }

    public function actionEservicesNew()
    {
        return $this->render('eservices-new');
    }

    public function actionHallTicketV2()
    {
        return $this->renderPartial('hall-ticket-v2');
    }

    public function actionSearchHallticket()
    {
        return $this->render('search-hallticket');
    }

    public function actionAttendance()
    {
        return $this->renderPartial('attendance');
    }

    public function actionRegionalCenters()
    {
        return $this->render('regional-centers');
    }

    public function actionRegistration()
    {
        return $this->render('registration');
    }

    public function actionExamFeeSubmittion()
    {
        return $this->render('exam-fee-submittion');
    }

    public function actionRegistrationWelcome()
    {
        return $this->render('registration-welcome');
    }

    public function actionPaymentHistory()
    {
        $paymentDetails = \common\models\Transaction::getAllSuccessfulTransaction($this->_studentModel->id);
        return $this->render('payment-history', [
            'paymentDetails' => $paymentDetails,
            'studentModel' => $this->_studentModel,
        ]);
    }

    public function actionStudentEservices()
    {
        $payStatus = $this->_studentModel->pay_status;
        if ($payStatus == \common\models\Student::PAY_STATUS_UNPAID) {
            throw new \components\exceptions\AppException('You are not allowed to access this url.', 403);
        }

        $applicationStatus = $this->_studentModel->application_status;
        if ($applicationStatus == \common\models\Student::APPLICATION_STATUS_REJECTED || $applicationStatus == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('You are not allowed to access this url.', 403);
        }
        $studentId = $this->studentId;
        $eservices = \common\models\StudentEservice::getStudentEservices($studentId);
        return $this->render('student-eservices', [
            'eservices' => $eservices,
        ]);
    }
    
    public function actionStudentResultCorrection()
    {
        
        $studentId = $this->studentId;
       
        $corrections = \common\models\StudentResultCorrection::getStudentResultCorrection($studentId);
        //echo "<pre>";
       // print_r($corrections);exit;
        return $this->render('student-result-correction', [
            'corrections' => $corrections,
        ]);
    }
    public function actionViewExamFee($guid, $feeId, $isFaExam = '')
    {
        $feeId = Yii::$app->security->validateData($feeId, Yii::$app->params['hashKey']);
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }
        if ($isFaExam != 1) {
            Student::checkPublicExamEligibilty($studentModel);
        }
//        if ($studentModel->is_exam_fee == Student::EXAM_FEE_BLOCKED) {
//            throw new \components\exceptions\AppException('You are not eligible to pay exam fee');
//        }

        $studentId = $studentModel->id;
//        $result = StudentRecheckSubject::getResult($studentModel->enrollment_no, true, false);
//        if (empty($result['data']) && empty($studentModel->test_enrollment_no)) {
//            throw new \components\exceptions\AppException("No Public Exam Result with RW Case found with enrollment no {$studentModel->enrollment_no}!!");
//        }
        if ($isFaExam == 1) {
            if (!StudentExamSubject::hasExamFaPaymentAccess($studentId)) {
                throw new \components\exceptions\AppException('Oops!! You are not authorised to perform this action');
            }
        } else {
            if (!StudentExamSubject::hasPaymentAccess($studentId)) {
                throw new \components\exceptions\AppException('Oops!! You are not authorised to perform this action');
            }
        }
        $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);

        if (empty($activeExamBlock)) {
            throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
//        $activeExamBlock['academicYearCode'] = 2023;
//        $activeExamBlock['blockCode'] = 12;
        $studentFeeModel = StudentFee::findById($feeId, [
            'studentId' => $studentModel->id,
        ]);
        if (empty($studentFeeModel) || empty($studentFeeModel['other_details'])) {
            throw new \components\exceptions\AppException('No selected subjects not found');
        }
        $otherDetails = \yii\helpers\Json::decode($studentFeeModel['other_details']);
        $examSubjects = $otherDetails['selectedSubjects'];
        if (empty($examSubjects)) {
            return $this->redirect(['pay-exam-fee', 'guid' => $guid, 'isFaExam' => $isFaExam]);
        }
        $fee = StudentFee::getStudentExamFee($feeId);
        return $this->render('partials/exam/_view_exam_fee', [
            'examSubjects' => $examSubjects,
            'studentModel' => $studentModel,
            'fee' => $fee,
            'studentFeeModel' => $studentFeeModel,
            'isFaExam' => $isFaExam
        ]);
    }

    public function actionPayExamFee($guid, $isFaExam = '')
    {
        $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);

        if($isFaExam == 1){
           $activeExamBlock = \common\models\BlockDate::getActiveFAExamBlock(\common\models\Stream::STREAM_1CODE);
        }
        if(empty($activeExamBlock)){
            throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }

        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }
        
        if ($isFaExam != 1) {
            Student::checkPublicExamEligibilty($studentModel);
        }
        
        
//        if ($isFaExam != 1 && $studentModel->is_exam_fee == Student::EXAM_FEE_BLOCKED) {
//            throw new \components\exceptions\AppException('You are not eligible to pay exam fee');
//        }

//        if ($studentModel->is_exam_fee != Student::EXAM_FEE_RW) {
//            throw new \components\exceptions\AppException('You are not eligible to pay exam fee');
//        }
        
        $studentId = $studentModel->id;

//        $result = StudentRecheckSubject::getResult($studentModel->enrollment_no, true, false);
//        if (empty($result['data']) && empty($studentModel->test_enrollment_no)) {
//            throw new \components\exceptions\AppException("No Public Exam Result with RW Case found with enrollment no {$studentModel->enrollment_no}!!");
//        }
        if ($isFaExam == 1) {
            if (!StudentExamSubject::hasExamFaPaymentAccess($studentId)) {
                throw new \components\exceptions\AppException('Oops!! You are not authorised to perform this action');
            }
        } else {
            if (!StudentExamSubject::hasPaymentAccess($studentId)) {
                throw new \components\exceptions\AppException('Oops!! You are not authorised to perform this action');
            }
        }

        $examSubjectParams = [
            'academicYearCode' => $activeExamBlock['academicYearCode'],
            'blockCode' => $activeExamBlock['blockCode'],
            'resultCount' => ModelCache::RETURN_ALL,
        ];

        if ($isFaExam) {
            $examSubjectParams['isFa'] = 1;
            $examSubjectParams['isFormativeFee'] = ModelCache::IS_ACTIVE_YES;
            //$examSubjectParams['isFormativeMarksNull'] = true;
            $examSubjectParams['joinWithStudentSubject'] = 'innerJoin';
        }else{
            $examSubjectParams['isFa'] = 0;
        }

      //  print_r($examSubjectParams);exit;
        $examSubjects = StudentExamSubject::findByStudentId($studentId, $examSubjectParams);
       // print_r($examSubjects);exit;
        $existingLearnerSubjects = [];
        if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $existingLearnerSubjects = ExistingStudent::getValidSubjects($studentModel->enrollment_no);
        }
        $studentSubjectParams = [
            'notResultBlocked' => true,
            'notToc' => true,
        ];
        if ($isFaExam) {
            $studentSubjectParams['isPractical'] = 1;
            $studentSubjectParams['notVocational'] = true;
            $studentSubjectParams['isFormativeFee'] = ModelCache::IS_ACTIVE_YES;
            //$studentSubjectParams['isFormativeMarksNull'] = true;
            
        }
     //   print_r($studentSubjectParams);exit;
        $studentSubjects = StudentSubject::getStudentSubject($studentId, $studentSubjectParams);
       // print_r($studentSubjects);exit;
        $alreadyPassed = [];
        $studentSubjectsResult = StudentSubject::getSubjectResult($studentId, [
            'notResultBlocked' => true,
            'notToc' => true,
            'resultStatus' => StudentSubject::IS_RESULT_PASS,
            'resultCount' => ModelCache::RETURN_ALL,
            'courseCode' => [Course::SECONDARY, Course::SENIOR_SECONDARY]
        ]);
        if(!empty($studentSubjectsResult)){
             $alreadyPassed = array_keys($studentSubjectsResult);
        }
       //print_r($alreadyPassed);exit;
        $examSubjects = \yii\helpers\ArrayHelper::getColumn($examSubjects, 'subject_code');
        $examFeeStatusPaid = StudentFee::checkStudentFeeStatus([
            'studentId' => $studentId,
            'module' => StudentFee::MODULE_EXAM_FEE,
        ]);
        $paidSubjects = [];
        if ($examFeeStatusPaid) {
            foreach ($examSubjects as $key => $examSubject) {
                $paidSubjects[$examSubject] = $studentSubjects[$examSubject];
                unset($studentSubjects[$examSubject]);
            }
        }
        
        $passedPlusApplied = array_merge($alreadyPassed,$examSubjects);
        $passedPlusApplied = array_unique($passedPlusApplied);
        
        $model = new ExamFeeForm;

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $submittedSubjects = $postData['ExamFeeForm']['subject'];
            $selectedSubjects = [];
            foreach ($submittedSubjects as $key => $value) {
                if (!empty($value)) {
                    
                    //check for vocational subjects are only for stream 1 students
                    // $courseGroupSubject = \common\models\CourseGroupSubject::getCode($value);
                    // if($studentModel->stream_code != \common\models\Stream::STREAM_1CODE && in_array($courseGroupSubject, [\common\models\CourseGroup::SEC_VOCATIONAL_GROUP, \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP])){
                    //     throw new \components\exceptions\AppException('Invalid Subjects Selected');
                    // }

                    if (!isset($studentSubjects[$value])) {
                        throw new \components\exceptions\AppException('Please select from registred subjects.');
                    }
                    $selectedSubjects[] = $value;
                }
            }
            
            if (empty($selectedSubjects)) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }
            
            if(!empty($passedPlusApplied)){
                $combinedSubjects = array_merge($passedPlusApplied, $selectedSubjects);
                $combinedSubjects = array_unique($combinedSubjects);
            }
            
            $totalSelectedSubject = count($selectedSubjects);
            if (!empty($combinedSubjects)) {
                $totalSelectedSubject = count($combinedSubjects);
            }
          
            if ($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY) {
                $year = $activeExamBlock['academicYearCode'] - $studentModel->x_passing_year;
                if ($year < Student::YEAR_GAP && $totalSelectedSubject > StudentSubject::MAX_EXAM_SUBJECT_2018) {
                    throw new \components\exceptions\AppException('You can select ' . StudentSubject::MAX_EXAM_SUBJECT_2018 . ' subjects only.');
                }
            }
            $selectedCourseGroups = [];
            $examSubjectGroups = StudentExamSubject::getPublicExamSubjectGroups();
            foreach ($selectedSubjects as $selectedSubject) {
                foreach ($examSubjectGroups as $key => $examSubjectGroup) {
                    if (in_array($selectedSubject, $examSubjectGroup)) {
                        $selectedCourseGroups[$selectedSubject] = $key;
                    }
                }
            }
            if (!empty($selectedCourseGroups)) {
                $duplicate_subjects = [];
                foreach ($selectedCourseGroups as $key => $value) {
                    $duplicate_subjects[$value][] = $key;
                }
                if (!empty($duplicate_subjects)) {
                    $message = '';
                    foreach ($duplicate_subjects as $key => $value) {
                        if (count($value) >= 2) {
                            foreach ($value as $val) {
                                $message .= \common\models\Subject::getName($val) . ', ';
                            }
                            throw new \components\exceptions\AppException($message . '  has exams on same day. You can select only one of them.');
                        }
                    }
                }
            }
            $studentFeeId = StudentFee::calculateExamFee($studentId, [
                'selectedSubjects' => $selectedSubjects,
                'activeExamBlock' => $activeExamBlock,
                'isFaExam' => $isFaExam,
                'excludeLateFee' => ($isFaExam == 1 ? true: false)
            ]);

            return $this->redirect(['view-exam-fee', 'guid' => $guid, 'feeId' => Yii::$app->security->hashData($studentFeeId, Yii::$app->params['hashKey']), 'isFaExam' => $isFaExam]);
        }
       // print_r($studentSubjects);
        //print_r($studentSubjectsResult);exit;
        return $this->render('partials/exam/_exam_fee_form', [
            'model' => $model,
            'examSubjects' => $examSubjects,
            'studentSubjects' => $studentSubjects,
            'studentModel' => $studentModel,
            'existingLearnerSubjects' => $existingLearnerSubjects,
            'examFeeStatusPaid' => $examFeeStatusPaid,
            'paidSubjects' => $paidSubjects,
            'studentSubjectsResult' => $studentSubjectsResult,
            'isFaExam' => $isFaExam
        ]);
    }

    public function actionFinalSubmitExamFee()
    {
        $request = Yii::$app->request;
        if ($request->isPost) {

            $guid = $request->post('guid');
            $feeId = $request->post('feeId');

            $studentModel = Student::findByGuid($guid,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);
            if($studentModel ->is_special_category != Student::SPECIAL_CATEGORY_JAIL){
                throw new AppException("Sorry, You are not allowed for this action.");
            }
            $transactionModel = new Transaction;
            $transactionModel->isNewRecord = true;
            $orderId = $transactionModel->createTransactionId();

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => Transaction::PAYMENT_TYPE_EXEMPTED,
                'student_fees_id' => $feeId,
                'student_id' => $studentModel->id,
                'status' => Transaction::TYPE_STATUS_PAID,
                'amount' => 0.00,
                'admission_type' => $studentModel->admission_type,
                'is_consumed' => Transaction::IS_CONSUMED_YES,
                'status' => Transaction::TYPE_STATUS_PAID,
                'currency' => 'INR',
            ];
            $transactionModel->setAttributes($transactionData);
            if (!$transactionModel->save()) {
                throw new AppException("Sorry, While processing data has been raise error. Please try again.");
            }

            //After Success Payment Perform some action
            Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);

            return $this->redirect(['thanks']);
        }
    }
   
    public function actionViewRecheckFee($guid, $feeId)
    {
//        throw new \components\exceptions\AppException('Recheck/Re-evaluation process is Now Closed');
        $feeId = Yii::$app->security->validateData($feeId, Yii::$app->params['hashKey']);
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $result = \common\models\StudentSubjectRecheck::getResult($studentModel->enrollment_no, false, true);
        if (empty($result['data'])) {
            throw new \components\exceptions\AppException("No exam result found with enrollment no {$studentModel->enrollment_no}!!");
        }

        $studentId = $studentModel->id;

        $studentFeeModel = StudentFee::findById($feeId);
        if (empty($studentFeeModel) || empty($studentFeeModel['other_details'])) {
            throw new \components\exceptions\AppException('Oops!! something went wrong while calculating fee.');
        }

        $recheckSubjects = \yii\helpers\Json::decode($studentFeeModel['other_details']);
        if (empty($recheckSubjects)) {
            return $this->redirect(['pay-recheck-fee', 'guid' => $guid]);
        }

        $subjectList = [];
        foreach ($recheckSubjects['submittedSubjects'] as $subjectCode => $type) {
            $subjectList[$type][] = Subject::getName($subjectCode) . '(' . $subjectCode . ')';
        }

        return $this->render('recheck/_view_recheck_fee', [
            'subjectList' => $subjectList,
            'studentModel' => $studentModel,
            'studentFeeModel' => $studentFeeModel,
            'feeId' => $studentFeeModel['id'],
        ]);
    }

    public function actionPayRecheckFee($guid)
    {
//        throw new \components\exceptions\AppException('Recheck/Re-evaluation process is Now Closed');
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $studentId = $studentModel->id;

        $streamCode = \common\models\Stream::STREAM_1CODE;
        if ($studentModel->course_code == \common\models\Course::SECONDARY) {
            $streamCode = \common\models\Stream::STREAM_3CODE;
        } else {
            $streamCode = \common\models\Stream::STREAM_4CODE;
        }

        $result = \common\models\StudentSubjectRecheck::getResult($studentModel->enrollment_no, false, true);
        if (empty($result['data'])) {
            throw new \components\exceptions\AppException("No exam result found with enrollment no {$studentModel->enrollment_no}!!");
        }

        /** Process Start 
         * To open recheck/re-val for 15 days after result declared  
        **/
        $resultDeclaredDate = date_create($result['data']['result_date']);
        $currentDate = date_create(date('Y-m-d'));

        //Check for result declared or not
        if($currentDate < $resultDeclaredDate || empty($result['data']['result_date'])){
            throw new \components\exceptions\AppException("Recheck/Re-val Is Not Opened Yet");
        }

        $dateDiff = date_diff($currentDate,$resultDeclaredDate);
        $days = $dateDiff->format("%a");

        if ($days > \common\models\StudentSubjectRecheck::RECHECK_REVAL_OPEN_DAYS) {
            throw new \components\exceptions\AppException("Recheck/Re-val Is Closed Now");
        }

        //logic to restrict paying recheck/re-val for public exams exam from here
//        $data = substr($result['data']['account_sub_head'], -4, 3);
//        if($data == StudentSubjectRecheck::APRIL || $data == StudentSubjectRecheck::OCTOBER){
//            throw new \components\exceptions\AppException("InValid Data");
//        }
        /** Process End 
         * to open recheck/re-val for 15 days after result declared  
        **/

        if (empty($result['data']['year'])) {
            throw new \components\exceptions\AppException("Year not found in result data !!");
        }

        if (empty($result['data']['account_sub_head'])) {
            throw new \components\exceptions\AppException("Sub Head not found in result data !!");
        }

        $studentFeeModel = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => AcademicYear::getActiveAcademicYearCode($streamCode),
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'accountSubHead' => $result['data']['account_sub_head'],
            'payStatus' => StudentFee::STATUS_UNPAID,
        ]);
        $recheckSubjects = [];
        if (!empty($studentFeeModel) && !empty($studentFeeModel['other_details'])) {
            $submittedSubjects = \yii\helpers\Json::decode($studentFeeModel['other_details']);
            if (!empty($submittedSubjects['submittedSubjects'])) {
                foreach ($submittedSubjects['submittedSubjects'] as $subjectCode => $type) {
                    $recheckSubjects[$subjectCode] = $type;
                }
            }
        }

        $paidFeeModels = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => AcademicYear::getActiveAcademicYearCode($streamCode),
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'accountSubHead' => $result['data']['account_sub_head'],
            'payStatus' => StudentFee::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);

        $paidSubjects = [];
        if (!empty($paidFeeModels)) {
            foreach ($paidFeeModels as $key => $paidFeeModel) {
                $submittedSubjects = \yii\helpers\Json::decode($paidFeeModel['other_details']);
                if (!empty($submittedSubjects['submittedSubjects'])) {
                    foreach ($submittedSubjects['submittedSubjects'] as $subjectCode => $type) {
                        $paidSubjects[] = $subjectCode;
                    }
                }
            }
        }

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $submittedSubjects = !empty($postData['type']) ? $postData['type'] : [];
            if (empty($submittedSubjects)) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }

            $studentFeeId = StudentFee::calculateOnDemandRecheckFee($studentId, [
                'accountSubHead' => $result['data']['account_sub_head'],
                'examYear' => $result['data']['year'],
                'submittedSubjects' => $submittedSubjects,
            ]);

            return $this->redirect(['view-recheck-fee', 'guid' => $guid, 'feeId' => Yii::$app->security->hashData($studentFeeId, Yii::$app->params['hashKey'])]);
        }
        return $this->render('recheck/_recheck_fee_form', [
            'recheckSubjects' => $recheckSubjects,
            'studentModel' => $studentModel,
            'result' => $result['data'],
            'paidSubjects' => $paidSubjects,
        ]);
    }

    public function actionViewPublicExamRecheck($guid, $feeId)
    {
        // throw new \components\exceptions\AppException('Recheck/Re-evaluation of public exam is now closed!!');
        $feeId = Yii::$app->security->validateData($feeId, Yii::$app->params['hashKey']);
        if (empty($feeId)) {
            throw new \components\exceptions\AppException('Oops something went wrong while calculating the public exam recheck/re-evaluation fee');
        }

        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $result = StudentSubjectRecheck::getResult($studentModel->enrollment_no, true, false);
        if (empty($result['data'])) {
            throw new \components\exceptions\AppException("No public exam result found with enrollment no {$studentModel->enrollment_no}!!");
        }
        if (empty($result['data']['account_sub_head'])) {
            throw new \components\exceptions\AppException("Account Sub Head is missing in the result enrollment no {$studentModel->enrollment_no}!!");
        }

        $accountSubHead = $result['data']['account_sub_head'];
        //print_r($accountSubHead);exit;
        $isAccountHeadExist = \common\models\AccountHead::findByCode($accountSubHead, [
            'existOnly' => true,
        ]);
        if (!$isAccountHeadExist) {
            throw new \components\exceptions\AppException("Invalid account head/subhead");
        }

        $studentId = $studentModel->id;
        $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        if (empty($blockCode) || empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops!! no active public exam block or academic year found");
        }

        $studentFeeModel = StudentFee::findById($feeId);
        if (empty($studentFeeModel) || empty($studentFeeModel['other_details'])) {
            throw new \components\exceptions\AppException('Oops!! something went wrong while calculating fee.');
        }

        $recheckSubjects = \yii\helpers\Json::decode($studentFeeModel['other_details']);
        if (empty($recheckSubjects)) {
            return $this->redirect(['pay-public-exam-recheck', 'guid' => $guid]);
        }

        $subjectList = [];
        foreach ($recheckSubjects['submittedSubjects'] as $subjectCode => $type) {
            $subjectList[$type][] = Subject::getName($subjectCode) . '(' . $subjectCode . ')';
        }

        return $this->render('recheck/_view_recheck_fee', [
            'subjectList' => $subjectList,
            'studentModel' => $studentModel,
            'studentFeeModel' => $studentFeeModel,
            'feeId' => $feeId,
            'type' => Student::PE_RECHECK_REGISRTATION,
        ]);
    }

    public function actionPayPublicExamRecheck($guid)
    {
        //throw new \components\exceptions\AppException('Recheck/Re-evaluation of public exam is now closed!!');
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $studentId = $studentModel->id;
        $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        if (empty($blockCode) || empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops!! no active public exam block or academic year found");
        }

        $result = StudentSubjectRecheck::getResult($studentModel->enrollment_no, true, false);
        if (empty($result['data'])) {
            throw new \components\exceptions\AppException("No public exam result found with enrollment no {$studentModel->enrollment_no}!!");
        }

        /** Process Start 
         * To open recheck/re-val for 15 days after result declared  
        **/
        $resultDeclaredDate = date_create($result['data']['result_date']);
        $currentDate = date_create(date('Y-m-d'));

        //Check for result declared or not
        if($currentDate < $resultDeclaredDate || empty($result['data']['result_date'])){
            throw new \components\exceptions\AppException("Recheck/Re-val Is Not Opened Yet");
        }

        //logic to restrict paying recheck/re-val for on-demand exam from here
//        $data = substr($result['data']['account_sub_head'], -4, 3);
//        if($data != StudentSubjectRecheck::APRIL || $data != StudentSubjectRecheck::OCTOBER){
//            throw new \components\exceptions\AppException("InValid Data");
//        }

        $dateDiff = date_diff($currentDate,$resultDeclaredDate);
        $days = $dateDiff->format("%a");

        if ($days > \common\models\StudentSubjectRecheck::RECHECK_REVAL_OPEN_DAYS) {
            throw new \components\exceptions\AppException("Recheck/Re-val Is Closed Now");
        }
        /** Process End
         * to open recheck/re-val for 15 days after result declared  
        **/

        $studentFeeModel = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => $academicYearCode,
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'accountSubHead' => $result['data']['account_sub_head'],
            'payStatus' => StudentFee::STATUS_UNPAID,
        ]);
        $recheckSubjects = [];
        if (!empty($studentFeeModel) && !empty($studentFeeModel['other_details'])) {
            $submittedSubjects = \yii\helpers\Json::decode($studentFeeModel['other_details']);
            if (!empty($submittedSubjects['submittedSubjects'])) {
                foreach ($submittedSubjects['submittedSubjects'] as $subjectCode => $type) {
                    $recheckSubjects[$subjectCode] = $type;
                }
            }
        }

        $paidFeeModels = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => $academicYearCode,
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'accountSubHead' => $result['data']['account_sub_head'],
            'payStatus' => StudentFee::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);

        $paidSubjects = [];
        if (!empty($paidFeeModels)) {
            foreach ($paidFeeModels as $key => $paidFeeModel) {
                $submittedSubjects = \yii\helpers\Json::decode($paidFeeModel['other_details']);
                if (!empty($submittedSubjects['submittedSubjects'])) {
                    foreach ($submittedSubjects['submittedSubjects'] as $subjectCode => $type) {
                        $paidSubjects[] = $subjectCode;
                    }
                }
            }
        }

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $submittedSubjects = !empty($postData['type']) ? $postData['type'] : [];
            if (empty($submittedSubjects)) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }

            $studentFeeId = StudentFee::calculatePublicExamRecheckFee($studentId, [
                'accountSubHead' => $result['data']['account_sub_head'],
                'examYear' => $result['data']['year'],
                'submittedSubjects' => $submittedSubjects,
            ]);

            return $this->redirect(['view-public-exam-recheck', 'guid' => $guid, 'feeId' => Yii::$app->security->hashData($studentFeeId, Yii::$app->params['hashKey'])]);
        }
        return $this->render('recheck/_recheck_fee_form', [
            'recheckSubjects' => $recheckSubjects,
            'paidSubjects' => $paidSubjects,
            'studentModel' => $studentModel,
            'result' => $result['data'],
            'type' => Student::PE_RECHECK_REGISRTATION,
        ]);
    }

    public function actionResetRecheck()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request !!');
        }
        $postData = Yii::$app->request->post();
        if (empty($postData['guid'])) {
            throw new \components\exceptions\AppException('guid can\'t be empty !!');
        }
        $studentModel = Student::findByGuid($postData['guid']);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found !!');
        }
        $studentId = $studentModel['id'];
        $streamCode = \common\models\Stream::STREAM_1CODE;
        if ($studentModel['course_code'] == \common\models\Course::SECONDARY) {
            $streamCode = \common\models\Stream::STREAM_3CODE;
        } else {
            $streamCode = \common\models\Stream::STREAM_4CODE;
        }

        $studentFeeModels = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => AcademicYear::getActiveAcademicYearCode($streamCode),
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (!empty($studentFeeModels)) {
            foreach ($studentFeeModels as $key => $studentFeeModel) {
                $studentFeeModel->other_details = null;
                $studentFeeModel->total_fee = 0;
                $studentFeeModel->save(true, ['other_details', 'total_fee']);
            }
        }

        return \components\Helper::outputJsonResponse([
            'status' => 1,
        ]);
    }

    public function actionResetPublicExamRecheck($guid)
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request !!');
        }
        $postData = Yii::$app->request->get();
        if (empty($postData['guid'])) {
            throw new \components\exceptions\AppException('guid can\'t be empty !!');
        }
        $studentModel = Student::findByGuid($postData['guid']);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found !!');
        }
        $studentId = $studentModel['id'];
        $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        if (empty($blockCode) || empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops!! no active public exam block or academic year found");
        }

        $studentFeeModels = StudentFee::findByStudentId($studentId, [
            'academicYearCode' => $academicYearCode,
            'module' => StudentFee::MODULE_RECHECK_FEE,
            'accountHead' => \common\models\AccountHead::TYPE_RESULT,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (!empty($studentFeeModels)) {
            foreach ($studentFeeModels as $key => $studentFeeModel) {
                $studentFeeModel->other_details = null;
                $studentFeeModel->total_fee = 0;
                $studentFeeModel->save(true, ['other_details', 'total_fee']);
            }
        }
        return \components\Helper::outputJsonResponse([
            'status' => 1,
        ]);
    }

    public function actionViewTmaFee($guid, $feeId)
    {
        // $activeTmaFee = \common\models\BlockDate::getActiveTmaFee(\common\models\Stream::STREAM_1CODE);
        // if (!$activeTmaFee) {
        //     throw new \components\exceptions\AppException('TMA Fee has been closed !!');
        // }

        $feeId = Yii::$app->security->validateData($feeId, Yii::$app->params['hashKey']);

        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $studentId = $studentModel->id;

        if (!Student::isTmaEligible($studentId)) {
            throw new \components\exceptions\AppException("You are not allowed to pay TMA fee.");
        }

        $studentFeeModel = StudentFee::findById($feeId, [
            'studentId' => $studentModel->id,
        ]);
        if (empty($studentFeeModel) || empty($studentFeeModel['other_details'])) {
            throw new \components\exceptions\AppException('No selected subjects not found');
        }
        $otherDetails = \yii\helpers\Json::decode($studentFeeModel['other_details']);
        $tmaSubjects = $otherDetails['selectedSubjects'];

        if (empty($tmaSubjects)) {
            return $this->redirect(['pay-tma-fee', 'guid' => $guid]);
        }

        $fee = StudentFee::getStudentTmaFee($feeId);
        return $this->render('tma/_view_tma_fee', [
            'tmaSubjects' => $tmaSubjects,
            'studentModel' => $studentModel,
            'fee' => $fee,
            'studentFeeModel' => $studentFeeModel,
        ]);
    }

    public function actionPayTmaFee($guid)
    {
        // $activeTmaFee = \common\models\BlockDate::getActiveTmaFee(\common\models\Stream::STREAM_1CODE);
        // if (!$activeTmaFee) {
        //     throw new \components\exceptions\AppException('TMA Fee has been closed !!');
        // }
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $studentId = $studentModel->id;

        if (!Student::isTmaEligible($studentId)) {
            throw new \components\exceptions\AppException("You are not allowed to pay TMA fee.");
        }

        $tmaFeeStatusPaid = StudentFee::checkStudentFeeStatus([
            'studentId' => $studentId,
            'module' => StudentFee::MODULE_TMA_FEE,
        ]);
        $tmaSubjects = [];
        if ($tmaFeeStatusPaid) {
            $tmaSubjects = \common\models\StudentSubject::findByStudentId($studentId, [
                'isTma' => StudentSubject::IS_TMA_YES,
                'resultCount' => ModelCache::RETURN_ALL,
                
            ]);
            $tmaSubjects = \yii\helpers\ArrayHelper::getColumn($tmaSubjects, 'subject_code');
        }

        $studentSubjects = \common\models\StudentSubject::findByStudentId($studentId, [
            'selectCols' => [
                'student_subject.*',
                'subject.name',
            ],
            'joinWithSubject' => 'innerJoin',
            'isTma' => StudentSubject::IS_TMA_NO,
            'notToc' => true,
            'isVocational' => Subject::IS_VOCATIONAL_NO,
            'inTmaReceived' => [StudentSubject::TMA_NOT_RECEIVE, null],
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        
        if(empty($studentSubjects)){
            throw new \components\exceptions\AppException('Not Allowed To Pay Tma Late Fee.');
        }

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if (empty($postData['TmaFeeForm'])) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }

            if (empty($postData['TmaFeeForm']['declaration'])) {
                throw new \components\exceptions\AppException('Please select declaration check box');
            }

            $selectedSubjects = $postData['TmaFeeForm']['subject'];
            if (empty($selectedSubjects)) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }
            $studentFeeId = StudentFee::calculateTmaFee($studentId, [
                'studentId' => $studentId,
                'selectedSubjects' => $selectedSubjects,
            ]);

            return $this->redirect(['view-tma-fee', 'guid' => $guid, 'feeId' => Yii::$app->security->hashData($studentFeeId, Yii::$app->params['hashKey'])]);
        }
        return $this->render('tma/_tma_fee_form', [
            'tmaSubjects' => $tmaSubjects,
            'studentModel' => $studentModel,
            'studentSubjects' => $studentSubjects,
        ]);
    }

    public function actionViewPcpDetail()
    {
        //$model = \common\models\PcpBatchStudent::findByStudentId(565601, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $model = \common\models\PcpBatchStudent::findByStudentId($this->studentId, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

        return $this->render('pcp-detail', [
            'pcpModel' => $model,
        ]);
    }

    public function actionCheckEserviceStatus()
    {
        $model = new \frontend\models\CheckStatus();
        $studentEservices = '';
        $msgtext = '';
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate() &&
            $model->validateForm()) {

            $params = [];
            $studentData = [];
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

            $studentEservices = \common\models\StudentEservice::findByStudentId($studentModel['id'], [
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

            $msgtext = 'No Data found';

        }
        return $this->render('check-eservice-status', [
            'model' => $model,
            'studentEservices' => $studentEservices,
            'msgtext' => $msgtext,
        ]);
    }

    public function actionPrintEserviceReceipt($guid)
    {
        $paymentDetails = \common\models\StudentEservice::getTransactionDetails($guid);
        return $this->renderPartial('eservice-print-receipt', ['paymentDetails' => $paymentDetails]);
    }

    public function actionOdeConsent()
    {
        if (date('Y-m-d H:i:s') > Student::ODE_CONSENT_END_DATE) {
            throw new \components\exceptions\AppException('Consent for On Demand Exam (Theory) is closed !!');
        }

        $studentModel = Student::findByGuid($this->_studentModel->guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($studentModel->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);

        if (empty($studentExamSubjects)) {
            throw new \components\exceptions\AppException("You are not allowed to give ODE consent.");
        }
        $examCentreCode = null;
        foreach ($studentExamSubjects as $studentExamSubject) {
            if (!empty($studentExamSubject->regional_centre_code)) {
                $examCentreCode = $studentExamSubject->regional_centre_code;
                break;
            }
        }

        $model = new \frontend\models\OdeConsentForm;
        $model->regional_centre_code = $examCentreCode;

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->load($postData);
            $model->score_sheet = UploadedFile::getInstance($model, 'score_sheet');
            $model->student_id = $studentModel->id;

            if ($model->is_nta == \frontend\models\OdeConsentForm::IS_NTA_YES && empty($model->score_sheet)) {
                throw new \components\exceptions\AppException('Please upload your NEET/JEE score sheet.');
            }

            if (empty($postData['OdeForm']['subject'])) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }

            if (empty($model->regional_centre_code)) {
                throw new \components\exceptions\AppException('Please select one exam centre');
            }
            if (empty($postData['OdeForm']['declaration'])) {
                throw new \components\exceptions\AppException('Please select declaration check box');
            }

            $selectedSubjects = $postData['OdeForm']['subject'];
            if (empty($selectedSubjects)) {
                throw new \components\exceptions\AppException('Please select atleast one subject.');
            }

            foreach ($studentExamSubjects as $studentExamSubject) {
                if (in_array($studentExamSubject->subject_code, $selectedSubjects)) {
                    $studentExamSubject->is_consent = \common\models\StudentExamSubjectApril20::IS_CONSENT_YES;
                    $studentExamSubject->regional_centre_code = $model->regional_centre_code;
                } else {
                    $studentExamSubject->is_consent = \common\models\StudentExamSubjectApril20::IS_CONSENT_NO;
                    $studentExamSubject->regional_centre_code = null;
                }

                if ($studentExamSubject->save(true, ['is_consent', 'regional_centre_code'])) {
                    $model->save();
                }
            }

            $this->setSuccessMessage('Your consent for the subjects have been saved successfully');

            return $this->redirect(['dashboard']);
        }

        return $this->render('ode/_consent_form', [
            'studentExamSubjects' => $studentExamSubjects,
            'studentModel' => $studentModel,
            'examCentreCode' => $examCentreCode,
            'model' => $model,
        ]);
    }

    public function actionOdeConsentInstructions()
    {
        $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($this->_studentModel->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        $isConsent = false;
        foreach ($studentExamSubjects as $studentExamSubject) {
            if (!empty($studentExamSubject->is_consent)) {
                $isConsent = true;
                break;
            }
        }

        return $this->render('ode/_instructions', [
            'isConsent' => $isConsent,
        ]);
    }

    public function actionPaymentScheduler($transactionId)
    {
        $transactionId = Yii::$app->security->validateData($transactionId, Yii::$app->params['hashKey']);
        if (!$transactionId) {
            throw new \components\exceptions\AppException('Invalid payment details');
        }

        $transactionModel = Transaction::findById($transactionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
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
        } catch (\Exception$ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

    }

    public function actionReceiveResponse()
    {
        $model = new \frontend\models\ResponseForm;
        $model->getStudent();

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Your Response Send successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['home/dashboard']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        $html = $this->renderPartial('receive-response', ['model' => $model]);

        return \components\Helper::outputJsonResponse([
            'status' => 1,
            'html' => $html,
        ]);

    }

    public function actionPushBleapData()
    {
        if (!in_array(Yii::$app->student->identity->course_code, [\common\models\Course::SECONDARY, \common\models\Course::SENIOR_SECONDARY])) {
            throw new \components\exceptions\AppException('Invalid course');
        }
        // Yii::$app->bleapApi->registerStudent(Yii::$app->student->id);
        return $this->redirect(['home/dashboard']);
    }

    public function actionPayVirtualRegistrationFee()
    {
        $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);

        if (empty($activeExamBlock)) {
            // throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
        $studentModel = Student::findById(Yii::$app->student->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        if ($studentModel->pay_status == Student::PAY_STATUS_UNPAID) {
            throw new \components\exceptions\AppException('Only paid student can register on Virtual NIOS');
        }

        if (empty($studentModel->reference_no)) {
            throw new \components\exceptions\AppException('Student reference no can not be empty');
        }

        if ($studentModel->vos_pay_status == Student::VOS_PAY_STATUS_PAID) {
            throw new \components\exceptions\AppException('Fee is already paid');
        }

        $studentId = $studentModel->id;

        $model = new ExamFeeForm;

        $feeId = StudentFee::calculateVirutalRegistrationFee($studentId, []);

        return $this->render('virtual/_registration_form', [
            'model' => $model,
            'studentModel' => $studentModel,
            'feeId' => $feeId,
        ]);
    }

    public function actionTmaMarks($studentId, $subjectCode)
    {
        $model = $this->findByStudentSubjectModel($studentId, $subjectCode);
        $mediaId = $model->tma_media_id;
        if(empty($mediaId)){
            throw new \components\exceptions\AppException("Oops! Tma Not Uploaded By Student.");
        }
        
        return $this->render('tma-marks', ['model' => $model]);
        
    }

    private function findByStudentSubjectModel($studentId, $subjectCode)
    {
        $model = \common\models\StudentSubject::findByStudentId($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'subjectCode' => $subjectCode,
                    
        ]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student subject doesn't exist or deleted.");
        }
        return $model;
    }

    public function actionDigitalLibrary()
    {
        return $this->render('digital-library');
    }

    public function actionDashboardNotifications() {
        $searchModel = new \common\models\search\DashboardNotificationSearch();
        $searchModel->studentLogin = true;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('dashboard-notification/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionDashboardNotificationDetail($guid) {
        $model = \common\models\DashboardNotification::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($model)) {
            throw new \components\exceptions\AppException('Oops!! No record found');
        }
        $referenceType = \common\models\DashboardNotification::TYPE_STUDENT;
        $referenceId = Yii::$app->student->id;
        $exists = \common\models\DashboardNotificationLog::find()->where(['notification_id' => $model->id, 'reference_type' => $referenceType, 'reference_id' => $referenceId])->exists();
        if (!$exists) {
            $dashboardNotificationLogModel = new \common\models\DashboardNotificationLog();
            $dashboardNotificationLogModel->notification_id = $model->id;
            $dashboardNotificationLogModel->reference_type = $referenceType;
            $dashboardNotificationLogModel->reference_id = $referenceId;
            $dashboardNotificationLogModel->is_viewed = 1;
            $dashboardNotificationLogModel->save();
        }

        return $this->render('dashboard-notification/view', [
            'model' => $model
        ]);
    }
    public function actionCheckStudent()
    {
        throw new \components\exceptions\AppException('Oops!! URL IS CLOSED');
        $model = new \frontend\models\CheckStudent();

        if ($model->load(Yii::$app->request->queryParams) && $model->validateForm() && $model->validate()) {

            $params = [
                'resultCount' => ModelCache::RETURN_ALL
            ];
            $studentData = [];
            $params['isDeleted'] = 0;

            $records = [];
            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;
            $recordCountAll = $model->searchStudent($recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset; 
            $params['limit'] = $pages->limit;
            //$params['printQ'] = 1;
            $records = $model->searchStudent($params);

            // echo "<pre>";
            // print_r($records);
            // die;

            return $this->render('partials/_student-data', [
                        'records' => $records,
                        'pages' => $pages
            ]);
        }
        return $this->render('check-student', [
                    'model' => $model
        ]);
    }

    public function actionCreateAbcAparId($guid)
    {
        $model = new \frontend\models\CreateAbcAparIdForm();
        $studentModel = Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if (empty($studentModel)) {
            throw new AppException('Oops! not a valid student id');
        }

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $model->load($postParams);
            if ($model->validate()) {
                // echo '<pre>'; print_r($studentModel);die;
                $params = ['studentModel' => $studentModel];
                $abcApiObj = new AbcApi($params);
                $abcApiObj->studentModel = $studentModel;
                
                // $abcApiObj->init($params);
                if ($abcApiObj->createABCIDByAadhaar($postParams)) {
                    // die('sss');
                    $this->setSuccessMessage('ABC APAR ID created successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['home/dashboard']));
                } else {
                    // die('1ss');
                    $this->setErrorMessage('Some error occurred while creating ABC/APAR Id: '. $abcApiObj->error);
                }
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        } else {
            $model->aadhaar_name = $studentModel->name;
            $model->aadhaar_number = $studentModel->aadhaar_number;
            $model->dob = date('d-m-Y', strtotime($studentModel->date_of_birth));
            $model->gender = ($studentModel->gender == 'male' ? 'M' : 'F');
            // $model->mobile = $studentModel->mobile_no; // auto-fill stopped as per request on 28-07-2024
        }

        return $this->render('create-abc-apar-id', [
            'model' => $model
        ]);
    }

}
