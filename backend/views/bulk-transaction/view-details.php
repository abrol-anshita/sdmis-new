<?php

$this->title = "View Details";

$this->registerJs("TransactionController.summary();");
?>

<div class="adm-c-mainContainer">
    
<div class="fullwidth"> 
    <a class="btn btn-info pull-right small text-white" href="<?= \yii\helpers\Url::toRoute(['bulk-transaction/index']) ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
</div>
    
<div class="clearfix"></div>
<div class="has-margin-top-20">
    <div class="u-generic__box design2">
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Bulk Transaction</div>
                    
                    </div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Transaction ID</div>
                        <div class="field-value">
                        <?=$model->transaction_id?>
                        </div>
                    </li>
                    
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Gateway/Response ID</div>
                        <div class="field-value">
                        <?=$model->gateway_id?>
                        </div>
                    </li>
                    
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Status</div>
                        <div class="field-value">
                        <?=$model->status?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Amount</div>
                        <div class="field-value">
                        <?=$model->amount?>
                        </div>
                    </li>

                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Type</div>
                        <div class="field-value">
                        <?=$model->type?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Bank Type</div>
                        <div class="field-value">
                        <?=$model->bank_type?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Process in Sqs</div>
                        <div class="field-value">
                        <?=$model->is_processed?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Error</div>
                        <div class="field-value">
                        <?=$model->failed_msg?>
                        </div>
                    </li>

                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Transaction Date</div>
                        <div class="field-value">
                        <?=date('d-M-Y h:i:s A',$model->created_on)?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Created By</div>
                        <div class="field-value">
                        <?=($model->createdBy ? $model->createdBy->firstname.' '.$model->createdBy->lastname: '')?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Modified By</div>
                        <div class="field-value">
                        <?=($model->modifiedBy ? $model->modifiedBy->firstname.' '.$model->modifiedBy->lastname: '')?>
                        </div>
                    </li>
                    
                </ul>
            </div>
            <?php foreach($model->bulkTransactionDetails as $bulkTransactionDetail): ?>
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Student Details</div>
                    
                    </div>
                    
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Student</div>
                        <div class="field-value">
                        <?=$bulkTransactionDetail->student->name?>
                        </div>
                    </li>
                    
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Account Head</div>
                        <div class="field-value">
                        <?=$bulkTransactionDetail->studentFee->accountHead->title?>
                        </div>
                    </li>
                    
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Module</div>
                        <div class="field-value">
                        <?=$bulkTransactionDetail->studentFee->module?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Fee</div>
                        <div class="field-value">
                        <?=$bulkTransactionDetail->studentFee->total_fee?>
                        </div>
                    </li>

                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

