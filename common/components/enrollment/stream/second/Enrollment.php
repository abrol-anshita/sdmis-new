<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\components\enrollment\stream\second;

use Yii;
use common\models\Student;
use common\models\StudentStudyCenter;
use common\models\Block;
use common\models\StudyCenterSeat;
use common\models\caching\ModelCache;

/**
 * Description of Enrollment
 *
 * @author Pawan
 */
class Enrollment
{
    public $error;
    public $output;

    public function init($studentId, $perview = FALSE)
    {
        $studentModel = $this->validateModel($studentId);
        $studentCenterModel = $this->validateStudyCenterModel($studentId);
        foreach ($studentCenterModel as $studentStudyCenter) {

            $studyCenterSeats = $this->getStudyCenterSeat($studentStudyCenter['study_center_id'], $studentModel);
            if ($studyCenterSeats === NULL) {
                continue;
            }
            
            return $this->generate($studentModel, $studentStudyCenter, $perview);
        }

        return FALSE;
    }

    private function validateModel($studentId)
    {
        $model = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            return FALSE;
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
            throw new \components\exceptions\AppException("Oops! You trying to access student study center doesn't exist.");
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

    
    public function generate($studentModel, $studyCenterModel, $preview = FALSE)
    {
        $buildStr = $this->build($studentModel);
        $enrollment = $this->buildEnrollment($studentModel, $buildStr);
        $three = substr($enrollment, -5);
        if ($three < 50000) {
            $number = $this->findEmptyNumber($studentModel, 1, 49999);
            if (!$number) {
                $enrollment = $buildStr . '' . $number;
            }
        }
        
        $enrollment = $this->getUniqueEnrollment($studentModel, $enrollment);
        if ($preview) {
            $this->output = [
                'studyCenterId' => $studyCenterModel['study_center_id'],
                'enrollment' => $enrollment
            ];
            return TRUE;
        }

        try {

            $studentModel->enrollment_no = $enrollment;
            $studentModel->study_center_id = $studyCenterModel['study_center_id'];
            if ($studentModel->save(TRUE, ['enrollment_no', 'study_center_id'])) {
                StudyCenterSeat::updateAll([
                    'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                        ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
                    ':studyCenterId' => $studyCenterModel['study_center_id'],
                    ':streamCode' => $studentModel->stream_code,
                    ':blockCode' => $studentModel->block_code,
                ]);
            }
        }
        catch (\yii\db\Exception $e) {
            throw new \components\exceptions\AppException('Oops! System trying to generate duplicate enrollment.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return $studentModel->enrollment_no;
    }

    private function build($studentModel)
    {
        $streamCode = $studentModel->stream_code;
        $regionalCode = substr($studentModel->regional_code, -2);
        $academicYearCode = substr($studentModel->academic_year_code, -2);
        $courseCode = $studentModel->course_code;

        if (empty($streamCode)) {
            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

        if (empty($regionalCode)) {
            throw new \components\exceptions\AppException("Oops! Student regional center details can not be blank. While generating enrollment number.");
        }

        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
        }

        if (empty($courseCode)) {
            throw new \components\exceptions\AppException("Oops! Student course details can not be blank. While generating enrollment number.");
        }

        if (!isset($studentModel->streamCode->enrolment_code) || empty($studentModel->streamCode->enrolment_code)) {
            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

       return $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
       
    }
    
    private function buildEnrollment($studentModel, $prefixStr)
    {
        $params = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT('$prefixStr', LPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),0))+1, 5, 0) ) AS enrollment")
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
            throw new \components\exceptions\AppException("Oops! Something went wrong while generating enrollment number.");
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
            $notUsed = sort(array_diff($range, $enrollmentArr));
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
                'regionalCode' => $studentModel->regional_code,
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
            $enrollment = $enrollment + 1;
        }
    }

}
