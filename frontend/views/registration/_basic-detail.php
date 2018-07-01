<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$filled_state = Yii::$app->session->get('filled_state');
$disableClass = '';
$disableClassAddr = '';
$disableClass = '';//!empty($model->email_verified) && !empty($model->mobile_verified) ? 'disabled' : '';
$disableClassAddr = ''; //!empty($model->same_as_permanent_address) ? 'disabled' : '';
$courseCode = Yii::$app->student->isGuest ? Yii::$app->session->get('course_code') : Yii::$app->student->identity->course_code;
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
            <?= $this->render('partials/_tabs.php', ['filled_state' => $filled_state, 'basicDetail' => 1]) ?>
            <div class="is__section-head">Online Registration Form For <?= \common\models\Course::getNameByCode($courseCode) ?></div>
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
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Candidate\'s Full Name'])
                                                    ->label('<span class="is__form__label--title">Name of Candidate</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'father_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='father-first-name'></span> , Middle Name: <span id='father-middle-name'></span>, Last Name: <span id='father-last-name'></span></span>{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Father\'s Name'])
                                                    ->label('<span class="is__form__label--title">Father\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Father\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'mother_name', [
                                                        'template' => "{label}\n {input}\n <span class='aditional-text'>Display Name: First Name: <span id='mother-first-name'></span> , Middle Name: <span id='mother-middle-name'></span>, Last Name: <span id='mother-last-name'></span></span>{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mother\'s Name'])
                                                    ->label('<span class="is__form__label--title">Mother\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters (In case you do not want Mother\'s Name to be printed in the certificate, please enter XXXXXXXXXX here.)"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'date_of_birth', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $courseCode])
                                                    ->label('<span class="is__form__label--title">Date of Birth</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="For Secondary Course, You should be minimim 14 years of age. For Senior Seconday, You should be minimun 15 years of age"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getGender(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'aadhaar_no', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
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
                                        <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>
                                    </div>
                                    <?php if (!$model->email_verified || !$model->mobile_verified) { ?>
                                        <div class="row">
                                            <div class="col-12">
                                                <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                <div class="clearfix"></div> 
                                            </div>
                                        </div>  
                                    <?php } ?>
                                </div>
                            </div>
                        </div>             
                    </div>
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
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Permanent Address</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_house_no', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                            ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_street', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                            ->label('<span class="is__form__label--title">Street</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_village', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No'])
                                                            ->label('<span class="is__form__label--title">Village/Ward No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_state', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'options' => ['class' => 'form-group disabled'],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                            ->label('<span class="is__form__label--title">State/UT</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_district', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                            ->label('<span class="is__form__label--title">District</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'permanent_pin_code', [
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
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Correspondence Address</div>
                                                <div class="is__form__sub-head--optionSet">
                                                    <div class="checkbox pull-left field-RememberMe">
                                                        <label>
                                                            <input id="same_as_permanent_address" name="RegistrationForm[same_as_permanent_address]" value="1" type="checkbox">
                                                            <span for="RememberMe">Same as Permanent Address</span>
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'correspondence_house_no', [
                                                                'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                            ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'correspondence_street', [
                                                                'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                            ->label('<span class="is__form__label--title">Street</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'correspondence_village', [
                                                                'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No'])
                                                            ->label('<span class="is__form__label--title">Village/Ward No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'correspondence_state', [
                                                                'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                            ->label('<span class="is__form__label--title">State/UT</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <?=
                                                            $form->field($model, 'correspondence_district', [
                                                                'options' => ['class' => 'form-group ' . $disableClassAddr],
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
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
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CATEGORY), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Social Category/Caste</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Category/Caste Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="categoryUpload" type="text" class="form-control is__form__field inputUpload" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'category_certificate')->fileInput(['class' => 'd-none upload'])->label(FALSE); ?>
                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'disability', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::DISABILITY), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Type of Disability (If any)</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Disability Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="disabilityUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'disability_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'ex_serviceman', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::EX_SERVICEMAN), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Ex-Serviceman</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Ex-serviceman Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="ex_servicemanUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'ex_serviceman_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'orphan', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::ORPHAN), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Orphan</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'guardian_name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Guardian\'s/Institution\'s Name'])
                                                    ->label('<span class="is__form__label--title">Guardian\'s/Institution\'s Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="in CAPITAL Letters for Orphan"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'study_medium', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\CourseMedium::getMediumDropdown($model->course_code), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Medium of Study</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'previous_qualification', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Your Previous Qualificationy</span>');
                                            ?>
                                        </div>
                                        <?php if ($model->course_code == 2) { ?>
                                            <div class="col-12 col-md-6">
                                                <?=
                                                        $form->field($model, 'pursuing_pilot_licence', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\frontend\models\RegistrationForm::getYesNO(), ['class' => 'chzn-search chznSearchSingle'])
                                                        ->label('<span class="is__form__label--title">Pursuing Pilot Licence</span>');
                                                ?>
                                            </div>
                                        <?php } ?>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'part_admission', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::PART_ADMISSION), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Part Admission or Dual Enrollment</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__required is__form__label__with-info">
                                                    <span class="is__form__label--title">Photo</span>
                                                    <span class="is__form__label--info" data-toggle="tooltip" title="
                                                          1. Candidate should upload Passport size Photo only 
                                                          2. Photos should be in one of these formats: JPG/JPEG, PNG, BMP. 
                                                          3. If the image is scanned, upload it in portrait format (No landscape/rotated pictures) 
                                                          4. Photo should have either white or lightly coloured background. 
                                                          5. Eyes should be open and clearly visible. 
                                                          6. Candidate face should be distinctly visible, straight and at the centre. Shoulder tops should be also clear on the photo.
                                                          7. Nothing should be written over the photo.">
                                                        <i class="fa fa-question-circle-o"></i></span>													
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="photoUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'photo')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Identity Document</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="identityUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'identity_document')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Signature Document</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="signatureUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'signature')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Birth Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="birthUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'birth_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Previous Qualification Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="previous_qualificationUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'previous_qualification_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Correspondence Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="correspondenceUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'correspondence_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label class="is__form__label is__form__label__with-info">
                                                    <span class="is__form__label--title">Any Other Certificate</span> 
                                                </label>
                                                <div class="custom-upload">
                                                    <input id="otherUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                    <label>
                                                        <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                            Browse… 
                                                            <?= $form->field($model, 'other_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                    </label>
                                                </div>
                                                <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if ($model->course_code == 2) { ?>
                        <div class="card">
                            <div class="card-header is__accordion__header" id="headingFour">
                                <h5 class="mb-0">
                                    <button id="xBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                        <span class="is__accordion__header--icon"><i class="fa fa-info-circle"></i></span>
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList(\frontend\models\RegistrationForm::getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList(\common\models\Board::getBoardDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Board'])
                                                        ->label('<span class="is__form__label--title">Board</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                    <label class="is__form__label is__form__label__with-info">
                                                        <span class="is__form__label--title">10th Certificate</span> 
                                                    </label>
                                                    <div class="custom-upload">
                                                        <input id="xUpload" type="text" class="form-control is__form__field" placeholder="Upload you file" />
                                                        <label>
                                                            <span class="custom-upload--button"><i class="fa fa-upload"></i>
                                                                Browse… 
                                                                <?= $form->field($model, 'x_certificate')->fileInput(['class' => 'd-none'])->label(FALSE); ?>                                                        </span>
                                                        </label>
                                                    </div>
                                                    <span class="upload-info">(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <?= $form->field($model, 'course_code')->hiddenInput()->label(FALSE); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::button('Previous', ['class' => 'is__accordion__paging--prev ' . $disableClass, 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'basicSubmitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>
