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

    public function actionIndex()
    {
        $loop = [150000, 200000, 250000, 300000, 350000,400000, 450000,500000, 550000,
            600000, 650000, 700000, 750000, 800000, 850000, 900000, 950000, 1000000,
            1050000, 1100000, 1150000, 1200000, 1350000, 1400000];

       foreach ($loop as $offset) {
            $documents = Yii::$app->remotedb->createCommand(
                            "SELECT registrations.guid, registration_documents.* FROM registration_documents INNER JOIN registrations ON registrations.id = registration_documents.registration_id LIMIT 50000 OFFSET $offset")->queryAll();
            if (!empty($documents)) {
                $mediaParams = [];
                $i = 1;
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

                $docList = array_chunk($mediaParams, 1000);
                foreach ($docList as $doc) {
                    Yii::$app->db->createCommand()->batchInsert('media', ['media_type', 'temp_type', 'temp_id', 'filename', 'cdn_path', 'cdn_uploaded'], $doc)->execute();
                }
            }
            sleep(10);
        }
    }

}

/**  
 * $mediaModel = new \common\models\Media;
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
 */
