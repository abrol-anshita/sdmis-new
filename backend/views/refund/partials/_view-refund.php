<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use common\models\Transaction;
use common\models\TransactionRefund;

$this->title = "Refund Details";
?>
<?php if(!empty($transactionRefundModel)): ?>
<section class="widget__wrapper">
    <div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                    <div class="adm-c-sectionHeader__label__title fs16__medium"><?= $this->title; ?></div>

                </div>

            </div>
        </div>
    <div class="adm-c-readOnly__screen__container">
        <ul class="adm-c-readOnly__screen__container__grid col2">
            <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Amount</div>
                <div class="field-value"><?= $transactionRefundModel->amount; ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Refund Reference No</div>
                <div class="field-value"><?= $transactionRefundModel->refund_reference_no; ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">status</div>
                <div class="field-value"><?= !empty(TransactionRefund::getStatus()[$transactionRefundModel->status]) ? TransactionRefund::getStatus()[$transactionRefundModel->status] : ''; ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
                <div class="field-label">Refund Date</div>
                <div class="field-value"><?= $transactionRefundModel->refund_date; ?></div>
            </li>
        <?php if(!empty($transactionRefundModel->response)): ?>
            <?php $response = yii\helpers\Json::decode($transactionRefundModel->response); ?>
                <li class="adm-c-readOnly__screen__container__list">
                    <div class="field-label">Refund Message</div>
                    <div class="field-value"><?= !empty($response['msg']) ? $response['msg'] : '' ?></div>
                </li>
            <?php endif;?>
        </ul>
    </div>
    <?php endif;?>
    </div>
</section>


    