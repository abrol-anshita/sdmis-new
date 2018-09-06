<?php

namespace console\controllers;

use Yii;
use common\models\StudentFee;
/**
 * Description of TransactionController
 *
 * @author Nitish Mallick
 */
class TransactionController extends \yii\console\Controller
{
    public function actionProcessRefund()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $studentFees = StudentFee::find()
                ->select(['id', 'student_id'])
                ->where(['status' => 1])
                ->asArray()->all();
        
        foreach ($studentFees as $key => $studentFee) {
            $transaction = \common\models\Transaction::find()
                    ->where([
                        'student_id' => $studentFee['student_id'],
                        'student_fees_id' => $studentFee['id'],
                        'status' => \common\models\Transaction::TYPE_STATUS_PAID
                    ])
                    ->orderBy(['id' => SORT_ASC])
                    ->one();
            if(empty($transaction) || empty($transaction->id)){
                continue;
            }
            $transaction->is_refund = 1;
            $transaction->save(TRUE, ['is_refund']);
        }
    }

}


