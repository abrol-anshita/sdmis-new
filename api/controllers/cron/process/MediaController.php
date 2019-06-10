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
        
        $s3Client = new \Aws\S3\S3Client(array(
            'credentials' => array(
                'key' => 'AKIAJQS7YRKTUGVNLIWA',
                'secret' => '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'
            ),
            'region' => 'ap-south-1',
            'version' => 'latest'
        ));

        $result = $s3Client->copyObject([
            'Bucket' => 'sdmis-final-photo',
            'Key' => "pawan.jpg",
            'CopySource' => "https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Aug/06/0Gkop6BJgYdaDiQHW3h5.jpg",
        ]);

    }

}
