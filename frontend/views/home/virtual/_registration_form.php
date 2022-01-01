<?php

use common\models\Student;
use common\models\StudentFee;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$studentModel = Yii::$app->student->identity;
$currencyRate = Yii::$app->params['exchangeRate'];
//$currencyRate = Helper::getCurrencyRate();
$virtualRegistrationFee = StudentFee::getVirtualRegistrationFee($studentModel->id);
$action = Url::toRoute(['/bleap-payment/payu-register-payment']);
$inrFee = !empty($virtualRegistrationFee['totalFees']) && $currencyRate ? $currencyRate * $virtualRegistrationFee['totalFees'] : 0;
$inrFee = 1500;
?>
<?php
$form = ActiveForm::begin([
            'action' => $action,
            'id' => 'ReviewDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
<div class="is__review-section" style="background:white">
    <div class="is__review-section--title"><span class="text">Fee Details</span></div>
        <ul class="is__review-section__list">
            <li class="third">
                <span class="is__review-section__list--field">Registration Fees</span>
                <span class="is__review-section__list--detail"><?=!empty($virtualRegistrationFee['virtualRegistrationFees']) ? Student::currencySign($studentModel->admission_type) . ' ' . $virtualRegistrationFee['virtualRegistrationFees'] . '.00' : ''?></span>
            </li>
            <li class="third">
                <span class="is__review-section__list--field">Online Application Fees</span>
                <span class="is__review-section__list--detail"><?=!empty($virtualRegistrationFee['applicationFees']) ? Student::currencySign($studentModel->admission_type) . ' ' . $virtualRegistrationFee['applicationFees'] : ''?></span>
            </li>
            <li class="third">
                <span class="is__review-section__list--field">Total Fees</span>
                <span class="is__review-section__list--detail"><?=!empty($virtualRegistrationFee['totalFees']) ? Student::currencySign($studentModel->admission_type) . ' ' . $virtualRegistrationFee['totalFees'] : ''?></span>
            </li>
        </ul>
    </div>
                    <?php if ($studentModel->vos_pay_status == Student::VOS_PAY_STATUS_UNPAID) {?>
                    <?php if ($studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="is__form__sub-head bg-warning">
                                        <div class="is__form__sub-head--title">
                                            Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="is__review-section__payment-mode">
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios3" value="<?=\common\models\StudentFee::PAYMENT_MODE_IHDFC?>" type="radio" checked>
                                            <span for="exampleRadios2">HDFC</span>
                                        </label>
                                    </div>
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios4" value="<?=\common\models\StudentFee::PAYMENT_MODE_SYNDICATE?>" type="radio">
                                            <span for="exampleRadios4">SYNDICATE</span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                                <?=Html::submitButton('Pay in USD', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow'])?>
                                <a href="javascript:;" class="button button--right-res-full button--small button--radius blue" data-toggle="modal" data-target="#inrPaymentModal">
                                    Pay in INR
                                </a>
                        </div>
                    <?php else: ?>
                        <div style="margin-top: 20px;float:left" class="is__review-section">                            
                            <?=Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow'])?>                            
                        </div>
                    <?php endif;?>
                    <?php } else {?>

                        <?php if (!empty($studentTransaction)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>PayU ID</th>
                                                <th>Module</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                                <th>Consumed</th>
                                                <th>Transaction Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($studentTransaction as $key => $value): ?>
                                            <tr class="<?=$value['status'] == common\models\Transaction::TYPE_STATUS_PAID ? 'bg-success' : ''?>">
                                                    <td><?=++$key;?></td>
                                                    <td><?=$value['transaction_id'];?></td>
                                                    <td><?=$value['gateway_id'];?></td>
                                                    <td><?=($value['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $value['module'];?> <?=!empty($value['eservice_id']) ? ' (' . common\models\Eservice::getName($value['eservice_id']) . ')' : ''?></td>
                                                    <td><?=$value['type']?></td>
                                                    <td><?=Student::currencySign($studentModel->admission_type) . $value['amount']?></td>
                                                    <td><?=$value['payment_mode']?></td>
                                                    <td><?=$value['status']?></td>
                                                    <td><?=!empty(Transaction::getIsconsumedStatus()[$value['is_consumed']]) ? Transaction::getIsconsumedStatus()[$value['is_consumed']] : '';?></td>
                                                    <td><?=!empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : ''?></td>
                                                </tr>
                                            <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif;?>
                    <?php }?>
            </div>
    </div>
</div>
<?php ActiveForm::end(); ?>