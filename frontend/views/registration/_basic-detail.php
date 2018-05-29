<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
echo $courseId;
$this->registerJs('RegistrationController.createUpdate();');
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
    <div class="col-12">
        <?= $this->render('partials/_tabs.php') ?>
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
                                        <?= $form->field($model, 'name', [
                                            'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='first-name'></span> , Middle Name: <span id='middle-name'></span>, Last Name: <span id='last-name'></span></span>{hint}\n{error}",
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                            ->label('<span class="is__form__label--title">Name of Candidate</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>'); 
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?= $form->field($model, 'father_name', [
                                            'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='father-first-name'></span> , Middle Name: <span id='father-middle-name'></span>, Last Name: <span id='father-last-name'></span></span>{hint}\n{error}",
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Father\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>'); 
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?= $form->field($model, 'mother_name', [
                                            'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='mother-first-name'></span> , Middle Name: <span id='mother-middle-name'></span>, Last Name: <span id='mother-last-name'></span></span>{hint}\n{error}",
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Mother\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Mother\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>'); 
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <?= $form->field($model, 'date_of_birth', [
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Date of Birth</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>'); 
                                        ?>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <?= $form->field($model, 'gender', [
                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList($model->getGender(), ['class' => 'chzn-search', 'prompt' => 'Select Gender'])
                                                ->label('<span class="is__form__label--title">Gender</span>'); ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?= $form->field($model, 'aadhaar_no', [
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Aadhar Number</span>'); ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?= $form->field($model, 'mobile_no', [
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Mobile Number</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>'); ?>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <?= $form->field($model, 'email', [
                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                                ->label('<span class="is__form__label--title">Email id</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <?= Html::submitButton('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button']) ?>
                                        <div class="clearfix"></div> 
                                    </div>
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