<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use frontend\models\RegistrationForm;
use common\models\Student;
use common\models\Stream;
use common\models\Block;
use common\models\Course;
use common\models\Trade;
$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$filled_state = Yii::$app->session->get('filled_state');
$agniveerCategories = [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY];
$disableClassEl = '';
$disableClass = '';
$disableClassAddr = '';
$disableClassEl = $model->existing_learner == Student::IS_EXISTING_LEARNER_YES ? ' disabled' : '';
if ($model->is_special_category != Student::SPECIAL_CATEGORY_NEPIA && $model->is_special_category != Student::SPECIAL_CATEGORY_JAIL && !empty(Yii::$app->student->identity->guid)) {
    $disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? ' disabled' : '';
}
$disableClassAddr = !empty($model->same_as_permanent_address) ? ' disabled' : '';
$courseCode = Yii::$app->student->isGuest ? $model->course_code : Yii::$app->student->identity->course_code;
$streamCode = Yii::$app->student->isGuest ? $model->stream_code : Yii::$app->student->identity->stream_code;
$blockCode = Yii::$app->student->isGuest ? $model->block_code : Yii::$app->student->identity->block_code;
$model->declaration = $model->form_step >= 1 ? 1 : 0;
$yesNo = frontend\models\RegistrationForm::getYesNO();
if($model->is_special_category == Student::SPECIAL_CATEGORY_ITI){
    unset($yesNo[1]);
}
if($model->course_code == Course::SECONDARY){
    $initialDate = '31-07-'. ($model->academic_year - 14); 
    if($model->stream_code == Stream::STREAM_1CODE && $model->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($model->academic_year - 13);
    }
}else{
    $initialDate = '31-07-'. ($model->academic_year - 15);
    if($model->stream_code == Stream::STREAM_1CODE && $model->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($model->academic_year - 14);
    }
}
$postOfficeSelected = false;
$postOfficeDetail = [];
if (!empty($model->nearest_post_office)) {
    $postOfficeDetail = json_decode($model->nearest_post_office, true);
    if (is_array($postOfficeDetail) && isset($postOfficeDetail['Name'])) {
        $postOfficeSelected = true;
    }
}

$courseList = \common\models\Course::getCourseDropdown();

if($model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY){
    $courseList =  array(common\models\Course::SECONDARY => 'Secondary', common\models\Course::SENIOR_SECONDARY => 'Senior Secondary');
} 
if(in_array($model->is_special_category,[ Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE])){
     $courseList =  array(common\models\Course::SENIOR_SECONDARY => 'Senior Secondary');
}

