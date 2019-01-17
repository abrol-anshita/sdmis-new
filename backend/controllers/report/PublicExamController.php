<?php

namespace backend\controllers\report;

use Yii;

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
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasMakerRole()) {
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
        $model = new \common\models\report\PublicExamSearch;
        if(!empty($model->regional_code)){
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
        try{
            $model = new \common\models\report\PublicExamSearch;
            if(!empty($model->regional_code)){
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchExamFee(Yii::$app->request->queryParams);
            $filename = "student_exam_fee" . time() . '.csv';
            $headerFields = \common\models\report\PublicExamSearch::getExamFeeHeader();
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
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['totalCount'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionRecheckReport()
    {
        $model = new \common\models\report\AccountSearchForm;
        $model->load(Yii::$app->request->queryParams);
        if(!empty($model->regional_code)){
            $this->regionalCode = $model->regional_code;
        }
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'subject.name', 'student.enrollment_no',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 3 AND unit_rate = 300 AND module = 'RECHECK_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->where('student_recheck_subject.type = :type', [':type' => \common\models\StudentRecheckSubject::TYPE_RECHECK])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => \common\models\StudentRecheckSubject::TYPE_PUBLIC_EXAM])
                ->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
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
        $model = new \common\models\report\AccountSearchForm;
        $model->load(Yii::$app->request->queryParams);
        if(!empty($model->regional_code)){
            $this->regionalCode = $model->regional_code;
        }
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'subject.name', 'student.enrollment_no',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_recheck_subject', 'student_recheck_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 4 AND unit_rate = 800 AND module = 'RECHECK_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_recheck_subject.subject_code = subject.code')
                ->where('student_recheck_subject.type = :type', [':type' => \common\models\StudentRecheckSubject::TYPE_REVALUATE])
                ->andWhere('student_recheck_subject.exam_type = :examType', [':examType' => \common\models\StudentRecheckSubject::TYPE_PUBLIC_EXAM])
                ->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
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
        $model = new \common\models\report\AccountSearchForm;
        $model->load(Yii::$app->request->queryParams);
        if(!empty($model->regional_code)){
            $this->regionalCode = $model->regional_code;
        }
        $secondary = \common\models\Course::SECONDARY;
        $srSecondary = \common\models\Course::SENIOR_SECONDARY;
        $selectParams = [
            'subject.name', 'student.enrollment_no',
            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional"),
            new \yii\db\Expression("CASE WHEN student.course_code = {$secondary} THEN 'Secondary' WHEN student.course_code = {$srSecondary} THEN 'Senior Secondary' END courseName"),
        ];

        $query = \common\models\Student::find()
                ->select($selectParams)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_subject', 'student_subject.student_id = student.id')
                ->innerJoin("(SELECT student_fee.id fees_id, student_id FROM student_fee JOIN student_fee_detail  ON (student_fee.id = student_fee_detail.student_fees_id )
                    WHERE `component_type` = 32 AND module = 'TMA_FEE' AND `status` = 1) sf", 'sf.student_id = student.id'
                )
                ->innerJoin('subject', 'student_subject.subject_code = subject.code')
                ->where('student.pay_status = :payStatus', [':payStatus' => \common\models\Student::PAY_STATUS_PAID])
                ->andWhere('student_subject.is_tma = :isTma', [':isTma' => \common\models\StudentSubject::IS_TMA_YES])
                ->andWhere(['IN', 'application_status', [\common\models\Student::APPLICATION_STATUS_APPROVED, \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->orderBy(['student.regional_code' => SORT_ASC, 'student.course_code' => SORT_ASC]);
        if (!empty($this->regionalCode)) {
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $this->regionalCode]);
        }
        $report = $query->asArray()->all();
        return $this->render('_tma-report', [
                    'model' => $model,
                    'reports' => $report
        ]);
    }
}
