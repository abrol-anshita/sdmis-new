<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\OtherFeeDetail;

$this->title = "Renewal Fee Details";

$renewalFee = OtherFeeDetail::STUDY_CENTER_RENEWAL_FEES;
$onlineTransaction = OtherFeeDetail::ONLINE_FEES;
if($isForeignAI){
    $renewalFee = OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_FEES;
    $onlineTransaction = OtherFeeDetail::FOREIGN_ONLINE_FEES;
}
$total = $renewalFee + $onlineTransaction;

?>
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
<div class="container">
    <div class="row">
        <div class="col-md-12 col-xs-12"> 
            <div class="body-content__wrapper withFixFormHeight">
                <div class="content-wrap">
                    <h3 class="main-title text-center has-margin-bottom-20 has-padding-bottom-15"> <?= $this->title ?> </h3>
                    <div class="row">
                        <div class="col-md-12 col-sm-6 col-xs-12">
                            <label>AI Code : <?= $code ?></label> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-6 col-xs-12">
                            <label>AI Name : <?= $aiName ?></label>
                        </div>
                    </div>
                        
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <?=
                                $form->field($model, 'renewal_fees', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                ])
                                    ->textInput(['placeholder' => 'Renewal Fees', 'class' => 'form-control is__form__field', 'value' => $renewalFee, 'readOnly' => true])
                                    ->label('<label class="is__form__label">Renewal Fees</label>');
                            ?>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=
                                $form->field($model, 'online_fees', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                ])
                                    ->textInput(['placeholder' => 'Online Fees', 'class' => 'form-control is__form__field', 'value' => $onlineTransaction, 'readOnly' => true])
                                    ->label('<label class="is__form__label">Online Fees</label>');
                            ?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=
                                $form->field($model, 'total_fees', [
                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                ])
                                    ->textInput(['placeholder' => 'Renewal Fees', 'class' => 'form-control is__form__field', 'value' => $total, 'readOnly' => true])
                                    ->label('<label class="is__form__label">Total Fees</label>');
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="is__form__sub-head bg-warning">
                                <div class="is__form__sub-head--title has-margin-bottom-10 has-margin-top-30">
                                    Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <label> Choose Payment Method </label>
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>

                            <ul class="is__review-section__payment-mode">
                                <?php if($isForeignAI): ?>
                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios1" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio" checked>
                                                <span for="exampleRadios1">SYNDICATE</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="is__form is__form__check-inc">
                                        <div class="radio pull-left">
                                            <label>
                                                <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" >
                                                <span for="exampleRadios2">HDFC</span>
                                            </label>
                                        </div>
                                    </li>
                                <?php else:?>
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
                                    
                                <?php endif;?>
                            </ul>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                                    <a href="<?= Url::toRoute(['/auth/non-functional']) ?>" class="button grey small">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?> 