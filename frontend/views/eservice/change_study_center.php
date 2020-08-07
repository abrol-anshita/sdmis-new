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
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'mobile_no', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]])
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field mobile-field', 'value' => $mobile_no, 'readOnly' => true])
                                                ->label('<label class="is__form__label">Registered Mobile No</label>');
                                            ?>
                                             <?= $form->field($model, 'mobile_verified')->hiddenInput(['class' => 'mobile-verified'])->label(false); ?>
                                        </div>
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
                        <div class="card-header is__accordion__header " id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                    <span class="is__accordion__header--icon"><i class="fa fa-money"></i></span>
                                    <span class="is__accordion__header--title">Payment Mode</span>
                                </button>
                            </h5>
                        </div>
                         <div id="collapseFour" class="collapse show " aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <ul class="is__review-section__payment-mode">
                                        <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN ): ?>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" checked>
                                                        <span for="exampleRadios2">HDFC</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio">
                                                        <span for="exampleRadios4">SYNDICATE</span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php else: ?>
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
                                                        <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                        <span for="exampleRadios2">IDBI</span>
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
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                        <span for="exampleRadios2">ICICI</span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php endif;?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>
