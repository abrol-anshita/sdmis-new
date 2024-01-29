<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use yii\web\UploadedFile;
use common\models\AuthItem;
use backend\models\ExportForm;
use common\models\caching\ModelCache;

/**
 * Description of ExportController
 *
 * @author HP
 */
class ExportController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::EXPORT_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_STUDENT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new ExportForm;
        return $this->render('index', ['model' => $model]);
    }
    
    public function actionExportData()
    {
        $model = new ExportForm;
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post(); 
            $model->load($postParams);
            $file = UploadedFile::getInstance($model, 'csvFile');
            $extension = $file->extension;
            if($extension != 'csv'){
                throw new \components\exceptions\AppException("Please Upload CSV file.");
            }
            $file = fopen($file->tempName,"r");
            $studentArr = [];
            while (($line = fgetcsv($file)) !== FALSE) {
                $studentArr[] = $line[0];
             }
            fclose($file);
            $exportData = $model->exportData($studentArr);
//            echo '<pre>';
//            print_r($exportData);
//            echo '</pre>'; die;
            if($model->method == ExportForm::METHOD_SUBJECT){
                if(!empty($exportData)){
                    $filename = "StudentSubjects" . time() . '.csv';
                    $headerFields = [
                        0 => 'Enrollment No',
                        1 => 'Name',
                        2 => 'subject 1',
                        3 => 'subject 2',
                        4 => 'subject 3',
                        5 => 'subject 4',
                        6 => 'subject 5',
                        7 => 'subject 6',
                        8 => 'subject 7',
                    ];
                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }
                    $output .= "\r\n";
                    foreach ($exportData as $enroll => $enrollData) {
                        $output .= '"' . $enroll . '",';
                        $output .= '"' . $enrollData['name'] . '",';
                        if(!empty($enrollData['subject'])){
                            foreach($enrollData['subject'] as $subject){
                                $output .= '"' . $subject . '",';
                            }
                        }
                        $output .= "\r\n";
                    }
                    $response = Yii::$app->getResponse();
                    $response->setDownloadHeaders($filename);
                    $response->content = $output;
                }
            }
            if($model->method == ExportForm::METHOD_PHOTO){
                $files = array(); /*Image array*/
                if(!empty($exportData)){
                    foreach($exportData as $value){
                        $files[$value['enrollmentNo']] = Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']);
                    }
                }
                # create new zip opbject
                $zip = new \ZipArchive();

                # create a temp file & open it
                $tmp_file = tempnam('.','');
                $zip->open($tmp_file, \ZipArchive::CREATE);
                # loop through each file
                foreach($files as $enrollmentNo => $file){

                    # download file
                    $download_file = file_get_contents($file);

                    $file_path = pathinfo($file);
                    $orgi_name = $file_path["basename"];
                    $image_arr = explode('?', $orgi_name);
                    $image_ext = explode('.', reset($image_arr));
                    $image_name = $enrollmentNo. '.' . end($image_ext);
//                    $localpath = \Yii::$app->params['upload.dir.back']. "\temp\image_zip" .'/'. $image_name;
//                    \components\Helper::DownloadRemoteFile( $file, $localpath);
                    #add it to the zip
                    $zip->addFromString($image_name,$download_file);

                }

                # close zip
                $zip->close();

                # send the file to the browser as a download
                header('Content-disposition: attachment; filename=download.zip');
                header('Content-type: application/zip');
                readfile($tmp_file);
                unlink($tmp_file);
            }
        }
        
    }
    
}
