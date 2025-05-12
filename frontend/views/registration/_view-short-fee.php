<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs("RegistrationController.paymentMethodSelectionUrlUpdate();");
?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu/short-fee'],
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
                                <span class="is__review-section__list--detail"><?= Student::currencySign(Yii::$app->student->identity->admission_type).$shortFee['total_fee']; ?></span>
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
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div> 
                            <ul class="is__review-section__payment-mode js-paymentModeSelection">
                                <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN): ?>
                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio" checked>
                                                <span for="exampleRadios4">SYNDICATE</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" >
                                                <span for="exampleRadios2">HDFC</span>
                                            </label>
                                        </div>
                                    </li>
                                    
                                <?php else: ?>
                                    <?php 
                                        $shuffledPGArr = \common\models\StudentFee::shortFeePaymentMethods();
                                    ?>
                                <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>  
                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio">
                                                <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                            </label>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
<!--                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                <span for="exampleRadios2">IDBI</span>
                                            </label>
                                        </div>
                                    </li>-->
                                <?php endif; ?>
                            </ul>
                            <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN): ?>
                                <?= Html::submitButton('Pay in USD', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                                <a href="javascript:;" class="button button--right-res-full button--small button--radius blue" data-toggle="modal" data-target="#inrPaymentModal">
                                    Pay in INR
                                </a>
                            <?php else: ?>
                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                            <?php endif; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

<?= $this->render('partials/_inr_payment_modal.php', [
    'action' => '/payment/payu/short-fee',
    'shortFee' => $shortFee,
    
]);
?>