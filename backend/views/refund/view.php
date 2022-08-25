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
        <a class="btn btn-info pull-right small text-white mb-3" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left"></i> Back </a>
        </div>
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Transaction Details</div>
                    </div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Student Name</div>
                        <div class="field-value"><?= $transactionModel->student->name; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Reference No</div>
                        <div class="field-value"><?= $transactionModel->student->reference_no; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Transaction No</div>
                        <div class="field-value"><?= $transactionModel->transaction_id; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Gateway Id</div>
                        <div class="field-value"> <?= $transactionModel->gateway_id; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Admission Type</div>
                        <div class="field-value"> <?= $transactionModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? 'Domestic' : 'Foreign'; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Fees Module</div>
                        <div class="field-value"> <?= $transactionModel->studentFees->module; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Gateway Name</div>
                        <div class="field-value"><?= $transactionModel->type; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Amount</div>
                        <div class="field-value"><?= Student::currencySign($transactionModel->admission_type).$transactionModel->amount; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Status</div>
                        <div class="field-value"><?= $transactionModel->status; ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Is Consumed</div>
                        <div class="field-value"><?= !empty(Transaction::getIsconsumedStatus()[$transactionModel->is_consumed]) ? Transaction::getIsconsumedStatus()[$transactionModel->is_consumed] : '';; ?></div>
                    </li>
                </ul>
            </div>
     </div>
 </div>
</section>
    
<?php if(!empty($transactionRefundModel)): ?>
<?= $this->render('partials/_view-refund.php', ['transactionRefundModel' => $transactionRefundModel])?>
<?= $this->render('partials/_view-refund-activity.php', ['transactionRefundModel' => $transactionRefundModel])?>
<?php endif;?>