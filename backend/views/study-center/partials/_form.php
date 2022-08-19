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
          <?=
        $form->field($model, 'gender_for', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList( \common\models\StudyCenter::getGenderForList(), ['class' => 'chzn-select',  'prompt' => 'Select Gender']
        )->label('Gender');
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
         <?=
        $form->field($model, 'gender_for', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList( \common\models\StudyCenter::getGenderForList(), ['class' => 'chzn-select',  'prompt' => 'Select Gender']
        )->label('Gender');
        ?>
    <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList( \common\models\StudyCenter::getStudyCenterSeatTypes(), ['class' => 'chzn-select',  'prompt' => '']
        )->label('Seat Type');
        ?>
        <?=
        $form->field($model, 'study_center_type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ]) ->dropDownList(
            common\models\StudyCenter::getStudyCenterType(), ['class' => 'chzn-select','prompt' => 'Please Select']
            )->label('Study Center Type');
        ?>
         <?=
        $form->field($model, 'is_science', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select']
        )->label('Is Science');
        ?>
        <?=
        $form->field($model, 'regional_center_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(
            \common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Region']
         )->label('Regional');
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