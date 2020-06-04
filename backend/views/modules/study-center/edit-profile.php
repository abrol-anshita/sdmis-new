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

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'mobile_no', [
                'options' => ['class' => 'form-group'],
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mobile Number', 'id' => 'studycenter-mobile_no'])
            ->label('<span class="is__form__label--title">Mobile Number</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'email', [
                'options' => ['class' => 'form-group '],
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email', 'id' => 'studycenter-email'])
            ->label('<span class="is__form__label--title">Email id</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
    ?>
    
    <?= $form->field($model, 'is_email_verified')->hiddenInput(['id' => 'studycenter-is_email_verified'])->label(false); ?>
    <?= $form->field($model, 'is_mobile_verified')->hiddenInput(['id' => 'studycenter-is_mobile_verified'])->label(false); ?>
    </div>   
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
            </div>
        </div>
    </div>
</div>

<div class="row">  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'bank_name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Bank Name'
        ])->label('Bank Name');
        ?>
    </div>   
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'bank_account_holder_name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Account Holder Name'
        ])->label('Account Holder Name');
        ?>
    </div>
</div>

<div class="row">  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'bank_account_number')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Account Number'
        ])->label('Account Number');
        ?>
    </div>   
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'ifsc_code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'IFSC Code'
        ])->label('IFSC Code');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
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
            <div class="form-group">
                <label class="control-label">Copy of passbook</label>
                <figure data-fancybox="gallery" href="<?= $cdn ?>">
                    <img height="100" width="200" src="<?= $cdn ?>" alt="image">
                </figure>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-6 col-sm-12">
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
            <div class="form-group">
                <label class="control-label">Other Media</label>
                <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($cdn) ?>">
                    <img height="100" width="200" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($cdn) ?>" alt="image">
                </figure>
            </div>
        <?php endif; ?>
    </div>
    
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Update', ['class' => 'button blue small', 'name' => 'class-button']) ?>
                <a href="<?= Url::toRoute(['/modules/study-center/approved']) ?>" class="button grey small">Close</a>            
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Study Center Name',
            'readonly' => true,
            'id' => 'studycenter-name'
        ])->label('Study Center Name');
        ?>
    </div>  
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'school')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'readonly' => true
        ])->label('School');
        ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'readonly' => true
        ])->label('Address Line 1');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'readonly' => true
        ])->label('Address Line 2');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'country_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country', 'disabled' => true]
            )->label('Country');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'state_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State', 'disabled' => true]
                )->label('State');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'district_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District', 'disabled' => true]
                )->label('District');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'pincode')->textInput([
            'autofocus' => false,
            'maxlength' => 6,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pin code',
            'readonly' => true
        ]);
        ?>
    </div> 
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'gender_for', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\StudyCenter::getGenderForList(), ['class' => 'chzn-select',  'prompt' => 'Select Gender', 'disabled' => true]
                )->label('Gender');
        ?>
    </div>    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['N' => 'No', 'Y' => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Science');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'jail', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [ 'N' => 'No', 'Y' => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Jail');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [ '1' => 'Type 1', '2' => 'Type 2', '3' => 'Type 3'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Type');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_army', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [ 0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'disabled' => true]
                )->label('Is Army');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'command_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-select', 'prompt' => 'Select Command Center', 'disabled' => true]
                )->label('Command Center Name');
        ?>
    </div>
</div>
<div class="row">  
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'phone_no')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                    'readonly' => true
                ])->label('Phone Number');
        ?>
    
    </div>
</div>

<?php ActiveForm::end(); ?>

<div id="ShowModal" data-email="" data-mobile="" data-guid="<?= $model->guid ?>"></div>