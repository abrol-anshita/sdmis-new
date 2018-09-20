<?php

namespace frontend\modules\admin\controllers\traits;

use Yii;

/**
 *
 * @author Anshita
 */
trait StudentPhotoTrait
{

    public function actionPhotoExport()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fromDate = $postParams['from_date'];
            $toDate = $postParams['to_date'];
            if (empty($fromDate) || empty($toDate)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! From date or To date cannot be blank.");
            }

            if ($validate) {
                $results = $this->getExamOnDemandData($fromDate, $toDate);
                if ($results == NULL || empty($results)) {
                    $this->setErrorMessage("Sorry, No Data found.");
                }
                else {
                    $this->createStudentPhotosZip($results);
                }
            }
        }

        return $this->render('export', ['tab' => 'studentPhotoTab']);
    }

    /**
     * Get Student Exam Data between From Date & To Date
     * @param type $fromDate
     * @param type $toDate
     * @return type
     */
    private function getExamOnDemandData($fromDate, $toDate)
    {
        $networkFromDate = \components\Helper::convertNetworkTimeZone(strtotime($fromDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
        $networkToDate = \components\Helper::convertNetworkTimeZone(strtotime($toDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
        $query = "SELECT distinct s.enrollment_no, s.id as student_id, 
                    sd.id, sd.media_id , m.cdn_path FROM student_document sd
                    INNER JOIN media m on m.id = sd.media_id
                    INNER JOIN student s on s.id = sd.student_id
                    INNER JOIN exam_on_demand ed on ed.student_id = s.id
                    WHERE sd.type = " .  \common\models\StudentDocument::PHOTO .
                    " AND s.application_status in (".\common\models\Student::APPLICATION_STATUS_APPROVED.",".
                    \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED.
                    ")  AND pay_status = ".  \common\models\Student::PAY_STATUS_PAID.
                    " AND existing_learner = " . \common\models\Student::IS_EXISTING_LEARNER_NO .
                    " AND s.is_active = ". \common\models\caching\ModelCache::IS_ACTIVE_YES.
                    " AND s.is_deleted = ". \common\models\caching\ModelCache::IS_DELETED_NO.
                    " AND ed.confirm_date >= '{$networkFromDate}' AND ed.confirm_date <= '{$networkToDate}'
                    ";
                    
        $results = Yii::$app->db->createCommand($query)->queryAll();
        return $results;
    }

    /**
     * Creates a zip of Student Photos based 
     * on Exam Data and download it
     * @param type $examOnDemandModel
     */
    private function createStudentPhotosZip($results)
    {
        $zip = new \ZipArchive();
        $tempFile = tempnam('.', '');
        $zip->open($tempFile, \ZipArchive::CREATE);
        foreach ($results as $result) {
            if (!empty($result['cdn_path'])) {
                $name = $result['enrollment_no'] . ".png";
                $file = file_get_contents($result['cdn_path']);
                $zip->addFromString($name, $file);
            }
        }
        $zip->close();
        $filename = 'student_photos-' . date('d-M-Y');
        header('Content-disposition: attachment; filename=' . $filename . '.zip');
        header('Content-type: application/zip');
        readfile($tempFile);
        unlink($tempFile);
        exit;
    }

}
