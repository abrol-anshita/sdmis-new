<?php

namespace frontend\modules\admin\controllers\traits;

use Yii;

/**
 *
 * @author Pawan
 */
trait StudentTrait
{
    public function actionSecrecy()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fromDate = $postParams['from_date'];
            $toDate = $postParams['to_date'];
            if (empty($fromDate) || empty($toDate)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! From date or To date can not be blank.");
            }

            if ($validate) {

                $networkFromDate = \components\Helper::convertNetworkTimeZone(strtotime($fromDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
                $networkToDate = \components\Helper::convertNetworkTimeZone(strtotime($toDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');

                $params = [
                    'selectCols' => [
                        'exam_on_demand.confirm_date', 'student.name', 'student.enrollment_no', 'subject.name AS subjectName', 'subject.code',
                        'exam_center.code AS examCenterCode', 'exam_center.name AS examCenterName',
                        'regional.code AS regionalCode', 'regional.name AS regionalName'
                    ],
                    'joinStudent' => TRUE,
                    'joinSubject' => TRUE,
                    'joinExamCenter' => TRUE,
                    'joinRegionalCenter' => TRUE,
                    'inApplicationStatus' => [
                        \common\models\Student::APPLICATION_STATUS_APPROVED,
                        \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
                    ],
                    'payStatus' => \common\models\Student::PAY_STATUS_PAID,
                    'studentStatus' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                    'studentIsDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
                ];

                $examOnDemandModel = \common\models\ExamOnDemand::findByFromDateAndToDate($networkFromDate, $networkToDate, $params);
                if ($examOnDemandModel == NULL || empty($examOnDemandModel)) {
                    $this->setErrorMessage("Sorry, No Student secrecy records found.");
                }
                else {
                    $this->exportSecrecyData($examOnDemandModel);
                }
            }
        }

        return $this->render('export', ['tab' => 'secrecyTab']);
    }

    public function actionToc()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() 
                && !Yii::$app->user->hasVerifierRole() && !Yii:: $app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $streamCode = $postParams['stream_code'];
            $fromDate = $postParams['from_date'];
            $toDate = $postParams['to_date'];
            $blockCode = $postParams['block_code'];
            $academicYearCode = $postParams['academic_year_code'];
            
            $regionalCode = NULL;
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
                $regionalCode = isset($postParams['regional_code']) ? $postParams['regional_code'] : NULL ;
            }
            
            
            if (empty($fromDate) || empty($toDate)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! From date or To date can not be blank.");
            }
            
            $streamModel = \common\models\Stream::findByCode($streamCode);
            if ($streamModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid stream data.");
            }
            
            $academicYearModel = \common\models\AcademicYear::findByCode($academicYearCode);
            if ($academicYearModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid academic year data.");
            }
            
            
            $blockModel = \common\models\Block::findByCode($blockCode);
            if ($blockModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid block data.");
            }

            if ($validate) {
                $networkFromDate = \components\Helper::convertNetworkTimeZone(strtotime($fromDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
                $networkToDate = \components\Helper::convertNetworkTimeZone(strtotime($toDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');

                $allowExamDate = FALSE;
                if (\yii\helpers\ArrayHelper::isIn($streamModel['code'], [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE])) {
                    $exportData = $this->streamFirstOrSecondData($networkFromDate, $networkToDate, $academicYearCode, $blockCode, $streamModel['code'], $regionalCode);
                }
                else {
                    $allowExamDate = TRUE;
                    $exportData = $this->streamThreeOrFourData($networkFromDate, $networkToDate, $streamModel['code']); 
                }
                if(!empty($exportData)) {
                   $this->exportTocData($exportData, $allowExamDate); 
                }
                else {
                    $this->setErrorMessage("Oops! No record found.");
                }
            }
        }
        return $this->render('export', ['tab' => 'tocTab']);
    }
    
    public function actionAdmissionExport()
    {
        if (!Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasMakerRole()
                && !Yii::$app->user->hasVerifierRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fromDate = $postParams['from_date'];
            $toDate = $postParams['to_date'];
            $academicYearCode = $postParams['academic_year_code'];

            if (empty($fromDate) || empty($toDate)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! From date or To date can not be blank.");
            }

            if (empty($postParams['stream_code'])) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! Stream can not be blank.");
            }
            
            if (empty($academicYearCode)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! Academic year can not be blank.");
            }

            $streamCode = $postParams['stream_code'];
            $streamModel = \common\models\Stream::findByCode($streamCode);
            if ($streamModel == NULL) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! You are trying to export invalid stream data.");
            }
            
            if($validate) {
                $studentArr = $this->admissionExportBuildData($fromDate, $toDate, $streamCode, $academicYearCode);
                if(!empty($studentArr)) {
                    $this->exportAdmission($studentArr);
                }
            }
        }
        
        return $this->render('export', ['tab' => 'admissionTab']);
    }
    
    private function admissionExportBuildData($fromDate, $toDate, $streamCode, $academicYearCode)
    {
        $params = [
            'selectCols' => [
                'student.academic_year_code', 'student.enrollment_no', 'student.reference_no', 'student.course_code','student.regional_code',
                'student.name', 'student.father_name', 'student.mother_name', 'student.guardian_name', 'student.gender',
                'medium.name AS mediumName', 'x_passing_year',
                'student_subject.subject_code', 'study_center.code AS studyCenterCode'
            ],
            'joinMedium' => 'innerJoin',
            'joinStudentSubject' => 'innerJoin',
            'joinStudyCenter' => 'leftJoin',
            'streamCode' => $streamCode,
            'academicYearCode' => $academicYearCode,
            'inApplicationStatus' => [
                \common\models\Student::APPLICATION_STATUS_APPROVED,
                \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ],
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];
        
        if (Yii::$app->user->hasMakerRole()) {
            $params['regionalCode'] = $this->regionalCode;
            $params['isNotNullRegional'] = TRUE;
            $params['isNepia'] = \common\models\Student::IS_NEPIA_NO;
        }

        $studentModel = \common\models\Student::findByFromDateAndToDate($fromDate, $toDate, $params);
        if (empty($studentModel)) {
            $this->setErrorMessage("Sorry, No Student records found.");
            return FALSE;
        }

        $studentArr = [];
        foreach ($studentModel as $student) {
            if (!\yii\helpers\ArrayHelper::keyExists($student['enrollment_no'], $studentArr)) {
                $studentArr[$student['enrollment_no']] = $student;
            }
            $studentArr[$student['enrollment_no']]['subjects'][$student['subject_code']] = $student['subject_code'];
        }

        return $studentArr;
    }

    private function streamFirstOrSecondData($fromDate, $toDate, $academicYearCode, $blockCode, $streamCode, $regionalCode = NULL)
    {
        $params = [
            'selectCols' => [
                'student.name', 'student.enrollment_no', 'student.reference_no', 'previous_board', 'student.previous_roll_number', 'previous_year_of_passing',
                'board.name AS boardName', 'board.code AS boardCode',
                'regional.name AS regionalName', 'regional.code AS regionalCode',
                'student_previous_subject.subject_code', 'student_previous_subject.subject_name',
                'student_previous_subject.transfer_of_credit_thory_mark', 'student_previous_subject.transfer_of_credit_practical_mark'
            ],
            'joinRegional' => 'innerJoin',
            'joinStudentPreviousSubject' => TRUE,
            'isToc' => \common\models\StudentPreviousSubject::IS_TOC_YES,
            'joinPreviousBoard' => 'leftJoin',
            'streamCode' => $streamCode,
            'blockCode' => $blockCode,
            'academicYearCode' => $academicYearCode,
            'inApplicationStatus' => [
                \common\models\Student::APPLICATION_STATUS_APPROVED,
                \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ],
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'isNepia' => \common\models\Student::IS_NEPIA_NO,
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];
        
        //Validation against regional verifier and maker
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || !empty($regionalCode)) {
            $params['regionalCode'] = (int) $this->regionalCode;
            $params['isNotNullRegional'] = TRUE;
        }

        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $params['inStreamCode'] = [
                \common\models\Stream::STREAM_1CODE,
                \common\models\Stream::STREAM_2CODE
            ];
        }

