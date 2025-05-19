<?php

namespace backend\controllers\modules;

use Yii;
use yii\web\UploadedFile;
use common\models\caching\ModelCache;
use backend\controllers\common\StudentController;
use Exception;
use common\models\AuthItem;

/* Description of MpddController
 *
 * @author Ravi Sikarwar
 */

class MpddController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_MPDD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasMPDDRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        return parent::beforeAction($action);
    }

    public function actionExportCsv()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_CSV)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $filename = "book_status" . time() . '.csv';
            $headerFields = [
                0 => 'reference_no',
                1 => 'tracking_no',
                2 => 'post_office',
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output = rtrim($output, ",");

            $output .= "\r\n";
            
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            Yii::$app->end();
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionUpdateBookStatus($guid) 
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_BOOK_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studentProfileModel = \backend\models\StudentBooksForm::getStudentProfile($guid);

        $success = 1;
        $studentProfileModel->is_books_sent = 1;
        if (\Yii::$app->request->isPost) {
            $studentProfileModel->load(\Yii::$app->request->post());
            
            if ($studentProfileModel->validate() && $studentProfileModel->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $studentProfileModel->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        $htmlTemplate = $this->renderAjax('partials/_book_modal.php', [ 'model' => $studentProfileModel]);

        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }

    public function actionUploadBookStatus()
    {
        if (!Yii::$app->user->can(AuthItem::UPLOAD_BOOK_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\StudentBooksForm;
        if (\Yii::$app->request->isPost) {
            try {
                $uploadedCSVFile = UploadedFile::getInstance($model, 'csv_file');
                if (!$uploadedCSVFile) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'Please upload a valid CSV file'));
                }
                if (!\components\Helper::checkUploadFileContent($uploadedCSVFile->tempName)) {
                    @unlink($uploadedCSVFile->tempName);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                $fh = fopen($uploadedCSVFile->tempName, 'r');

                $headerRow = fgetcsv($fh);
                foreach($headerRow as $hk => $hv) {
                    if (!in_array($hv, ['reference_no', 'tracking_no', 'post_office'])) {
                        throw new \components\exceptions\AppException("Invalid Column: $hv");
                    }
                }
                $bookStatusData = [];
                while($row = fgetcsv($fh)) {
                    foreach($headerRow as $hk=>$hv) {
                        $bookStatusData[$hv] = $row[$hk];
                    }
                    $bookStatusData['dispatch_date'] = date('Y-m-d');
                    $bookStatusData['book_status'] = 1;
                    $bookStatusData['is_books_sent'] = 1;
                    $beanstalkJobId = \common\models\BeanstalkJob::createBookStatusSchedulerJob(['bookStatusData' => $bookStatusData, 'bookStatusApi' => 'bookStatusApi']);
                }

            } catch (Exception $e) {
                echo $e->getMessage();die;
            }
        }
        
        return $this->render('upload-book-status', ['model' => $model]);
    }
}
