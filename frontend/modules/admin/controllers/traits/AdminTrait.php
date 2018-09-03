<?php

namespace frontend\modules\admin\controllers\traits;

use Yii;

/**
 *
 * @author Anshita
 */
trait AdminTrait {

    public function actionStudentPhoto() {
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
               $examOnDemandModel = $this->getExamOnDemandData($fromDate, $toDate);
                if ($examOnDemandModel == NULL || empty($examOnDemandModel)) {
                    $this->setErrorMessage("Sorry, No Data found.");
                } else {
                    $this->createStudentPhotosZip($examOnDemandModel);
                }
            }
        }

        return $this->render('student_photo');
    }
    
    /**
     * Get Student Exam Data between From Date & To Date
     * @param type $fromDate
     * @param type $toDate
     * @return type
     */
    private function getExamOnDemandData($fromDate, $toDate){
         $networkFromDate = \components\Helper::convertNetworkTimeZone(strtotime($fromDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
                $networkToDate = \components\Helper::convertNetworkTimeZone(strtotime($toDate), 'Y-m-d', Yii::$app->timeZone, 'UTC');
                $params = [
                    'selectCols' => [
                        'exam_on_demand.confirm_date',
                        'student.id',
                        'student.enrollment_no',
                    ],
                    'joinStudent' => TRUE,
                    'joinStudent.StudentDocument' => TRUE,
                    'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
                    'payStatus' => \common\models\Student::PAY_STATUS_PAID,
                    'existingLearner'=> False,
                    'studentStatus' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                    'studentIsDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'orderBy' => [
                        'exam_on_demand.confirm_date' => SORT_ASC
                    ]
                ];

                $examOnDemandModel = \common\models\ExamOnDemand::findByFromDateAndToDate($networkFromDate, $networkToDate, $params);
                return $examOnDemandModel;

    }

    /**
     * Creates a zip of Student Photos based 
     * on Exam Data and download it
     * @param type $examOnDemandModel
     */
    private function createStudentPhotosZip($examOnDemandModel) {
        $student_params = [
            'selectCols' => [
                'media.cdn_path',
                'student_document.id',
            ],
            'joinMedia' => TRUE,
            'type' =>  \common\models\StudentDocument::PHOTO
        ];

        $zip = new \ZipArchive();
        $tempFile = tempnam('.', '');
        $zip->open($tempFile, \ZipArchive::CREATE);
        foreach ($examOnDemandModel as $key => $val) {
            $studentDocumentModel = \common\models\StudentDocument::findByStudentId($val['id'], $student_params);
            if (!empty($studentDocumentModel['cdn_path'])) {
                $name = $val['enrollment_no'] . ".png";
                $file = file_get_contents($studentDocumentModel['cdn_path']);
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