        $studentModel = \common\models\Student::findByFromDateAndToDate($fromDate, $toDate, $params);
        if ($studentModel == NULL || empty($studentModel)) {
            $this->setErrorMessage("Sorry, No Student toc records found.");
            return FALSE;
        }

        $studentArr = [];
        foreach ($studentModel as $student) {
            if (!\yii\helpers\ArrayHelper::keyExists($student['enrollment_no'], $studentArr)) {
                $studentArr[$student['enrollment_no']] = [
                    'name' => $student['name'],
                    'enrollment_no' => $student['enrollment_no'],
                    'reference_no' => $student['reference_no'],
                    'regionalCode' => $student['regionalCode'],
                    'regionalName' => $student['regionalName'],
                    'boardName' => $student['boardName'],
                    'boardCode' => $student['boardCode'],
                    'previous_board' => $student['previous_board'],
                    'previous_roll_number' => $student['previous_roll_number'],
                    'previous_year_of_passing' => $student['previous_year_of_passing'],
                ];
            }

            $studentArr[$student['enrollment_no']]['toc'][$student['subject_code']] = [
                'subject_code' => $student['subject_code'],
                'subject_name' => $student['subject_name'],
                'transfer_of_credit_thory_mark' => $student['transfer_of_credit_thory_mark'],
                'transfer_of_credit_practical_mark' => $student['transfer_of_credit_practical_mark'],
                'total' => number_format(($student['transfer_of_credit_thory_mark'] + $student['transfer_of_credit_practical_mark']), 2)
            ];
        }
        return $studentArr;
    }
    
    private function streamThreeOrFourData($fromDate, $toDate, $streamCode)
    {
        $params = [
            'selectCols' => [
                'exam_on_demand.confirm_date',
                'student.name', 'student.enrollment_no', 'student.reference_no', 'previous_board', 'student.previous_roll_number', 'previous_year_of_passing',
                'board.name AS boardName', 'board.code AS boardCode',
                'regional.name AS regionalName', 'regional.code AS regionalCode',
                'student_previous_subject.subject_code', 'student_previous_subject.subject_name',
                'student_previous_subject.transfer_of_credit_thory_mark', 'student_previous_subject.transfer_of_credit_practical_mark'
            ],
            'joinStudent' => TRUE,
            'joinRegionalCenter' => 'innerJoin',
            'joinStudentPreviousSubject' => TRUE,
            'isToc' => \common\models\StudentPreviousSubject::IS_TOC_YES,
            'joinPreviousBoard' => 'leftJoin',
            'studentStreamCode' => $streamCode,
            'isStudentFirstExamBelongTheseDates' => $fromDate,
            'inApplicationStatus' => [
                \common\models\Student::APPLICATION_STATUS_APPROVED,
                \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
            ],
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'studentStatus' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'studentIsDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'exam_on_demand.confirm_date' => SORT_ASC
            ]
        ];

        $studentModel = \common\models\ExamOnDemand::findByFromDateAndToDate($fromDate, $toDate, $params);
        if ($studentModel == NULL || empty($studentModel)) {
            $this->setErrorMessage("Sorry, No Student toc records found.");
            return FALSE;
        }

        $studentArr = [];
        foreach ($studentModel as $student) {
            if (!\yii\helpers\ArrayHelper::keyExists($student['enrollment_no'], $studentArr)) {
                $studentArr[$student['enrollment_no']] = [
                    'name' => $student['name'],
                    'enrollment_no' => $student['enrollment_no'],
                    'reference_no' => $student['reference_no'],
                    'regionalCode' => $student['regionalCode'],
                    'regionalName' => $student['regionalName'],
                    'boardName' => $student['boardName'],
                    'boardCode' => $student['boardCode'],
                    'previous_board' => $student['previous_board'],
                    'previous_roll_number' => $student['previous_roll_number'],
                    'previous_year_of_passing' => $student['previous_year_of_passing'],
                    'confirm_date' => $student['confirm_date'],
                ];
            }

            $studentArr[$student['enrollment_no']]['toc'][$student['subject_code']] = [
                'subject_code' => $student['subject_code'],
                'subject_name' => $student['subject_name'],
                'transfer_of_credit_thory_mark' => $student['transfer_of_credit_thory_mark'],
                'transfer_of_credit_practical_mark' => $student['transfer_of_credit_practical_mark'],
                'total' => number_format(($student['transfer_of_credit_thory_mark'] + $student['transfer_of_credit_practical_mark']), 2)
            ];
        }
        return $studentArr;
    }

    private function exportSecrecyData($students)
    {
        try {

            $output = "";
            $headerFields = ['SN','ENROLLMENT', 'STUDENT NAME', 'SUBJECT NAME', 'SUBJECT CODE','SUBJECT DATE', 'EXAM CENTER', 'EXAM CENTER CODE', 'REGIONAL CODE','REGIONAL CENTER'];
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $output .= '"' . $student['enrollment_no'] . '",';
                $output .= '"' . $student['name'] . '",';
                $output .= '"' . $student['subjectName']. '",';
                $output .= '"' . $student['code'] . '",';
                $output .= '"' . $student['confirm_date'] . '",';
                $output .= '"' . $student['examCenterName'] . '",';
                $output .= '"' . $student['examCenterCode'] . '",';
                $output .= '"' . $student['regionalCode'] . '",';
                $output .= '"' . $student['regionalName']. '",';
                $output .= "\r\n";
                $i++;
            }

            $filename = "secrecy_students_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function exportTocData($students, $allowExamDate)
    {
        try {

            $output = "";
            $headerFields = [ 
                'SL','OLROLL', 'REF_NO','NAME', 'R_CODE', 'BOARD_CODE', 'BOARD NAME', 'OLD_ROLL','YR_PASS'
                ];
            
            if($allowExamDate) {
               $headerFields[] =  'EXAM DATE';
            }
            
            $headerSubjectFields = [
                'OLSUB1', 'SUBNAME1', 'OLMR11', 'OLMR31', 'OLTOT1',
                'OLSUB2', 'SUBNAME2', 'OLMR12', 'OLMR32', 'OLTOT2',
                'OLSUB3', 'SUBNAME3', 'OLMR13', 'OLMR33', 'OLTOT3',
                'OLSUB4', 'SUBNAME4', 'OLMR14', 'OLMR34', 'OLTOT4',
                'OLSUB5', 'SUBNAME5', 'OLMR15', 'OLMR35', 'OLTOT5',
            ];

            $headerFields = \yii\helpers\ArrayHelper::merge($headerFields, $headerSubjectFields);
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $output .= '"' . $student['enrollment_no'] . '",';
                $output .= '"' . $student['reference_no'] . '",';
                $output .= '"' . $student['name'] . '",';
                $output .= '"' . $student['regionalCode'].  '",';
                $output .= '"' . $student['boardCode'].  '",';
                $output .= '"' . $student['boardName'] .  '",';
                $output .= '"' . $student['previous_roll_number']. '",';
                $output .= '"' . $student['previous_year_of_passing'] . '",';
                if($allowExamDate) {
                     $output .= '"' . $student['confirm_date'] . '",';
                }
                if(!empty($student['toc'])) {
                    foreach($student['toc'] as $subject) {
                        $output .= '"' . $subject['subject_code'] . '",';
                        $output .= '"' . $subject['subject_name'] . '",';
                        $output .= '"' . $subject['transfer_of_credit_thory_mark'] . '",';
                        $output .= '"' . $subject['transfer_of_credit_practical_mark'] . '",';
                        $output .= '"' . $subject['total'] . '",';
                    }
                }
                $output .= "\r\n";
                $i++;
            }

            $filename = "toc_students_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function exportAdmission($students)
    {
        try {

            $output = "";
            $headerFields = [ 
                'SL', 'SESSION', 'REGION CODE', 'AI CENTER CODE','REF_NO','ENROLLMENT',
                'NAME','FNAME', 'MNAME', 'GNAME', 'GENDER', 'COURSE', 'YR OF PASSING 10TH', 'MEDIUM',
                'SUBJECT1', 'SUBJECT2', 'SUBJECT3', 'SUBJECT4', 'SUBJECT5', 'SUBJECT6', 'SUBJECT7'
                ];
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $output .= '"' . $student['academic_year_code'] . '",';
                $output .= '"' . $student['regional_code'] . '",';
                $output .= '"' . $student['studyCenterCode'] . '",';
                $output .= '"' . $student['reference_no'] . '",';
                $output .= '"' . $student['enrollment_no'] . '",';
                $output .= '"' . $student['name'] . '",';
                $output .= '"' . $student['father_name'].  '",';
                $output .= '"' . $student['mother_name'].  '",';
                $output .= '"' . $student['guardian_name'] .  '",';
                $output .= '"' . $student['gender']. '",';
                $output .= '"' . (($student['course_code'] == \common\models\Course::SECONDARY) ? 'Secondary' : 'Sr Secondary'). '",';
                $output .= '"' . $student['x_passing_year'] . '",';
                $output .= '"' . $student['mediumName'] . '",';
                if(!empty($student['subjects'])) {
                    foreach($student['subjects'] as $subject) {
                        $output .= '"' . $subject . '",';
                    }
                }
                $output .= "\r\n";
                $i++;
            }

            $filename = "adm_student_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
