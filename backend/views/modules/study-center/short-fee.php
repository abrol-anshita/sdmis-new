<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\OtherFee;
use common\models\OtherFeeDetail;
use yii\bootstrap\ActiveForm;

$this->title = 'View Short Fee';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ShortFeeForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
            ]
        ]);
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="is__review-container">
                            <div class="is__review-section">
                                <div class="clearfix"></div>
                                <div class="is__review-section--title has-margin-top-10"><span class="text"><?= $this->title; ?> </span></div> 
                                <ul class="is__review-section__list">
                                    <li>
                                        <span class="is__review-section__list--field">Short Fee Amount</span>
                                        <span class="is__review-section__list--detail"><?= ($otherFeeModel['total_fee'] - OtherFeeDetail::ONLINE_FEES) ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Online Transaction Fee</span>
                                        <span class="is__review-section__list--detail"><?= OtherFeeDetail::ONLINE_FEES; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Total Fee</span>
                                        <span class="is__review-section__list--detail"><?= $otherFeeModel['total_fee']; ?></span>
                                    </li>
                                </ul>
                            </div>
                            <div class="is__review-section">
                                <div>
                                    <div class="is__form__sub-head bg-warning">
                                        <div class="is__form__sub-head--title has-margin-bottom-10 has-margin-top-30">
                                            Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label> Choose Payment Method </label>
                                    <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                                    <ul class="is__review-section__payment-mode">
                                        <li class="is__form is__form__check-inc">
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
                                        </li>
                                        <li class="is__form is__form__check-inc">
                                            <div class="radio pull-left">
                                                <label>
                                                    <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                                    <span for="exampleRadios2">HDFC</span>
                                                </label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <div class="grouping equal-button grouping__leftAligned">
                                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                                                <a href="<?= Url::toRoute(['home/index']) ?>" class="button grey small">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </div>

        </div>
    </section>
</div>
<?php ActiveForm::end(); ?> 