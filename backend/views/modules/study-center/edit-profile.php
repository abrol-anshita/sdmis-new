<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->registerJs('StudyCenterController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'mobile_no', [
                'options' => ['class' => 'form-group '],
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mobile Number'])
            ->label('<span class="is__form__label--title">Mobile Number</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'email', [
                'options' => ['class' => 'form-group '],
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
            ->label('<span class="is__form__label--title">Email id</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
    ?>
    
    <?= $form->field($model, 'name')->hiddenInput()->label(false); ?>
    <?= $form->field($model, 'is_email_verified')->hiddenInput()->label(false); ?>
    <?= $form->field($model, 'is_mobile_verified')->hiddenInput()->label(false); ?>
    </div>   
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['study-center/approved']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>