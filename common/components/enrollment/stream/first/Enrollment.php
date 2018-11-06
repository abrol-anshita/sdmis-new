<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\components\enrollment\stream\first;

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
    public function init($studentId, $perview = FALSE)
    {
        $studyCenters = $output = [];
        $studentModel = $this->validateModel($studentId);
        $studentCenterModel = $this->validateStudyCenterModel($studentId);
        foreach ($studentCenterModel as $studentStudyCenter) {

            $studyCenterSeats = $this->getStudyCenterSeat($studentStudyCenter['study_center_id'], $studentModel);
            if ($studyCenterSeats === NULL) {
                continue;
            }

            $first = ($studentStudyCenter['perference'] == 1) ? TRUE : FALSE;
            $total = $this->getTotalOccupiedSheet($studentStudyCenter['study_center_id'], $studentModel);
            $available = $studyCenterSeats['seats_available'] - $total;
            if($studyCenterSeats['seats_available'] <  500) {
                $studyCenters[] = $studentStudyCenter['study_center_id'];
            }
            
            if ($available <= 0) {
                $this->error = 'Oops! This study center seats occupied. please choose other study center.';
                continue;
            }

            $output =  $this->generate($studentModel, $studentStudyCenter, $first, $perview);
            if(empty($output) || empty($output['enrollment'])) {
               throw new AppException("Oops! Something went wrong while creating enrollment number."); 
            }
        }
        
        //Retry on those study center whom sheet below 500
        if (!empty($studyCenters) && empty($output)) {
            foreach ($studyCenters as $centerId) {
                if ($this->getTotalOccupiedSheet($centerId, $studentModel) < 500) {
                    $centerModel = $this->validateStudyCenterModel($studentId, $centerId);
                    $output = $this->generate($studentModel, $centerModel, FALSE, $perview);
                    if (empty($output) || empty($output['enrollment'])) {
                        throw new AppException((!empty($this->error) ? $this->error : "Oops! Something went wrong while creating enrollment number."));
                    }
                }
            }
        }

        if (empty($output) || empty($output['enrollment'])) {
            throw new AppException((!empty($this->error) ? $this->error : "Oops! Something went wrong while creating enrollment number."));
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

    private function validateStudyCenterModel($studentId, $studyCenterId = '')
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
        
        if(!empty($studyCenterId)) {
            unset($params['resultCount']);
            $params['studyCenterId'] = $studyCenterId;
        }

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

    private function getTotalOccupiedSheet($studentStudyCenterId, $studentModel)
    {
        $params = [
            'selectCols' => [
                new \yii\db\Expression('COUNT(id) AS totalSheet')
            ],
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'studyCenterId' => $studentStudyCenterId,
            'isNotNullEnrollment' => TRUE,
        ];

        $model = Student::findByKeys($params);
        return $model['totalSheet'];
    }
    
    public function generate($studentModel, $studyCenterModel, $first = FALSE, $preview = FALSE)
    {
        $buildStr = $this->build($studentModel, $studyCenterModel);
        $enrollment = $this->buildEnrollment($studentModel, $studyCenterModel['study_center_id'], $buildStr);
        $three = substr($enrollment, -3);
        if ($three > 500 && $studentModel->block_code == Block::BLOCK_1CODE) {
            $number = $this->findEmptyNumber($studentModel, $studyCenterModel['study_center_id'], 1, 499);
            if (!$number) {
                $enrollment = $buildStr . '' . $number;
            }
        }
        elseif ($three < 500 && $studentModel->block_code == Block::BLOCK_2CODE) {
            $number = $this->findEmptyNumber($studentModel, $studyCenterModel['study_center_id'], 500, 999);
            if (!$number && $number > 0) {
                $enrollment = $buildStr . '' . $number;
            }
        }

        $enrollment = $this->getUniqueEnrollment($studentModel, $studyCenterModel['study_center_id'], $enrollment);
        if ($preview) {
            return [
                'studyCenterId' => $studyCenterModel['study_center_id'],
                'enrollment' => $enrollment
            ];
        }

        try {

            $studentModel->enrollment_no = $enrollment;
            $studentModel->study_center_id = $studyCenterModel['study_center_id'];
            if ($studentModel->save(TRUE, ['enrollment_no', 'study_center_id'])) {
                if ($first) {
                    StudyCenterSeat::updateAll([
                        'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                        'preference1' => new \yii\db\Expression('preference1-1')
                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
                        ':studyCenterId' => $studyCenterModel['study_center_id'],
                        ':streamCode' => $studentModel->stream_code,
                        ':blockCode' => $studentModel->block_code,
                    ]);
                }
                else {
                    StudyCenterSeat::updateAll([
                        'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode', [
                        ':studyCenterId' => $studyCenterModel['study_center_id'],
                        ':streamCode' => $studentModel->stream_code,
                        ':blockCode' => $studentModel->block_code,
                    ]);
                }
            }
        }
        catch (\yii\db\Exception $e) {
            throw new \components\exceptions\AppException('Oops! Enrollment duplication issue raised.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return [
            'enrollment' => $studentModel->enrollment_no
        ];
    }

    private function build($studentModel, $studyCenterModel)
    {
        $studentCenterCode = $studyCenterModel['code'];
        $academicYearCode = substr($studentModel->academic_year_code, -2);
        $courseCode = $studentModel->course_code;
        $streamCode = $studentModel->stream_code;
        $blockCode = $studentModel->block_code;

        if (empty($studentCenterCode)) {
            throw new \components\exceptions\AppException("Oops! Student study center details can not be blank. While generating enrollment number.");
        }

        if (empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops! Student academic year details can not be blank. While generating enrollment number.");
        }

        if (empty($courseCode)) {
            throw new \components\exceptions\AppException("Oops! Student course details can not be blank. While generating enrollment number.");
        }

        if (empty($streamCode)) {
            throw new \components\exceptions\AppException("Oops!Student stream details can not be blank. While generating enrollment number.");
        }

        if (empty($blockCode)) {
            throw new \components\exceptions\AppException("Oops! Student block details can not be blank. While generating enrollment number.");
        }

        return $studentCenterCode . '' . $academicYearCode . '' . $courseCode;
    }
    
    private function buildEnrollment($studentModel, $studyCenterId, $prefixStr)
    {
        $params = [
            'courseCode' => $studentModel->course_code,
            'studyCenterId' => $studyCenterId,
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'academicYearCode' => $studentModel->academic_year_code,
        ];

        $params['selectCols'] = new \yii\db\Expression("CONCAT('$prefixStr', LPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 0)+1, 3, 0)) AS enrollment");
        if ($studentModel->block_code == Block::BLOCK_2CODE) {
            $params['selectCols'] = new \yii\db\Expression("CONCAT('$prefixStr', RPAD(IFNULL(SUBSTR(MAX(enrollment_no),10, 3), 4)+1, 3, 0)) AS enrollment");
        }

        $model = Student::findByKeys($params);
        if (empty($model) || empty($model['enrollment'])) {
            throw new \components\exceptions\AppException("Oops! Something went wrong while generating enrollment number.");
        }
        return $model['enrollment'];
    }
    
    private function findEmptyNumber($studentModel, $studyCenterId, $start , $end)
    {
        $params = [
            'selectCols' => new \yii\db\Expression('SUBSTRING(enrollment_no, -3) AS enrollment'),
            'courseCode' => $studentModel->course_code,
            'studyCenterId' => $studyCenterId,
            'streamCode' => $studentModel->stream_code,
            'blockCode' => $studentModel->block_code,
            'academicYearCode' => $studentModel->academic_year_code,
            'isNotNullEnrollment' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $enrollmentList = Student::findByKeys($params);
        if (!empty($enrollmentList)) {
            $enrollmentArr = \yii\helpers\ArrayHelper::getColumn($enrollmentList, 'enrollment');
            $range = \components\Helper::range($start, $end, 3);
            $notUsed = sort(array_diff($range, $enrollmentArr));
            if (!empty($notUsed)) {
                return $notUsed[0];
            }
        }
        return FALSE;
    }
    
    private function getUniqueEnrollment($studentModel, $studyCenterId, $enrollment)
    {
        // Before adding enrollment number check duplication
        while (true) {
            $params = [
                'courseCode' => $studentModel->course_code,
                'studyCenterId' => $studyCenterId,
                'streamCode' => $studentModel->stream_code,
                'blockCode' => $studentModel->block_code,
                'academicYearCode' => $studentModel->academic_year_code,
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