?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'action' => components\Helper::buildUrl("registration/basic-detail", ['token' => $token]),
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
            <?= $this->render('partials/_tabs.php', ['filled_state' => $filled_state, 'basicDetail' => 1]) ?>
            <div id="consentMessage" class="is__section-head">
                You are registering for  <?= $model->stream_code <= Stream::STREAM_2CODE ? "Stream {$model->stream_code}" : '' ?>
                <?= $model->stream_code > Stream::STREAM_2CODE ? 'On Demand' : '' ?>
                <?= !empty($model->block_code) ? Block::getNameByCode($model->block_code) : '' ?> 
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA ? ' under NEPIA registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_JAIL ? ' under JAIL inmates registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_SPQEM ? ' under SPQEM registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_ITI ? ' under ITI registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_OOSC ? ' under OoSC programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_TEJASVINI ? ' under Tejasvni Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE ? ' under Agniveer -  Airforce Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY ? ' under Agniveer - Army Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY? ' under Agniveer - Navy Program' : '' ?>
                
                | <?= Course::getNameByCode($courseCode) ?>
            </div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>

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
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" data-validate-otp ="<?= $validateOtp ?>"  data-time="<?= common\models\OtpLogs::VALIDATION_TIME?>">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='first-name'></span> , Middle Name: <span id='middle-name'></span>, Last Name: <span id='last-name'></span></span>{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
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
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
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
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Mother\'s Name'])
                                                    ->label('<span class="is__form__label--title">Mother\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Mother\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?php
                                                $dobTextInputOptions = [
                                                    'maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 
                                                    'placeholder' => 'dd-mm-yyyy', 
                                                    'data-course' => $courseCode, 
                                                    'data-block' => $blockCode, 
                                                    'data-stream' => $model->stream_code, 
                                                    'data-year' => $model->academic_year, 
                                                    'data-initial' => date('d-m-Y', strtotime($initialDate))
                                                ];
                                            ?>
                                            <?=
                                                    $form->field($model, 'date_of_birth', [
                                                        'options' => [
                                                            'class' => 'form-group ' . $disableClassEl //. $disableClass
                                                        ],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput($dobTextInputOptions)
                                                    ->label('<span class="is__form__label--title">Date of Birth</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getGender(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'aadhaar_no', [
                                                        'options' => ['class' => 'form-group ' . $disableClassEl . $disableClass],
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
                                        <?php if (!Yii::$app->student->isGuest): ?>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                    $form->field($model, 'course_code', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($courseList, [
                                                        'class' => 'chzn-search chznSearchSingle', 
                                                        'prompt' => 'Select Course',
                                                        'data-is_special_category' => $model->is_special_category,
                                                        'data-agniveerCategories' => $agniveerCategories,
                                                        ])
                                                    ->label('<span class="is__form__label--title">Course</span>');
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php 
                                            if($model->is_ai_register == 1 || $validateOtp == 0){
                                                $model->email_verified = 1; 
                                                $model->mobile_verified = 1;
                                            }
                                            elseif (!$model->email_verified || !$model->mobile_verified) { ?>
                                                <div class="row vocalBtnAdjust">
                                                    <div class="col-12">
                                                        <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                        <div class="clearfix"></div> 
                                                    </div>
                                                </div>  
                                        <?php } ?>
                                        <div class="hide"> 
                                            <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
                                            <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>
                                            <?= $form->field($model, 'validate_otp')->hiddenInput()->label(false); ?>
                                            <?php if (Yii::$app->student->isGuest): ?>
                                                <?= $form->field($model, 'stream_code')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'block_code')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'regional_code')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'academic_year')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'study_center_id')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'state_code')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'course_code')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'existing_learner')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'enrolment_no')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'reference_no')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'identity_type')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'identity_no')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'is_special_category')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'command_id')->hiddenInput()->label(false); ?>
                                                <?= $form->field($model, 'other_identity_name')->hiddenInput()->label(false); ?>
                                                <?php if($model->identity_type == \frontend\models\RegistrationForm::IDENTITY_TYPE_ITI_REG_NO): ?>
                                                    <?= $form->field($model, 'is_api')->hiddenInput()->label(false); ?>
                                                <?php endif; ?>                                            
                                                <?php if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES): ?>
                                                    <?= $form->field($model, 'permanent_state')->hiddenInput()->label(false); ?>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>             
                    </div>
                    <?php if ($model->existing_learner != Student::IS_EXISTING_LEARNER_YES) { ?>
                        <div class="card">
                            <div class="card-header is__accordion__header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button id="addressBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                        <span class="is__accordion__header--icon"><i class="fa fa-address-card-o"></i></span>
                                        <span class="is__accordion__header--title">Address</span>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="is__form white--bg">
                                        <?php if($model->stream_code == Stream::STREAM_1CODE) : ?>
                                                        <div class="alert alert-info" role="alert">
                                                           NOTE:- Correspondence Address will be used for sending the study material.
                                                        </div>
                                        <?php endif; ?>
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Permanent Address</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_house_no', [
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                                ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_street', [
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                                ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_village', [
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                                                                ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_state', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'options' => ['class' => 'form-group'],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                            'isPermanent' => 1
                                                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_district', [
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                                ->label('<span class="is__form__label--title">District</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'permanent_pin_code', [
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                                ->textInput(['maxlength' => 6, 'class' => 'form-control is__form__field pincode', 'placeholder' => 'Pincode'])
                                                                ->label('<span class="is__form__label--title">Pincode</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <div class="form-group">
                                                            <label class="is__form__label">
                                                                <span class="is__form__label--title">Telephone</span> 
                                                            </label>
                                                            <div class="row">
                                                                <div class="col-3 col-md-3">
                                                                    <?=
                                                                            $form->field($model, 'permanent_telephone_code')
                                                                            ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Std Code'])
                                                                            ->label(FALSE);
                                                                    ?>
                                                                </div>
                                                                <div class="col-9 col-md-9">
                                                                    <?=
                                                                            $form->field($model, 'permanent_telephone_no')
                                                                            ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Telephone Number'])
                                                                            ->label(FALSE);
                                                                    ?>
                                                                </div>
                                                            </div> 
                                                        </div>
                                                    </div>
                                                    <?php if(!in_array($model->is_special_category, $agniveerCategories)):?>
                                                        <?php if ($postOfficeSelected) : ?>
                                                            <div class="col-12 col-md-12">                                                        
                                                                <label class="is__form__label">
                                                                    <span class="is__form__label--title">Nearest Post Office - <?=$postOfficeDetail['Name']?>, <?=$postOfficeDetail['District']?> &nbsp;
                                                                    <button type="button" class="button button--small button--radius blue" name="button" onclick="$('#registrationform-permanent_pin_code').trigger('keyup')">Change</button>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        <?php else: ?>
                                                            <label class="is__form__label">
                                                                <span class="is__form__label--title">Nearest Post Office - &nbsp;
                                                                    <button type="button" class="button button--small button--radius blue" name="button" onclick="$('#registrationform-permanent_pin_code').trigger('keyup')">Choose</button>
                                                                </span>
                                                            </label>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Correspondence Address</div>
                                                    <?php if ($model->is_special_category != Student::SPECIAL_CATEGORY_NEPIA) { ?>
                                                        <div class="is__form__sub-head--optionSet">
                                                            <div class="checkbox pull-left field-RememberMe">
                                                                <label>
                                                                    <input id="same_as_permanent_address" name="RegistrationForm[same_as_permanent_address]" value="1" type="checkbox">
                                                                    <span for="RememberMe">Same as Permanent Address</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'correspondence_house_no', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                                ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'correspondence_street', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                                ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'correspondence_village', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                                                                ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?php
                                                        if ($model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) {
                                                            $states = \common\models\location\State::getStateDropdown();
                                                        }
                                                        else {
                                                            $states = \common\models\location\State::getStateDropdown([
                                                                        'isPermanent' => 1
                                                            ]);
                                                        }
                                                        ?>
                                                        <?=
                                                                $form->field($model, 'correspondence_state', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList($states, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?php
                                                        if ($model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) {
                                                            $districts = \common\models\location\District::getDistrictDropdown();
                                                        }
                                                        else {
                                                            $districts = \common\models\location\District::getDistrictDropdown([
                                                                        'isPermanent' => 1
                                                            ]);
                                                        }
                                                        ?>
                                                        <?=
                                                                $form->field($model, 'correspondence_district', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList($districts, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                                ->label('<span class="is__form__label--title">District</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'correspondence_pin_code', [
                                                                    'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                                ->textInput(['maxlength' => 6, 'class' => 'form-control is__form__field', 'placeholder' => 'Pincode'])
                                                                ->label('<span class="is__form__label--title">Pincode</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>                                                    
                                                    <div class="col-12 col-md-12">
                                                        <div class="form-group">
                                                            <label class="is__form__label">
                                                                <span class="is__form__label--title">Telephone</span> 
                                                            </label>
                                                            <div class="row">
                                                                <div class="col-3 col-md-3">
                                                                    <?=
                                                                            $form->field($model, 'correspondence_telephone_code', [
                                                                                'options' => ['class' => 'form-group ' . $disableClassAddr]
                                                                            ])
                                                                            ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Std Code'])
                                                                            ->label(FALSE);
                                                                    ?>
                                                                </div>
                                                                <div class="col-9 col-md-9">
                                                                    <?=
                                                                            $form->field($model, 'correspondence_telephone_no', [
                                                                                'options' => ['class' => 'form-group ' . $disableClassAddr]
                                                                            ])
                                                                            ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Telephone Number'])
                                                                            ->label(FALSE);
                                                                    ?>
                                                                </div>
                                                            </div> 
                                                        </div>
                                                    </div>                                                    
                                                    <?= $form->field($model, 'same_as_permanent_address')->hiddenInput()->label(false); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if (!in_array($model->is_special_category, $agniveerCategories)) { ?>
                            <div class="card">
                                <div class="card-header is__accordion__header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button id="otherBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            <span class="is__accordion__header--icon"><i class="fa fa-info-circle"></i></span>
                                            <span class="is__accordion__header--title">Other Information</span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body">
                                        <div class="is__form white--bg">
                                            <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'category', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CATEGORY), ['class' => 'chzn-search chznSearchSingle'])
                                                            ->label('<span class="is__form__label--title">Social Category/Caste</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'disability', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::DISABILITY), ['class' => 'chzn-search chznSearchSingle'])
                                                            ->label('<span class="is__form__label--title">Type of Disability (If any)</span>');
                                                    ?>
                                                </div>
                                                <?php // if ($model->is_special_category != Student::SPECIAL_CATEGORY_NEPIA) { ?>
                                                    <div class="col-12 col-md-6">
                                                        <?=
                                                                $form->field($model, 'ex_serviceman', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(RegistrationForm::getYesNO(), ['class' => 'chzn-search chznSearchSingle'])
                                                                ->label('<span class="is__form__label--title">Ex-Serviceman</span>');
                                                        ?>
                                                    </div>
                                                <?php // } ?>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'study_medium', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\CourseMedium::getMediumDropdown($model->course_code), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Study Medium'])
                                                            ->label('<span class="is__form__label--title">Medium of Study</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'orphan', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::ORPHAN), ['class' => 'chzn-search chznSearchSingle'])
                                                            ->label('<span class="is__form__label--title">Orphan</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'guardian_name', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Guardian\'s/Institution\'s Name'])
                                                            ->label('<span class="is__form__label--title">Guardian\'s/Institution\'s Name</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters for Orphan"><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?php if ($model->stream_code == Stream::STREAM_2CODE) { ?>
                                                        <?php $hideClass = ($model->course_code == \common\models\Course::SECONDARY) ? '' : ' hide '; ?>
                                                            <?=
                                                                $form->field($model, 'previous_qualification', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\ListType::getListTypeDropdownStream2Secondary(\common\models\ListType::PREVIOUS_QUAL, ['courseCode' => $model->course_code]), ['class' => 'chzn-search chznSearchSingle js-show-course-2 ' . $hideClass, 'prompt' => 'Select Previous Qualification'])
                                                                ->label('<span class="is__form__label--title">Your Previous Qualification</span>');
                                                            ?>
                                                        <?php $hideClass = ($model->course_code == \common\models\Course::SENIOR_SECONDARY)? '' : ' hide '; ?>
                                                            <?=
                                                                $form->field($model, 'previous_qualification', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\ListType::getListTypeDropdownStream2SrSecondary(\common\models\ListType::PREVIOUS_QUAL, ['courseCode' => $model->course_code]), ['class' => 'chzn-search chznSearchSingle js-show-course-3 ' . $hideClass, 'prompt' => 'Select Previous Qualification'])
                                                                ->label('<span class="is__form__label--title">Your Previous Qualification</span>');
                                                            ?>
                                                    <?php } else { ?>
                                                        <?=
                                                            $form->field($model, 'previous_qualification', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(
                                                                \common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL, [
                                                                    'courseCode' => $model->course_code
                                                                    ]
                                                                ), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Previous Qualification'])
                                                            ->label('<span class="is__form__label--title">Your Previous Qualification</span>');
                                                        ?>
                                                    <?php } ?>
                                                    <div id="self-certificate">
                                                        <div class="is__form__sub-head--optionSet">
                                                            <div class="checkbox pull-left field-RememberMe">
                                                                <label>
                                                                    <input id="is_self_certificate" name="registrationform_is_self_certificate" value="1" type="checkbox">
                                                                    <span for="RememberMe">Certified that I have studied enough to be able to pursue the secondary level course.</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <?= $form->field($model, 'is_self_certificate')->hiddenInput()->label(false); ?>
                                                    </div>
                                                </div>
                                                <?php $previousQualStatus = RegistrationForm::getPreviousQualificationStatus(); ?>
                                                <?php if ($model->is_special_category == Student::SPECIAL_CATEGORY_ITI) { ?>
                                                    <div class="col-12 col-md-6">
                                                        <?=
                                                                $form->field($model, 'trade_id', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(Trade::getTradeDropdown($model->course_code, ['tradeGroup' => Trade::TRADE_GROUP_ITI]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Trade'])
                                                                ->label('<span class="is__form__label--title">Trade</span>');
                                                        ?>
                                                    </div>
                                                <?php $previousQualStatus = RegistrationForm::getPreviousQualificationStatusITI(); ?>
                                                <?php } ?>
                                                <?php if ($model->stream_code == Stream::STREAM_2CODE) { ?>
                                                    <?php $previousQualStatus = RegistrationForm::getPreviousQualificationStatusStream2(); ?>
                                                <?php } ?>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_qualification_status', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList($previousQualStatus, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Previous Qualification Status'])
                                                            ->label('<span class="is__form__label--title">Your Previous Qualification Status</span>');
                                                    ?>
                                                </div>
                                                <?php $hideClass = ($model->course_code == \common\models\Course::SENIOR_SECONDARY) ? '' : ' hide '; ?>
                                                    <div class="col-12 col-md-6 js-show-course-<?=\common\models\Course::SENIOR_SECONDARY?> <?=$hideClass?>">
                                                        <?=
                                                                $form->field($model, 'pursuing_pilot_licence', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle'])
                                                                ->label('<span class="is__form__label--title">Pursuing Pilot Licence</span>');
                                                        ?>
                                                    </div>
                                                <?php //} ?>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'part_admission', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(RegistrationForm::getYesNO(), ['class' => 'chzn-search chznSearchSingle js-partAdmission'])
                                                            ->label('<span class="is__form__label--title">Part Admission or Dual Enrollment</span>');
                                                    ?>
                                                </div>
                                                <?php if ($model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) { ?>
                                                    <div class="col-12 col-md-6">
                                                        <?=
                                                                $form->field($model, 'is_army_ward', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(RegistrationForm::getYesNO(), ['class' => 'chzn-search chznSearchSingle'])
                                                                ->label('<span class="is__form__label--title">Is Army Ward</span>');
                                                        ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                        <?php } ?>
                        <?php if (in_array($model->is_special_category, $agniveerCategories)) { ?>
                            <?php $hideClass = ($model->course_code == Course::SENIOR_SECONDARY) ? '' : ' hide ' ?>
                            <div class="card <?=$hideClass?> <?= 'js-show-course-'.Course::SENIOR_SECONDARY?>">
                                <div class="card-header is__accordion__header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button id="otherBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            <span class="is__accordion__header--icon"><i class="fa fa-info-circle"></i></span>
                                            <span class="is__accordion__header--title">Other Information</span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body">
                                        <div class="is__form white--bg">
                                            <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <?php if($model->is_special_category == Student::AGNIVEER_ID_AIRFORCE || Student::AGNIVEER_ID_ARMY || Student::AGNIVEER_ID_NAVY) { 
                                                            $prompt = 'Select Stream';
                                                            $title = 'Stream';
                                                        }else{
                                                            $prompt = 'Select Trade';
                                                            $title = 'Trade';
                                                        }
                                                    ?>
                                                    <?=                                    
                                                            $form->field($model, 'trade_id', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(Trade::getTradeDropdown($model->course_code, ['tradeGroup'=> Trade::tradeMapping()[$model->is_special_category]]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => $prompt])
                                                            ->label('<span class="is__form__label--title">'.$title .'</span>');
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                        <?php } ?>
                        <?php $hideClass = ($model->course_code == \common\models\Course::SENIOR_SECONDARY) ? '' : ' hide ' ?>
                            <div class="card <?=$hideClass?> <?= 'js-show-course-'.Course::SENIOR_SECONDARY?>">
                                <div class="card-header is__accordion__header" id="headingFour">
                                    <h5 class="mb-0">
                                        <button id="xBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                            <span class="is__accordion__header--icon"><i class="fa fa-graduation-cap"></i></span>
                                            <span class="is__accordion__header--title">Xth Board Exam</span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
                                    <div class="card-body">
                                        <div class="is__form white--bg">
                                            <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'x_passing_year', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(RegistrationForm::getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                                                            ->label('<span class="is__form__label--title">Year of Passing</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'x_roll_number', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Roll Number'])
                                                            ->label('<span class="is__form__label--title">Roll Number</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                            $form->field($model, 'x_board', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\Board::getBoardDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Board'])
                                                            ->label('<span class="is__form__label--title">Board</span>');
                                                    ?>
                                                </div>
                                                <div id="examMonth" class="col-12 col-md-6 d-none">
                                                    <?=
                                                            $form->field($model, 'x_passing_month', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(RegistrationForm::getExamMonth(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Month'])
                                                            ->label('<span class="is__form__label--title">Month of Passing</span>');
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php // } ?>
                    <?php } ?>
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingFive">
                            <h5 class="mb-0">
                                <button id="declarationBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
                                    <span class="is__accordion__header--icon"><i class="fa fa-check"></i></span>
                                    <span class="is__accordion__header--title">Declaration</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse show" aria-labelledby="headingFive" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div id="self-certificate">
                                            <div class="is__form__sub-head--optionSet">
                                                <div class="checkbox pull-left field-RememberMe">
                                                    <label>
                                                        <input id="declaration" name="registrationform_is_self_certificate" value="1" type="checkbox" <?= $model->form_step >= 1 ? 'checked="checked"' : ''?>>
                                                        <span for="RememberMe">I, the deponent, do hereby solemnly declare and verify that the contents of the above declaration are true to the best of my knowledge and belief, and nothing material has been concealed or suppressed by me.</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <?= $form->field($model, 'declaration')->hiddenInput()->label(false); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['index'], ['class' => 'is__accordion__paging--prev ' . $disableClass, 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'basicSubmitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<div class="modal" id="postOfficeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" aria-hidden="true"></div>
<?php ActiveForm::end(); ?>
