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

$all_course_array = \common\models\Course::getAllCourseDropdown();
$all_medium_array = \common\models\Medium::getStudyMediumDropdown();
?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterForm',
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'category', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(
            \common\models\StudyCenter::getStudyCenterCategories(), ['class' => 'chzn-select']
        )->label('Category');
    ?>

    <?=
        $form->field($model, 'code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Code'
        ])->label('Code');
    ?>
   
   <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Study Center Name'
        ])->label('Study Center Name');
    ?>
     <?=
        $form->field($model, 'seat', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Enter Seats'
        ])->label('Seats');
    ?>

     <?=
        $form->field($model, 'course_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(\common\models\Course::getAllCourseDropdown(),  ['class' => 'chzn-select']
        )->label('Course');
        ?>

    <?=
        $form->field($model, 'study_medium_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(\common\models\Medium::getStudyMediumDropdown(),  ['class' => 'chzn-select' ]
        )->label('Medium');
        ?>

 

</div>


    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'study_medium_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label ']])
                ->dropDownList(\common\modelsStudyCenter::getGenderForList(), ['class' => 'chzn-multi chzn-search', 'prompt' => 'Select Gender'])
                ->label('Medium');
        ?>
    </div>  

     <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'gender_for', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                \common\models\StudyCenter::getGenderForList(), ['class' => 'chzn-select',  'prompt' => 'Select Gender']
                )->label('Gender');
        ?>
    </div> 
    
     <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\StudyCenter::getStudyCenterSeatTypes(), ['class' => 'chzn-select']
                )->label('Seat Type');
        ?>
    </div>
    
     <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'study_center_type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                common\models\StudyCenter::getStudyCenterType(), ['class' => 'chzn-select','prompt' => 'Please Select']
                )->label('Study Center Type');
        ?>
    </div>
    
     <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Science');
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
    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'command_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-select', 'prompt' => 'Select Command Center']
                )->label('Command Center Name');
        ?>
    </div>
    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'head_name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Head Name');
        ?>
    </div>
    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'designation')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Designation');
        ?>
    </div>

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

    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'address3')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
        ])->label('Address Line 3');
        ?>
    </div>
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
            'maxlength' => 6,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pin code'
        ]);
        ?>
    </div> 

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
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'renewal_required', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Renewal Required');
        ?>
    </div>
 
    <!--<div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'school')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                ])->label('School');
        ?>
    </div>-->
<!--    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
    </div>-->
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
        $.post( "' . Yii::$app->urlManager->createUrl('study-center/get-course-medium?courseCode=') . '"+$(this).val()+"&studyCenterId="+id, function( data ) {  
            $("#studycenter-study_medium_code").html(data);
            $("#studycenter-study_medium_code").trigger("chosen:updated");
        });
    });
    
    $("#studycenter-course_code").trigger("change");
    
    $("#studycenter-country_code").on("change", function(){
        if(!$(this).val()){
            return;
        }
        $.post( "' . Yii::$app->urlManager->createUrl('common/location/get-state') . '",{ countrycode: $(this).val() } , function( data ) {  
            if(data.success == 1){
                $("#studycenter-state_code").html(data.template);
                $("#studycenter-state_code").trigger("chosen:updated");
            }
        });
    });
    
    $("#studycenter-state_code").on("change", function(){
        if(!$(this).val()){
            return;
        }
        $.post( "' . Yii::$app->urlManager->createUrl('common/location/get-district') . '",{ statecode: $(this).val() } , function( data ) {  
            if(data.success == 1){
                $("#studycenter-district_code").html(data.template);
                $("#studycenter-district_code").trigger("chosen:updated");
            }
        });
    });
    
    var studyCenterId = $("#studycenter-course_code").data("id");
    if(studyCenterId === "undefined" || studyCenterId === ""){
        return;
    }else{
        $.post( "' . Yii::$app->urlManager->createUrl('study-center/get-course?studyCenterId=') . '"+studyCenterId, function( data ) {  
            $("#studycenter-course_code").html(data);
            $("#studycenter-course_code").trigger("chosen:updated");
            $("#studycenter-course_code").trigger("change");
        });
    }
    
');