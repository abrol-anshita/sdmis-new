<?php
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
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
                    <span class="is__review-section__list--detail"><?= $transactionModel->student->name; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Reference No</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->student->reference_no; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Transaction No</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->transaction_id; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gateway Id</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->gateway_id; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Admission Type</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? 'Domestic' : 'Foreign'; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Fees Module</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->studentFees->module; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gateway Name</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->type; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Amount</span>
                    <span class="is__review-section__list--detail"><?= Student::currencySign($transactionModel->admission_type).$transactionModel->amount; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Status</span>
                    <span class="is__review-section__list--detail"><?= $transactionModel->status; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Is Consumed</span>
                    <span class="is__review-section__list--detail"><?= !empty(Transaction::getIsconsumedStatus()[$transactionModel->is_consumed]) ? Transaction::getIsconsumedStatus()[$transactionModel->is_consumed] : '';; ?></span>
                </li>
            </ul>
        </div>
        <?php if(!empty($transactionRefundModel)): ?>
            <?= $this->render('partials/_view-refund.php', ['transactionRefundModel' => $transactionRefundModel])?>
            <?= $this->render('partials/_view-refund-activity.php', ['transactionRefundModel' => $transactionRefundModel])?>
        <?php endif;?>
        
    </div>
</section>

