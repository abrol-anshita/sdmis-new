<?php

use yii\helpers\Html;
use common\models\StudentFee;
?>

<div>
    <label> Choose Payment Method </label>
    <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
    <ul class="is__review-section__payment-mode">
        <li class="is__form is__form__check-inc">
            <div class="radio pull-left">
                <label>
                    <input name="paymentMethod" id="exampleRadios1" value="<?= StudentFee::PAYMENT_MODE_UBI ?>" type="radio" checked>
                    <span for="exampleRadios1">UBI</span>
                </label>
            </div>
        </li>
        <li class="is__form is__form__check-inc">
            <div class="radio pull-left">
                <label>
                    <input name="paymentMethod" id="exampleRadios4" value="<?= StudentFee::PAYMENT_MODE_BOI ?>" type="radio">
                    <span for="exampleRadios4">BOI</span>
                </label>
            </div>
        </li>
        <li class="is__form is__form__check-inc">
            <div class="radio pull-left">
                <label>
                    <input name="paymentMethod" id="exampleRadios3" value="<?= StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                    <span for="exampleRadios2">HDFC</span>
                </label>
            </div>
        </li>
        <!-- <li class="is__form is__form__check-inc">
            <div class="radio pull-left">
                <label>
                    <input class="payu" name="paymentMethod" id="exampleRadios4" value="<?='' // \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio" >
                    <span for="exampleRadios4">ICICI</span>
                </label>
            </div>
        </li> -->
        <li class="is__form is__form__check-inc">
            <div class="radio pull-left">
                <label>
                    <input name="paymentMethod" id="exampleRadios2" value="<?= StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                    <span for="exampleRadios2">IDBI</span>
                </label>
            </div>
        </li>
        
    </ul>
</div>

