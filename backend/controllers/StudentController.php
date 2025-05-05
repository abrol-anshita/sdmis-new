<?php

namespace backend\controllers;

use Yii;
use \common\models\Transaction;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends common\StudentController
{
    public function actionGetMarksheet() {
        $digiLockerObj = \components\DigiLocker::getInstance();
        $digiLockerObj->init();
        $digiLockerObj->getDigiLockerDocument();
    }

    public function actionTest(){

        // $tid  = 11054417;
        // $tid  = 11258950; // paid 

        $records = Yii::$app->db->createCommand("
        SELECT transaction.id
        FROM student 
        JOIN student_fee ON student.id = student_fee.`student_id`
        JOIN `transaction` ON student_fee.id = student_fees_id
        WHERE module = 'EXAM_FEE' 
        AND DATE(FROM_UNIXTIME(transaction.`created_on`)) >= '2024-11-10' AND transaction.`status`= 'CREATED'
        AND TYPE = 'CCAVENUE'
        ")->queryAll();

        if(empty($records)){
            die('No Records');
        }
        
        $records = \yii\helpers\ArrayHelper::getColumn($records,'id',false);
        echo "<pre>";
        print_r($records);
        echo "<br>";
        
        $transactionModel = new \common\models\Transaction;
        $successFull = $failed = [];
        foreach($records as $transactionId){
            try {
                $transactionModel->processCCavenueScheduler($transactionId, \common\models\StudentFee::PAYMENT_MODE_CCAVENUE);
                $successFull[] = $transactionId;
            } catch (\Exception $ex) {
                $failed[$transactionId]= $ex->getMessage();
            }
        }

        echo "Successful";
        echo "<br>";
        print_r($successFull);
        echo "<br>";
        echo "Failed";
        echo "<br>";
        print_r($failed);
    }

    public function actionTestIcici()
    {
        $records = Yii::$app->db->createCommand("
        SELECT `transaction`.`id` FROM `transaction` WHERE  `status`='CREATED' AND `type`='ICICI' AND DATE(FROM_UNIXTIME(`transaction`.`created_on`)) >= '2024-04-01'
        ")->queryAll();

        if (empty($records)) {
            die('No Records');
        }

        $records = \yii\helpers\ArrayHelper::getColumn($records, 'id', false);
        $recordsCount = count($records);
        set_time_limit(($recordsCount * (2 * 60) )); // setting time limit per record
        echo "<pre>";
        print_r($records);
        echo "<br>";

        $transactionModel = new \common\models\Transaction;
        $successFull = $failed = [];
        foreach ($records as $transactionId) {
            try {
                $transactionModel->processIciciScheduler($transactionId, \common\models\StudentFee::PAYMENT_MODE_ICICI);
                $successFull[] = $transactionId;
            } catch (\Exception $ex) {
                $failed[$transactionId] = $ex->getMessage();
            }
        }

        echo "Successfully Processed";
        echo "<br>";
        print_r($successFull);
        echo "<br>";
        echo "<br>";

        echo "Failed/Unprocessed";
        echo "<br>";
        print_r($failed);
    }
}
