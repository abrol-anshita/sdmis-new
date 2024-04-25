<?php

namespace backend\controllers\traits;

use Yii;
use common\models\AuthItem;
/**
 *
 * @author Anshita
 */
trait StudentPhotoTrait
{

    public function actionPhotoExport()
    {
        
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        if (!Yii::$app->user->can(AuthItem::STUDENT_PHOTO)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $validate = TRUE;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fromDate = $postParams['from_date'];
            $toDate = $postParams['to_date'];
            $blockCode = $postParams['block_code'];
            $academicYearCode = $postParams['academic_year_code'];
            if (empty($fromDate) || empty($toDate)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! From date or To date cannot be blank.");
            }

            if (empty($blockCode)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! Block Code cannot be blank.");
            }
            
            if (empty($academicYearCode)) {
                $validate = FALSE;
                $this->setErrorMessage("Oops! Academic Year Code cannot be blank.");
            }
            
            if ($validate) {
                $results = $this->getExamOnDemandData($fromDate, $toDate, $blockCode, $academicYearCode);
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
    private function getExamOnDemandData($fromDate, $toDate, $blockCode, $academicYearCode)
    {
        $networkFromDate = \components\Helper::convertNetworkTimeZone(strtotime($fromDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
        $networkToDate = \components\Helper::convertNetworkTimeZone(strtotime($toDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
        $query = "call sp_student_photo('{$networkFromDate}', '{$networkToDate}', '{$blockCode}', '{$academicYearCode}')";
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
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $zip = new \ZipArchive();
        $tempFile = tempnam('.', '');
        $zip->open($tempFile, \ZipArchive::CREATE);
        foreach ($results as $result) {
             if (!empty($result['cdn_path'])) {
                $file = @file_get_contents($result['cdn_path'], true);
                if($file === false) {
                    continue;
                } else {
                    $name = $result['enrollment_no'] . ".png";
                    $zip->addFromString($name, $file);
                }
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
