<?php

namespace frontend\controllers;

use Yii;
use common\models\Eservice;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;
use common\models\caching\ModelCache;
use common\models\StudentEservice;
use common\models\Student;
use common\models\OtpLogs;
use common\models\Course;
use components\Security;

/**
 * Description of EServiceControoler
 *
 * @author Anshita
 */
class EserviceController extends AppController
{

    private $studentId = NULL;
    private $_studentModel = NULL;
    public $attempts = 5; // allowed 5 attempts
    public $counter;

    public function beforeAction($action)
    {

        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == 0 && !in_array($action->id, ['add-subject', 'duplicate-document', 'get-address', 'eservice-payment-receipt', 'update-details','other-details-change', 'photograph-change', 'update-dob', 'change-fees', 'change-study-center', 
            'get-study-center', 'change-subject', 'add-toc', 'duplicate-id-card', 'change-address'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }

    public function actionAddSubject($guid)
    {
        
       $streamCode = Yii::$app->student->identity->stream_code;
//        if ($streamCode == \common\models\Stream::STREAM_2CODE) {
//            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
//        }
       
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::ADD_SUBJECT]);
        
        $model = new \common\models\Eservice;
        
        $subjectParams = [
            'orderBy' => ['student_subject.subject_code' => SORT_ASC],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'notToc' => 1,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ];
        $registeredSubjects = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectParams);
        $studentSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId, ['notToc' => true]);
        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
        $tocSubjects = [];
        if ($previousSubjects !== NULL) {
            foreach ($previousSubjects as $value) {
                $tocSubjects[$value['subject_code']] = $value['subject_name']. '-'. $value['subject_code'];
            }
        }
        $subjectsCount = \common\models\StudentSubject::getStudentSubjectByCourseGroup($this->studentId);
        $courseGroupModel = \common\models\CourseGroup::getCourseGroupByCourse(Yii::$app->student->identity->course_code);
        $courseGroups = array();
        foreach($courseGroupModel as $key => $val){
            $k = 0;
            if(isset($subjectsCount[$val['id']])){
                $k = $subjectsCount[$val['id']];
            }
            $courseGroups[$val['id']] = $courseGroupModel[$key]['max_limit'] - $k;
        }
        $newSubjectCount = 0;
        //$tocSubjectsCount = count($previousSubjects);
        $existingSubjectsCount = count($studentSubjects);
        $pendingAddRequests = \common\models\StudentEservice::checkPendingRequests(Yii::$app->student->identity->id, Eservice::ADD_SUBJECT);
        $pendingTOCRequests = \common\models\StudentEservice::checkPendingRequests(Yii::$app->student->identity->id, Eservice::ADD_TOC);
        $pendingRequestsCount = $pendingAddRequests + $pendingTOCRequests;
        // Check Total Subjects Validation
        if (!$this->_checkMaximumSubjectValidation($existingSubjectsCount, $pendingRequestsCount)) {
            throw new \components\exceptions\AppException('Not Eligible to add more subjects');
        }
        $temp = array();
        $noOfUnits = 1;
        if (Yii::$app->request->isPost) {
            
            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){
            
                $postParams = Yii::$app->request->post();
                $subject_code = $postParams['subject'];
                $eserviceId = Eservice::ADD_SUBJECT;
                if (empty($postParams['paymentMethod'])) {
                    $this->setErrorMessage('Before payment please select a payment method.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-subject?guid='.$guid]));
                }
                
                if (empty($postParams['subject'])) {
                    $this->setErrorMessage('Please Subject atleast one subject');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-subject?guid='.$guid]));
                }

                $courseGroupCode = \common\models\CourseGroupSubject::getCode($subject_code);
                
                //check for vocational subjects are only for stream 1 students
                if($this->_studentModel['stream_code'] != \common\models\Stream::STREAM_1CODE && in_array($courseGroupCode, [\common\models\CourseGroup::SEC_VOCATIONAL_GROUP, \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP])){
                    throw new \components\exceptions\AppException('Invalid Subjects Selected');
                }
                
                if( Yii::$app->student->identity->stream_code == \common\models\Stream::STREAM_1CODE){
                    $maxLimit = $courseGroups[$courseGroupCode];
                    // Checking Maximum Limit of the Group
                    if($maxLimit == 0){
                        $this->setErrorMessage("Already taken maximum subjects of the Course Group");
                        return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-subject?guid='.$guid]));
                    }
                }
                    
                
                if(isset($alreadyRegisteredSubjects[$subject_code])){
                    $this->setErrorMessage('You have aleady registered for this subject');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-subject?guid='.$guid]));
                }
                
    //            if(isset($previousSubjects[$subject_code])){
    //                $this->setErrorMessage('You have aleady taken TOC for this subject');
    //                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-subject?guid='.$guid]));
    //            }
                
                // $noOfUnits = 1; // commented as moved above

                $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);
                $subjects = \common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id, [
                            'notToc' => 1
                ]);
                // Extra fees in case of Part Admission or Stream 2
    //            if(!empty($subjects) && count($subjects) <= \common\models\StudentSubject::PART_ADMISSION_SUBJACT
    //                    && in_array(Yii::$app->student->identity->stream_code, [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE])){
    //                $total_fees = 0;
    //                foreach($eserviceFees as $key => $val){
    //                    if($key == 'eservice_fee'){
    //                        $eserviceFees[$key]['unitRate'] = $eserviceFees[$key]['unitRate'] + 400;
    //                        $eserviceFees[$key]['totalFee'] = $eserviceFees[$key]['unitRate'] * $eserviceFees[$key]['noOfUnits'];
    //                    }
    //                    $total_fees = $total_fees + $eserviceFees[$key]['totalFee'];
    //                    $eserviceFees['totalFees'] = $total_fees;
    //                }
    //            }

                // Save Student Fee & Student Fee Detail
                $feesData = array();
                $feesData['totalFees'] = $eserviceFees['totalFees'];
                $feesData[\common\models\FeeDetail::ADD_SUBJECT] = $eserviceFees['eservice_fee'];
                // Saving in EserviceDetails in Session
                $params = [];
                $temp = array();
                $temp['eservice_id'] = $eserviceId;
                $temp['student_id'] = Yii::$app->student->identity->id;
                $temp['updated_details'] = $subject_code;

                // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                // to sent the converted payment amount in INR
                if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                    $this->addInParams($params,['inr' => 1]);
                    // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                }

                $studentEservices[] = $temp;
                $feesData['otherDetails'] = json_encode($studentEservices);
                $feesData['eserviceId'] = $eserviceId;
                $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                $params['student_fee_id'] = $studentFeeId;
                $params['no_of_units'] = $noOfUnits;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $eserviceFees['totalFees'];
                if (!Yii::$app->session->getIsActive()) {
                    Yii::$app->session->open();
                }
                Yii::$app->session['eserviceParams'] = $params;
                Yii::$app->session->close();
                if ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                    $this->redirect('/payment/icici/eservice');
                } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                    $this->redirect('/payment/sab-paisa/eservice');
                } else {
                    $this->redirect('/payment/payu/eservice');
                }
            }
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('add-subject', [
                    'previousSubjects' => $previousSubjects,
                    'tocSubjects' => $tocSubjects,
                    'subjects' => $studentSubjects,
                    'registeredSubjects' => $registeredSubjects,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    private  function _checkMaximumSubjectValidation($mainSubjectsCount, $pendingRequestsCount) {
        $courseCode = Yii::$app->student->identity->course_code;
        $previous_qualification_status = Yii::$app->student->identity->previous_qualification_status;
        if ((in_array(Yii::$app->student->identity->previous_qualification_id , array(\common\models\ListType::PREV_QUAL_X,\common\models\ListType::PREV_QUAL_XII,\common\models\ListType::PREV_QUAL_MORE_XII  )) && $courseCode == \common\models\Course::SECONDARY && $previous_qualification_status == \common\models\Student::PREVIOS_QUAL_STATUS_PASS)
            || (in_array(Yii::$app->student->identity->previous_qualification_id, array(\common\models\ListType::PREV_QUAL_XII,\common\models\ListType::PREV_QUAL_MORE_XII))&& $courseCode == \common\models\Course::SENIOR_SECONDARY && $previous_qualification_status == \common\models\Student::PREVIOS_QUAL_STATUS_PASS)
        ) {
            $courseMaxSubjects = \common\models\Course::getCoursePartAdmissionMaxSubjects($courseCode);
        } else if(Yii::$app->student->identity->part_admission == \common\models\ListType::PART_ADMISSION_YES) {
            $courseMaxSubjects = \common\models\Course::getCoursePartAdmissionMaxSubjects($courseCode);
        }else {
            $courseMaxSubjects = \common\models\Course::getCourseMaximumSubjects($courseCode);
        }
        if ($mainSubjectsCount +  $pendingRequestsCount >= $courseMaxSubjects) {
           $this->setErrorMessage("You can't  apply more than " . $courseMaxSubjects.' subjects including TOC subjects');
           return false;
        }
        return true;
    }
    
    private function _getNewSubjects($subjects)
    {
        $temp = array();
        foreach ($subjects as $subject) {
            if (isset($subject['subjects']) && is_array($subject['subjects']) && !empty($subject['subjects'])) {
                foreach ($subject['subjects'] as $val) {
                    if (isset($val) && !empty($val)) {
                        $temp[] = array(
                            "student_id" => Yii::$app->student->identity->id,
                            "subject_id" => $val,
                            "course_group_id" => $subject['course_group_id']
                        );
                    }
                }
            }
            else {
                if (isset($subject['subjects']) && !empty($subject['subjects'])) {
                    $temp[] = array(
                        "student_id" => Yii::$app->student->identity->id,
                        "subject_id" => $subject['subjects'],
                        "course_group_id" => $subject['course_group_id']
                    );
                }
            }
        }
        return $temp;
    }

    public function actionDuplicateDocument($guid)
    {
//                        \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentId' => 3242883,
//                    'studentFeeId' => 8849448
//                ]);exit;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::IDENTITY_CARD,
            Eservice::PASS_CERTIFICATE,
            Eservice::MIGRATION_CERTIFICATE,
            Eservice::MARK_SHEET,
            Eservice::PROVISIONAL_CERTIFICATE,
            Eservice::ORIGINAL_MARKSHEET_PART_ADMISSION,
            Eservice::REVISED_MARK_SHEET,
            Eservice::REVISED_PASSING_CERTIFICATE,
            Eservice::REVISED_MIGRATION_CERTIFICATE,
            Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET
         
        ]);

        
        $validity =  StudentEservice::checkDuplicateDocumentValidation(Yii::$app->student->identity->id, $eserviceModel['id'] );
        if(!$validity){
            if(!$validity && $eserviceModel['id'] == Eservice::ORIGINAL_MARKSHEET_PART_ADMISSION){
                throw new \components\exceptions\AppException('Not Allowed!! Only Passed students can apply for this eservice', 403);
            }else{
                throw new \components\exceptions\AppException('Not Allowed!!', 403);
            }
        }
        if((Yii::$app->student->identity->is_appear == 1) && in_array($eserviceModel['id'],array(
                                    \common\models\Eservice::MARK_SHEET,
                                    \common\models\Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET
                    ))){
            throw new \components\exceptions\AppException('Not Allowed!!', 403);
        }
        
        $model = new \frontend\models\DuplicateDocumentForm;
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $postal_address = $postParams['DuplicateDocumentForm']['postal_address'];
            $address = $postParams['DuplicateDocumentForm']['address'];
            if(in_array($eserviceModel['id'], array(
                                    \common\models\Eservice::MARK_SHEET,
                                    \common\models\Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET
                    ))){
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $media_id = Eservice::uploadFile($model);
            }
            $paymentType = $postParams['paymentMethod'];
            $eserviceId = $model->document_type;
            // $noOfUnits = 1; // commented as moved above
            $params = [];
            $studentData = [];

            if ($model->enrollment_no) {
                $params['enrollmentNumber'] = $model->enrollment_no;
            }

            $studentModel = \common\models\Student::findByKeys($params);

            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('No student found with the given details !!', 404);
            }

            $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, $model->delivery_type, [
                        'studentModel' => $this->_studentModel
                    ]);
            // Save Student Fee & Student Fee Detail
            $feesData = array();
            $feesData = $eserviceFees;
            $feesData[\common\models\FeeDetail::DUPLICATE_DOCUMENT] = $eserviceFees['eservice_fee'];
            unset($feesData['eservice_fee']);

            $temp = array();
            $temp['eservice_id'] = $eserviceId;
            $temp['student_id'] = Yii::$app->student->identity->id;
            $temp['delivery_mode'] = $model->delivery_type;
            $temp['document'] = $model->document_type;
            $temp['updated_details'] = $address;
            if(!empty($media_id)){
                $temp['media_id'] = $media_id;
            }
            if(isset($postal_address) && !empty($postal_address)){
                $temp['comments'] = $postal_address;   
            }

            // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
            // to sent the converted payment amount in INR
            if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                $this->addInParams($params,['inr' => 1]);
                // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
            }

            $studentEservices[] = $temp;

            $feesData['otherDetails'] = json_encode($studentEservices);
            $feesData['eserviceId'] = $eserviceId;
            $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
            $params['student_fee_id'] = $studentFeeId;
            $params['no_of_units'] = $noOfUnits;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $eserviceFees['totalFees'];
            $this->setSession($params);
            if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                $this->redirect('/payment/icici/eservice');
            } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                $this->redirect('/payment/sab-paisa/eservice');
            } else{
                $this->redirect('/payment/payu/eservice');
            }
        }
        return $this->render('duplicate-document', [
                    'model' => $model,
                    'guid' => $guid,
                    'eserviceid' => $eserviceModel['id'],
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }

    public function actionGetAddress()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            
            $address = \common\models\StudentAddress::findByStudentId(Yii::$app->student->identity->id, [
                'addressType' => \common\models\StudentAddress::TYPE_CORRESPONDENCE,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            if(empty($address)){
                 $address = \common\models\StudentAddress::findByStudentId(Yii::$app->student->identity->id, [
                    'addressType' => \common\models\StudentAddress::TYPE_PERMANENT,
                     'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                ]);
            }
            
          
            if (empty($postData['enrollmentNo'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (empty($address)) {
                $data = [
                    'existEnrollment' => 0,
                ];
                return $data;
            }
            if (!empty($address)) {
                $address = $address->house_number . ', ' .
                        $address->street . ', ' .
                        $address->village . ', ' .
                        $address->districtCode->name . ', ' .
                        $address->stateCode->name . ', ' .
                        $address->countryCode->name . ', ' .
                        $address->pincode . ', ';
                $data = [
                    'existEnrollment' => 1,
                    'address' => $address
                ];
                return $data;
            }
            return $data = [
                'existEnrollment' => 0,
            ];
        }
    }
   
    private function _getPostalAddress()
    {
        $address = \common\models\StudentAddress::findByStudentId(Yii::$app->student->identity->id, [
            'addressType' => \common\models\StudentAddress::TYPE_CORRESPONDENCE,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if(empty($address)){
             $address = \common\models\StudentAddress::findByStudentId(Yii::$app->student->identity->id, [
                'addressType' => \common\models\StudentAddress::TYPE_PERMANENT,
                 'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);
        }

        if (!empty($address)) {
            $address = $address->house_number . ', ' .
                    $address->street . ', ' .
                    $address->village . ', ' .
                    $address->districtCode->name . ', ' .
                    $address->stateCode->name . ', ' .
                    $address->countryCode->name . ', ' .
                    $address->pincode . ', ';
            return $address;
        }
    }
    
     public function actionChangeFees()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['new_details']) || empty($postData['eservice_id'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            
            if($postData['eservice_id'] == Eservice::SOCIAL_CATEGORY_CHANGE){
                $differenceFees = \common\models\StudentEservice::getCategoryChangeFees(Yii::$app->student->identity->id, $postData['new_details']);
            }
            
            if($postData['eservice_id'] == Eservice::DISABILITY_CHANGE){
                $differenceFees = \common\models\StudentEservice::getDisabilityChangeFees(Yii::$app->student->identity->id, $postData['new_details']);
            }
            
            if($postData['eservice_id'] == Eservice::GENDER_CHANGE){
                $differenceFees = \common\models\StudentEservice::getGenderChangeFees(Yii::$app->student->identity->id, $postData['new_details']);
            }
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (!empty($differenceFees)) {
                $data = [
                    'differenceFees' => $differenceFees,
                ];
                return $data;
            }
            return $data = [
                'differenceFees' => 0,
            ];
        }
    }
    
    public function actionEservicePaymentReceipt($receipt){
       $paymentDetails = \common\models\StudentEservice::getTransactionDetails($receipt);
       
       if(empty($paymentDetails)){
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if(!empty($responseMode['mode'])){
            $paymentDetails['payment_mode'] = \common\models\Transaction::getPaymentModeName($responseMode['mode']);
        }else{
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        
       return $this->renderPartial('@common/views/receipt/payment-receipt', [
           'paymentDetails' => $paymentDetails,
           'studentModel' => $this->_studentModel
        ]);
    }
    
    public function actionUpdateDetails($guid){
//        \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentId' => 2660841,
//                    'studentFeeId' => 8971947
//                ]);exit;

        $eserviceModel = $this->_validateEservice($guid, [Eservice::NAME_CORRECTION,
                            Eservice::NAME_CHANGE,
                            Eservice::FATHER_NAME_CORRECTION,
                            Eservice::FATHER_NAME_CHANGE,
                            Eservice::MOTHER_NAME_CORRECTION,
                            Eservice::MOTHER_NAME_CHANGE,
                            Eservice::GUARDIAN_NAME_CHANGE,
                            Eservice::GUARDIAN_NAME_CORRECTION]);
        
        //Check whether request is already approved
        if(!in_array($eserviceModel['id'], [Eservice::GUARDIAN_NAME_CHANGE,Eservice::GUARDIAN_NAME_CORRECTION])){
            $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, $eserviceModel['id']);
            if($previousApprovedRequest >= 1){
                throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
            }
        }
        if(in_array($eserviceModel['id'], [Eservice::NAME_CORRECTION,Eservice::FATHER_NAME_CORRECTION,Eservice::MOTHER_NAME_CORRECTION])){
            $studentAcademicYear = Yii::$app->student->identity->academic_year_code;
            if($studentAcademicYear < \common\models\AcademicYear::ACADEMIC_YEAR_2018){
                throw new \components\exceptions\AppException('Not Allowed, Duration Expired ', 403);
            }
        }
        $previous_name = $this->fetchPreviousDetails($eserviceModel['id']);
        $mobile_no = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        // Label for Supporting Document
        $label = "DOB Cerificate / School TC / Any Other Valid Govt ID proof";
        
        if($eserviceModel['id'] == Eservice::NAME_CHANGE){
            $label = 'First Newspaper Detail';
        }
        if(in_array($eserviceModel['id'], [Eservice::NAME_CORRECTION, Eservice::FATHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CORRECTION])){
            $label = "Valid Document issued by concerned authority as per Notification";
        }
        $model = new \frontend\models\eservices\CorrectionForm;
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate() && $model->validateCorrection()) {
            
            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){
                $postParams = Yii::$app->request->post();
                $model->load(Yii::$app->request->post());
                $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
                
                
                if ($model->validate()) {
                    $media_id = $model->uploadFile();
                    
                    // Newspaper Cutting & Photo identity for Name Change
                    if($eserviceModel['id'] == Eservice::NAME_CHANGE){
                        $model->supporting_document_2 = UploadedFile::getInstance($model, 'supporting_document_2');
                        $document2 = $model->uploadNewspaper();
                        $model->supporting_document_3 = UploadedFile::getInstance($model, 'supporting_document_3');
                        $document3  = $model->uploadPhotoIdentity();
                    }
                    
                    if(in_array($eserviceModel['id'], [Eservice::NAME_CORRECTION, Eservice::FATHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CORRECTION])){
                        $model->supporting_document_2 = UploadedFile::getInstance($model, 'supporting_document_2');
                        $document2 = $model->uploadNewspaper();
                    }
                    
                
                    if($media_id > 0){
                        $eserviceId = $model->correction_type;
                        // $noOfUnits = 1; // commented as already defined above
                        $params = [];
                        $comments = '';
                        if($eserviceId == Eservice::NAME_CHANGE){
                            $postParams['CorrectionForm']['supporting_document_2'] = $document2;
                            $postParams['CorrectionForm']['supporting_document_3'] = $document3;
                            $comments = json_encode($postParams['CorrectionForm']);
                        }
                        
                        if(in_array($eserviceModel['id'], [Eservice::NAME_CORRECTION, Eservice::FATHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CORRECTION])){
                            $postParams['CorrectionForm']['supporting_document_2'] = $document2;
                            $comments = json_encode($postParams['CorrectionForm']);
                        }
                        $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);

                        // Save Student Fee & Student Fee Detail
                        $feesData = $eserviceFees;
                        $feesData[\common\models\FeeDetail::CORRECTION_FEE] = $eserviceFees['eservice_fee'];
                        unset($feesData['eservice_fee']);
                        $temp = array();
                        $temp['eservice_id'] = $eserviceModel['id'];
                        $temp['comments'] = $comments;
                        $temp['student_id'] = Yii::$app->student->identity->id;
                        $temp['media_id'] = $media_id;
                        $temp['previous_details'] = $postParams['CorrectionForm']['previous_details'];
                        $temp['updated_details'] = $postParams['CorrectionForm']['new_details'];

                        // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                        // to sent the converted payment amount in INR
                        if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                            $this->addInParams($params,['inr' => 1]);
                            // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                        }

                        $studentEservices[] = $temp;
                        
                        $feesData['otherDetails'] = json_encode($studentEservices);
                        $feesData['eserviceId'] = $eserviceId;
                        $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                        
                        // Set Fee Data in Session
                        $params['student_fee_id'] = $studentFeeId;
                        $params['no_of_units'] = $noOfUnits;
                        $params['payment_method'] = $postParams['paymentMethod'];
                        $params['fees'] = $eserviceFees['totalFees'];
                        $this->setSession($params);
                        if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                            $this->redirect('/payment/icici/eservice');
                        } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                            $this->redirect('/payment/sab-paisa/eservice');
                        } else{
                            $this->redirect('/payment/payu/eservice');
                        }
                    }else{
                        $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                    }
                }
            }
            
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('correction', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $eserviceModel['title'],
                    'type' => $eserviceModel['id'],
                    'previous_name' => $previous_name,
                    'documentLabel' => $label,
                    'mobile_no' => $mobile_no,
                    'email' => $email,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
                    
        ]);
    }
    
    private function fetchPreviousDetails($eserviceId){
        
        $previous_detail = '';
        if(in_array($eserviceId, [Eservice::NAME_CORRECTION,Eservice::NAME_CHANGE])){
            $previous_detail = Yii::$app->student->identity->name;
        }
              
        if(in_array($eserviceId, [Eservice::FATHER_NAME_CORRECTION, Eservice::FATHER_NAME_CHANGE])){
            $previous_detail =  Yii::$app->student->identity->father_name;
        }
        
        if(in_array($eserviceId, [Eservice::MOTHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CHANGE])){
            $previous_detail = Yii::$app->student->identity->mother_name;
        }
        if(in_array($eserviceId, [Eservice::GUARDIAN_NAME_CHANGE,Eservice::GUARDIAN_NAME_CORRECTION])){
            $previous_detail = Yii::$app->student->identity->guardian_name;
        }
        
        if(in_array($eserviceId, [Eservice::DOB_CORRECTION, Eservice::DOB_CHANGE])){
            $previous_detail = Yii::$app->student->identity->date_of_birth;
        }
        
        if(in_array($eserviceId, [Eservice::CHANGE_PART_ADMISSION])){
            $previous_detail = Yii::$app->student->identity->part_admission;
        }
        return $previous_detail;
    }
    
    private function setSession($params){
        if (!Yii::$app->session->getIsActive()) {
            Yii::$app->session->open();
        }
        Yii::$app->session['eserviceParams'] = $params;
        Yii::$app->session->close();
    }
    
    public function actionOtherDetailsChange($guid){
        $eserviceModel = $this->_validateEservice($guid,[
                                Eservice::PREV_QUALIFICATION_CHANGE,
                                Eservice::SOCIAL_CATEGORY_CHANGE,
                                Eservice::DISABILITY_CHANGE,
                                Eservice::GENDER_CHANGE,
                                Eservice::X_PASSING_YEAR_CHANGE
                            ] );
        
        // X Passing Year Eservice only one time allowed
        if($eserviceModel['id'] == Eservice::X_PASSING_YEAR_CHANGE){
            $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, Eservice::PHOTOGRAPH_CHANGE);
            if($previousApprovedRequest >= 1){
                throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
            }
        }
        //Fetching Previous Details
        $previous_detail = $this->fetchPreviousOtherDetails($eserviceModel['id']);
        $previous_qualification_status = Yii::$app->student->identity->previous_qualification_status;
        $model = new \frontend\models\eservices\OtherDetailsChangeForm;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            
            // Extra Validation for Previous Qulaification Change
            if($eserviceModel['id'] == Eservice::PREV_QUALIFICATION_CHANGE){
                Eservice::checkPrevQualificationValidation($postParams['OtherDetailsChangeForm']['new_details'],
                                Yii::$app->student->identity->id, Yii::$app->student->identity->course_code,
                                Yii::$app->student->identity->part_admission);
            }
            if ($model->validate()) {
                $media_id = $model->uploadFile();
                if($media_id > 0){
                    $eserviceId = $model->correction_type;
                    $noOfUnits = 1;
                    $params = [];
                    $studentData = [];

                    $eserviceFees = Eservice::calculateEserviceFees($eserviceModel['id'], $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    
                    if(in_array($eserviceModel['id'], array(Eservice::SOCIAL_CATEGORY_CHANGE, Eservice::DISABILITY_CHANGE, Eservice::GENDER_CHANGE))){
                       $this->_getChangeFees($eserviceId, $eserviceFees,$postParams['OtherDetailsChangeForm']['new_details'] ) ;
                    }
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_FEE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    
                    $temp = array();
                    $temp['eservice_id'] = $eserviceModel['id'];
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    if(isset($postParams['OtherDetailsChangeForm']['previous_qualification_status'])){
                        $prevQualStatus['previous_status'] = $previous_qualification_status;
                        $prevQualStatus['new_status'] = $postParams['OtherDetailsChangeForm']['previous_qualification_status']; 
                        $comments =  json_encode($prevQualStatus);
                        $temp['comments'] = $comments;
                    }
                    $temp['previous_details'] = $postParams['OtherDetailsChangeForm']['previous_details'];
                    $temp['updated_details'] = $postParams['OtherDetailsChangeForm']['new_details'];
                    
                    $studentEservices[] = $temp;
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        if($eserviceModel['id'] == \common\models\Eservice::RELIGION_CHANGE){
           $type = \common\models\ListType::RELIGION;
        }
        if($eserviceModel['id'] == \common\models\Eservice::PREV_QUALIFICATION_CHANGE){
           $type = \common\models\ListType::PREVIOUS_QUAL;
        }
        if($eserviceModel['id'] == \common\models\Eservice::STUDY_MEDIUM_CHANGE){
            $type = Eservice::STUDY_MEDIUM_CHANGE;
        }
        if($eserviceModel['id'] == \common\models\Eservice::SOCIAL_CATEGORY_CHANGE){
           $type = \common\models\ListType::CATEGORY;
        }
        if($eserviceModel['id'] == \common\models\Eservice::DISABILITY_CHANGE){
           $type = \common\models\ListType::DISABILITY;
        }
        if($eserviceModel['id'] == \common\models\Eservice::GENDER_CHANGE){
            $type = Eservice::GENDER_CHANGE;
        }
        if($eserviceModel['id'] == \common\models\Eservice::X_PASSING_YEAR_CHANGE){
            $type = Eservice::X_PASSING_YEAR_CHANGE;
        }
        
        return $this->render('other_details_correction', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $eserviceModel['title'],
                    'previous_detail' => $previous_detail,
                    'prev_qual_status' => $previous_qualification_status,
                    'type' => $type,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    
    public function actionOtherDetails($guid){
        $eserviceModel = $this->_validateEservice($guid,[Eservice::RELIGION_CHANGE,
                                Eservice::STUDY_MEDIUM_CHANGE,
                            ] );
        //Fetching Previous Details
        $previous_detail = $this->fetchPreviousOtherDetails($eserviceModel['id']);
        
        $model = new \frontend\models\eservices\OtherDetailsForm;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                    $eserviceId = $model->correction_type;
                    $noOfUnits = 1;
                    $params = [];
                    $studentData = [];
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceModel['id'], $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    
                    if($eserviceId == Eservice::STUDY_MEDIUM_CHANGE){
                        if(!StudentEservice::checkStudyMediumChange(Yii::$app->student->identity->id, $postParams['OtherDetailsForm']['new_details'])){
                            throw new \components\exceptions\AppException('Study Center not allow selected medium!!', 404);
                        }
                    }
//                    if(in_array($eserviceModel['id'], array(Eservice::DISABILITY_CHANGE, Eservice::GENDER_CHANGE))){
//                       $this->_getChangeFees($eserviceId, $eserviceFees,$postParams['OtherDetailsForm']['new_details'] ) ;
//                    }
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_FEE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    
                    $temp = array();
                    $temp['eservice_id'] = $eserviceModel['id'];
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['previous_details'] = $postParams['OtherDetailsForm']['previous_details'];
                    $temp['updated_details'] = $postParams['OtherDetailsForm']['new_details'];
                    $studentEservices[] = $temp;
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $temp['eservice_id'];
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        if($eserviceModel['id'] == \common\models\Eservice::RELIGION_CHANGE){
           $type = \common\models\ListType::RELIGION;
        }
      
        if($eserviceModel['id'] == \common\models\Eservice::STUDY_MEDIUM_CHANGE){
            $type = Eservice::STUDY_MEDIUM_CHANGE;
        }
        
        return $this->render('other_details', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $eserviceModel['title'],
                    'previous_detail' => $previous_detail,
                    'type' => $type,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    private function _getChangeFees($eserviceId,&$eserviceFees, $newDetails){
        if($eserviceId == Eservice::SOCIAL_CATEGORY_CHANGE){
            $differenceFees = \common\models\StudentEservice::getCategoryChangeFees(Yii::$app->student->identity->id, $newDetails);
            if($differenceFees > 0){
                $eserviceFees[\common\models\FeeDetail::CHANGE_CATEGORY_FEE]['totalFee'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_CATEGORY_FEE]['unitRate'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_CATEGORY_FEE]['noOfUnits'] = 1;
                $eserviceFees['totalFees'] = $eserviceFees['totalFees'] + $differenceFees;
            }
        }
        
        if($eserviceId == Eservice::DISABILITY_CHANGE){
            $differenceFees = \common\models\StudentEservice::getDisabilityChangeFees(Yii::$app->student->identity->id, $newDetails);
            if($differenceFees > 0){
                $eserviceFees[\common\models\FeeDetail::CHANGE_DISABILITY_FEE]['totalFee'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_DISABILITY_FEE]['unitRate'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_DISABILITY_FEE]['noOfUnits'] = 1;
                $eserviceFees['totalFees'] = $eserviceFees['totalFees'] + $differenceFees;
            }
        }
        
        if($eserviceId == Eservice::GENDER_CHANGE){
            $differenceFees = \common\models\StudentEservice::getGenderChangeFees(Yii::$app->student->identity->id, $newDetails);
            if($differenceFees > 0){
                $eserviceFees[\common\models\FeeDetail::CHANGE_GENDER_FEE]['totalFee'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_GENDER_FEE]['unitRate'] = $differenceFees;
                $eserviceFees[\common\models\FeeDetail::CHANGE_GENDER_FEE]['noOfUnits'] = 1;
                $eserviceFees['totalFees'] = $eserviceFees['totalFees'] + $differenceFees;
            }
        }
    }
    
    private function fetchPreviousOtherDetails($eserviceId){
       
        $previous_detail = '';
        if($eserviceId == \common\models\Eservice::RELIGION_CHANGE){
           $previous_detail = Yii::$app->student->identity->religion_id;
        }
        if($eserviceId == \common\models\Eservice::PREV_QUALIFICATION_CHANGE){
           $previous_detail = Yii::$app->student->identity->previous_qualification_id;
        }
        if($eserviceId == \common\models\Eservice::STUDY_MEDIUM_CHANGE){
           $previous_detail = Yii::$app->student->identity->medium_code;
        }
        if($eserviceId == \common\models\Eservice::SOCIAL_CATEGORY_CHANGE){
           $previous_detail = Yii::$app->student->identity->social_class_id;
        }
        if($eserviceId == \common\models\Eservice::DISABILITY_CHANGE){
           $previous_detail = Yii::$app->student->identity->disability_id;
        }
        if($eserviceId == \common\models\Eservice::GENDER_CHANGE){
           $previous_detail = Yii::$app->student->identity->gender;
        }
        if($eserviceId == \common\models\Eservice::X_PASSING_YEAR_CHANGE){
           $previous_detail = Yii::$app->student->identity->x_passing_year;
        }
         if($eserviceId == \common\models\Eservice::X_PASSING_YEAR_CHANGE){
           $previous_detail = Yii::$app->student->identity->x_passing_year;
        }
        if($eserviceId == \common\models\Eservice::CHANGE_BOARD){
           $previous_detail = Yii::$app->student->identity->previous_board;
        }
        return $previous_detail;
    }
    
    public function actionPhotographChange($guid){
        $eserviceModel = $this->_validateEservice($guid, [Eservice::PHOTOGRAPH_CHANGE]);
        $data = \common\models\StudentDocument::getDocuments(Yii::$app->student->identity->id);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, Eservice::PHOTOGRAPH_CHANGE);
        if($previousApprovedRequest >= 1){
            throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
        }
        $model = new \frontend\models\eservices\PhotographCorrectionForm;
        $title = 'Photograph Change';
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $model->new_photograph = UploadedFile::getInstance($model, 'new_photograph');
            
            if ($model->validate()) {
                $media_id = $model->uploadFile();
                $photograph_id = $model->uploadPhotograph();
                if($media_id > 0 && $photograph_id > 0){
                    $eserviceId = $model->correction_type;
                    // $noOfUnits = 1; // commented as moved above 
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    $params = [];
                    $studentData = [];

                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_PHOTOGRAPH] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);

                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['previous_media_id'] = $photograph_id;

                    // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                    // to sent the converted payment amount in INR
                    if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                        $this->addInParams($params,['inr' => 1]);
                        // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                    }

                    $studentEservices[] = $temp;
                    
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('photograph_correction', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'studentDocuments' => $studentDocuments,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }

    public function actionChangeStudentSignature($guid){
        $eserviceModel = $this->_validateEservice($guid, [Eservice::CHANGE_STUDENT_SIGNATURE]);
        $data = \common\models\StudentDocument::getDocuments(Yii::$app->student->identity->id);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, Eservice::CHANGE_STUDENT_SIGNATURE);
        if($previousApprovedRequest >= 1){
            throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
        }
        $model = new \frontend\models\eservices\SignatureCorrectionForm;
        $title = 'Change Student Signature';
        $noOfUnits = 1;
        if (Yii::$app->request->isPost) {


            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $model->new_photograph = UploadedFile::getInstance($model, 'new_photograph');
             $validDocument = true; 
            if(empty($model->supporting_document) || empty($model->new_photograph)) {
                $this->setErrorMessage("Signature & support document can not be empty.");
                $validDocument = false;
            }
            
            if ($validDocument && $model->validate()) {
                $media_id = $model->uploadFile();
                $photograph_id = $model->uploadPhotograph();
                if($media_id > 0 && $photograph_id > 0){
                    $eserviceId = $model->correction_type;
                    // $noOfUnits = 1;// commented as moved above
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    $params = [];
                    $studentData = [];

                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_SIGNATURE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);

                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['previous_media_id'] = $photograph_id;

                    // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                    // to sent the converted payment amount in INR
                    if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                        $this->addInParams($params,['inr' => 1]);
                        // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                    }

                    $studentEservices[] = $temp;
                    
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
            }

          
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        
        return $this->render('change-student-signature', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'studentDocuments' => $studentDocuments,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionUpdateDob($guid){
//                \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentId' => 2660841,
//                    'studentFeeId' => 9198023
//                ]);exit;
        
        $eserviceModel = $this->_validateEservice($guid,[Eservice::DOB_CORRECTION, Eservice::DOB_CHANGE,]);
        $eserviceId = $eserviceModel['id'];
        if($eserviceId == Eservice::DOB_CORRECTION){
            $studentAcademicYear = Yii::$app->student->identity->academic_year_code;
            if($studentAcademicYear < \common\models\AcademicYear::ACADEMIC_YEAR_2018){
                throw new \components\exceptions\AppException('Not Allowed, Duration Expired ', 403);
            }
        }
        //Fetching Previous Details
        $previous_dob = $this->fetchPreviousDetails($eserviceId);
        $mobileNo = Yii::$app->student->identity->mobile_no;
         $email = Yii::$app->student->identity->email;
        $blockCode = Yii::$app->student->identity->block_code;
        $academicYearCode = Yii::$app->student->identity->academic_year_code;
        $courseCode = Yii::$app->student->identity->course_code;
//        if($eserviceId == Eservice::DOB_CORRECTION){
//            $startDate =  date("01-m-Y", strtotime($previous_dob));
//            $endDate =  date("t-m-Y", strtotime($previous_dob));
//            $title = "DOB Correction";
//            
//            if($previous_dob == '1970-01-01'){
//                $endDate = \common\models\StudentEservice::getMinDOBForBlock($blockCode, $academicYearCode, $courseCode);
//                $startDate = '01-01-1900';
//            }
//        }
//        
       // if($eserviceId == Eservice::DOB_CHANGE){
            $endDate = \common\models\StudentEservice::getMinDOBForBlock($blockCode, $academicYearCode, $courseCode);
            $startDate = '01-01-1900';
            $title = "DOB Correction";
            $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, Eservice::DOB_CHANGE);
            if($previousApprovedRequest >= 1){
                throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
            }
       // }
        
        $label1 = "DOB Cerificate from the concerned authority as per the Notification";
        $label2 = 'Sworn Affidavit on a non-judicial stamp paper'; 
        
        $model = new \frontend\models\eservices\DobCorrectionForm;
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate() && $model->validateCorrection()) {
            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){
                $postParams = Yii::$app->request->post();
                $model->load(Yii::$app->request->post());
                $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
                
                if ($model->validate()) {
                    $media_id = $model->uploadFile();
                    
                    $model->supporting_document_2 = UploadedFile::getInstance($model, 'supporting_document_2');
                    $document2 = $model->uploadSecondDocument();
                    
                    if($media_id > 0){
                        $postParams['CorrectionForm']['supporting_document_2'] = $document2;
                        $comments = json_encode($postParams['CorrectionForm']);
                        $eserviceId = $model->correction_type;
                        // $noOfUnits = 1;// commented as variable moved above 
                        $params = [];
                        $studentData = [];

                        $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);
                        // Save Student Fee & Student Fee Detail
                        $feesData = array();
                        $feesData = $eserviceFees;
                        $feesData[\common\models\FeeDetail::CORRECTION_FEE] = $eserviceFees['eservice_fee'];
                        unset($feesData['eservice_fee']);
                        $temp = array();
                        $temp['eservice_id'] = $eserviceId;
                        $temp['student_id'] = Yii::$app->student->identity->id;
                        $temp['media_id'] = $media_id;
                        $temp['comments'] = $comments;
                        $temp['previous_details'] = $postParams['DobCorrectionForm']['previous_details'];
                        $temp['updated_details'] = $postParams['DobCorrectionForm']['new_details'];

                        // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                        // to sent the converted payment amount in INR
                        if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                            $this->addInParams($params,['inr' => 1]);
                            // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                        }
                        
                        $studentEservices[] = $temp;
                        
                        $feesData['otherDetails'] = json_encode($studentEservices);
                        $feesData['eserviceId'] = $eserviceId;
                        $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                        $params['student_fee_id'] = $studentFeeId;
                        $params['no_of_units'] = $noOfUnits;
                        $params['payment_method'] = $postParams['paymentMethod'];
                        $params['fees'] = $eserviceFees['totalFees'];
                        $this->setSession($params);
                        if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                            $this->redirect('/payment/icici/eservice');
                        } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                            $this->redirect('/payment/sab-paisa/eservice');
                        } else{
                            $this->redirect('/payment/payu/eservice');
                        }
                    }else{
                        $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                    }
                    
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }

        return $this->render('dob_correction', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'previous_dob' => $previous_dob,
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'documentLabel1' => $label1,
                    'documentLabel2' => $label2,
                    'mobile_no' => $mobileNo,
                    'email'=> $email,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }

    public function actionGetTmaSubject(){
        $subjectCode = Yii::$app->request->post('subjectCode');

        $data = \common\models\StudentSubject::getDocuments(Yii::$app->student->identity->id, ['subjectCode' => $subjectCode ]);
        
        $response  =  [
            'success' => 0,
        ];
        if(!empty($data)){
            $studentTma = \yii\helpers\ArrayHelper::map($data, 'subject_code', 'cdn_path');
            if(!empty($studentTma[ $subjectCode ])){
                // $previousTmaMediaId = \yii\helpers\ArrayHelper::map($data, 'subject_code', 'tma_media_id');
                $previousTmaMediaId = $data[0]['tma_media_id'] ;
                $previousTmaMediumCode = $data[0]['tma_medium_code'] ;

                $prevTmaUrl = Yii::$app->amazons3->getPrivateMediaUrl($studentTma[ $subjectCode ]);

                $response  =  [
                    'success' => 1,
                    'prevTmaId' => $previousTmaMediaId,
                    'prevTmaMediumCode' => $previousTmaMediumCode,
                    'tmaUrl' => $prevTmaUrl 
                ];
            }
            
        }
       
        return \components\Helper::outputJsonResponse($response);
    }

    public function actionReUploadTma($guid){
       
        $studentSubjectModal = \common\models\StudentSubject::findByStudentId(Yii::$app->student->identity->id,[
            'isTmaReceived' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'tmaUploadGreaterThan7DaysCheck' => 7,
            'inTmaEvaluated' => [
                \common\models\StudentSubject::TMA_EVALUATION_STATUS_PENDING,
                null
            ],
            'resultCount' => ModelCache::RETURN_ALL,
        ]);

        if(empty($studentSubjectModal)){
            throw new \components\exceptions\AppException('You are not elegible availed this eservice ', 403);
        }
        
        $title = "TMA Re-Upload";
        $eserviceModel = $this->_validateEservice($guid,[Eservice::RE_UPLOAD_TMA,]);
        $eserviceId = $eserviceModel['id'];
        $label = "TMA Re-Upload";
        
        $subjectData = \yii\helpers\ArrayHelper::getColumn($studentSubjectModal, 'subject_code');

        $model = new \frontend\models\eservices\ReUploadTmaForm;
        if (Yii::$app->request->isPost) {


            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());

            $previous_tma_media_id = $postParams['previousTmaId'];
            $previousTmaMediumCode = $postParams['previousTmaMediumCode'];
            
            $model->new_tma = UploadedFile::getInstance($model, 'new_tma');
            $validDocument = true; 
            if(empty($model->new_tma)) {
                $this->setErrorMessage("TMA can not be empty.");
                $validDocument = false;
            }

            if ($validDocument && $model->validate()) {
                $media_id = $model->uploadTma();
                
                if($media_id > 0 && $previous_tma_media_id > 0){
                    $eserviceId = $model->correction_type;
                    $noOfUnits = 1;
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    $params = [];
                    $studentData = [];

                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);

                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::RE_UPLOAD_TMA] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);

                    $previousDetails = [
                        'subject_code' => $model->subject_code,
                        'tma_medium_code' => $previousTmaMediumCode
                    ];
                    $previousDetails = json_encode($previousDetails);

                    $updatedDetails = [
                        'subject_code' => $model->subject_code,
                        'tma_medium_code' => $model->tma_medium_code
                    ];
                    $updatedDetails = json_encode($updatedDetails);

                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['previous_media_id'] = $previous_tma_media_id;
                    $temp['previous_details'] = $previousDetails;
                    $temp['updated_details'] = $updatedDetails;

                    
                    $studentEservices[] = $temp;
                    
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage('ssss'.\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
            }

        }
        return $this->render('re-upload-tma', [
            'model' => $model,
            'guid' => $guid, 
            'title' => $title,
            'eserviceModel' => $eserviceModel,
            'subjectData' => $subjectData
        ]);
    }
    public function actionChangePartAdmission($guid){
//        \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentId' => 2137392,
//                    'studentFeeId' => 8430504
//                ]);exit;
        $previous_qual_status_pass = Yii::$app->student->identity->previous_qualification_status;
        $previous_qualification_id = Yii::$app->student->identity->previous_qualification_id;
        $part_admission = Yii::$app->student->identity->part_admission;
        $current_course = Yii::$app->student->identity->course_code;
        
        // Change Part Admission not allowed in 10th if already 10th Passed
        if($part_admission == \common\models\Student::IS_PART_ADMISSION_YES && $previous_qual_status_pass == \common\models\Student::PREVIOS_QUAL_STATUS_PASS && $previous_qualification_id >= \common\models\ListType::PREV_QUAL_X && $current_course == \common\models\Course::SECONDARY){   
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }    
        
        //  Change Part Admission not allowed in 10th if already 12th Passed
        if($part_admission == \common\models\Student::IS_PART_ADMISSION_YES && $previous_qual_status_pass == \common\models\Student::PREVIOS_QUAL_STATUS_PASS && $previous_qualification_id >= \common\models\ListType::PREV_QUAL_XII &&$current_course == \common\models\Course::SENIOR_SECONDARY){   
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        $id = Yii::$app->student->identity->id;
        $mobile_no = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::CHANGE_PART_ADMISSION]);
        $eserviceId = $eserviceModel['id'];
        $title = 'Change Part Admission';  
         $model = new \frontend\models\eservices\ChangePartAdmission;
         $subjects = \common\models\StudentSubject::getStudentSubject($id, [
            'notToc' => 1,
        ]);
        $mainSubjectsCount = count($subjects);
        
        $courseMaxPartAdmSubjects =  \common\models\Course::getCoursePartAdmissionMaxSubjects($current_course);
        if($mainSubjectsCount>= $courseMaxPartAdmSubjects && $part_admission == \common\models\Student::IS_PART_ADMISSION_NO){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        $previous_details = $this->fetchPreviousDetails($eserviceModel['id']);
        
        if($previous_details == \common\models\Student::IS_PART_ADMISSION_NO){
            $previous_details = 'NO';
        }
        if($previous_details == \common\models\Student::IS_PART_ADMISSION_YES){
            $previous_details = 'YES';
        }
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $new_details = $postParams['ChangePartAdmission']['new_part_admission'];
            if($new_details == \common\models\Student::IS_PART_ADMISSION_NO){
                $new_details = 'No';
            }
            else
            {
                $new_details = 'Yes';
            }
            $previous_details = $postParams['ChangePartAdmission']['previous_part_admission'];
            
            $model->load(Yii::$app->request->post());
             if ($model->validate()) {
                $eserviceId = $model->correction_type;
                $noOfUnits = 1;
                $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);
               
             // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_PART_ADMISSION] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['previous_details'] = $previous_details;
                    $temp['updated_details'] = $new_details;
                    $studentEservices[] = $temp;
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                 }else{
                     $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('change-part-admission', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'mobile_no' => $mobile_no,
                    'email'=> $email,
                    'eserviceModel' => $eserviceModel,
                    'previous_details' => $previous_details,
                    'mainSubjectsCount' => $mainSubjectsCount
                    
        ]);
    }
    
    public function actionChangeStudyCenter($guid){
    
        $enrollmentNo = Yii::$app->student->identity->enrollment_no;
        $streamCode = Yii::$app->student->identity->stream_code;
        $mobile_no = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
         
        if(!in_array($streamCode, array( \common\models\Stream::STREAM_1CODE,  \common\models\Stream::STREAM_2CODE, \common\models\Stream::STREAM_5CODE))){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        if ($enrollmentNo == '') {
           throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        $eserviceModel = $this->_validateEservice($guid, [Eservice::STUDY_CENTER_CHANGE]);
        $eserviceId = $eserviceModel['id'];
        $title = 'Change Study Center';
        $model = new \frontend\models\eservices\ChangeStudyCenter;
        if(!empty($this->_studentModel->study_center_country)){
            $model->study_center_country = $this->_studentModel->study_center_country;
        }
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){

                $postParams = Yii::$app->request->post();
                $model->load(Yii::$app->request->post());
                $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
                if ($model->validate()) {
                    $media_id = $model->uploadFile();
                    if(!isset($postParams['study_center_id'])){
                        throw new \components\exceptions\AppException('Need to choose one study center', 403);
                    }
                    
                    if(!StudentEservice::checkStudyCenterChange(Yii::$app->student->identity->id, $postParams['study_center_id'])){
                        throw new \components\exceptions\AppException('YOU ARE NOT ALLOWED TO PERFORM THIS ACTION!!', 404);
                    }
                    
                    $eserviceId = $model->correction_type;
                    // $noOfUnits = 1; // commented as moved above
                    $params = [];
                    $studentData = [];

                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_STUDY_CENTER] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['previous_details'] = (string)Yii::$app->student->identity->study_center_id;
                    $temp['updated_details'] = $postParams['study_center_id'];
                    
                    // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                    // to sent the converted payment amount in INR
                    if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                        $this->addInParams($params,['inr' => 1]);
                        // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                    }

                    $studentEservices[] = $temp;
                    
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('change_study_center', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'mobile_no' => $mobile_no,
                    'email'=> $email,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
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
    
//    public function actionChngeSubject(){
//        $streamCode = Yii::$app->student->identity->stream_code;
//        if ($streamCode == \common\models\Stream::STREAM_2CODE  || $streamCode == \common\models\Stream::STREAM_1CODE ) {
//            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
//        }
//        $payStatus = Yii::$app->student->identity->pay_status;
//        if ($payStatus == \common\models\Student::PAY_STATUS_UNPAID) {
//            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
//        }
//        //$model = new \common\models\Eservice;
//        $model = new \frontend\models\eservices\ChangeSubject;
//        $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
//        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
//        $tocSubjects = [];
//        if ($previousSubjects !== NULL) {
//            foreach ($previousSubjects as $value) {
//                $tocSubjects[$value['subject_code']] = $value['subject_name']. '-'. $value['subject_code'];
//            }
//        }
//        $tocSubjectsCount = count($previousSubjects);
//        $existingSubjectsCount = count($alreadyRegisteredSubjects);
//        if (Yii::$app->request->isPost) {
//            $postParams = Yii::$app->request->post();
//            $subjects = $postParams['Subjects'];
//            $eserviceId = Eservice::CHANGE_SUBJECT;
//            if (empty($postParams['paymentMethod'])) {
//                $this->setErrorMessage('Before payment please select a payment method.');
//                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/chnge-subject']));
//            }
//            
//            $temp = $this->_getChangeSubject($subjects);
//            $newSubjectsCount = count($temp);
//            
//            $mainSubjectsCount = $existingSubjectsCount + $newSubjectsCount - $newSubjectsCount;
//            // Check Total Subjects Validation
//            if (!$this->_checkMaximumSubjectValidation($mainSubjectsCount, $tocSubjectsCount)) {
//                //$this->setErrorMessage('You can\'t  apply more than 7 subjects including TOC subjects');
//                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/chnge-subject']));
//            }
//            $registeredSubjectCodes = array_keys($alreadyRegisteredSubjects);
//            $tocSubjectCodes = ArrayHelper::getColumn($previousSubjects, 'subject_code');
//            $newSubjectCodes = ArrayHelper::getColumn($temp, 'new_subject_id');
//            
//            $commonSubjects = array_intersect($registeredSubjectCodes, $newSubjectCodes);
//            if (count($commonSubjects) > 0) {
//                $this->setErrorMessage('You have aleady registered for these subjects');
//                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject']));
//            }
//
//            $commonTocSubjects = array_intersect($tocSubjectCodes, $newSubjectCodes);
//            if (count($commonTocSubjects) > 0) {
//                $this->setErrorMessage('You have aleady taken TOC of these subjects');
//                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject']));
//            }
//            
//            if ($newSubjectsCount == 0) {
//                $this->setErrorMessage('Choose at least one subject to change');
//                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject']));
//            }
//            $noOfUnits = count($newSubjectCodes);
//            $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
//                        'studentModel' => $this->_studentModel
//                    ]);
//            
//            // Save Student Fee & Student Fee Detail
//            $feesData = array();
//            $feesData['totalFees'] = $eserviceFees['totalFees'];
//            $feesData[\common\models\FeeDetail::CHANGE_SUBJECT] = $eserviceFees['eservice_fee'];
//            // Saving in EserviceDetails in Session
//            foreach ($temp as $key => $val) {
//                $arr = array();
//                $arr['eservice_id'] = $eserviceId;
//                $arr['student_id'] = $val['student_id'];
//                $arr['updated_details'] = $val['new_subject_id'];
//                $arr['previous_details'] = $val['prev_subject_id'];
//                $studentEservices[] = $arr;
//            }
//            
//            $feesData['otherDetails'] = json_encode($studentEservices);
//            $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
//            $params['student_fee_id'] = $studentFeeId;
//            $params['no_of_units'] = $noOfUnits;
//            $params['payment_method'] = $postParams['paymentMethod'];
//            $params['fees'] = $eserviceFees['totalFees'];
//            if (!Yii::$app->session->getIsActive()) {
//                Yii::$app->session->open();
//            }
//            Yii::$app->session['eserviceParams'] = $params;
//            Yii::$app->session->close();
//            $this->redirect('/payment/payu/eservice');
//        }
//        return $this->render('chnge-subject', [
//                    'subjects' => $alreadyRegisteredSubjects,
//                    'previousSubjects' => $previousSubjects,
//                    'tocSubjects' => $tocSubjects,
//                    'model' => $model
//        ]);
//    }
    
    private function _getChangeSubject($subjects){
        $temp = array();
        foreach ($subjects as $subject) {
            if (isset($subject['new_subject']) && !empty($subject['new_subject'])) {
                $temp[] = array(
                    "student_id" => Yii::$app->student->identity->id,
                    "new_subject_id" => $subject['new_subject'],
                    "prev_subject_id" => $subject['prev_subject']
                );
            }
        }
        return $temp;
    }
    public function actionChangeCourse($guid){
        $applicationStatus = Yii::$app->student->identity->application_status;
        if($applicationStatus == \common\models\Student::APPLICATION_STATUS_APPROVED){   
            throw new \components\exceptions\AppException('You are not allowed to perform this action.', 403);
        }
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $courseCode = Yii::$app->student->identity->course_code;
        $courseName = Course::getNameByCode($courseCode);
        $eserviceModel = $this->_validateEservice($guid, [Eservice::CHANGE_COURSE]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\ChangeCourse;
        $courses = \common\models\Course::getAllCourseDropdown();
         $temp = array();
       if (Yii::$app->request->isPost) {   
            $postParams = Yii::$app->request->post();      
            $changeCourse = $postParams['change_course'];
            $eserviceId = Eservice::CHANGE_COURSE;
            if (empty($postParams['paymentMethod'])) {
                $this->setErrorMessage('Before payment please select a payment method.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-course?guid='.$guid]));
            }
            
            if (empty($postParams['change_course'])) {
                $this->setErrorMessage('Please Choose atleast one subject');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-course?guid='.$guid]));
            }  
            $noOfUnits = 1;
            $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
            // Save Student Fee & Student Fee Detail                   
            $feesData = array();
            $feesData = $eserviceFees;
            $feesData[\common\models\FeeDetail::CHANGE_COURSE] = $eserviceFees['eservice_fee'];
            unset($feesData['eservice_fee']);
            // Saving in EserviceDetails in Session
            $temp = array();
            $temp['eservice_id'] = $eserviceId;
            $temp['student_id'] = Yii::$app->student->identity->id;
            $temp['updated_details'] = $changeCourse;   
            $studentEservices[] = $temp;
            $feesData['otherDetails'] = json_encode($studentEservices);
            $feesData['eserviceId'] = $eserviceId;
            $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
            $params['student_fee_id'] = $studentFeeId;
            $params['no_of_units'] = $noOfUnits;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $eserviceFees['totalFees'];
            if (!Yii::$app->session->getIsActive()) {
                Yii::$app->session->open();
            }
            Yii::$app->session['eserviceParams'] = $params;
            Yii::$app->session->close();
            if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                $this->redirect('/payment/icici/eservice');
            } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                $this->redirect('/payment/sab-paisa/eservice');
            } else{
                $this->redirect('/payment/payu/eservice');
            }
        }
        return $this->render('change-course', [
                    'model' => $model,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'courseCode' => $courseCode,
                    'courseName' => $courseName,
                    'courses' => $courses,
                    'eserviceModel' => $eserviceModel,
                    'studentId' =>$this->studentId,
        ]);
        
       
    }
        
    public function actionRemoveToc($guid){
//        \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentId' => 2660841,
//                    'studentFeeId' => 9219032
//                ]);exit;       
        $streamCode = Yii::$app->student->identity->stream_code;
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $isresult = Yii::$app->student->identity->is_result;
        
       if((Yii::$app->student->identity->is_appear == Student::IS_APPEAR_YES) || ($isresult == Student::IS_RESULT_PASS)){
           throw new \components\exceptions\AppException('You are not allowed to apply this eservice');
       }
       
        $eserviceModel = $this->_validateEservice($guid, [Eservice::REMOVE_TOC]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\RemoveToc;
        $params['isToc'] = Student::IS_TOC_YES;
        $previous_subject = \common\models\StudentSubject::getStudentSubject($this->studentId, $params);
        
        if(empty($previous_subject)){
            throw new \components\exceptions\AppException('You are not allowed to perform this action', 404);
        }
        $subject = \common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id, 
                ['notToc' => 1]);
        $temp = array();
        
        
        if (Yii::$app->request->isPost) {   
            $postParams = Yii::$app->request->post();    
            
            if (empty($postParams['remove_subject'])) {
                $this->setErrorMessage('Please Choose TOC subject to remove');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/remove-toc?guid='.$guid]));
            }
            
            if (empty($postParams['paymentMethod'])) {
                $this->setErrorMessage('Before payment please select a payment method.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/remove-toc?guid='.$guid]));
            }
            
            $subject_code = $postParams['remove_subject'];
            $eserviceId = Eservice::REMOVE_TOC;
            
            $noOfUnits = 1;

            $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
            
            // Save Student Fee & Student Fee Detail
            $feesData = array();
            $feesData['totalFees'] = $eserviceFees['totalFees'];
            $feesData[\common\models\FeeDetail::REMOVE_TOC] = $eserviceFees['eservice_fee'];
            // Saving in EserviceDetails in Session
            $temp = array();
            $temp['eservice_id'] = $eserviceId;
            $temp['student_id'] = Yii::$app->student->identity->id;
            $temp['previous_details'] = json_encode($previous_subject);
            $temp['updated_details'] = $subject_code;   
            $studentEservices[] = $temp;
            $feesData['otherDetails'] = json_encode($studentEservices);
            $feesData['eserviceId'] = $eserviceId;
            $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
            $params['student_fee_id'] = $studentFeeId;
            $params['no_of_units'] = $noOfUnits;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $eserviceFees['totalFees'];
            if (!Yii::$app->session->getIsActive()) {
                Yii::$app->session->open();
            }
            Yii::$app->session['eserviceParams'] = $params;
            Yii::$app->session->close();
            if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                $this->redirect('/payment/icici/eservice');
            } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                $this->redirect('/payment/sab-paisa/eservice');
            } else{
                $this->redirect('/payment/payu/eservice');
            }
        }
        return $this->render('remove-toc', [
                    'model' => $model,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'eserviceModel' => $eserviceModel,
                    'studentId' =>$this->studentId,
                    'previous_subject' => $previous_subject,
                    'subject' => $subject,
        ]);
    }
    
    public function actionRemoveSubject($guid)
    {   
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $streamCode = Yii::$app->student->identity->stream_code;
        $payStatus = Yii::$app->student->identity->pay_status;
        $isresult = Yii::$app->student->identity->is_result;
        
        if((Yii::$app->student->identity->is_appear == Student::IS_APPEAR_YES) || ($isresult == Student::IS_RESULT_PASS)){
            throw new \components\exceptions\AppException('You are not allowed to apply this eservice');
        }
       
        $eserviceModel = $this->_validateEservice($guid, [Eservice::REMOVE_SUBJECT]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\RemoveSubject;
        $subjectParams = [
       'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
       'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,     
   ];
        $studentSubjects = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectParams);        

        $registeredSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
      
        $eligibleSubjects = \common\models\StudentSubject::getSubjectsEligibleForRemove($this->studentId);
        if (Yii::$app->request->isPost) {

            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){
                $postParams = Yii::$app->request->post();
                $removeSubject = $postParams['remove_subject'];
                
                //elegibility check for exam fee paid 
                $examSubjects = \common\models\StudentExamSubject::getStudentExamSubjects($this->studentId);
                if (in_array($removeSubject, $examSubjects)){
                    throw new \components\exceptions\AppException('Not Elegible to remove this subject. As you have already paid the Exam Fee for this subject');
                }
                
                $eserviceId = Eservice::REMOVE_SUBJECT;
                $noOfUnits = 1;
                $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);
                
                // Save Student Fee & Student Fee Detail
                $feesData = array();
                $feesData['totalFees'] = $eserviceFees['totalFees'];
                $feesData[\common\models\FeeDetail::REMOVE_SUBJECT] = $eserviceFees['eservice_fee'];
                // Saving in EserviceDetails in Session
                $arr = array();
                $arr['eservice_id'] = $eserviceId;
                $arr['student_id'] = $this->studentId;
                $arr['updated_details'] = $removeSubject;
                $arr['previous_details'] = json_encode($registeredSubjects);
                $studentEservices[] = $arr;
                
                $feesData['otherDetails'] = json_encode($studentEservices);
                $feesData['eserviceId'] = $eserviceId;
                $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                $params['student_fee_id'] = $studentFeeId;
                $params['no_of_units'] = $noOfUnits;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $eserviceFees['totalFees'];
                if (!Yii::$app->session->getIsActive()) {
                    Yii::$app->session->open();
                }
                Yii::$app->session['eserviceParams'] = $params;
                Yii::$app->session->close();
                if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                    $this->redirect('/payment/icici/eservice');
                } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                    $this->redirect('/payment/sab-paisa/eservice');
                } else{
                    $this->redirect('/payment/payu/eservice');
                }
            }
        }
        return $this->render('remove-subject', [
                    'studentSubjects' => $studentSubjects,
                    'eligibleSubjects' => $eligibleSubjects,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'eserviceModel' => $eserviceModel,
        ]);
    } 
    
    public function actionChangeSubject($guid){
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $streamCode = Yii::$app->student->identity->stream_code;
        $payStatus = Yii::$app->student->identity->pay_status;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::CHANGE_SUBJECT]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\ChangeSubject;
        $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
        $eligibleSubjects = \common\models\StudentSubject::getSubjectsEligibleForChange($this->studentId);
        if(empty($eligibleSubjects)){
            throw new \components\exceptions\AppException('You are not elegible to avail this E-Service !!', 404);
        }
        $tocSubjects = [];
        if ($previousSubjects !== NULL) {
            foreach ($previousSubjects as $value) {
                $tocSubjects[$value['subject_code']] = $value['subject_name']. '-'. $value['subject_code'];
            }
        }
        $tocSubjectsCount = count($previousSubjects);
        $existingSubjectsCount = count($alreadyRegisteredSubjects);
        $noOfUnits = 1;
        if (Yii::$app->request->isPost) {

            $otpValidation = self::checkForOtpBypass();
            if($otpValidation == true){

                $postParams = Yii::$app->request->post();
                $newSubjectCode = $postParams['new_subject'];
                $previousSubjectCode = $postParams['previous_subject'];
                $courseGroupNewSubject = \common\models\CourseGroupSubject::getCode($newSubjectCode);
        
                //check for vocational subjects are only for stream 1 students
                if($streamCode != \common\models\Stream::STREAM_1CODE && in_array($courseGroupNewSubject, [\common\models\CourseGroup::SEC_VOCATIONAL_GROUP, \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP])){
                    throw new \components\exceptions\AppException('Invalid Subjects Selected');
                }
                
                if ($streamCode == \common\models\Stream::STREAM_1CODE){
                    $this->_checkCourseGroupValidation($previousSubjectCode, $courseGroupNewSubject);
                }
                $eserviceId = Eservice::CHANGE_SUBJECT;
                if (empty($postParams['paymentMethod'])) {
                    $this->setErrorMessage('Before payment please select a payment method.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject?guid='.$guid]));
                }
            
                $registeredSubjectCodes = array_keys($alreadyRegisteredSubjects);
                $tocSubjectCodes = ArrayHelper::getColumn($previousSubjects, 'subject_code');
                
                if(in_array($newSubjectCode, $registeredSubjectCodes)){
                    $this->setErrorMessage('You have aleady registered for this subject');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject?guid='.$guid]));
                }
                
                if(in_array($newSubjectCode, $tocSubjectCodes)){
                    $this->setErrorMessage('You have aleady taken TOC of this subject');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject?guid='.$guid]));
                }
                if(in_array($newSubjectCode, $eligibleSubjects)){
                    $this->setErrorMessage('You have aleady registered for this subject');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject?guid='.$guid]));
                }
                
                // $noOfUnits = 1; // commented as moved above 
                $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);
                
                // Save Student Fee & Student Fee Detail
                $feesData = array();
                $feesData['totalFees'] = $eserviceFees['totalFees'];
                $feesData[\common\models\FeeDetail::CHANGE_SUBJECT] = $eserviceFees['eservice_fee'];
                // Saving in EserviceDetails in Session
                $previousSubject = \common\models\StudentSubject::findByStudentId($this->studentId, array('subjectCode' => $previousSubjectCode));
                if(isset($perviousSubject['result']) && !in_array($previousSubject['result'],[\common\models\StudentSubject::IS_FAILED, \common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE]) ){
                    $this->setErrorMessage('Not Eligible for Change');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-subject?guid='.$guid]));
                }
                $params = [];
                $arr = array();
                $arr['eservice_id'] = $eserviceId;
                $arr['student_id'] = $this->studentId;
                $arr['updated_details'] = $newSubjectCode;
                $arr['previous_details'] = $previousSubjectCode;
                $arr['comments'] = $previousSubject['result'];

                // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                // to sent the converted payment amount in INR
                if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                    $this->addInParams($params,['inr' => 1]);
                    // $this->addInParams($arr,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                }
                
                $studentEservices[] = $arr;
                
                $feesData['otherDetails'] = json_encode($studentEservices);
                $feesData['eserviceId'] = $eserviceId;
                $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                $params['student_fee_id'] = $studentFeeId;
                $params['no_of_units'] = $noOfUnits;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $eserviceFees['totalFees'];
                if (!Yii::$app->session->getIsActive()) {
                    Yii::$app->session->open();
                }
                Yii::$app->session['eserviceParams'] = $params;
                Yii::$app->session->close();
                if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                    $this->redirect('/payment/icici/eservice');
                } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                    $this->redirect('/payment/sab-paisa/eservice');
                } else{
                    $this->redirect('/payment/payu/eservice');
                }
            }
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('change-subject', [
                    'subjects' => $alreadyRegisteredSubjects,
                    'previousSubjects' => $previousSubjects,
                    'tocSubjects' => $tocSubjects,
                    'eligibleSubjects' => $eligibleSubjects,
                    'model' => $model,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'eserviceModel' => $eserviceModel,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'studentId' =>$this->studentId
        ]);
    }
    
    private function _checkCourseGroupValidation($previousSubjectCode, $courseGroupNewSubject){
        $courseGroupPrevSubject = \common\models\CourseGroupSubject::getCode($previousSubjectCode);
        $studentSubjectsByCourseGroup = \common\models\StudentSubject::getStudentSubjectByCourseGroup($this->studentId);
        $courseGroup = \common\models\CourseGroup::findById($courseGroupNewSubject);
        if(isset($studentSubjectsByCourseGroup[$courseGroupNewSubject]) && !empty($studentSubjectsByCourseGroup[$courseGroupNewSubject])){
            $studentSubjectsByCourseGroup[$courseGroupNewSubject] = $studentSubjectsByCourseGroup[$courseGroupNewSubject] + 1;
        }else{
            $studentSubjectsByCourseGroup[$courseGroupNewSubject] = 1;
        }

        if(isset($studentSubjectsByCourseGroup[$courseGroupPrevSubject]) && !empty($studentSubjectsByCourseGroup[$courseGroupPrevSubject])){
            $studentSubjectsByCourseGroup[$courseGroupPrevSubject] = $studentSubjectsByCourseGroup[$courseGroupPrevSubject] - 1;
        }

        if(isset($studentSubjectsByCourseGroup[$courseGroup['id']])){
            if($studentSubjectsByCourseGroup[$courseGroup['id']] > $courseGroup['max_limit']){
                $this->setErrorMessage("Already selected subjects for the same Group - {$courseGroup['name']}");
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/chnge-subject']));
            }
        }
    }
    
    public function actionAddToc($guid){

        $streamCode = Yii::$app->student->identity->stream_code;
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $email = Yii::$app->student->identity->email;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::ADD_TOC]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\AddToc;
        
        $subjectParams = [
            'orderBy' => ['student_subject.subject_code' => SORT_ASC],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'notToc' => 1,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ];
        $registeredSubjects = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectParams);
        
        $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
        $tocAppliedSubjects = \common\models\StudentSubject::findByStudentId($this->studentId, 
                                array('isToc' => \common\models\StudentSubject::IS_TOC_YES, 'selectCols' => array('subject_code', 'is_transfer_of_credit'),'resultCount' => ModelCache::RETURN_ALL));
        
        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
        $tocSubjects = [];
        $rejectedToc = [];
        if ($previousSubjects !== NULL) {
            foreach ($previousSubjects as $value) {
                $tocSubjects[$value['subject_code']] = $value['subject_name']. '-'. $value['subject_code'];
                if($value['transfer_of_credit_status'] == \common\models\StudentSubject::TOC_STATUS_REJECTED){
                    $rejectedToc[] = $value['subject_code'];
                }
            }
        }
        $tocSubjectsCount = count($tocAppliedSubjects);
        $existingSubjectsCount = count($alreadyRegisteredSubjects);
        
        $student = \common\models\Student::findById(Yii::$app->student->identity->id);

        if (empty($student)) {
            throw new \components\exceptions\AppException('No student found with the given details !!', 404);
        }else{
            $model->previous_board = $student['previous_board'];
            $model->previous_passing_year = $student['previous_year_of_passing'];
            $model->previous_roll_number = $student['previous_roll_number'];
            $model->is_toc = $student['is_toc'];
        }
        
        $board = \common\models\Board::findByCode($model->previous_board);
        if($tocSubjectsCount >= $board['toc_subjects_limit']){
           throw new \components\exceptions\AppException('You are not eligible for TOC');
        }
        $pendingAddSubjects = \common\models\StudentEservice::checkPendingRequests(Yii::$app->student->identity->id, Eservice::ADD_SUBJECT);
        $pendingTOCSubjects = \common\models\StudentEservice::checkPendingRequests(Yii::$app->student->identity->id, Eservice::ADD_TOC);
        $pendingRequestsCount = $pendingAddSubjects + $pendingTOCSubjects;
        if (!$this->_checkMaximumSubjectValidation($existingSubjectsCount, $pendingRequestsCount)) {
           throw new \components\exceptions\AppException('You are not eligible for TOC');
        }
        $noOfUnits = 1;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $postParams = Yii::$app->request->post();
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            if ($model->validate() && $model->validateTOCSubject()) {
                
                $otpValidation = self::checkForOtpBypass();
                if($otpValidation == true){
                    $media_id = Eservice::uploadFile($model);
                    if($media_id > 0){
                        $comments = json_encode($postParams['AddToc']);
                        $previousSubjectCode = $postParams['AddToc']['previous_subject'];

                        $eserviceId = Eservice::ADD_TOC;
                        if (empty($postParams['paymentMethod'])) {
                            $this->setErrorMessage('Before payment please select a payment method.');
                            return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-toc?guid='.$guid]));
                        }

                        if (empty($previousSubjectCode) || $previousSubjectCode == '') {
                            $this->setErrorMessage('Please choose TOC Subject');
                            return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-toc?guid='.$guid]));
                        }
                        $registeredSubjectCodes = array_keys($alreadyRegisteredSubjects);
                        $tocSubjectCodes = ArrayHelper::getColumn($previousSubjects, 'subject_code');

                        if(in_array($previousSubjectCode, $registeredSubjectCodes)){
                            $this->setErrorMessage('You have aleady registered for this subject');
                            return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-toc?guid='.$guid]));
                        }

                        if(in_array($previousSubjectCode, $tocSubjectCodes)){
                            $this->setErrorMessage('You have aleady taken TOC of this subject');
                            return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-toc?guid='.$guid]));
                        }

                        // $noOfUnits = 1; // commented as already defined above
                        $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                            'studentModel' => $this->_studentModel
                        ]);

                        // Save Student Fee & Student Fee Detail
                        $feesData = array();
                        $feesData['totalFees'] = $eserviceFees['totalFees'];
                        $feesData[\common\models\FeeDetail::ADD_TOC] = $eserviceFees['eservice_fee'];
                        // Saving in EserviceDetails in Session

                        $arr = array();
                        $arr['eservice_id'] = $eserviceId;
                        $arr['student_id'] = $this->studentId;
                        $arr['updated_details'] = $previousSubjectCode;
                        $arr['comments'] = $comments;
                        $arr['media_id'] = $media_id;
                        
                        // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                        // to sent the converted payment amount in INR
                        if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                            $this->addInParams($params,['inr' => 1]);
                            // $this->addInParams($arr,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                        }

                        $studentEservices[] = $arr;


                        $feesData['otherDetails'] = json_encode($studentEservices);
                        $feesData['eserviceId'] = $eserviceId;
                        $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                        $params['student_fee_id'] = $studentFeeId;
                        $params['no_of_units'] = $noOfUnits;
                        $params['payment_method'] = $postParams['paymentMethod'];
                        $params['fees'] = $eserviceFees['totalFees'];
                        if (!Yii::$app->session->getIsActive()) {
                            Yii::$app->session->open();
                        }
                        Yii::$app->session['eserviceParams'] = $params;
                        Yii::$app->session->close();
                        if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                            $this->redirect('/payment/icici/eservice');
                        } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                            $this->redirect('/payment/sab-paisa/eservice');
                        } else{
                            $this->redirect('/payment/payu/eservice');
                        }
                    }
                }
            }else{
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('add-toc', [
                    'subjects' => $alreadyRegisteredSubjects,
                    'previousSubjects' => $previousSubjects,
                    'tocSubjects' => $tocSubjects,
                    'model' => $model,
                    'student' => $student,
                    'registeredSubjects' => $registeredSubjects,
                    'mobile_no' => $mobileNo,
                    'email' => $email,
                    'rejectedToc' => $rejectedToc,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    
    public function actionDuplicateIdCard($guid)
    {
        $eserviceModel = $this->_validateEservice($guid,[Eservice::IDENTITY_CARD]);
        
        $applicationStatus = Yii::$app->student->identity->application_status;
        if ($applicationStatus != \common\models\Student::APPLICATION_STATUS_APPROVED) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        $model = new \frontend\models\eservices\DuplicateIdCardForm;
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
                $media_id = Eservice::uploadFile($model);
                if($media_id > 0){
                    $paymentType = $postParams['paymentMethod'];
                    $eserviceId = $model->document_type;
                    // $noOfUnits = 1; // commented as moved above
                    $params = [];
                    $studentData = [];

                    if ($model->enrollment_no) {
                        $params['enrollmentNumber'] = $model->enrollment_no;
                    }

                    $studentModel = \common\models\Student::findByKeys($params);

                    if (empty($studentModel)) {
                        throw new \components\exceptions\AppException('No student found with the given details !!', 404);
                    }

                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::DUPLICATE_DOCUMENT] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);

                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['document'] = $model->document_type;
                    $temp['media_id'] = $media_id;

                    // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                    // to sent the converted payment amount in INR
                    if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                        $this->addInParams($params,['inr' => 1]);
                        // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                    }

                    $studentEservices[] = $temp;

                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                
            }else{
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('duplicate-id-card', [
                    'model' => $model,
                    'guid' => $guid,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    private function _validateEservice($guid, $eserviceIds = []){
        $eserviceModel = Eservice::findByGuid($guid);
        $title = $eserviceModel['title'];
        $eserviceId = $eserviceModel['id'];
        $status = $eserviceModel['is_active'];
        $studentId = Yii::$app->student->identity->id;

        if($status == false || !in_array($eserviceId, $eserviceIds)){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        //Unpaid students cannot apply for eservices
        $payStatus = Yii::$app->student->identity->pay_status;
        if ($payStatus == \common\models\Student::PAY_STATUS_UNPAID) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        //Rejected Students can't apply eservices
        $applicationStatus = Yii::$app->student->identity->application_status;
        if ($applicationStatus == \common\models\Student::APPLICATION_STATUS_REJECTED || $applicationStatus == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED ) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        $courseCode = Yii::$app->student->identity->course_code;
        if($courseCode == \common\models\Course::SECONDARY && $eserviceId == Eservice::X_PASSING_YEAR_CHANGE){
            throw new \components\exceptions\AppException('You are not allowed to access this eservice ', 403);
        }
        
        /*$existingLearner = Yii::$app->student->identity->existing_learner;
        if ($existingLearner == \common\models\Student::IS_EXISTING_LEARNER_YES && in_array($eserviceId, array(
                                                                    Eservice::ADD_TOC
                                                                    ))) {
            throw new \components\exceptions\AppException('You are not allowed to access this eservice ', 403);
        }*/
        
        $params['validUpto'] = $eserviceModel['valid_upto'];
        $params['academicCode'] = Yii::$app->student->identity->academic_year_code;
        $params['blockCode'] = Yii::$app->student->identity->block_code;
        $params['streamCode'] = Yii::$app->student->identity->stream_code;
        $params['result'] = Yii::$app->student->identity->is_result;
        $params['validationType'] = $eserviceModel['validation_type'];
        $params['eserviceId'] = $eserviceId;
        Eservice::checkValidation($params, $studentId);

        return $eserviceModel;
    }
    
    public function actionChangeAddress($guid){
        $eserviceModel = $this->_validateEservice($guid, array(Eservice::CHANGE_PERMANENT_ADDRESS, Eservice::CHANGE_CORRESPONDENCE_ADDRESS));
        if($eserviceModel['id'] == Eservice::CHANGE_PERMANENT_ADDRESS){
            $type = \common\models\StudentAddress::TYPE_PERMANENT;
            $title = 'Change Permanent Address';
        }elseif($eserviceModel['id'] == Eservice::CHANGE_CORRESPONDENCE_ADDRESS){
            $type = \common\models\StudentAddress::TYPE_CORRESPONDENCE;
            $title = 'Change Correpondence Address';
        }
        $model = new \frontend\models\eservices\ChangeAddress;
        $model->loadAddressDetails(Yii::$app->student->identity->id, $type);
        $prevAddress['house_no'] = $model->house_no;
        $prevAddress['street'] = $model->street;
        $prevAddress['village'] = $model->village;
        $prevAddress['state'] = $model->state;
        $prevAddress['district'] = $model->district;
        $prevAddress['pincode'] = $model->pincode;
        $prevAddress['std_code'] = $model->std_code;
        $prevAddress['telephone'] = $model->telephone;
        $prevAddress = json_encode($prevAddress);
        $noOfUnits = 1;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $newAddress = json_encode($postParams['ChangeAddress']);
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $media_id = Eservice::uploadFile($model);
            if($media_id > 0){
                $paymentType = $postParams['paymentMethod'];
                $eserviceId = $eserviceModel['id'];
                // $noOfUnits = 1; // commented here as moved above 
                $studentData = [];
                $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                // Save Student Fee & Student Fee Detail
                $feesData = array();
                $feesData = $eserviceFees;
                if($eserviceId == Eservice::CHANGE_PERMANENT_ADDRESS){
                    $feesData[\common\models\FeeDetail::CHANGE_PERMANENT_ADDRESS] = $eserviceFees['eservice_fee'];
                }
                
                if($eserviceId == Eservice::CHANGE_CORRESPONDENCE_ADDRESS){
                    $feesData[\common\models\FeeDetail::CHANGE_CORRESPONDENCE_ADDRESS] = $eserviceFees['eservice_fee'];
                }
                unset($feesData['eservice_fee']);

                $params = []; 
                $temp = array();
                $temp['eservice_id'] = $eserviceId;
                $temp['student_id'] = Yii::$app->student->identity->id;
                $temp['media_id'] = $media_id;
                $temp['updated_details'] = $newAddress;
                $temp['previous_details'] = $prevAddress;

                // if foreign student and paying with INR, setting 'inr' flag in session for basePayment Eservice payment initTransaction
                // to sent the converted payment amount in INR
                if($this->_studentModel['admission_type'] == Student::ADMISSION_TYPE_FOREIGN && !empty($postParams['inr'])){
                    $this->addInParams($params,['inr' => 1]);
                    // $this->addInParams($temp,['paid_in_inr' => 1]); // to mark if is paid in INR uncomment if required 
                }

                $studentEservices[] = $temp;

                $feesData['otherDetails'] = json_encode($studentEservices);
                $feesData['eserviceId'] = $eserviceId;
                $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                $params['student_fee_id'] = $studentFeeId;
                $params['no_of_units'] = $noOfUnits;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $eserviceFees['totalFees'];
                $this->setSession($params);
                if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                    $this->redirect('/payment/icici/eservice');
                } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                    $this->redirect('/payment/sab-paisa/eservice');
                } else{
                    $this->redirect('/payment/payu/eservice');
                }
            }else{
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
            
        } else {
            // to show value in INR for Foreign Student only before submit 
            if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN){
                $eserviceFees = $this->getServiceFee($eserviceModel['id'], $noOfUnits);
            }
        }
        return $this->render('change-address', [
                    'model' => $model,
                    'guid' => $guid,
                    'title' => $title,
                    'eserviceFees' => isset($eserviceFees) ? $eserviceFees : [],
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionDivyangForm($guid)
    {
        $streamCode = Yii::$app->student->identity->stream_code;
        
        if(!in_array($streamCode, array( \common\models\Stream::STREAM_1CODE,  \common\models\Stream::STREAM_2CODE))){
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        
        $eserviceModel = $this->_validateEservice($guid, array(Eservice::DIVYANG));
        Eservice::checkDivyangValidation( Yii::$app->student->identity->id);
        $title = 'Divyang Form';
        $model = new \frontend\models\eservices\DivyangForm;
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $transaction = \Yii::$app->db->beginTransaction();

            try {
                $pendingRequests = \common\models\StudentEservice::checkPendingRequests(Yii::$app->student->identity->id, Eservice::DIVYANG);
                if($pendingRequests > 0){
                    throw new \components\exceptions\AppException('Request already submitted with the given details !!', 404);
                }
                $postParams = Yii::$app->request->post();
                $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');

                $model->photo = UploadedFile::getInstance($model, 'photo');
                $photo_media_id = $model->uploadPhoto($model);
                $model->aadhar = UploadedFile::getInstance($model, 'aadhar');
                $aadhar_media_id = $model->uploadAadhar($model);
                $media_id = Eservice::uploadFile($model);
                if ($photo_media_id > 0 && $aadhar_media_id > 0 && $media_id > 0) {

                    $eserviceId = $eserviceModel['id'];
                    $noOfUnits = 1;
                    $params = [];
                    $studentData = [];
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::DIVYANG_FEE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    $postParams['DivyangForm']['photo'] = $photo_media_id;
                    $postParams['DivyangForm']['aadhar'] = $aadhar_media_id;
                    $comments = json_encode($postParams['DivyangForm']);
                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['comments'] = $comments;
                    $feesData['eserviceId'] = $eserviceId;
                    $feesData['otherDetails'] = json_encode($temp);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $temp['studentFeeId'] = $studentFeeId;
                    \common\models\StudentEservice::saveDiyvangInfo($temp);
                    $this->setSuccessMessage('Form submitted successfully');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/divyang-form?guid='.$guid]));
                }
                else {
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        return $this->render('divyang', [
                    'model' => $model,
                    'guid' => $guid,
                    'title' => $title,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
   public function actionSendOtp()
    {
        try {
            $params['name'] = Yii::$app->student->identity->name;
            if(isset($_POST['mobile']) && !empty($_POST['mobile'])){
                 $params['mobile'] = $_POST['mobile'];
                 $message = 'Otp Send successfully to Mobile: ' . Yii::$app->student->identity->mobile_no;
            }
            elseif(isset($_POST['email']) && !empty($_POST['email'])){
                $params['email'] = $_POST['email'];
                 $message = 'Otp Send successfully to email: ' . Yii::$app->student->identity->email;
            }else{
                if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC){
                    $params['mobile'] = Yii::$app->student->identity->mobile_no;
                     $message = 'Otp Send successfully to Mobile: ' . Yii::$app->student->identity->mobile_no;
                }else{
                    $params['email'] = Yii::$app->student->identity->email;
                    
                    $message = 'Otp Send successfully to email: ' . Yii::$app->student->identity->email;
               }
                
            }
             $sendOtp = $this->generateAndSendOtp($params);
            
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'modal' => $this->renderAjax('partials/_otp_modal'),
                    'mobileOtpId' => isset($sendOtp['mobileOtpId'])? $sendOtp['mobileOtpId']: '',
                    'emailOtpId' => isset($sendOtp['emailOtpId'])? $sendOtp['emailOtpId']: '',    
                    'message' => $message
        ]);
    }

    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $otpLogModel = \common\models\OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);
            \Yii::$app->session->remove('bruteForce');
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
            \Yii::$app->session->remove('bruteForce');
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? base64_encode($otpLogModel->id) : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? base64_encode($mobileOtpModel->id) : 0
        ];
    }

    
    public function actionValidateOtp()
    {
        if (Yii::$app->request->isAjax) {
            if($this->bruteForceCheck()) {
                throw new \components\exceptions\AppException('Oops! You have exceeded the limit to perform this action.');
            }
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
    
    public function actionBoardChange($guid){
        
        $eserviceModel = $this->_validateEservice($guid,[
                                Eservice::CHANGE_BOARD,
                            ] );
        //Fetching Previous Details
        $previous_detail = $this->fetchPreviousOtherDetails($eserviceModel['id']);
        
        $model = new \frontend\models\eservices\BoardChangeForm();
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            
            // Extra Validation for Previous Qulaification Change
            if($eserviceModel['id'] == Eservice::CHANGE_BOARD){
            }
            if ($model->validate()) {
                $media_id = $model->uploadFile();
                if($media_id > 0){
                    $eserviceId = Eservice::CHANGE_BOARD;
                    $noOfUnits = 1;
                    $params = [];
                    $studentData = [];
                    if(!StudentEservice::checkBoardChange(Yii::$app->student->identity->id, $postParams['BoardChangeForm']['new_details'])){
                        throw new \components\exceptions\AppException('Not Eligible for chosen board !!', 404);
                    }
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceModel['id'], $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                    
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::CHANGE_BOARD_FEE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    
                    $temp = array();
                    $temp['eservice_id'] = $eserviceModel['id'];
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['previous_details'] = $postParams['BoardChangeForm']['previous_details'];
                    $temp['updated_details'] = $postParams['BoardChangeForm']['new_details'];
                    $studentEservices[] = $temp;
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        $type = Eservice::CHANGE_BOARD;
        
        return $this->render('change-board', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $eserviceModel['title'],
                    'previous_detail' => $previous_detail,
                    'type' => $type,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionApplyTranscript($guid){
        
        $eserviceModel = $this->_validateEservice($guid, [Eservice::APPLY_TRANSCRIPT]);
        $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, Eservice::APPLY_TRANSCRIPT);
        if($previousApprovedRequest >= 1){
            throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
        }
        $correspondenceAddress = $this->_getPostalAddress();
        $model = new \frontend\models\eservices\TranscriptForm;
        $title = 'Apply for Transacript';
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $model->address_proof = UploadedFile::getInstance($model, 'address_proof');
            
            if ($model->validate()) {
                $media_id = $model->uploadFile();
                $address_id = $model->uploadAddressProof();
                if($media_id > 0 && $address_id > 0){
                    $eserviceId = $model->correction_type;
                    $noOfUnits = 1;
                    $params = [];
                    $studentData = [];
                    $deliveryType = $postParams['TranscriptForm']['delivery_type'];
                    $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, $deliveryType, [
                        'studentModel' => $this->_studentModel
                    ]);
                    // Save Student Fee & Student Fee Detail
                    $feesData = array();
                    $feesData = $eserviceFees;
                    $feesData[\common\models\FeeDetail::TRANSCRIPT_FEE] = $eserviceFees['eservice_fee'];
                    unset($feesData['eservice_fee']);
                    $postParams['TranscriptForm']['address_proof'] = $address_id;
                    $postParams['TanscriptForm']['passing_certificate'] = $media_id;
                    $comments = json_encode($postParams['TranscriptForm']);
                    $temp = array();
                    $temp['eservice_id'] = $eserviceId;
                    $temp['student_id'] = Yii::$app->student->identity->id;
                    $temp['media_id'] = $media_id;
                    $temp['comments'] = $comments;
                    $temp['delivery_mode'] = $deliveryType;
                    $temp['previous_details'] = $postParams['TranscriptForm']['postal_address'];
                    $temp['updated_details'] = isset($postParams['TranscriptForm']['changed_address']) && !empty($postParams['TranscriptForm']['changed_address'])? $postParams['TranscriptForm']['changed_address'] : "";
                    $studentEservices[] = $temp;
                    
                    $feesData['otherDetails'] = json_encode($studentEservices);
                    $feesData['eserviceId'] = $eserviceId;
                    $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                    $params['student_fee_id'] = $studentFeeId;
                    $params['no_of_units'] = $noOfUnits;
                    $params['payment_method'] = $postParams['paymentMethod'];
                    $params['fees'] = $eserviceFees['totalFees'];
                    $this->setSession($params);
                    if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                        $this->redirect('/payment/icici/eservice');
                    } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                        $this->redirect('/payment/sab-paisa/eservice');
                    } else{
                        $this->redirect('/payment/payu/eservice');
                    }
                }else{
                    $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
                
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('apply-transcript', [
                    'model' => $model,
                    'guid' => $guid, 
                    'title' => $title,
                    'address' => $correspondenceAddress,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionChangeMobileNumber($guid)
    {
        $mobileNo = Yii::$app->student->identity->mobile_no;
        $eserviceModel = $this->_validateEservice($guid, [Eservice::CHANGE_MOBILE_NUMBER]);
        
        // Check if availed this eservice before
        $previousApprovedRequest = StudentEservice::checkOnceApprovedRequest(Yii::$app->student->identity->id, $eserviceModel['id']);
        if($previousApprovedRequest >= 1){
           // throw new \components\exceptions\AppException('You have already availed this eservice ', 403);
        }
        
        $model = new \common\models\Eservice;
       
        $temp = array();
        if (Yii::$app->request->isPost) {
            
            $postParams = Yii::$app->request->post();
            $newMobileNo = $postParams['mobile_no'];
            $mobileType = $postParams['mobile_type'];
            StudentEservice::checkMobileValidation($newMobileNo,$mobileType );
               
            $eserviceId = Eservice::CHANGE_MOBILE_NUMBER;
            if (empty($postParams['paymentMethod'])) {
                $this->setErrorMessage('Before payment please select a payment method.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-mobile-number?guid='.$guid]));
            }
            
            if (empty($postParams['mobile_no'])) {
                $this->setErrorMessage('Mobile No cannot be empty');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-mobile-number?guid='.$guid]));
            }
            
            if (empty($postParams['mobile_type'])) {
                $this->setErrorMessage('Mobile No Type cannot be empty');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/change-mobile-number?guid='.$guid]));
            }
           
            $noOfUnits = 1;

            $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
                      
            // Save Student Fee & Student Fee Detail
            $feesData = array();
            $feesData['totalFees'] = $eserviceFees['totalFees'];
            $feesData[\common\models\FeeDetail::CHANGE_MOBILE_NUMBER] = $eserviceFees['eservice_fee'];
            // Saving in EserviceDetails in Session
            $temp = array();
            $temp['eservice_id'] = $eserviceId;
            $temp['student_id'] = Yii::$app->student->identity->id;
            $temp['updated_details'] = $newMobileNo;
            $temp['previous_details'] = $mobileNo;
            $temp['comments'] =  $mobileType;
            $studentEservices[] = $temp;
            $feesData['otherDetails'] = json_encode($studentEservices);
            $feesData['eserviceId'] = $eserviceId;
            $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
            $params['student_fee_id'] = $studentFeeId;
            $params['no_of_units'] = $noOfUnits;
            $params['payment_method'] = $postParams['paymentMethod'];
            $params['fees'] = $eserviceFees['totalFees'];
            if (!Yii::$app->session->getIsActive()) {
                Yii::$app->session->open();
            }
            Yii::$app->session['eserviceParams'] = $params;
            Yii::$app->session->close();
            if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                $this->redirect('/payment/icici/eservice');
            } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                $this->redirect('/payment/sab-paisa/eservice');
            } else{
                $this->redirect('/payment/payu/eservice');
            }
        }
        return $this->render('change-mobile-number', [
                    'mobile_no' => $mobileNo,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionTocLateFee($guid){
        $eserviceModel = $this->_validateEservice($guid, [Eservice::TOC_LATE_FEE]);
        $eserviceId = $eserviceModel['id'];
        $model = new \frontend\models\eservices\TocLateFee;
        
        $tocAppliedSubjects = \common\models\StudentSubject::findByStudentId($this->studentId, 
                                array('isToc' => \common\models\StudentSubject::IS_TOC_YES, 'selectCols' => array('subject_code','subject.name', 'is_transfer_of_credit'),
                                    'resultCount' => ModelCache::RETURN_ALL,
                                    'joinWithSubject' => 'innerJoin'));
        
        $tocSubjects = [];
        $tocString = '';
        if ($tocAppliedSubjects !== NULL) {
            foreach ($tocAppliedSubjects as $value) {
                $tocSubjects[$value['subject_code']] = $value['name']. '-'. $value['subject_code'];
                $tocString = $tocString .", ". $value['name']. '-'. $value['subject_code'];
            }
        }
        $tocString = trim($tocString, ", ");
        $student = \common\models\Student::findById(Yii::$app->student->identity->id);
        $noOfUnits = count($tocSubjects);
        if($noOfUnits == 0){
            throw new \components\exceptions\AppException('Please add a TOC Subject first in order to pay TOC late fee', 500);
        }
        $eserviceFees = Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL, [
                        'studentModel' => $this->_studentModel
                    ]);
       
        if (empty($student)) {
            throw new \components\exceptions\AppException('No student found with the given details !!', 404);
        }
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $postParams = Yii::$app->request->post();
            if ($model->validate()) {
                $eserviceId = Eservice::TOC_LATE_FEE;
                if (empty($postParams['paymentMethod'])) {
                    $this->setErrorMessage('Before payment please select a payment method.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['eservice/add-toc?guid='.$guid]));
                }
                
                // Save Student Fee & Student Fee Detail
                $feesData = array();
                $feesData['totalFees'] = $eserviceFees['totalFees'];
                $feesData[\common\models\FeeDetail::TOC_LATE_FEE] = $eserviceFees['eservice_fee'];
                
                // Saving in EserviceDetails in Session
                $arr = array();
                $arr['eservice_id'] = $eserviceId;
                $arr['student_id'] = $this->studentId;
                $arr['updated_details'] = $tocString;
                $studentEservices[] = $arr;

                $feesData['otherDetails'] = json_encode($studentEservices);
                $feesData['eserviceId'] = $eserviceId;
                $studentFeeId = \common\models\StudentFee::addEserviceFees($feesData);
                $params['student_fee_id'] = $studentFeeId;
                $params['no_of_units'] = $noOfUnits;
                $params['payment_method'] = $postParams['paymentMethod'];
                $params['fees'] = $eserviceFees['totalFees'];
                if (!Yii::$app->session->getIsActive()) {
                    Yii::$app->session->open();
                }
                Yii::$app->session['eserviceParams'] = $params;
                Yii::$app->session->close();
                if($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_ICICI){
                    $this->redirect('/payment/icici/eservice');
                } elseif ($postParams['paymentMethod'] == \common\models\StudentFee::PAYMENT_MODE_BOI){
                    $this->redirect('/payment/sab-paisa/eservice');
                } else{
                    $this->redirect('/payment/payu/eservice');
                }
                
            }else{
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('toc-late-fee', [
                    'tocSubjects' => $tocSubjects,
                    'model' => $model,
                    'student' => $student,
                    'eserviceFees' => $eserviceFees,
                    'eserviceModel' => $eserviceModel
        ]);
    }
    
    public function actionGetTmaData()
    {
        if (Yii::$app->request->isAjax) {
            $subjectCode = Yii::$app->request->post('subjectCode');
            if (empty($subjectCode)) {
                throw new \components\exceptions\AppException('Subject not found');
            }
            
            $subjectModal = \common\models\StudentSubject::findByStudentId(Yii::$app->student->identity->id, ['subjectCode' => $subjectCode ]);

            $response  =  [
                'success' => 0,
            ];
            
            if (empty($subjectModal)) {
                throw new \components\exceptions\AppException('Data not found');
            }
            else {
                $tmaMediaId = $subjectModal['tma_media_id'];
                if(!empty($tmaMediaId)){
                    $response  =  [
                        'success' => 1,
                    ];
                }
            }
            return \components\Helper::outputJsonResponse($response);
        }
        
    }

    private function bruteForceCheck()
    {           
        return Yii::$app->session->get('bruteForce') >= $this->attempts;
    }

    private function checkForOtpBypass(){
        
        if(!Yii::$app->session->get('mobile_otp_validate') && !Yii::$app->session->get('email_otp_validate')) {
            throw new \components\exceptions\AppException("Sorry, OTP not validated.");
        }

        if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC){
            $logOtpMobile = OtpLogs::findById(Yii::$app->session->get('mobile_otp_validate'), ['sentTo' => Yii::$app->student->identity->mobile_no, 'isVerified' => OtpLogs::VERIFIED]);
            if($logOtpMobile == null) {
                throw new \components\exceptions\AppException("Sorry, OTP not validated.");
            }
            return true;
        }else{
            $logOtpEmail = OtpLogs::findById(Yii::$app->session->get('email_otp_validate'), ['sentTo' => Yii::$app->student->identity->email, 'isVerified' => OtpLogs::VERIFIED]);
            if($logOtpEmail == null) {
                throw new \components\exceptions\AppException("Sorry, OTP not validated.");
            }
            return true;
        }
        return false;
    }

    private function getServiceFee($eserviceId, $noOfUnits, $deliveryType = null, $studentModel = null)
    {
        return Eservice::calculateEserviceFees($eserviceId, $noOfUnits, NULL,[
            'studentModel' => !empty($studentModel) ? $studentModel : $this->_studentModel
        ]);
    }

    private function addInParams(&$paramsArray, $dataToAdd = [])
    {
        $paramsArray = array_merge(
            $paramsArray,
            $dataToAdd
        );
    }

}
