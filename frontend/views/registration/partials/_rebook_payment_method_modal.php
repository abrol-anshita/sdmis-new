<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>

<div class="modal fade" id="subjectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select Payment Mode</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="is__review-section">
                    <?php
                        $form = ActiveForm::begin([
                                    'id' => 'ReviewDetailForm',
                                    'options' => [
                                        'class' => 'widget__wrapper-searchFilter',
                                        'autocomplete' => 'off'
                                    ],
                                ]);
                        ?>
                    <ul class="is__review-section__payment-mode">
                        <?php 
                            $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_IDBI,\common\models\StudentFee::PAYMENT_MODE_HDFC];
                            shuffle($shuffledPGArr);
                        ?>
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
<!--                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                    <span for="exampleRadios2">IDBI</span>
                                </label>
                            </div>
                        </li>-->                      
                        <?php if(Yii::$app->student->identity->id == '588408'): ?>
                        <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET ?>" type="radio">
                                    <span for="exampleRadios4">CSC WALLET</span>
                                </label>
                            </div>
                        </li>
                        <?php endif; ?>
<!--                          <li class="is__form is__form__check-inc">
                            <div class="radio pull-left">
                                <label>
                                    <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                    <span for="exampleRadios3">HDFC</span>
                                </label>
                            </div>
                        </li>-->
                    </ul>
                        <p class="info-csc-wallet hide">NOTE: Rs. 55 would be paid by citizen as facilitation charge to VLE.</p>
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                    
                    <?php ActiveForm::end(); ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>