<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace api\controllers\cron\process;

/**
 * Description of MediaController
 *
 * @author Pawan Kumar
 */
class MediaController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        //223240 Missing Photo
       (new \common\models\MediaProcess)->createSchedulerJob();
       
       $lookupDocuments = \common\models\base\LookupStudentDocument::find()
               ->where('is_photo = 0 AND is_existing_student = 1')
               ->asArray()
               ->all();
       
       if (!empty($lookupDocuments)) {
            foreach ($lookupDocuments as $document) {
                $studentModel = \common\models\Student::findByEnrollment($document['enrollment_no'], ['resultFormat' => 'object']);
                if (!empty($studentModel)) {
                    $dir = ($studentModel->course_code == \common\models\Course::SECONDARY) ? \Yii::$app->params['existing_learner.s3.sec_photo'] . '/' : \Yii::$app->params['existing_learner.s3.sr_sec_photo'] . '/';
                    $photoUrl = \Yii::$app->params['existing_learner.s3.uri'] . $dir . trim(strtolower($studentModel->enrollment_no)) . '.jpg';

                    $header_response = get_headers($photoUrl, 1);
                    if (strpos($header_response[0], "200") == true) {
                        \common\models\base\LookupStudentDocument::updateAll([
                            'is_photo' => 1,
                            'photo_url' => $photoUrl
                                ], 'id=:id', [':id' => $document['id']]);
                    }
                    else {
                        \common\models\base\LookupStudentDocument::updateAll([
                            'is_photo' => -1,
                        ], 'id=:id', [':id' => $document['id']]);
                    }
                    
                    //Signature
                    
                    
                }
            }
        }
        return "SUCCESS";

    }

}
