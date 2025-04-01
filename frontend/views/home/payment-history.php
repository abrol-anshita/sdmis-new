<?php
use common\models\Transaction;
$this->title = 'Payment History';
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head">Payment History</div>
                                    <div class="inner__wrapper__main">
                                        <div class="payment__history">
                                            <div class="payment__history-block">
                                                <div class="table-responsive">
                                                    <table class="table table--customize table-bordered"> 
                                                        <tbody>
                                                            <?php if(!empty($paymentDetails)): ?>
                                                                <?php foreach($paymentDetails as $key => $paymentDetail): ?>
                                                                    <tr>
                                                                        <td class="highlight">Ref. No. <strong><?= $paymentDetail['transaction_id'] ?></strong></td>
                                                                        <td class="highlight">Module:  <strong><?= ($paymentDetail['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $paymentDetail['module']; ?> <?= !empty($paymentDetail['eservice_id']) ? ' ('.common\models\Eservice::getName($paymentDetail['eservice_id']).')' : ''?> <?= $paymentDetail['module'] == \common\models\StudentFee::MODULE_EXAM_FEE && !empty($paymentDetail['isFaExam']) && $paymentDetail['isFaExam'] == 1 ? ' ( FA )' : '' ?></strong></td>
                                                                        <td class="bg-info" colspan="1">
                                                                            <a href="<?= \yii\helpers\Url::toRoute(['/home/payment-receipt', 'transactionId' => Yii::$app->security->hashData($paymentDetail['id'], Yii::$app->params['hashKey'])])?>" target="_blank">
                                                                                <span class="fa fa-print mr-1"></span>Print
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="<?= $paymentDetail['status'] == Transaction::TYPE_STATUS_PAID ? 'bg-success' : ''?>">
                                                                        <td>Date:<br><strong><?= date('d-m-Y', $paymentDetail['modified_on'])?></strong></td>
                                                                        <td>Amount:<br><strong><?= $studentModel->currencySign($studentModel->admission_type).$paymentDetail['amount']?></strong></td>
                                                                        <td>Status:<br><strong><?= $paymentDetail['status']?></strong><?php if($paymentDetail['status'] == Transaction::TYPE_STATUS_FAILED) :  ?>
                                                                            <a style="float: right" href="<?= \yii\helpers\Url::toRoute(['/home/payment-scheduler', 'transactionId' => Yii::$app->security->hashData($paymentDetail['id'], Yii::$app->params['hashKey'])])?>" >
                                                                                <span class="fa fa-clock-o mr-1"></span>Schedule
                                                                            </a>
                                                                            <?php   endif;?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>