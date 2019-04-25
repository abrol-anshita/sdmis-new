<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\PublicExamSearch;
use common\models\Student;
use common\models\StudentRecheckSubject;
use common\models\StudentSubject;
use common\models\StudentFee;

/**
 * Description of PublicExamController
 *
 * @author Nitish Mallick
 */
class PublicExamController extends \backend\controllers\AdminController
{

    public $regionalCode = NULL;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }

        return parent::beforeAction($action);
    }

    public function actionExamFeeReport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchExamFee(Yii::$app->request->queryParams);

        return $this->render('_exam-fee-report', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

    public function actionExamFeeExport()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchExamFee(Yii::$app->request->queryParams);
            $filename = "student_exam_fee" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_EXAM_FEE);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['stateName'] . '",';
                    $output .= '"' . $student['districtName'] . '",';
                    $output .= '"' . $student['studyCenterName'] . '",';
                    $output .= '"' . $student['secondary'] . '",';
                    $output .= '"' . $student['seniorSecondary'] . '",';
                    $output .= '"' . $student['totalCount'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionExamFeeSubjectWise()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new PublicExamSearch;
        $model->regional_code = \common\models\Regional::REGION_CODE_HYDERABAD;
        if(!empty($this->regionalCode)){
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchExamFeeSubjectWise(Yii::$app->request->queryParams);
        
        return $this->render('_exam-fee-report-subject', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }
    
    public function actionExamFeeSubjectWiseExport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        try {
            $model = new PublicExamSearch;
            if (!empty($this->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchExamFeeSubjectWise(Yii::$app->request->queryParams);
            $filename = "student_exam_fee_subject_Wise" . time() . '.csv';
            $output = "";
            $totalCount = "Total Count";
            $headerFields = [
                0 => 'Regional Center',
                1 => 'State',
                2 => 'District',
                3 => 'Study Center',
            ];
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            foreach ($studentData['subjectHeader'] as $key => $subjectName) {
                $output .= '"' . $subjectName . '",';
            }
            $output .= '"' . $totalCount  . '",';
            $output .= "\r\n";

            if (!empty($studentData['data'])) {
                foreach ($studentData['data'] as $student) {
                    $totalRowCount = 0;
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['stateName'] . '",';
                    $output .= '"' . $student['districtName'] . '",';
                    $output .= '"' . $student['studyCenterName'] . '",';
                    foreach ($student['subject'] as $total) {
                        $output .= '"' . $total . '",';
                        $totalRowCount += $total;
                    }
                    $output .= '"' . $totalRowCount . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionRecheckReport()
    {
        $model = new PublicExamSearch;
        $model->load(Yii::$app->request->queryParams);
        if (!empty($model->regional_code)) {
            $this->regionalCode = $model->regional_code;
        }
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'subject.name', 'student.enrollment_no',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 3 AND unit_rate = 300 AND module = 'RECHECK_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_RECHECK]);
                if(!empty($model->exam_type)){
                    $query->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => $model->exam_type]);
                }
                
                $query->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
        if (!empty($this->regionalCode)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regionalCode]);
        }
        $report = $query->asArray()->all();
        return $this->render('_recheck-report', [
                    'model' => $model,
                    'reports' => $report
        ]);
    }

    public function actionReEvalReport()
    {
        $model = new PublicExamSearch;
        $model->load(Yii::$app->request->queryParams);
        if (!empty($model->regional_code)) {
            $this->regionalCode = $model->regional_code;
        }
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'subject.name', 'student.enrollment_no',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 4 AND module = 'RECHECK_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->where('student_recheck_subject.type = :type', [':type' => StudentRecheckSubject::TYPE_REVALUATE]);
                if(!empty($model->exam_type)){
                    $query->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => $model->exam_type]);
                }
                $query->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
        if (!empty($this->regionalCode)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regionalCode]);
        }
        $report = $query->asArray()->all();
        return $this->render('_re-eval-report', [
                    'model' => $model,
                    'reports' => $report
        ]);
    }

    public function actionTma()
    {
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchTma(Yii::$app->request->queryParams);
        return $this->render('_tma-report', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

    public function actionTmaExport()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchTma(Yii::$app->request->queryParams);
            $filename = "student_tma_fee" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_TMA_FEE);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['subjectName'] . '",';
                    $output .= '"' . $student['enrollmentNo'] . '",';
                    $output .= '"' . date('d-m-Y', $student['feeDate']) . '",';
                    $output .= '"' . $student['totalFee'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionTmaFeeReceipt($enrollmentNo)
    {
        $studentModel = Student::findByKeys([
                    'enrollmentNumber' => $enrollmentNo
        ]);
        $tmaSubjects = StudentSubject::findByStudentId($studentModel['id'], [
                    'selectCols' => ['student_subject.*', 'subject.name as subjectName'],
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'joinWithSubject' => 'innerJoin',
                    'isTma' => StudentSubject::IS_TMA_YES,
                    'orderBy' => ['subject.name' => SORT_ASC]
        ]);
        if (empty($tmaSubjects)) {
            throw new \components\exceptions\AppException("No TMA subjects found");
        }
        $tmaFeeStatusPaid = StudentFee::checkStudentFeeStatus([
                    'studentId' => $studentModel['id'],
                    'module' => StudentFee::MODULE_TMA_FEE
        ]);
        if (empty($tmaFeeStatusPaid)) {
            throw new \components\exceptions\AppException("No TMA fee not paid !!");
        }
        $studentTmaFee = StudentFee::getStudentTmaFeeByStudentId($studentModel['id']);
        if (empty($studentTmaFee)) {
            throw new \components\exceptions\AppException("No TMA fee not paid !!");
        }
        $transaction = \common\models\Transaction::findByStudentId($studentModel['id'], [
                    'studentFeeId' => $studentTmaFee['id'],
                    'payStatus' => \common\models\Transaction::TYPE_STATUS_PAID,
        ]);

        return $this->render('partials/_tma-fee-receipt.php', [
                    'studentModel' => $studentModel,
                    'studentTmaFee' => $studentTmaFee,
                    'tmaSubjects' => $tmaSubjects,
                    'transaction' => $transaction
        ]);
    }
    
    public function actionAdmissionCourseWise()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchAdmissionCourseWise(Yii::$app->request->queryParams);

        return $this->render('_admission-report-course', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }
    
    public function actionAdmissionSubjectWise()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new PublicExamSearch;
        $model->regional_code = \common\models\Regional::REGION_CODE_HYDERABAD;
        if(!empty($this->regionalCode)){
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchAdmissionSubjectWise(Yii::$app->request->queryParams);
        
        return $this->render('_admission-report-subject', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

}
