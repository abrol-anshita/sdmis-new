<?php

namespace frontend\controllers\traits;

use Yii;
use frontend\models\RegistrationForm;
use common\models\Student;
use common\models\Stream;
use common\models\OtpLogs;
use yii\helpers\ArrayHelper;
use common\models\BlockDate;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\ExamBlockDate;
use common\models\AcademicYear;
use common\models\caching\ModelCache;
use common\models\Eservice;
use common\models\Block;
use yii\web\UploadedFile;
use frontend\models\ChangeExamCenterModel;
use common\models\Course;
use common\models\StudentParentChild;
use common\models\StudentProfile;

/**
 * Trait contains all the functions to migrate student from 10th to 12th.
 * 
 * @author Nitish mallick
 */
trait MigrateStudentTrait
{

    public function actionMigrateStudent()
    {
        //if ($this->_studentModel->stream_code == Stream::STREAM_5CODE) {
            $isEligibleForCourseChange = Student::isEligibleForNextCourse($this->_studentModel->id);
            if ($isEligibleForCourseChange['status'] == false) {
                throw new \components\exceptions\AppException($isEligibleForCourseChange['message']);
            }
//        } else {
//            $isEligibleForSrSecondary = \common\models\Student::isEligibleForSrSecondary($this->studentId);
//            if ($isEligibleForSrSecondary['status'] == false) {
//                throw new \components\exceptions\AppException($isEligibleForSrSecondary['message']);
//            }
//        }

        $nameParams = [
            'name' => strtolower($this->_studentModel->name),
            'motherName' => strtolower($this->_studentModel->mother_name),
            'fatherName' => strtolower($this->_studentModel->father_name),
            'dob' => date('Y-m-d', strtotime($this->_studentModel->date_of_birth)),
            'gender' => strtolower($this->_studentModel->gender),
        ];
        $newStudentDataString = \components\Helper::convertParamsToString($nameParams);
        $existStudentModel = Student::findByMasterName($newStudentDataString, [
            'courseCode' => \common\models\Course::SENIOR_SECONDARY,
            // 'existOnly' => true,
            'isDeleted' => 0,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        //Check for master name already exist or not
        if ($existStudentModel) {
            return $this->render('/registration/partials/_duplicate-student-modal', ['studentModel' => $existStudentModel, 'showBackBtn' => true]);
        }

        $existingStudentProfileModel = \common\models\StudentProfile::findByStudentId($this->_studentModel->id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $studentModel = new Student;
            $studentProfileModel = new StudentProfile;
            $this->_copyBasicDetails($studentModel, $this->_studentModel);
            $this->_copyOtherDetails($studentModel, $this->_studentModel);
            $this->_copyProfileDetails($studentProfileModel, $existingStudentProfileModel);
            
            if (!$studentModel->validate()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentModel->getErrors()));
                $transaction->rollBack();
            }
            $studentModel->save();
            $studentProfileModel->student_id = $studentModel->id;
            $studentProfileModel->save();
            
            $this->_copyAddressDetails($studentModel->id);
            $this->_copyDocument($studentModel->id);
            //parent child created for migration of student
            $this->_updateParent($studentModel->id, StudentParentChild::TYPE_UPGRADE_STUDENT);
            $transaction->commit();
            $this->setSuccessMessage('Your details have been successfully copied for ' . Course::getNameByCode($studentModel->course_code) . '. Please go to your dashboard and fill the other form details');
            return $this->redirect(['/home/dashboard']);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionDeleteUnpaidStudent()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request !!');
        }
        $postData = Yii::$app->request->post();

        if (empty($postData['id'])) {
            throw new \components\exceptions\AppException('Missing Required Parameters.');
        }

        Student::deleteSingle($postData['id']);
        return \components\Helper::outputJsonResponse(
        [
            'success' => 1,
            'message' => 'Record Deleted Successfully'
        ]);
        
    }

