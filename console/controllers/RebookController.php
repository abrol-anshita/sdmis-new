<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace console\controllers;

use Yii;
/**
 * Description of RebookController
 *
 * @author Amit Handa
 */
class RebookController extends \yii\console\Controller
{    
    public function actionMigrate()
    {
        ini_set('memory_limit', '-1');
        
        $existRebook = Yii::$app->db->createCommand("SELECT * FROM rebook_orders")->queryAll(); 
        //echo '<pre>';        print_r($existRebook);die;
        foreach ($existRebook as $key => $value) {
            $studentFeeModel = new \common\models\StudentFee();
            $studentFeeModel->student_id = $value['registration_id'];
            $studentFeeModel->stream_code = $value['stream_id'];
            $studentFeeModel->module = \common\models\StudentFee::MODULE_RE_APPEAR;
            $studentFeeModel->created_by = $value['registration_id'];
            $studentFeeModel->total_fee = (empty($value['Total_Amount']) || \yii\helpers\ArrayHelper::isIn($value['Total_Amount'], ['NA', 'null']) ) ? 0 : $value['Total_Amount'];
            $studentFeeModel->status = \yii\helpers\ArrayHelper::isIn($value['Response_Code'], ['E000', 'RIP', 'SIP']) ? \common\models\StudentFee::STATUS_PAID : \common\models\StudentFee::STATUS_UNPAID;
            
            if(!$studentFeeModel->save()) {
                echo '<pre>'; print_r($studentFeeModel->errors);die;
            }
            
            $requestedParams = [
                'Response_Code' => $value['Response_Code'],
                'Unique_Ref_Number' => $value['Unique_Ref_Number'],
                'Service_Tax_Amount' => $value['Service_Tax_Amount'],
                'Processing_Fee_Amount' => $value['Processing_Fee_Amount'],
                'Total_Amount' => $value['Total_Amount'],
                'Transaction_Amount' => $value['Transaction_Amount'],
                'Transaction_Date' => $value['Transaction_Date'],
                'Interchange_Value' => $value['Interchange_Value'],
                'TDR' => $value['TDR'],
                'Payment_Mode' => $value['Payment_Mode'],
                'SubMerchantId' => $value['SubMerchantId'],
                'ReferenceNo' => $value['ReferenceNo'],
                'R_ID' => $value['R_ID'],
                'RS' => $value['RS'],
                'TPS' => $value['TPS']
            ];
            
            //Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => 'R'.$value['id'],
                'type' => \common\models\Transaction::TYPE_ICICI,
                'student_fees_id' => $studentFeeModel->id,
                'student_id' => $value['registration_id'],
                'status' => \yii\helpers\ArrayHelper::isIn($value['Response_Code'], ['E000', 'RIP', 'SIP']) ? \common\models\Transaction::TYPE_STATUS_PAID : \common\models\Transaction::TYPE_STATUS_FAILED,
                'amount' => (empty($value['Total_Amount']) || \yii\helpers\ArrayHelper::isIn($value['Total_Amount'], ['NA', 'null']) ) ? 0 : $value['Total_Amount'],
                'response_amount' => (empty($value['Total_Amount']) || \yii\helpers\ArrayHelper::isIn($value['Total_Amount'], ['NA', 'null']) ) ? 0 : $value['Total_Amount'],
                'response' => \yii\helpers\Json::encode($requestedParams)
            ];
            
            $transactionModel = new \common\models\Transaction;
            $transactionModel->createTransaction($transactionData);
        }
    }

}
