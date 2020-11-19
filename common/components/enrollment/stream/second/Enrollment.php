<?php

namespace common\components\enrollment\stream\second;

use Yii;
use common\models\Student;
use common\models\StudentStudyCenter;
use common\models\StudyCenterSeat;
use common\models\caching\ModelCache;
use components\exceptions\AppException;

/**
 * Description of Enrollment
 *
 * @author Pawan
 */
class Enrollment
{
    public $error;
    public function init($studentId, $status = NULL, $perview = FALSE)
    {
        $output = [];
        $studentModel = $this->validateModel($studentId);
        $studentCenterModel = $this->validateStudyCenterModel($studentId);
        foreach ($studentCenterModel as $studentStudyCenter) {

            $studyCenterSeats = $this->getStudyCenterSeat($studentStudyCenter['study_center_id'], $studentModel);
            if ($studyCenterSeats === NULL) {
                continue;
            }

            $output = $this->generate($studentModel, $studentStudyCenter, $status, $perview);
            if (empty($output) || empty($output['enrollment'])) {
                throw new AppException("Oops! Something went wrong while creating enrollment number.");
            }
            return $output;
        }

        if (empty($output) || empty($output['enrollment'])) {
            throw new AppException("Oops! Something went wrong while creating enrollment number.");
        }
        
        return $output;
    }

