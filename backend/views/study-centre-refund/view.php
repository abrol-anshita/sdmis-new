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
            <a class="button blue pull-right small" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left"></i> Back </a>
        </div>
        <div class="is__review-section">
            <div class="clearfix"></div>
            <div class="is__review-section--title has-margin-top-10">
                <span class="text"><?= $this->title; ?> </span>
            </div>
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Student Name</span>
                    <span class="is__review-section__list--detail"><?= StudyCenter::getName($otherTransactionModel->reference_id) . '-' . StudyCenter::getCode($otherTransactionModel->reference_id); ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Transaction No</span>
                    <span class="is__review-section__list--detail"><?= $otherTransactionModel->transaction_id; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gateway Id</span>
                    <span class="is__review-section__list--detail"><?= $otherTransactionModel->gateway_id; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Reference Type</span>
                    <span class="is__review-section__list--detail"><?= OtherFee::getReferenceTypeDropdown()[$otherTransactionModel->reference_type] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Amount</span>
                    <span class="is__review-section__list--detail"><?= $otherTransactionModel->amount; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Status</span>
                    <span class="is__review-section__list--detail"><?= $otherTransactionModel->status; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Is Consumed</span>
                    <span class="is__review-section__list--detail"><?= !empty(Transaction::getIsconsumedStatus()[$otherTransactionModel->is_consumed]) ? Transaction::getIsconsumedStatus()[$otherTransactionModel->is_consumed] : '';; ?></span>
                </li>
            </ul>
        </div>
        <?php if(!empty($transactionRefundModel)): ?>
            <?= $this->render('partials/_view-refund.php', ['transactionRefundModel' => $transactionRefundModel])?>
            <?= $this->render('partials/_view-refund-activity.php', ['transactionRefundModel' => $transactionRefundModel])?>
        <?php endif;?>
        
    </div>
</section>

