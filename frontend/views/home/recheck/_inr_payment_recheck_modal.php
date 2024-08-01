<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use components\Helper;

$currencyRate= Yii::$app->params['exchangeRate'];
//$currencyRate = Helper::getCurrencyRate();
$inrFee = !empty($studentFeeModel['total_fee']) && $currencyRate ? $currencyRate * $studentFeeModel['total_fee'] : 0;
// echo '<pre>'; var_dump($inrFee);die;
?>

<div class="modal fade" id="inrPaymentRecheckModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select INR Payment Gateway</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="is__review-section">
                    <div class="is__review-section--title"><span class="text">Fee Details</span></div>
                    <ul class="is__review-section__list">
                        <li class="third">
                            <span class="is__review-section__list--field">Total Fees</span>
                            <span class="is__review-section__list--detail"><?=  !empty($inrFee) ? Student::currencySign(Student::ADMISSION_TYPE_DOMESTIC).' '. round($inrFee, 2): '' ?></span>
                        </li>
                    </ul>
                </div>
                <?php if(!empty($inrFee)): ?>
                    <div class="is__review-section">
                        <?php
                            $form = ActiveForm::begin([
                                        'action' => $action,
                                        'id' => 'InrPaymentForm',
                                        'options' => [
                                            'class' => 'widget__wrapper-searchFilter',
                                            'autocomplete' => 'off'
                                        ],
                                    ]);
                            ?>
                        <ul class="is__review-section__payment-mode">
                            <?php 
                                $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_HDFC,\common\models\StudentFee::PAYMENT_MODE_IDBI];
                                shuffle($shuffledPGArr);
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
<!--                            <li class="is__form is__form__check-inc">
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
                                        <span for="exampleRadios3">HDFC</span>
                                    </label>
                                </div>
                            </li>-->
                        </ul>
                        <input type="hidden" id="guid" name="guid" value="<?= $studentModel->guid; ?>">
                        <input type="hidden" id="guid" name="feeId" value="<?= $studentFeeModel['id']; ?>">
                        <?= Html::hiddenInput('inr', 'Pay in INR', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                        <?php ActiveForm::end(); ?>
                    </div>
                <?php endif;?>
                
            </div>
        </div>
    </div>
</div>