<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace console\controllers;

use Yii;
/**
 * Description of DocumentController
 *
 * @author Pawan
 */
class DocumentController extends \yii\console\Controller
{
    public $url = "https://nios-asg.s3.ap-south-1.amazonaws.com/documents";
    
    public function actionIndex()
    {
        //$loop = [50000, 100000, 150000, 200000, 250000, 300000];
        
        $documents = Yii::$app->remotedb->createCommand(
                "SELECT registrations.guid, registration_documents.* FROM registration_documents INNER JOIN registrations ON registrations.id = registration_documents.registration_id")->queryAll();
        if(!empty($documents)) {
            $docArr = [];
            $i = 1;
            foreach($documents as $document) {
                
                //Creating Media Record
                $mediaParams = [
                    'media_type' => \common\models\Media::TYPE_IMAGE,
                    'filename' => $document['name'],
                    'cdn_path' => $this->url.'/'.$document['guid'].'/'.$document['name'],
                    'cdn_uploaded' => 1
                ];
                
                $mediaModel = new \common\models\Media;
                $mediaModel->setAttributes($mediaParams);
                $mediaModel->save();
                
                $docArr[] = [
                    'id' => $i,
                    'student_id' => $document['registration_id'],
                    'media_id' => $mediaModel->id,
                    'type' => $document['document_type_id'],
                    'is_approved' => $document['status'],
                    'modified_date' => date('Y-m-d', strtotime($document['modified_on']))
                ];
                $i++;
            }
            
            $docList = array_chunk($docArr, 50);
            foreach ($docList as $doc) {
                Yii::$app->db->createCommand()->batchInsert('student_document', ['id', 'student_id', 'media_id', 'type', 'is_approved', 'modified_date'], $doc)->execute();
            }
        }
        
    }
}
