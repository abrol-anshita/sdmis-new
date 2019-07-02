<?php

namespace common\models;

use Yii;
use yii\base\Model;
use common\models\StudentExamAttendance;
use common\models\caching\ModelCache;
use common\models\Student;

/**
 * StudentExamAttendanceForm form
 */
class StudentExamAttendanceForm extends Model
{

    public $enrollmentNo;
    public $attendance;
    public $errors = [];
    public $successRecords = 0;
    public $failedRecords = 0;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['attendance', 'enrollmentNo'], 'required'],
            [['enrollmentNo'], 'integer'],
            ['enrollmentNo', 'exist',
                'targetClass' => '\common\models\Student',
                'targetAttribute' => ['enrollmentNo' => 'enrollment_no'],
                'filter' => ['is_active' => ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Enrollment No.'
            ],
        ];
    }

    /**
     * Update Student Attendance Data
     * @param type $data
     * @return boolean
     */
    public function save($students = [], $isApiRequest = FALSE)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            
            foreach ($students as $student) {
                if ($isApiRequest) {
                    $attendanceModel = PublicExamAttendance::findByEnrollmentNo($student['enrollmentNo'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'examDate' => date('Y-m-d')
                    ]);
                }
                else {
                    $attendanceModel = PublicExamAttendance::findById($student['id'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'examDate' => date('Y-m-d')
                    ]);
                }
                
                $date = date('d-m-Y');
                if (empty($attendanceModel)) {
                    $this->errors['message'][] = "No student found with enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                    $this->failedRecords++;
                    continue;
                }

                if ((!empty($attendanceModel->attendance) && $attendanceModel->attendance == StudentExamAttendance::ATTENDNACE_TYPE_PRESENT && $isApiRequest == TRUE)) {
                    if (ucfirst(strtolower($student['attendance'])) == StudentExamAttendance::ATTENDNACE_TYPE_ABSENT) {
                        $this->errors['message'][] = "Attendance already marked as preset for enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                        $this->failedRecords++;
                        continue;
                    }
                }

                if (!\yii\helpers\ArrayHelper::isIn(ucfirst(strtolower($student['attendance'])), [
                            StudentExamAttendance::ATTENDNACE_TYPE_PRESENT,
                            StudentExamAttendance::ATTENDNACE_TYPE_ABSENT,
                            StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR,
                        ])) {

                    $this->errors['message'][] = "Oops! No attendance flag found with enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                    $this->failedRecords++;
                    continue;
                }

                $attendanceModel->attendance = ucfirst(strtolower($student['attendance']));
                if (empty($attendanceModel->qr_attendance)) {
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_NO;
                }

                if ($isApiRequest) {
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_YES;
                }
                if ($student['attendance'] == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR && !empty($student['unfairType'])) {
                    $attendanceModel->unfair_type = $student['unfairType'];
                }
                if ($student['attendance'] == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR && !empty($student['remarks'])) {
                    $attendanceModel->remarks = $student['remarks'];
                }
                if ($attendanceModel->save(TRUE, ['attendance', 'qr_attendance', 'unfair_type', 'remarks'])) {
                    $this->successRecords++;
                }
                else {
                    $this->errors['message'][] = "Enrollment -" . $student['enrollmentNo'] . 'not synced.';
                    $this->failedRecords++;
                }
            }
            $this->errors['successCount'] = $this->successRecords;
            $this->errors['failedCount'] = $this->failedRecords;
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            return FALSE;
        }
        return TRUE;
    }
    
    /**
     * Update On Demand Student Attendance Data
     * @param type $data
     * @return boolean
     */
    public function saveOndemand($students = [], $isApiRequest = FALSE)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {

            foreach ($students as $student) {
                if ($isApiRequest) {
                    $studentModel = Student::findByEnrollment($student['enrollmentNo']);
                    if(empty($studentModel)){
                        $this->errors['message'][] = "No student found with enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                        $this->failedRecords++;
                        continue;
                    }
                    $attendanceModel = ExamOnDemand::findByStudentId($studentModel['id'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'confirmDate' => date('Y-m-d')
                    ]);
                }
                else {
                    $attendanceModel = ExamOnDemand::findById($student['id'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'confirmDate' => date('Y-m-d')
                    ]);
                }

                $date = date('d-m-Y');
                if (empty($attendanceModel)) {
                    $this->errors['message'][] = "No student found with enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                    $this->failedRecords++;
                    continue;
                }

                if ((!empty($attendanceModel->attendance) && $attendanceModel->attendance == StudentExamAttendance::ATTENDNACE_TYPE_PRESENT && $isApiRequest == TRUE)) {
                    if (ucfirst(strtolower($student['attendance'])) == StudentExamAttendance::ATTENDNACE_TYPE_ABSENT) {
                        $this->errors['message'][] = "Attendance already marked as preset for enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                        $this->failedRecords++;
                        continue;
                    }
                }

                if (!\yii\helpers\ArrayHelper::isIn(ucfirst(strtolower($student['attendance'])), [
                            StudentExamAttendance::ATTENDNACE_TYPE_PRESENT,
                            StudentExamAttendance::ATTENDNACE_TYPE_ABSENT,
                            StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR,
                        ])) {

                    $this->errors['message'][] = "Oops! No attendance flag found with enrollment no: {$student['enrollmentNo']} on exam date : {$date} .";
                    $this->failedRecords++;
                    continue;
                }

                $attendanceModel->attendance = ucfirst(strtolower($student['attendance']));
                if (empty($attendanceModel->qr_attendance)) {
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_NO;
                }

                if ($isApiRequest) {
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_YES;
                }
                if ($student['attendance'] == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR && !empty($student['unfairType'])) {
                    $attendanceModel->unfair_type = $student['unfairType'];
                }
                if ($student['attendance'] == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR && !empty($student['remarks'])) {
                    $attendanceModel->remarks = $student['remarks'];
                }
                $attendanceModel->modified_on = time();
                if ($attendanceModel->save(TRUE, ['attendance', 'qr_attendance', 'unfair_type', 'remarks', 'modified_on'])) {
                    $this->successRecords++;
                }
                else {
                    $this->errors['message'][] = "Enrollment -" . $student['enrollmentNo'] . 'not synced.';
                    $this->failedRecords++;
                }
            }
            $this->errors['successCount'] = $this->successRecords;
            $this->errors['failedCount'] = $this->failedRecords;
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            return FALSE;
        }
        return TRUE;
    }

}
