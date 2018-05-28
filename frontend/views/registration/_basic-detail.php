<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
echo $courseId;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetail',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-4">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('Name'); ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'father_name')->textInput(['maxlength' => true])->label('Father\'s Name'); ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'mother_name')->textInput(['maxlength' => true])->label('Mother\'s Name'); ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <?= $form->field($model, 'date_of_birth')->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control'])->label('Date of Birth'); ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Email'); ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'mobile_no')->textInput(['maxlength' => true])->label('Mobile No'); ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <?= $form->field($model, 'gender')->dropDownList($model->getGender(), ['prompt' => 'Select Gender'])->label('Gender'); ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'aadhaar_no')->textInput(['maxlength' => true])->label('Aadhar No'); ?>
    </div>
</div>

<?= Html::submitButton('Generate OTP', ['class' => 'btn btn-primary', 'name' => 'button']) ?>

<?php ActiveForm::end(); ?>

<?php
$this->registerJs(<<<JS
    $(".date_of_birth").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        endDate: new Date('07-01-2003')
    });
JS
);
?>