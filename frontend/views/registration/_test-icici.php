<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/icici/registration'],
            'id' => 'ReviewDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<ul class="is__review-section__payment-mode">
<li class="is__form is__form__check-inc">
    <div class="radio pull-left">
        <label>
            <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
            <span for="exampleRadios4">ICICI</span>
        </label>
    </div>
</li>
</ul>

<p class="info-csc-wallet hide">NOTE: Rs. 55 would be paid by citizen as facilitation charge to VLE.</p>
<div class="radio pull-left">
    <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
</div>
<?php ActiveForm::end(); ?>