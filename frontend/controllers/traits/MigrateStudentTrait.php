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

/**
 * Trait contains all the functions to migrate student from 10th to 12th.
 * 
 * @author Nitish mallick
 */
trait MigrateStudentTrait
{

    public function actionMigrateStudent()
    {
        if ($this->_studentModel->course_code != \common\models\Course::SECONDARY) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action. You are already registered in Senior Secondary');
        }
        if (!in_array($this->_studentModel->application_status, [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action. Your application is not approved');
        }
        if (!in_array($this->_studentModel->is_result, [
                    Student::IS_RESULT_PASS,
                    Student::IS_RESULT_PASS_ATTEMPTED,
                ])) {
            throw new \components\exceptions\AppException('Your are not allowed to perform this action. Your result status is not passed.');
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $studentModel = new Student;
            $this->_copyBasicDetails($studentModel, $this->_studentModel);
            $this->_copyOtherDetails($studentModel, $this->_studentModel);
            if(!$studentModel->validate()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentModel->getErrors()));
                $transaction->rollBack();
            }
            $studentModel->save();
            $this->_copyAddressDetails($studentModel->id);
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function _copyBasicDetails($studentModel, $studentExistingData)
    {
        print"<pre>";
        var_dump($studentExistingData);
        die;
        $studentModel->academic_year_code = AcademicYear::getActiveAcademicYearCode();
        $studentModel->stream_code = Stream::STREAM_1CODE;
        $studentModel->block_code = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
        $studentModel->course_code = \common\models\Course::SENIOR_SECONDARY;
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
        $studentModel->mobile_no = Yii::$app->security->generateRandomString(10);
        $studentModel->same_as_permanent_address = $studentExistingData->same_as_permanent_address;
    }

    private function _copyOtherDetails($studentModel, $studentExistingData)
    {
        $studentModel->medium_code = $studentExistingData->medium_code;
        $studentModel->social_class_id = $studentExistingData->social_class_id;
        $studentModel->is_exserviceman = $studentExistingData->is_exserviceman;
        $studentModel->disability_id = $studentExistingData->disability_id;
        $studentModel->disadvantage_group_id = $studentExistingData->disadvantage_group_id;
        $studentModel->orphan_id = $studentExistingData->orphan_id;
        $studentModel->guardian_name = $studentExistingData->guardian_name;
        $studentModel->mother_tongue_id = $studentExistingData->mother_tongue_id;
        $studentModel->nationality_id = $studentExistingData->nationality_id;
        $studentModel->religion_id = $studentExistingData->religion_id;
        $studentModel->previous_qualification_id = $studentExistingData->previous_qualification_id;
        $studentModel->part_admission = Student::IS_PART_ADMISSION_NO;
        $studentModel->father_educational_qualification_id = $studentExistingData->father_educational_qualification_id;
        $studentModel->mother_educational_qualification_id = $studentExistingData->mother_educational_qualification_id;
        $studentModel->residence_place_id = $studentExistingData->residence_place_id;
        $studentModel->geographical_area_id = $studentExistingData->geographical_area_id;
        $studentModel->employment_id = $studentExistingData->employment_id;
        $studentModel->extra_curricular_id = $studentExistingData->extra_curricular_id;
        $studentModel->annual_family_income_id = $studentExistingData->annual_family_income_id;
        $studentModel->economically_backward_class_id = $studentExistingData->economically_backward_class_id;
        $studentModel->persuing_pilot_licence = $studentExistingData->persuing_pilot_licence;
        $studentModel->application_for = $studentExistingData->application_for;
        $studentModel->is_toc = Student::IS_TOC_NO;
        $studentModel->previous_board = \common\models\Board::NIOS_BOARD_CODE;
        $studentModel->previous_year_of_passing = $studentExistingData->academic_year_code;
        $studentModel->previous_roll_number = $studentExistingData->enrollment_no;
        $studentModel->x_passing_year = $studentExistingData->academic_year_code;
        $studentModel->x_roll_number = $studentExistingData->enrollment_no;
        $studentModel->x_board = \common\models\Board::NIOS_BOARD_CODE;
        $studentModel->is_enrolled_in_science = $studentExistingData->is_enrolled_in_science;
        $studentModel->is_email_verified = $studentExistingData->is_email_verified;
        $studentModel->is_mobile_verified = $studentExistingData->is_mobile_verified;
        $studentModel->is_books_sent = 0;
        $studentModel->form_step = 1;
        $studentModel->application_status = Student::APPLICATION_STATUS_PENDING;
        $studentModel->pay_status = Student::PAY_STATUS_UNPAID;
        $studentModel->is_nepia = Student::IS_NEPIA_NO;
        $studentModel->command_id = 0;
        $studentModel->is_army_ward = 0;
        $studentModel->is_ftl = 1;
        $studentModel->is_result = 0;
        $studentModel->is_jail = 0;
        $studentModel->is_special_category = 0;
        $studentModel->parent_child_id = $studentExistingData->id;
        $studentModel->other_docname = $studentExistingData->other_docname;
        $studentModel->ip_address = \components\Helper::GetUserIp();
        $studentModel->device_type = \common\models\StudentActivity::getDeviceType();
    }

}
