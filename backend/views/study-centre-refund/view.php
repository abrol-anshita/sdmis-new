<?php

use common\models\OtherFee;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\StudyCenter;
use common\models\Transaction;

$this->title = "Transaction Details";

?>

<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="fullwidth">
            <a class="btn btn-info pull-right small text-white" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left"></i> Back </a>
        </div>
    </div>
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium"><?= $this->title; ?></div>
                    </div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <li class="adm-c-readOnly__screen__container__list">               
                    <div class="field-label">Student Name</div>
                    <div class="field-value"><?= StudyCenter::getName($otherTransactionModel->reference_id) . '-' . StudyCenter::getCode($otherTransactionModel->reference_id); ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Transaction No</div>
                    <div class="field-value"><?= $otherTransactionModel->transaction_id; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Gateway Id</div>
                    <div class="field-value"><?= $otherTransactionModel->gateway_id; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Reference Type</div>
                    <div class="field-value"><?= OtherFee::getReferenceTypeDropdown()[$otherTransactionModel->reference_type] ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Amount</div>
                    <div class="field-value"><?= $otherTransactionModel->amount; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Status</div>
                    <div class="field-value"><?= $otherTransactionModel->status; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Is Consumed</div>
                    <div class="field-value"><?= !empty(Transaction::getIsconsumedStatus()[$otherTransactionModel->is_consumed]) ? Transaction::getIsconsumedStatus()[$otherTransactionModel->is_consumed] : ''; ?></div>
                </li>
            </ul>
        </div>
        <?php if(!empty($transactionRefundModel)): ?>
            <?= $this->render('partials/_view-refund.php', ['transactionRefundModel' => $transactionRefundModel])?>
            <?= $this->render('partials/_view-refund-activity.php', ['transactionRefundModel' => $transactionRefundModel])?>
        <?php endif;?>      
    </div>
</section>

