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
                        'exam_on_demand.confirm_date', 'student.name', 'student.enrollment_no', 'subject.name AS subjectName', 'subject.code'
                    ],
                    'joinStudent' => TRUE,
                    'joinSubject' => TRUE,
                    'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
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

        return $this->render('secrecy');
    }

    public function actionToc()
    {
        return $this->render('student-toc');
    }

    private function exportSecrecyData($students)
    {
        try {

            $output = "";
            $headerFields = ['SN','ENROLLMENT', 'STUDENT NAME', 'SUBJECT','CONFIRM DATE'];
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $output .= '"' . $student['enrollment_no'] . '",';
                $output .= '"' . $student['name'] . '",';
                $output .= '"' . $student['subjectName'].'('.$student['code'].')' . '",';
                $output .= '"' . $student['confirm_date'] . '",';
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
}
