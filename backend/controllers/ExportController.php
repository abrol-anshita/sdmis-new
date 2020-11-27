<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use yii\web\UploadedFile;
use common\models\Permission;
use backend\models\ExportForm;
use common\models\caching\ModelCache;

/**
 * Description of ExportController
 *
 * @author HP
 */
class ExportController extends AdminController
{
    public function actionIndex()
    {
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
                        $files[] = Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']);
                    }
                }
                $files = ['https://cdn.britannica.com/48/116548-050-3DA31589/India-Gate-New-Delhi.jpg', 'https://static.toiimg.com/thumb/msid-73038741,width-1070,height-580,imgsize-1142390,resizemode-75,overlay-toi_sw,pt-32,y_pad-40/photo.jpg'];
                # create new zip opbject
                $zip = new \ZipArchive();

                # create a temp file & open it
                $tmp_file = tempnam('.','');
                $zip->open($tmp_file, \ZipArchive::CREATE);
                # loop through each file
                foreach($files as $file){

                    # download file
                    $download_file = file_get_contents($file);

                    #add it to the zip
                    $zip->addFromString(basename($file),$download_file);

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
