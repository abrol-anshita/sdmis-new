<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$this->registerJs('StudyCenterController.createUpdate();');

$stateList = $districtList = $course = [];
$stateList = \common\models\location\State::getStateDropdown(['countryCode' => $model->country_code]);
$districtList = \common\models\location\District::getDistrictDropdown(['stateCode' => $model->state_code]);
$courses = \common\models\StudyCenterCourse::find()->where(['study_center_id' => $model->id])->all();
$mediums = \common\models\StudyCenterMedium::find()->where(['study_center_id' => $model->id])->all();

foreach ($courses as $course) {
  $course_groups_array[$course->course_code] = array("selected"=>true);
}

foreach ($mediums as $medium) {
  $medium_groups_array[$medium->study_medium_code] = array("selected"=>true);
}
$this->title = 'Edit Profile';
?>
<?= $this->render('/layouts/partials/flash-message.php') ?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
            $form->field($model, 'mobile_no', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->textInput(['maxlength' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Mobile Number',
                    'id' => 'studycenter-mobile_no'])
            ->label('<span class="is__form__label--title">Mobile Number</span>
            <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
        ?>
   
        <?=
            $form->field($model, 'email', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
           ])  ->textInput(['maxlength' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Email',
                    'id' => 'studycenter-email'])
            ->label('<span class="is__form__label--title">Email id</span>
            <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
    ?>
    
    <?= $form->field($model, 'is_email_verified')->hiddenInput(['id' => 'studycenter-is_email_verified'])->label(false); ?>
    <?= $form->field($model, 'is_mobile_verified')->hiddenInput(['id' => 'studycenter-is_mobile_verified'])->label(false); ?>

</div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::button('Generate OTP', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'id' => 'GenerateOTP']) ?>
    </div>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

        <?=
        $form->field($model, 'bank_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Bank Name',
                'maxlength' => true,
        ])->label('Bank Name');
        ?>
    
        <?=
        $form->field($model, 'bank_account_holder_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Account Holder Name',
                'maxlength' => true,
        ])->label('Account Holder Name');
        ?>
    
        <?=
        $form->field($model, 'bank_account_number', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Account Number',
                'maxlength' => true,
        ])->label('Account Number');
        ?>
    
        <?=
        $form->field($model, 'ifsc_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'IFSC Code',
                'maxlength' => true,
        ])->label('IFSC Code');
        ?>
    
        <?php if (empty($model->media_id1)): ?>
            <?=
            $form->field($model, 'media_id1', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only Image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Copy of passbook')
            ?>
        <?php else:
            $cdn = common\models\Media::getCdnPathById($model->media_id1);
            ?>
            <div class="form-grider cop-form design1 required has-success">
                <div class="head-wrapper">
                    <div class="head-wrapper__title label-required">
                        <label class="head-wrapper__title-label fs14__medium">
                        Copy of passbook
                        </label>
                    </div>
                </div>
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <figure data-fancybox="gallery" href="<?= $cdn ?>">
                        <img height="100" width="200" src="<?= $cdn ?>" alt="image">
                    </figure>
                </div>
            </div>
            <p class="cop-form--help-block"></p>
            </div>
        <?php endif; ?>
  
   
        <?php if (empty($model->media_id2)): ?>
            <?=
            $form->field($model, 'media_id2', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only Image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
            ?>
        <?php
        else:
            $cdn = common\models\Media::getCdnPathById($model->media_id2);
            ?>
            <div class="form-grider cop-form design1 required has-success">
                <div class="head-wrapper">
                    <div class="head-wrapper__title label-required">
                        <label class="head-wrapper__title-label fs14__medium">
                        Other Media
                        </label>
                    </div>
                </div>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($cdn) ?>">
                            <img height="100" width="200" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($cdn) ?>" alt="image">
                        </figure>
                    </div>
                </div>
                <p class="cop-form--help-block"></p>
            </div>
        <?php endif; ?>
    </div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton('Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'class-button']) ?>
        <a href="<?= Url::toRoute(['/modules/study-center/approved']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Close</a>            
    </div>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'Study Center Name',
            'readonly' => true,
            'id' => 'studycenter-name',
            'maxlength' => true,
        ])->label('Study Center Name');
        ?>
    
        <?=
        $form->field($model, 'school', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'readonly' => true,
            'maxlength' => true,
        ])->label('School');
        ?>
    
        <?=
        $form->field($model, 'address1', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'readonly' => true,
            'maxlength' => true,
        ])->label('Address Line 1');
        ?>
    
        <?=
        $form->field($model, 'address2', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'readonly' => true,
            'maxlength' => true,
        ])->label('Address Line 2');
        ?>
    
        <?=
        $form->field($model, 'country_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

            ])
            ->dropDownList(common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country', 'disabled' => true]
            )->label('Country');
        ?>
    
        <?=
        $form->field($model, 'state_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        $stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State', 'disabled' => true]
                )->label('State');
        ?>
    
        <?=
        $form->field($model, 'district_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        $districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District', 'disabled' => true]
                )->label('District');
        ?>
    
        <?=
        $form->field($model, 'pincode', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'maxlength' => 6,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'Pin code',
            'readonly' => true
        ]);
        ?>
    
        <?=
        $form->field($model, 'gender_for', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        \common\models\StudyCenter::getGenderForList(), ['class' => 'chzn-select',  'prompt' => 'Select Gender', 'disabled' => true]
                )->label('Gender');
        ?>
    
        <?=
        $form->field($model, 'is_science', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        ['N' => 'No', 'Y' => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Science');
        ?>
    
        <?=
        $form->field($model, 'jail', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        [ 'N' => 'No', 'Y' => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Jail');
        ?>
    
        <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        [ '1' => 'Type 1', '2' => 'Type 2', '3' => 'Type 3'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Type');
        ?>
    
        <?=
        $form->field($model, 'is_army', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        [ 0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Army');
        ?>
    
        <?=
        $form->field($model, 'command_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        \frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-select', 'prompt' => 'Select Command Center', 'disabled' => true]
                )->label('Command Center Name');
        ?>
    
        <?=
        $form->field($model, 'phone_no', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'readonly' => true,
            'maxlength' => true,
                ])->label('Phone Number');
        ?>
    
    </div>
<?php ActiveForm::end(); ?>

<div id="ShowModal" data-email="" data-mobile="" data-guid="<?= $model->guid ?>"></div>