    private function _copyBasicDetails($studentModel, $studentExistingData, $params = [])
    {
        if ($studentExistingData->stream_code == Stream::STREAM_5CODE) {
            //$nextCourse = Student::checkForNextLevelCourseName($studentExistingData->id);
            $nextCourse = Student::getNextCourse()[$studentExistingData->course_code];
            $streamCode = in_array($nextCourse, [Course::OBE_LEVEL_A, Course::OBE_LEVEL_B, Course::OBE_LEVEL_C]) ? Stream::STREAM_5CODE : Stream::STREAM_1CODE;
            $blockCode = Block::getActiveBlock($streamCode);

            if (empty($blockCode)) {
                throw new \components\exceptions\AppException('No active block found for stream-' . $streamCode);
            }

            $studentModel->academic_year_code = AcademicYear::getActiveAcademicYearCode($streamCode);
            $studentModel->stream_code = $streamCode;
            $studentModel->block_code = $blockCode;
            $studentModel->course_code = $nextCourse;
        } else {
            $studentModel->academic_year_code = !empty($params['academicYearCode']) ? $params['academicYearCode'] : AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            $studentModel->stream_code = !empty($params['streamCode']) ? $params['streamCode'] : Stream::STREAM_1CODE;
            $studentModel->block_code = !empty($params['blockCode']) ? $params['blockCode'] : \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
            $studentModel->course_code = !empty($params['courseCode']) ? $params['courseCode'] : \common\models\Course::SENIOR_SECONDARY;
        }

        $studentModel->regional_code = $studentExistingData->regional_code;
        $studentModel->identity_type = $studentExistingData->identity_type;
        $studentModel->identity_no = $studentExistingData->identity_no;
        $studentModel->existing_learner = Student::IS_EXISTING_LEARNER_NO;
        $studentModel->password_hash = $studentExistingData->password_hash;
        $studentModel->password_reset_token = $studentExistingData->password_reset_token;
        $studentModel->name = $studentExistingData->name;
        $studentModel->father_name = $studentExistingData->father_name;
        $studentModel->mother_name = $studentExistingData->mother_name;
        $studentModel->date_of_birth = $studentExistingData->date_of_birth;
        $studentModel->gender = $studentExistingData->gender;
        $studentModel->aadhaar_number = $studentExistingData->aadhaar_number;
        $studentModel->email = Yii::$app->security->generateRandomString(6) . '@nios.ac.in';
        $studentModel->mobile_no = $studentExistingData->mobile_no;
        $studentModel->same_as_permanent_address = $studentExistingData->same_as_permanent_address;
        $studentModel->master_name = \components\Helper::convertParamsToString([
            'name' => strtolower($studentModel->name),
            'motherName' => strtolower($studentModel->mother_name),
            'fatherName' => strtolower($studentModel->father_name),
            'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
            'gender' => strtolower($studentModel->gender),
        ]);
    }

