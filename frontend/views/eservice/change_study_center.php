<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs('EserviceController.createUpdate();');
$disableCountry = '';
if(!empty($model->study_center_country)){
    $disableCountry = 'disabled';
}
$this->registerJs("EserviceController.createUpdate()");
?>
<?php
$form = ActiveForm::begin([
            'id' => 'StudyCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            
            <div class="is__section-head">Online Registration Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
            <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingZero">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseZero" aria-expanded="true" aria-controls="collapseZero">
                                    <span class="is__accordion__header--icon"><i class="fa fa-mobile"></i></span>
                                    <span class="is__accordion__header--title">Generate OTP</span>
                                </button>
                            </h5>
                        </div>
                         <div id="collapseZero" class="collapse show" aria-labelledby="headingZero" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    
                                    <div class="row">
                                         <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC): ?>
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'mobile_no', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]])
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field', 'value' => \components\Helper::mask($mobile_no, 0, 7), 'readOnly' => true])
                                                ->label('<label class="is__form__label">Registered Mobile No</label>');
                                            ?>
                                             <?= $form->field($model, 'otp_verified')->hiddenInput(['class' => 'otp-verified'])->label(false); ?>
                                        </div>
                                        <?php else: ?>
                                         <div class="col-12">
                                            <?=
                                                $form->field($model, 'email', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]])
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Email', 'class' => 'form-control is__form__field entry-field', 'value' => $email, 'readOnly' => true])
                                                ->label('<label class="is__form__label">Registered Email</label>');
                                            ?>
                                             <?= $form->field($model, 'otp_verified')->hiddenInput(['class' => 'otp-verified'])->label(false); ?>
                                        </div>
                                        <?php endif ?>
                                         <div class="row vocalBtnAdjust">
                                                <div class="col-12">
                                                    <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                    <div class="clearfix"></div> 
                                                </div>
                                            </div>  
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="scLocation hide">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-bars"></i></span>
                                    <span class="is__accordion__header--title">Study Center Preference</span>
                                </button>
                            </h5>
                        </div>
                        
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <?php if(Yii::$app->student->identity->is_special_category != \common\models\Student::SPECIAL_CATEGORY_NEPIA){ ?>
                                        <div class="row">
                                            <div class="col-12 ">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">
                                                        <?php if(!empty($eserviceModel['description'])):?>
                                                            (Note: <?= ($eserviceModel['description']); ?>)
                                                        <?php endif;?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                        $form->field($model, 'correction_type', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList(\common\models\Eservice::getCorrectionType($guid), ['class' => 'chzn-search chznSearchSingle'])
                                                        ->label('<span class="is__form__label--title">E-Service Type</span>');
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Please Choose State / UT & District for your Study Center</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row hide scLocation">
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_country', [
                                                            'options' => ['class' => "form-group {$disableCountry}"],
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-search chznSearchSingle study_center_country', 'prompt' => 'Select Country'])
                                                        ->label('<span class="is__form__label--title">Country</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_state', [
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                    'isStudyCenterState' => 1
                                                                ]), ['class' => 'chzn-search chznSearchSingle study_center_state', 'prompt' => 'Select State/UT'])
                                                        ->label('<span class="is__form__label--title">State/UT</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_district', [
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\location\District::getDistrictDropdown([
                                                                    'isStudyCenterDistrict' => 1
                                                                ]), ['class' => 'chzn-search chznSearchSingle study_center_district', 'prompt' => 'Select District'])
                                                        ->label('<span class="is__form__label--title">District</span>');
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                        $form->field($model, 'supporting_document', [
                                                        'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' required = true /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload'])
                                                        ->label("<span class='is__form__label--title'>Supporting Document</span>")
                                                ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Please Choose your Study Center(s)</div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div id="studyCenterList" data-commandid="<?= Yii::$app->student->identity->command_id ?>">

                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <?= $this->render('partials/_payment-gateway', ['eserviceFees' => isset($eserviceFees) ? $eserviceFees : []]); ?>
                    </div>
                    </div>
                    <div class="row scLocation hide" style='margin:10px'>
                <div class="col-12">
                    <div class="is__form white--bg">
                            <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN) : ?>
                                <a href="javascript:;" class="button button--right-res-full button--small button--radius blue ml-1" data-toggle="modal" data-target="#inrPaymentModal">
                                    Pay in INR
                                </a>
                            <?php endif; ?>
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
