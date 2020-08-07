<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use common\models\Transaction;
use common\models\TransactionRefund;

$this->title = "Refund Details";
?>
<?php if(!empty($transactionRefundModel)): ?>
    <div class="is__review-section">
        <div class="clearfix"></div>
        <div class="is__review-section--title has-margin-top-10">
            <span class="text"><?= $this->title; ?> </span>
        </div>
        <ul class="is__review-section__list">
            <li>
                <span class="is__review-section__list--field">Amount</span>
                <span class="is__review-section__list--detail"><?= $transactionRefundModel->amount; ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Refund Reference No</span>
                <span class="is__review-section__list--detail"><?= $transactionRefundModel->refund_reference_no; ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">status</span>
                <span class="is__review-section__list--detail"><?= !empty(TransactionRefund::getStatus()[$transactionRefundModel->status]) ? TransactionRefund::getStatus()[$transactionRefundModel->status] : ''; ?></span>
            </li>
            <li>
                <span class="is__review-section__list--field">Refund Date</span>
                <span class="is__review-section__list--detail"><?= $transactionRefundModel->refund_date; ?></span>
            </li>
            <?php if(!empty($transactionRefundModel->response)): ?>
                <?php $response = yii\helpers\Json::decode($transactionRefundModel->response); ?>
                <li>
                    <span class="is__review-section__list--field">Refund Message</span>
                    <span class="is__review-section__list--detail"><?= !empty($response['msg']) ? $response['msg'] : '' ?></span>
                </li>
            <?php endif;?>
        </ul>
    </div>
<?php endif;?>