    private function _copyAddressDetails($studentId)
    {
        $studentAddress = \common\models\StudentAddress::findByStudentId($this->studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);

        if (empty($studentAddress)) {
            return;
        }
        foreach ($studentAddress as $key => $address) {
            $addressModel = new \common\models\StudentAddress;
            $addressModel->student_id = $studentId;
            $addressModel->house_number = $address['house_number'];
            $addressModel->street = $address['street'];
            $addressModel->village = $address['village'];
            $addressModel->district_code = $address['district_code'];
            $addressModel->state_code = $address['state_code'];
            $addressModel->country_code = $address['country_code'];
            $addressModel->pincode = $address['pincode'];
            $addressModel->modified_by = $address['modified_by'];
            $addressModel->address_type = $address['address_type'];
            $addressModel->std_code = $address['std_code'];
            $addressModel->telephone = $address['telephone'];
            if (!$addressModel->validate()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($addressModel->getErrors()));
            }
            $addressModel->save(true);
        }
        return true;
    }

    private function _copyOtherDetails(&$studentModel, $studentExistingData)
    {
        $studentModel->medium_code = $studentExistingData->medium_code;
        $studentModel->social_class_id = $studentExistingData->social_class_id;
        $studentModel->is_exserviceman = $studentExistingData->is_exserviceman;
        $studentModel->disability_id = $studentExistingData->disability_id;
        //$studentModel->orphan_id = $studentExistingData->orphan_id;
        $studentModel->previous_qualification_id = $studentExistingData->previous_qualification_id;
        $studentModel->part_admission = Student::IS_PART_ADMISSION_NO;
        $studentModel->persuing_pilot_licence = $studentExistingData->persuing_pilot_licence;
        $studentModel->application_for = $studentExistingData->application_for;
        $studentModel->is_toc = Student::IS_TOC_NO;
        $studentModel->previous_board = \common\models\Board::NIOS_BOARD_CODE;
        $studentModel->previous_year_of_passing = NULL; //(string)$studentExistingData->academic_year_code;
        $studentModel->previous_roll_number = $studentExistingData->enrollment_no;
        if($studentExistingData->course_code == Course::SECONDARY){
            $studentModel->x_passing_year = NULL; //(string)$studentExistingData->academic_year_code;
            $studentModel->x_roll_number = $studentExistingData->enrollment_no;
            $studentModel->x_board = \common\models\Board::NIOS_BOARD_CODE;
        }
        
        $studentModel->is_enrolled_in_science = $studentExistingData->is_enrolled_in_science;
        $studentModel->is_email_verified = $studentExistingData->is_email_verified;
        $studentModel->is_mobile_verified = $studentExistingData->is_mobile_verified;
        $studentModel->form_step = 1;
        $studentModel->application_status = Student::APPLICATION_STATUS_PENDING;
        $studentModel->pay_status = Student::PAY_STATUS_UNPAID;
        $studentModel->is_nepia = Student::IS_NEPIA_NO;
        $studentModel->command_id = 0;
        $studentModel->is_army_ward = 0;
        $studentModel->is_ftl = 1;
        $studentModel->is_result = 0;
        $studentModel->is_jail = 0;
        $studentModel->is_special_category = $studentExistingData->is_special_category;
        //$studentModel->parent_child_id = $studentExistingData->id;
        $studentModel->alternate_email = $studentExistingData->email;
        $studentModel->alternate_mobile = $studentExistingData->mobile_no;
        $studentModel->other_docname = $studentExistingData->other_docname;
        $studentModel->ip_address = \components\Helper::GetUserIp();
        $studentModel->device_type = \common\models\StudentActivity::getDeviceType();
    }

    private function _copyProfileDetails(&$studentProfileModel, $studentProfileExistingData)
    {
        $studentProfileModel->is_books_sent = 0;
        $studentProfileModel->disadvantage_group_id                   = $studentProfileExistingData->disadvantage_group_id;
        $studentProfileModel->guardian_name                           = $studentProfileExistingData->guardian_name;
        $studentProfileModel->mother_tongue_id                        = $studentProfileExistingData->mother_tongue_id;
        $studentProfileModel->nationality_id                          = $studentProfileExistingData->nationality_id;
        $studentProfileModel->religion_id                             = $studentProfileExistingData->religion_id;
        $studentProfileModel->father_educational_qualification_id     = $studentProfileExistingData->father_educational_qualification_id;
        $studentProfileModel->mother_educational_qualification_id     = $studentProfileExistingData->mother_educational_qualification_id;
        $studentProfileModel->residence_place_id                      = $studentProfileExistingData->residence_place_id;
        $studentProfileModel->geographical_area_id                    = $studentProfileExistingData->geographical_area_id;
        $studentProfileModel->employment_id                           = $studentProfileExistingData->employment_id;
        $studentProfileModel->extra_curricular_id                     = $studentProfileExistingData->extra_curricular_id;
        $studentProfileModel->annual_family_income_id                 = $studentProfileExistingData->annual_family_income_id;
        $studentProfileModel->economically_backward_class_id          = $studentProfileExistingData->economically_backward_class_id;
        $studentProfileModel->orphan_id                               = $studentProfileExistingData->orphan_id;
    }

    private function _copyDocument($studentId)
    {
        $documents = \common\models\StudentDocument::findByStudentId($this->studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if (empty($documents)) {
            return;
        }
        foreach ($documents as $key => $value) {
            $studentDocumentModel = new \common\models\StudentDocument;
            $studentDocumentModel->setAttributes($value);
            $studentDocumentModel->student_id = $studentId;
            $studentDocumentModel->is_approved = \common\models\StudentDocument::IS_APPROVED_NO;
            if (!$studentDocumentModel->validate()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentDocumentModel->getErrors()));
            }
            $studentDocumentModel->save(true);
        }
    }

    private function _updateParent($studentId, $type)
    {
        $oldStudentId = $this->_studentModel->id;
        $studentParentChild = \common\models\StudentParentChild::findByStudentId($oldStudentId,[
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'type' => $type,
        ]);

        if(empty($studentParentChild)){
            $newStudentParentChild= new \common\models\StudentParentChild;
            $newStudentParentChild->student_id = $studentId;
            $newStudentParentChild->parent_id = $oldStudentId;
            $newStudentParentChild->type = $type;
            if (!$newStudentParentChild->save(true, ['student_id','parent_id','type'])) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($newStudentParentChild->getErrors()));
            }

            $oldStudentParentChild= new \common\models\StudentParentChild;
            $oldStudentParentChild->student_id = $oldStudentId;
            $oldStudentParentChild->child_id = $studentId;
            $oldStudentParentChild->type = $type;
            if (!$oldStudentParentChild->save(true, ['student_id','child_id','type'])) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($oldStudentParentChild->getErrors()));
            }
        }else{
            $newStudentParentChild= new \common\models\StudentParentChild;
            $newStudentParentChild->student_id = $studentId;
            $newStudentParentChild->parent_id = $studentParentChild->student_id;
            $newStudentParentChild->type = $type;
            if (!$newStudentParentChild->save(true, ['student_id','parent_id','type'])) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($newStudentParentChild->getErrors()));
            }

            $studentParentChild->child_id = $studentId;
            if (!$studentParentChild->save(true, ['child_id'])) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentParentChild->getErrors()));
            }

        }
    }

    public function actionMigrateStudentLogin()
    {
        if (empty($this->studentId)) {
            return $this->redirect(['/home/dashboard']);
        }
        $studentParentChild = \common\models\StudentParentChild::findByStudentId($this->studentId,[
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        $isChild = Yii::$app->request->get('isChild');
        $isParent = Yii::$app->request->get('isParent');
        if (!empty($studentParentChild['parent_id']) || !empty($studentParentChild['child_id'])){
            
            //check for login : parent or child
            if($isChild == true){
                $parentChild =  $studentParentChild['child_id'];
            }else if($isParent == true){
                $parentChild =  $studentParentChild['parent_id'];
            }
        }
        
        $studentModel = Student::findById($parentChild, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('Oops!! Something went wrong while loggin in');
        }
        
        (new \frontend\models\LoginForm())->loginWithStudentModel($studentModel);
        // Yii::$app->student->login($loginModel, 3600 * 60 * 60);
        return $this->redirect(['/home/dashboard']);
    }

    public function actionChangeDetails()
    {
        $result = Student::isChangeAllowed($this->studentId);
        $resultChangeStream = Student::isStreamChangeAllowed($this->studentId);
        if ($result['status'] == false && $resultChangeStream['status'] == false) {
            throw new \components\exceptions\AppException('You are not allowed to change your details');
        }
        $changeList = [];
        if ($result['status'] == true) {
            $changeList[Eservice::CHANGE_BLOCK] = 'Change Block';
        }
        if ($resultChangeStream['status'] == true) {
            $changeList[Eservice::CHANGE_STREAM] = 'Change Stream';
        }
        $model = new \frontend\models\ChangeDetailsForm;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->load($postData);
            if ($model->change_attribute == Eservice::CHANGE_BLOCK) {
                $blockCode = \common\models\Block::getActiveBlock($this->_studentModel->stream_code);
                return $this->redirect(['/home/change-block', 'updated_details' => Yii::$app->security->hashData($blockCode, Yii::$app->params['hashKey'])]);
            }
            if ($model->change_attribute == Eservice::CHANGE_STREAM) {
                return $this->redirect(['/home/change-stream', 'updated_details' => Yii::$app->security->hashData($model->stream_code, Yii::$app->params['hashKey'])]);
            }
        }

        return $this->render('change-details/index', [
            'model' => $model,
            'changeList' => $changeList,
            'streamCode' => $this->_studentModel->stream_code,
            'courseCode' => $this->_studentModel->course_code
        ]);
    }

    public function actionChangeBlock($updated_details)
    {
        
        $studentModel = Student::findById($this->studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        $updated_details = Yii::$app->security->validateData($updated_details, Yii::$app->params['hashKey']);
        
        if (empty($updated_details)) {
            throw new \components\exceptions\AppException('No details to be updated found');
        }
        $activeBlockCode = Block::getActiveBlock($studentModel->stream_code);
        if (!empty($activeBlockCode) && $activeBlockCode != $updated_details) {
            $updated_details = $activeBlockCode;
        }
        if ($studentModel->pay_status == Student::PAY_STATUS_UNPAID) {
            $activeAcademicYear = AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
            if (!empty($studentModel) && !empty($activeAcademicYear) && $activeAcademicYear != $studentModel->academic_year_code) {
                $studentModel->academic_year_code = $activeAcademicYear;
            }

            $studentModel->block_code = $updated_details;
            $studentModel->save(true, ['block_code', 'academic_year_code']);
            $this->setSuccessMessage("Your application has been successfully moved to Stream 1 Block {$updated_details}");
            return $this->redirect(['/home/dashboard']);
        }

        $studentFee = StudentFee::calculateChangeDetailsFee($this->studentId, [
            'eserviceType' => \common\models\Eservice::CHANGE_BLOCK,
            'updated_details' => $updated_details
        ]);
        return $this->render('change-details/_view-change-details', [
            'model' => $this->_studentModel,
            'studentFee' => $studentFee,
        ]);
    }

    public function actionChangeStream($updated_details)
    {
        $updated_details = Yii::$app->security->validateData($updated_details, Yii::$app->params['hashKey']);
        if (empty($updated_details)) {
            throw new \components\exceptions\AppException('No details to be updated found');
        }
        $studentModel = Student::findById($this->studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        $studentFee = StudentFee::calculateChangeDetailsFee($this->studentId, [
            'eserviceType' => \common\models\Eservice::CHANGE_STREAM,
            'updated_details' => $updated_details
        ]);
        return $this->render('change-details/_view-change-details', [
            'model' => $this->_studentModel,
            'studentFee' => $studentFee,
        ]);
    }

    public function actionChangeExamCenter()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $isEligibleForChange = Student::isEligibleForExamCenterChange($this->studentId);
        if ($isEligibleForChange['status'] == false) {
            $this->setErrorMessage($isEligibleForChange['message']);
            return $this->redirect(['/home/dashboard']);
        }

        $model = new ChangeExamCenterModel();
        $centerData = ChangeExamCenterModel::getCenterData($this->_studentModel->enrollment_no, [
            'regionalCenterCode' => $this->_studentModel->regional_code
        ]);
        $model->current_exam_center_id = $centerData['id'];
        $model->student_id = $this->studentId;
        $model->examCenterData = $centerData;
        $model->mobile_no = $this->_studentModel->mobile_no;

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $centerData = ChangeExamCenterModel::getCenterData($this->_studentModel->enrollment_no, [
                'regionalCenterCode' => $model->regional_center_code
            ]);
            $model->examCenterData = $centerData;
            $result = $model->validateData();
            $model->supporting_document = UploadedFile::getInstance($model, 'supporting_document');
            $mediaId = $model->uploadFile();
            if ($result['status'] == true && !empty($mediaId)) {
                $studentFee = StudentFee::calculateChangeExamCentreFee($this->studentId, [
                    'eserviceType' => Eservice::CHANGE_EXAM_CENTER,
                    'currentExamCenter' => $model->current_exam_center_id,
                    'changeExamCentre' => $model->exam_center_id,
                    'mediaId' => $mediaId,
                    'updatedRecords' => $model->updatedRecords
                ]);
                return $this->render('exam-center/_view.php', [
                    'model' => $this->_studentModel,
                    'studentFee' => $studentFee,
                    'centerData' => $centerData,
                    'selectedCentreId' => $model->exam_center_id
                ]);
            } else {
                $this->setErrorMessage($result['message']);
                return $this->redirect(['/home/dashboard']);
            }
        }

        return $this->render('exam-center/_change-exam-center.php', [
            'model' => $model,
            'centerData' => $centerData
        ]);
    }


    public function actionGetExamCentre()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData) || empty($postData['regionalCenterCode'])) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

        $centerData = ChangeExamCenterModel::getCenterData($this->_studentModel->enrollment_no, [
            'regionalCenterCode' => $postData['regionalCenterCode']
        ]);
        $centerList = [];
        if (!empty($centerData) &&  !empty($centerData['listOfExamCenters'])) {
            $centerList = yii\helpers\ArrayHelper::map($centerData['listOfExamCenters'], 'id', 'name');
        }

        if (empty($centerList)) {
            return  \components\Helper::outputJsonResponse(['success' => 0]);
        }
        asort($centerList);
        $template = $this->renderPartial('exam-center/_dropdown.php', ['dropdownArr' => $centerList, 'prompt' => 'Select Exam Centre']);
        return  \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }


    public function actionSendOtp()
    {
        $email = Yii::$app->student->identity->email;
        if (!empty(Yii::$app->student->identity->parent_child_id)) {
            $email = Yii::$app->student->identity->alternate_email;
        }
        try {
            $sendOtp = $this->generateAndSendOtp([
                'name' => Yii::$app->student->identity->name,
                'email' => $email,
                'mobile' => Yii::$app->student->identity->mobile_no,
            ]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
            'status' => 1,
            'modal' => $this->renderAjax('partials/_otp_modal'),
            'emailOtpId' => $sendOtp['emailOtpId'],
            'mobileOtpId' => $sendOtp['mobileOtpId'],
            'message' => 'Otp Send successfully to Mobile: ' . Yii::$app->student->identity->mobile_no . ' and email: ' . $email
        ]);
    }

    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $emailOtpLogModel = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $emailOtpLogModel->otp);
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($emailOtpLogModel->id) ? $emailOtpLogModel->id : 0,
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
                } else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }

    public function actionReRegister()
    {
        $result = Student::isReRegisterAllowed($this->studentId);
        if ($result['status'] == false) {
            throw new \components\exceptions\AppException('You are not allowed to re-register.');
        }

        $model = new \frontend\models\ChangeDetailsForm;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->load($postData);
            $academicYearCode = AcademicYear::getActiveAcademicYearCode($model->stream_code);
            $blockCode = Block::getActiveBlock($model->stream_code);
            if (empty($academicYearCode) || empty($blockCode)) {
                throw new \components\exceptions\AppException('Active academic year or block is missing.');
            }


            $transaction = Yii::$app->db->beginTransaction();
            try {
                $oldStudentModel = Student::findById($this->studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);

                $oldStudentProfileModel = StudentProfile::findByStudentId($this->studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);

                $oldStudentModel->master_name = $this->_studentModel->master_name . 'R';
                $oldStudentModel->save(true, ['master_name']);

                $studentModel = new Student;
                $studentProfileModel = new StudentProfile;
                $this->_copyBasicDetails($studentModel, $this->_studentModel, [
                    'streamCode' => $model->stream_code,
                    'blockCode' => $blockCode,
                    'academicYearCode' => $academicYearCode,
                    'courseCode' => $this->_studentModel->course_code
                ]);
                $this->_copyOtherDetails($studentModel, $this->_studentModel);
                $this->_copyProfileDetails($studentProfileModel, $oldStudentProfileModel);

                //Check for master name already exist or not
                $masterNameCheck = Student::findByMasterName($studentModel->master_name);
                if(!empty($masterNameCheck) && count($masterNameCheck) > 0){
                    
                    // $exception = 'Student Name:-'.$studentModel->name. "\n Father Name:-".$studentModel->father_name. "\n Mother Name:- ".$studentModel->mother_name . "\n Academic Year:-".$this->_studentModel->academic_year_code. "\n Course:-". Course::getNameByCode($this->_studentModel->course_code). "\n Stream:-".$this->_studentModel->stream_code. " \n Block:-". Block::getNameByCode($this->_studentModel->block_code). "\n Student Id:-".$this->_studentModel->id. "\n Referance Number:-".$this->_studentModel->reference_no. "\n Enrollment No:-".$this->_studentModel->enrollment_no. "\n Application Status:-".$this->_studentModel->application_status ;
                    // throw new \components\exceptions\AppException("".$exception ,0,0,null,false,"Warning: Duplicate Master Name Exist \n Details: \n");
                    return $this->render('/registration/partials/_duplicate-student-modal', ['studentModel' => $studentModel, 'showBackBtn' => true]);
                }
                if (!$studentModel->validate()) {
                    
                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentModel->getErrors()));
                    $transaction->rollBack();
                }
                
                $studentModel->save();
                $this->_copyAddressDetails($studentModel->id);
                $this->_copyDocument($studentModel->id);
                //parent child created for re-register
                $this->_updateParent($studentModel->id, StudentParentChild::TYPE_RE_REGISTER_STUDENT);
                $transaction->commit();
                $this->setSuccessMessage('Your details have been successfully copied. Please go to your dashboard and fill the other form details');
                return $this->redirect(['/home/dashboard']);
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }

        return $this->render('re-register/index', [
            'model' => $model,
            'streamCode' => $this->_studentModel->stream_code,
            'courseCode' => $this->_studentModel->course_code
        ]);
    }

    public function actionPayChangeExamCenterFee()
    {
        $studentEservice = \common\models\StudentEservice::findByStudentId($this->studentId, [
            'eserviceId' => Eservice::CHANGE_EXAM_CENTER,
            'studentFeeIdIsNull' => true,
            'createdOn' => strtotime(Student::CHANGE_EXAM_CENTER_START_DATE)
        ]);

        if (empty($studentEservice)) {
            return $this->redirect(['dashboard']);
        }

        $hallTicketModel = new \frontend\models\HallTicketForm();
        $hallTicketModel->roll_number = $this->_studentModel->enrollment_no;
        $centerData = $hallTicketModel->getCenterData();

        $studentFee = StudentFee::calculateChangeExamCentreFee($this->studentId, [
            'eserviceType' => Eservice::CHANGE_EXAM_CENTER,
            'currentExamCenter' => $studentEservice['previous_details'],
            'changeExamCentre' => $studentEservice['updated_details'],
            'mediaId' => $studentEservice['media_id'],
            'updatedRecords' => []
        ]);

        return $this->render('exam-center/_view.php', [
            'model' => $this->_studentModel,
            'studentFee' => $studentFee,
            'centerData' => $centerData,
            'selectedCentreId' => $studentEservice['updated_details']
        ]);
    }
}