    private function validateModel($studentId)
    {
        $model = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            throw new AppException("Oops! You trying to access student doesn't exist or deleted.");
        }
        return $model;
    }

    private function validateStudyCenterModel($studentId)
    {
        $params = [
            'selectCols' => [
                'student_study_center.*', 'study_center.code'
            ],
            'joinStudyCenter' => TRUE,
            'orderBy' => [
                'student_study_center.perference' => SORT_ASC
            ],
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $model = StudentStudyCenter::findByStudentId($studentId, $params);
        if (empty($model)) {
            throw new AppException("Oops! You trying to access student study center doesn't exist.");
        }

        return $model;
    }

    private function getStudyCenterSeat($studyCenterId, $studentModel)
    {
        $params = [
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'academicYearCode' => $studentModel->academic_year_code
        ];
        return StudyCenterSeat::findByStudyCenterId($studyCenterId, $params);
    }

    
    public function generate($studentModel, $studyCenterModel, $status, $preview = FALSE)
    {
        $buildStr = $this->build($studentModel);
        $enrollment = $this->buildEnrollment($studentModel, $buildStr);
        $five = substr($enrollment, -5);
        if ($five > 50001) {
            $number = $this->findEmptyNumber($studentModel, 1, 50000);
            if (!empty($number)) {
                $enrollment = $buildStr . '' . $number;
            }
        }

        $enrollment = $this->getUniqueEnrollment($studentModel, $enrollment);
        
        //check enrollment length
        if (strlen($enrollment) < 12 || strlen($enrollment) > 12) {
            throw new AppException('Oops! Server raise error while creating enrollment.');
        }
        
        if ($preview) {
            return [
                'studyCenterId' => $studyCenterModel['study_center_id'],
                'enrollment' => $enrollment
            ];
        }
        
        if(empty($enrollment) || empty($status) || empty($studyCenterModel['study_center_id'])) {
            throw new AppException('Oops! Server raise error while creating enrollment.');
        }

        try {

            $studentModel->application_status = $status;
            $studentModel->enrollment_no = (string)$enrollment;
            $studentModel->study_center_id = $studyCenterModel['study_center_id'];
            if ($studentModel->save(TRUE, ['application_status', 'enrollment_no', 'study_center_id'])) {
                StudyCenterSeat::updateAll([
                    'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                        ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
                    ':studyCenterId' => $studyCenterModel['study_center_id'],
                    ':streamCode' => $studentModel->stream_code,
                    ':blockCode' => $studentModel->block_code,
                ]);
                
                (new \common\models\StudentActivity)->saveLog([
                    'student_id' => $studentModel->id,
                    'application_status' => $studentModel->application_status,
                    'application_type' => \common\models\StudentActivity::APPLICATION_TYPE_ADMISSION,
                    'user_by' => (!\Yii::$app->user->isGuest) ? \Yii::$app->user->id : NULL
                ]);
            }
            else {
               throw new AppException(\components\Helper::convertModelErrorsToString($studentModel->errors));
            }
        }
        catch (\yii\db\Exception $e) {
            throw new AppException('Oops! Duplicate enrollment issue : '.$e->getMessage());
        }
        catch (\Exception $ex) {
            throw new AppException($ex->getMessage());
        }

        return [
            'enrollment' => $studentModel->enrollment_no
        ];
    }

    private function build($studentModel)
    {
        $streamCode = $studentModel->stream_code;
        $regionalCode = substr($studentModel->regional_code, -2);
        $academicYearCode = substr($studentModel->academic_year_code, -2);
        $courseCode = $studentModel->course_code;

        if (empty($streamCode)) {
            throw new AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

        if (empty($regionalCode)) {
            throw new AppException("Oops! Student regional center details can not be blank. While generating enrollment number.");
        }

        if (empty($academicYearCode)) {
            throw new AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
        }

        if (empty($courseCode)) {
            throw new AppException("Oops! Student course details can not be blank. While generating enrollment number.");
        }

        if (!isset($studentModel->streamCode->enrolment_code) || empty($studentModel->streamCode->enrolment_code)) {
            throw new AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

       return $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
       
    }
    
    private function buildEnrollment($studentModel, $prefixStr)
    {        
       $params = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT('$prefixStr', LPAD(IFNULL(SUBSTR(MAX(enrollment_no), 8, 5),0)+1, 5, 0) ) AS enrollment")
            ],
            'courseCode' => $studentModel->course_code,
            'regionalCode' => $studentModel->regional_code,
            'streamCode' => $studentModel->stream_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'notExistingLearner' => TRUE,
            'isNotNullEnrollment' => TRUE,
        ];
        
        $model = Student::findByKeys($params);
        if (empty($model) || empty($model['enrollment'])) {
            throw new AppException("Oops! Something went wrong while generating enrollment number.");
        }
        return $model['enrollment'];
    }
    
    private function findEmptyNumber($studentModel, $start , $end)
    {
        $params = [
            'selectCols' => new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
            'courseCode' => $studentModel->course_code,
            'regionalCode' => $studentModel->regional_code,
            'streamCode' => $studentModel->stream_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'notExistingLearner' => TRUE,
            'isNotNullEnrollment' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];
       
        $enrollmentList = Student::findByKeys($params);
        if (!empty($enrollmentList)) {
            $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($enrollmentList, 'enrollment');
            $range = \components\Helper::range($start, $end, 5);
            $notUsed = array_diff($range, $enrollmentArr);
            sort($notUsed);
            if (!empty($notUsed)) {
                return $notUsed[0];
            }
        }
        return FALSE;
    }
    
    private function getUniqueEnrollment($studentModel, $enrollment)
    {
        // Before adding enrollment number check duplication
        while (true) {
            $params = [
                'courseCode' => $studentModel->course_code,
//                'regionalCode' => $studentModel->regional_code,
                'streamCode' => $studentModel->stream_code,
                'academicYearCode' => $studentModel->academic_year_code,
                'notExistingLearner' => TRUE,
                'isNotNullEnrollment' => TRUE,
                'enrollmentNumber' => $enrollment,
                'existOnly' => TRUE
            ];
            if (!Student::findByKeys($params)) {
                return $enrollment;
            }
            
            $lastDigit = substr($enrollment, -5);
            $firstSevenDigit = substr($enrollment, 0, -5);
            
            $last = (int) $lastDigit + 1;
            if (strlen($last) == 1) {
                $str = '0000' . $last;
            }
            else if (strlen($last) == 2) {
                $str = '000' . $last;
            }
            else if (strlen($last) == 3) {
                $str = '00' . $last;
            }
            elseif (strlen($last) == 4) {
                $str = '0' . $last;
            }
            else {
                $str = $last;
            }
            $enrollment = $firstSevenDigit . "{$str}";
        }
    }

}
