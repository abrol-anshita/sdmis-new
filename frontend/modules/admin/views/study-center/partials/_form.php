<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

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

$all_course_array = \common\models\Course::getCourseDropdown();
$all_medium_array = \common\models\Medium::getStudyMediumDropdown();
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
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Study Center Name'
        ])->label('Study Center Name');
        ?>
    </div>   
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'course_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label ']])
                ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-multi chzn-search', 'multiple' => 'multiple'])
                ->label('Course');
        ?>
        
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'study_medium_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label ']])
                ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-multi chzn-search', 'multiple' => 'multiple'])
                ->label('Medium');
        ?>
    </div>  
</div>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Code'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'regional_center_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Region']
                )->label('Regional');
        ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address1')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Address Line 1');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address2')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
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
            ->dropDownList(common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country']
            )->label('Country');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'state_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
                )->label('State');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'district_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
                )->label('District');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'pincode')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pin code'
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
                        ['BOTH' => 'BOTH', 'BOY' => 'BOY', 'GIRL' => 'GIRL'], ['class' => 'chzn-select',  'prompt' => 'Select Gender']
                )->label('Gender');
        ?>
    </div>    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['Y' => 'Yes', 'N' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Is Science']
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
                        ['Y' => 'Yes', 'N' => 'No'], ['class' => 'chzn-select', 'prompt' => 'Is Jail']
                )->label('Is Jail');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'type')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                ])->label('Type');
        ?>
    </div>
</div>
<div class="row">  
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'phone_no')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                ])->label('Phone Number');
        ?>
    
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'email')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                ])->label('Email Id');
        ?>
    </div>
</div>
<div class="row">  
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'school')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                ])->label('School');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['study-center/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<?php
$this->registerJs('
    $("#studycenter-course_code").on("change", function(){
        if(!$(this).val()){
            return;
        }
        var id = $(this).data("id");
        $.post( "' . Yii::$app->urlManager->createUrl('admin/study-center/get-course?code=') . '"+$(this).val()+"&courseGroupId="+id, function( data ) {  
            $("#studycenter-course_code").html(data);
            $("#studycenter-course_code").trigger("chosen:updated");
        });
    });
    $("#studycenter-course_code").trigger("change");
');