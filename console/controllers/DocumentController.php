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

    public $url = "https://nios-asg.s3.ap-south-1.amazonaws.com/Registrations";
    
    public function actionFirst()
    {
        //remotedb : Existing Nios
        // Db :  Current nios_v5 DB

        ini_set('memory_limit', '-1');
        
        $query = "SELECT * FROM registration_documents WHERE is_processed = 0 LIMIT 20000";
        $documents = Yii::$app->remotedb->createCommand($query)->queryAll();

        $docArr = [];
        if (!empty($documents)) {
            foreach ($documents as $document) {
                $docArr[] = [
                    'student_id' => $document['registration_id'],
                    'type' => $document['document_type_id'],
                    'is_approved' => $document['status'],
                    'modified_date' => strtotime($document['modified_on'])
                ];
                
                $update = "UPDATE registration_documents SET is_processed = 1 WHERE id =".$document['id'];
                \Yii::$app->remotedb->createCommand($update)->execute();
            }
            
            $docList = array_chunk($docArr, 5000);
            foreach ($docList as $doc) {
                
                Yii::$app->db->createCommand()->batchInsert('student_document', ['student_id', 'type', 'is_approved', 'modified_date'], $doc)->execute();
            }
        }
    }

    public function actionSecond()
    {
        ini_set('memory_limit', '-1');
        
        $documents = Yii::$app->remotedb->createCommand(
                "SELECT registrations.guid, registration_documents.* FROM registration_documents "
                . "INNER JOIN registrations ON registrations.id = registration_documents.registration_id")->queryAll();
        
        if (!empty($documents)) {
            $mediaParams = [];
            foreach ($documents as $document) {

                //Creating Media Record
                $mediaParams[] = [
                    'media_type' => \common\models\Media::TYPE_IMAGE,
                    'temp_type' => $document['document_type_id'],
                    'temp_id' => $document['registration_id'],
                    'filename' => $document['name'],
                    'cdn_path' => $this->url . '/' . $document['guid'] . '/' . $document['name'],
                    'cdn_uploaded' => 1
                ];
            }

            $docList = array_chunk($mediaParams, 5000);
            foreach ($docList as $doc) {
                Yii::$app->db->createCommand()->batchInsert('media', ['media_type', 'temp_type', 'temp_id', 'filename', 'cdn_path', 'cdn_uploaded'], $doc)->execute();
            }
        }
        die('done');
    }
    
    public function actionThird()
    {
        //Run query on database
        $query = "UPDATE student_document SET media.id = media.id INNER JOIN "
                . "media on media.temp_id = student_document.student_id";
    }

}


