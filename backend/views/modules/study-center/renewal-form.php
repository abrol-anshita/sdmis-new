<?php

use common\models\OtherFeeDetail;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
//$this->registerJs('EserviceController.createUpdate();');
// echo '<pre>'; print_r($renewalFees);die;
?>
<div class="adm-c-mainContainer">
    <div class="clearfix"></div>
    <div class="has-margin-top-20">
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                <?php
                $form = ActiveForm::begin([
                            'id' => 'RenewalForm',
                            'options' => [
                                'class' => 'widget__wrapper-searchFilter',
                                'autocomplete' => 'off',
                                'enctype' => 'multipart/form-data'
                            ],
                        ]);
                ?>
                <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <?=
                                $form->field($model, 'renewal_fees', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Renewal Fees', 'class' => 'form-control is__form__field','value' => '15000', 'readOnly'=>true, 'maxlength' => true,])
                                ->label('<label class="is__form__label">Renewal Fees</label>');
                        ?>
                    </div>
                    <?php if (isset($renewalFees[OtherFeeDetail::RENEWAL_LATE_FEE])): ?>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=
                            $form->field($model, 'renewal_late_fees', [
                                'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->textInput([ 'placeholder' => 'Renewal Late Fees', 'class' => 'form-control is__form__field','value' => $renewalFees[OtherFeeDetail::RENEWAL_LATE_FEE]['totalFee'], 'readOnly'=>true, 'maxlength' => true,])
                            ->label('<label class="is__form__label">Renewal Late Fees</label>');
                    ?>
                    <?php endif ?>
                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=
                            $form->field($model, 'online_fees', [
                                'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->textInput([ 'placeholder' => 'Online Fees', 'class' => 'form-control is__form__field','value' => '50', 'readOnly'=>true, 'maxlength' => true,])
                            ->label('<label class="is__form__label">Online Fees</label>');
                    ?>
                    </div>  
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=
                                $form->field($model, 'total_fees', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['placeholder' => 'Renewal Fees', 'class' => 'form-control is__form__field','value' => $renewalFees['totalFees'], 'readOnly'=>true, 'maxlength' => true,])
                                ->label('<label class="is__form__label">Total Fees</label>');
                        ?>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <label> Choose Payment Method </label>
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
                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                        <span for="exampleRadios2">HDFC</span>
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
                    </div>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <!-- <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?> -->
                                <a href="<?= '/study-center/other-login?guid=' . $studyCenterModel->guid ?>" class="button button--right-res-full button--small button--radius blue duplicate-document-submit">Renew Now</a>
                                <a href="<?= Url::toRoute(['study-center/index']) ?>" class="button grey small">Cancel</a>            
                            </div>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div> 
        </section>
    </div>
</div>
    
