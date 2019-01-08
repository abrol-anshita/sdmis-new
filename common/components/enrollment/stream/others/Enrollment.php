<?php

namespace common\components\enrollment\stream\others;

use Yii;
use common\models\Block;
use common\models\Student;
use common\models\ExamOnDemand;
use common\models\caching\ModelCache;
use common\models\ExamCenterCalendar;
use components\exceptions\AppException;

/*
 * Description of Enrollment
 *
 * @author Pawan
 */

class Enrollment
{
    const STREAM_3_AND_STREAM_4_BLOCK1 = 50001;
  
    public $error;

    public function init($studentId, $status = NULL, $perview = FALSE)
    {
        $studentModel = $this->validateModel($studentId);
        $output = $this->generate($studentModel, $status, $perview);
        if (empty($output) || empty($output['enrollment'])) {
            throw new AppException("Oops! Something went wrong while creating enrollment number.");
        }

        return $output;
    }

    public function generate($studentModel, $status, $preview = FALSE)
    {

        $buildStr = $this->build($studentModel);
        $enrollment = $this->buildEnrollment($studentModel, $buildStr);
        $five = substr($enrollment, -5);
        if (($studentModel->block_code == Block::STREAM_3BLOCK_1_CODE || $studentModel->block_code == Block::STREAM_4BLOCK_1_CODE) && $five > self::STREAM_3_AND_STREAM_4_BLOCK1) {
            $number = $this->findEmptyNumber($studentModel, 1, 50000);
            if (!$number) {
                $enrollment = $buildStr . '' . $number;
            }
        }
        
      

        if (($studentModel->block_code == Block::STREAM_3BLOCK_2_CODE || $studentModel->block_code == Block::STREAM_4BLOCK_2_CODE) && $five < self::STREAM_3_AND_STREAM_4_BLOCK1) {
         
            $number = $this->findEmptyNumber($studentModel, 50001, 99999);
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
                'enrollment' => $enrollment
            ];
        }

        if (empty($enrollment) || empty($status)) {
            throw new AppException('Oops! Server raise error while creating enrollment.');
        }

        try {

            $studentModel->application_status = $status;
            $studentModel->enrollment_no = (string)$enrollment;
            if ($studentModel->save(TRUE, ['application_status', 'enrollment_no'])) {
                $examOnDemandModel = ExamOnDemand::findByStudentId($studentModel->id, ['resultCount' => ModelCache::RETURN_ALL]);
                if ($examOnDemandModel !== NULL) {
                    foreach ($examOnDemandModel as $examOnDemand) {
                        if ($examOnDemand['confirm_date'] <= date('Y-m-d')) {

                            $updateSeats = FALSE;
                            if ($examOnDemand['confirm_date'] < date('Y-m-d')) {
                                ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                                $updateSeats = TRUE;
                            }
                            else {
                                $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', \Yii::$app->timeZone, 'UTC');
                                if ($networkCurrentTime > \Yii::$app->params['ondemand.confirm.date.allow']) {
                                    ExamOnDemand::updateAll(['confirm_date' => NULL], 'id =:id', [':id' => $examOnDemand['id']]);
                                    $updateSeats = TRUE;
                                }
                            }

                            // Exam Center Calendar
                            if ($updateSeats) {
                                
                                $examCalParams = [
                                    'date' => date('Y-m-d'),
                                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                                ];
                                $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($examOnDemand['exam_center_code'], $examCalParams);
                                if ($examCenterCalendarModel !== NULL) {
                                    $examCenterCalendarModel->seats_consume = ($examCenterCalendarModel->seats_consume > 0) ?  new \yii\db\Expression('seats_consume-1') : 0;
                                    $examCenterCalendarModel->save(TRUE, ['seats_available', 'seats_consume']);
                                }
                            }
                        }
                    }
                }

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
            throw new AppException('Oops! Duplicate enrollment issue :' . $e->getMessage());
        }
        catch (\Exception $ex) {
            throw new AppException($ex->getMessage());
        }

        return [
            'enrollment' => $studentModel->enrollment_no
        ];
    }

    private function validateModel($studentId)
    {
        $model = Student::findById($studentId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            throw new AppException("Oops! You trying to access student doesn't exist or deleted.");
        }
        return $model;
    }

    private function build($studentModel)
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
            throw new AppException("Oops! Student stream details can not be blank. While generating enrollment number.");
        }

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

        if (empty($blockCode)) {
            throw new AppException("Oops! Student block details can not be blank. While generating enrollment number.");
        }

        return $studentModel->streamCode->enrolment_code . '' . $regionalCode . '' . $academicYearCode . '' . $courseCode;
    }

    private function buildEnrollment($studentModel, $buildStr)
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

        if ($studentModel->block_code == Block::STREAM_3BLOCK_2_CODE || $studentModel->block_code == Block::STREAM_4BLOCK_2_CODE) {
            $queryParams['selectCols'] = [
                new \yii\db\Expression("CONCAT('$buildStr', RPAD(MAX(IFNULL(SUBSTR(enrollment_no, 8, 5),4))+1, 5, 0) ) AS newEnrollment")
            ];
        }
        $model = Student::findByKeys($queryParams);
        return $model['newEnrollment'];
    }

    private function findEmptyNumber($studentModel, $start, $end)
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

        $enrollmentList = Student::findByKeys($params);
        if (!empty($enrollmentList)) {
            $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($enrollmentList, 'enrollment');
            $range = \components\Helper::range($start, $end, 5);
            $notUsed = (array_diff($range, $enrollmentArr));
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
                'streamCode' => $studentModel->stream_code,
                'blockCode' => $studentModel->block_code,
                'academicYearCode' => $studentModel->academic_year_code,
                'enrollmentNumber' => $enrollment,
                'isNotNullEnrollment' => TRUE,
                'notExistingLearner' => TRUE,
                'existOnly' => TRUE
            ];
            
            if (!Student::findByKeys($params)) {
                if ($studentModel->block_code == Block::STREAM_3BLOCK_2_CODE || $studentModel->block_code == Block::STREAM_4BLOCK_2_CODE) {
                    $five = substr($enrollment, -5);
                    if ($five >= self::STREAM_3_AND_STREAM_4_BLOCK1) {
                        return $enrollment;
                    }
                }
                else {
                    return $enrollment;
                }
            }

            $lastDigit = substr($enrollment, -5);
            $firstSevenDigit = substr($enrollment, 0, -5);
            
            $last = (int) $lastDigit + 1;
            $str = $last;
            if ($studentModel->block_code == Block::STREAM_3BLOCK_1_CODE || $studentModel->block_code == Block::STREAM_4BLOCK_1_CODE) {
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
            }

            $enrollment = $firstSevenDigit . "{$str}";
        }
    }

}
