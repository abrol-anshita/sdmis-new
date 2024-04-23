<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Review';

$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="page-bodySection">
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu-payment'],
            'id' => 'ReviewDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
    <div class="container">
        <div class="row">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <div class="col-12">
                <div id="" class="is__section-head">
                    You are registering for Academic AI General School
                </div>
                <div class="is__form white--bg is__form-designTwo">
                    <div class="row">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Fee Details</span></div>
                            <ul class="is__review-section__list">
                                <li class="third">
                                    <span class="is__review-section__list--field">Registration Fees</span>
                                    <span class="is__review-section__list--detail"><?= !empty($calculateFees[1]['totalFee']) ? $calculateFees[1]['totalFee'] . '.00' : '' ?></span>
                                </li>
                                <li class="third">
                                    <span class="is__review-section__list--field">Online Application Fees</span>
                                    <span class="is__review-section__list--detail"><?= !empty($calculateFees[2]['totalFee']) ? $calculateFees[2]['totalFee'] . '.00' : '' ?></span>
                                </li>
                                <li class="third">
                                    <span class="is__review-section__list--field">Total Fees</span>
                                    <span class="is__review-section__list--detail"><?= !empty($calculateFees['totalFees']) ? $calculateFees['totalFees'] . '.00' : '' ?></span>
                                </li> 
                            </ul>

                        </div>
                    </div>

                </div>
                <div class="is__form white--bg is__form-designTwo">
                    
                    <div class="row">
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
                            <?php 
                                $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_IDBI, \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET];
                                shuffle($shuffledPGArr);
                            ?>
                            <ul class="is__review-section__payment-mode">
                                <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio" checked>
                                            <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                        </label>
                                    </div>
                                </li>
                                <?php endforeach; ?>
<!--                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios1" value="<?= \common\models\StudentFee::PAYMENT_MODE_UBI ?>" type="radio" checked>
                                            <span for="exampleRadios1">UBI</span>
                                        </label>
                                    </div>
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                            <span for="exampleRadios2">IDBI</span>
                                        </label>
                                    </div>
                                </li>-->
                                <!--<li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET ?>" type="radio">
                                            <span for="exampleRadios4">CSC WALLET</span>
                                        </label>
                                    </div>
                                </li>-->
                            </ul>
                            <p class="info-csc-wallet hide">NOTE: Rs. 55 would be paid by citizen as facilitation charge to VLE.</p>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="is__button__container is__button__container--right">
                                <a href="<?= yii\helpers\Url::toRoute(['home/dashboard']) ?>" class="button button--right-res-full button--small button--radius blue">Pay Later</a>
                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div id="ShowModal" data-email="" data-mobile="" data-time="<?= common\models\OtpLogs::VALIDATION_TIME ?>"></div>
<?php ActiveForm::end(); ?>
</div>