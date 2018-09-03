<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu-short-fee-payment'],
            'id' => 'ShortFeeFOrm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-money"></span>Pay Short Fee</div>
                <div class="is__review-container">
                    <div class="is__review-section"> 
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->name; ?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Amount</span>
                                <span class="is__review-section__list--detail"><?= $shortFee['total_fee']; ?></span>
                            </li>
                            <?php // if(!empty($comments)): ?>
<!--                                <li class="single">
                                    <span class="is__review-section__list--field">Comment</span>
                                    <span class="is__review-section__list--detail">-->
                                        <?php //  foreach ($comments as $comment): ?>
                                            <?php //echo $comment->message; ?>
                                        <?php // endforeach; ?>
<!--                                    </span>
                                </li>-->
                            <?php // endif; ?>
                        </ul>  
                    </div>
                    <?php if ($shortFee['status'] != 1) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Payment Mode</span></div> 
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
                            </ul>
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>