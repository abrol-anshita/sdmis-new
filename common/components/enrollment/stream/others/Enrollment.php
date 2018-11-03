<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
use Yii;
use common\models\Block;
use common\models\Student;
/**
 * Description of Enrollment
 *
 * @author Pawan
 */
class Enrollment
{

     private function validateModel($studentId)
    {
        $model = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            return FALSE;
        }
        return $model;
    }
    
    private function buildStr($studentModel)
    {
        $streamCode = $studentModel->stream_code;
        $regionalCode = substr($studentModel->regional_code, -2);
        $academicYearCode = substr($studentModel->academic_year_code, -2);
        $courseCode = $studentModel->course_code;
        $blockCode = $studentModel->block_code;

        // Regional Code : 100 Then use code 08 for enrollment creation
        if ($studentModel->regional_code == 100) {
            $regionalCode = '08';
        }

        if (!isset($studentModel->streamCode->enrolment_code) || empty($studentModel->streamCode->enrolment_code)) {
            throw new \components\exceptions\AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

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

        if (empty($blockCode)) {
            throw new \components\exceptions\AppException("Oops! Student block details can not be blank. While generating enrollment number.");
        }

        return $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
    }
    
    private function getMaximumEnrollment($studentModel, $buildStr)
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT('$buildStr', LPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),0))+1, 5, 0) ) AS newEnrollment"),
            ],
            'courseCode' => $studentModel->course_code,
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'regionalCode' => $studentModel->regional_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'notExistingLearner' => TRUE,
        ];

        // Regional Code : 100 Then search enrollment  108 for enrollment.
        if ($studentModel->regional_code == 100) {
            unset($queryParams['regionalCode']);
            $queryParams['inRegionalCode'] = [
                $studentModel->regional_code,
                108
            ];
        }

        if ($studentModel->block_code == Block::BLOCK_2CODE) {
            $queryParams['selectCols'] = [
                new \yii\db\Expression("CONCAT('$buildStr', RPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),4))+1, 5, 0) ) AS newEnrollment")
            ];
        }
        $model = Student::findByKeys($queryParams);
        return $model['newEnrollment'];
    }
    
    
    
    private function findEmptyNumber($studentModel, $studyCenterId, $start, $end)
    {
        $params = [
            'selectCols' => [
                new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
            ],
            'courseCode' => $studentModel->course_code,
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'regionalCode' => $studentModel->regional_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'notExistingLearner' => TRUE,
            'isNotNullEnrollment' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $studentEnrollmentList = Student::findByKeys(\yii\helpers\ArrayHelper::merge($queryParams, $selectParams));
        if (!empty($studentEnrollmentList)) {
            $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
            $range = \components\Helper::range($start, $end, 5);
            $notUsed = sort(array_diff($range, $enrollmentArr));
            if (!empty($notUsed)) {
                $newEnrollment = $buildStr . '' . $notUsed[0];
            }
        }
        return FALSE;
    }

    public function generateOtherStreamEnrollment($studentId, $preview = FALSE)
    {
        $studentModel = $this->validateModel($studentId);
        $buildStr = $this->buildStr($studentModel);

      
        $enrollment = $this->getMaximumEnrollment($studentModel, $buildStr);
        if ($studentModel->block_code == Block::BLOCK_1CODE && !empty($enrollment)) {

            $lastFiveDigit = substr($enrollment, -5);
            if ($lastFiveDigit > 50000) {
                $selectParams = [
                    'selectCols' => [
                        new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
                    ],
                    'isNotNullEnrollment' => TRUE,
                    'resultCount' => ModelCache::RETURN_ALL
                ];

                $studentEnrollmentList = Student::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $selectParams));
                if (!empty($studentEnrollmentList)) {
                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
                    $range = \components\Helper::range(1, 49999, 5);
                    $notUsed = sort(array_diff($range, $enrollmentArr));
                    if (!empty($notUsed)) {
                        $newEnrollment = $buildStr . '' . $notUsed[0];
                    }
                }
            }
        }

        if ($studentModel->block_code == Block::BLOCK_2CODE && !empty($student['newEnrollment'])) {
            $lastFiveDigit = substr($student['newEnrollment'], -5);
            if ($lastFiveDigit < 50000) {

                $selectParams = [
                    'selectCols' => [
                        new \yii\db\Expression("SUBSTRING(enrollment_no, -5) AS enrollment"),
                    ],
                    'isNotNullEnrollment' => TRUE,
                    'resultCount' => ModelCache::RETURN_ALL
                ];

                $studentEnrollmentList = Student::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $selectParams));
                if (!empty($enrollmentList)) {
                    $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($studentEnrollmentList, 'enrollment');
                    $range = \components\Helper::range(50000, 99999);
                    $notUsed = sort(array_diff($range, $enrollmentArr));
                    if (!empty($notUsed)) {
                        $newEnrollment = $buildStr . '' . $notUsed[0];
                    }
                }
            }
        }

        // Before adding enrollment number check duplication
        $enrollment = ($newEnrollment !== NULL) ? $newEnrollment : $student['newEnrollment'];
        while (true) {

            $validateParams = [
                'selectCols' => ['id'],
                'enrollmentNumber' => $enrollment,
                'isNotNullEnrollment' => TRUE,
                'existOnly' => TRUE
            ];

            if (Student::findByParams(\yii\helpers\ArrayHelper::merge($selectParams, $validateParams))) {
                $enrollment = $enrollment + 1;
            }
            else {
                break;
            }
        }

        if ($preview) {
            return [
                'enrollment' => $enrollment
            ];
        }

        try {

            $studentModel->enrollment_no = $enrollment;
            if ($studentModel->save(TRUE, ['enrollment_no'])) {
                $examOnDemandModel = ExamOnDemand::findByStudentId($studentModel->id, ['resultCount' => ModelCache::RETURN_ALL]);
                if ($examOnDemandModel !== NULL) {
                    foreach ($examOnDemandModel as $examOnDemand) {
                        if ($examOnDemand['confirm_date'] <= date('Y-m-d')) {

                            if ($examOnDemand['confirm_date'] < date('Y-m-d')) {
                                ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                            }
                            else {
                                $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
                                if ($networkCurrentTime > \Yii::$app->params['ondemand.confirm.date.allow']) {
                                    ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                                }
                            }

                            // Exam Center Calendar
                            $examCalParams = [
                                'date' => date('Y-m-d'),
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                            ];
                            $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($examOnDemand['exam_center_code'], $examCalParams);
                            if ($examCenterCalendarModel !== NULL) {
                                $examCenterCalendarModel->seats_consume = new \yii\db\Expression('seats_consume-1');
                                $examCenterCalendarModel->save(TRUE, ['seats_available', 'seats_consume']);
                            }
                        }
                    }
                }
            }
        }
        catch (\yii\db\Exception $e) {
            throw new \components\exceptions\AppException('Oops! Enrollment duplication issue raised.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return TRUE;
    }

}
