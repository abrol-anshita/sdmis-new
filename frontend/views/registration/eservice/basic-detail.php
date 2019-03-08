<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use frontend\models\eservices\ExistingRegistration;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs('ExamFeeController.getSendOtp();');
$filled_state = Yii::$app->session->get('filled_state');
$disableClassEl = '';
$disableClass = '';
$disableClassAddr = '';
$disableClassEl = 'disabled';
if($model->is_special_category != Student::SPECIAL_CATEGORY_NEPIA){
    $disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? 'disabled' : '';
}
$disableClassAddr = !empty($model->same_as_permanent_address) ? 'disabled' : '';
$courseCode = Yii::$app->student->isGuest ? Yii::$app->session->get('course_code') : Yii::$app->student->identity->course_code;
$streamCode = Yii::$app->student->isGuest ? Yii::$app->session->get('stream_code') : Yii::$app->student->identity->stream_code;
$blockCode = Yii::$app->student->isGuest ? Yii::$app->session->get('block_code') : Yii::$app->student->identity->block_code;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Online Registration Form For Stream <?= $streamCode ?> | 
            <?= \common\models\Course::getNameByCode($courseCode) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Basic Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='first-name'></span> , Middle Name: <span id='middle-name'></span>, Last Name: <span id='last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Candidate\'s Full Name'])
                                                    ->label('<span class="is__form__label--title">Name of Candidate</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'father_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='father-first-name'></span> , Middle Name: <span id='father-middle-name'></span>, Last Name: <span id='father-last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Father\'s Name'])
                                                    ->label('<span class="is__form__label--title">Father\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'mother_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='mother-first-name'></span> , Middle Name: <span id='mother-middle-name'></span>, Last Name: <span id='mother-last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Mother\'s Name'])
                                                    ->label('<span class="is__form__label--title">Mother\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Mother\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'date_of_birth', [
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $courseCode, 'data-block' => $blockCode])
                                                    ->label('<span class="is__form__label--title">Date of Birth</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getGender(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'aadhaar_no', [
                                                        'options' => ['class' => 'form-group ' . $disableClassEl. $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Aadhar Number'])
                                                    ->label('<span class="is__form__label--title">Aadhar Number</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'mobile_no', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mobile Number'])
                                                    ->label('<span class="is__form__label--title">Mobile Number</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'email', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
                                                    ->label('<span class="is__form__label--title">Email id</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <?php if (!$model->email_verified || !$model->mobile_verified) { ?>
                                            <div class="row vocalBtnAdjust">
                                                <div class="col-12">
                                                    <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                    <div class="clearfix"></div> 
                                                </div>
                                            </div>  
                                        <?php } ?>
                                        <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'stream_code')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'block_code')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'course_code')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'existing_learner')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'enrolment_no')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'identity_type')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'identity_no')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'is_special_category')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'command_id')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'other_identity_name')->hiddenInput()->label(false); ?>
                                        
                                    </div>

                                </div>
                            </div>
                        </div>             
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Back', ['index'], ['class' => 'is__accordion__paging--prev ' . $disableClass, 'name' => 'button']) ?>
                        <?= Html::submitButton('Submit', ['class' => 'is__accordion__paging--next active', 'id' => 'basicSubmitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>
