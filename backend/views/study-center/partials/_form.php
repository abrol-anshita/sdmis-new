    <?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

$stateList = $districtList = $course = [];
$stateList = \common\models\location\State::getStateDropdown(['countryCode' => $model->country_code]);
$districtList = \common\models\location\District::getDistrictDropdown(['stateCode' => $model->state_code]);
$geoBlockList = \common\models\MstGeoBlock::getGeoBlockDropdown(['districtCode' => $model->district_code]);
$courses = \common\models\StudyCenterCourse::find()->where(['study_center_id' => $model->id])->all();
$mediums = \common\models\StudyCenterMedium::find()->where(['study_center_id' => $model->id])->all();
$aiReasonDropdown = common\models\ListType::getAiStatusReasonDropdown();
foreach ($courses as $course) {
  $course_groups_array[$course->course_code] = array("selected"=>true);
}

foreach ($mediums as $medium) {
  $medium_groups_array[$medium->study_medium_code] = array("selected"=>true);
}

$all_course_array = \common\models\Course::getAllCourseDropdown();
$all_medium_array = \common\models\Medium::getStudyMediumDropdown();
$this->registerJs('CommonStudentController.createUpdate();');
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
        ])->dropDownList(\common\models\Course::getAllCourseDropdown(),  ['class' => 'chzn-multi','multiple' => 'multiple',
                    'data-id' => !empty($model->id) ? $model->id : '']
        )->label('Course');
        ?>

    <?=
        $form->field($model, 'study_medium_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(\common\models\Medium::getStudyMediumDropdown(),  ['class' => 'chzn-multi chzn-search', 'multiple' => 'multiple']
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
                ])
                ->dropDownList(
                        \common\models\StudyCenter::getStudyCenterSeatTypes(), ['class' => 'chzn-select']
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
        <?=
            $form->field($model, 'command_id', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
            ->dropDownList(
                    \frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-select', 'prompt' => 'Select Command Center']
            )->label('Command Center Name');
        ?>
        <?=
            $form->field($model, 'head_name', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            ])->label('Head Name');
            ?>
        <?=
            $form->field($model, 'designation', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            ])->label('Designation');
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
            ])->label('Address Line 2');
            ?>
        <?=
            $form->field($model, 'address3', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => false,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            ])->label('Address Line 3');
            ?>
        <?=
            $form->field($model, 'country_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select country', 'prompt' => 'Select Country']
                )->label('Country');
            ?>
        <?=
        $form->field($model, 'state_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
,
                ])
                ->dropDownList(
                        $stateList, ['class' => 'chzn-select state', 'prompt' => 'Select State']
                )->label('State');
        ?>
        <?=
        $form->field($model, 'district_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        $districtList, ['class' => 'chzn-select district', 'prompt' => 'Select District']
                )->label('District');
        ?>
        <?=
        $form->field($model, 'geo_block_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        $geoBlockList, ['class' => 'chzn-select js-geoBlock', 'prompt' => 'Select Geo Block']
                )->label('Geo Block');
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
                'placeholder' => 'Pin code'
            ]);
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
                ])->label('Phone Number');
        ?>
        <?=
            $form->field($model, 'email', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                ])->label('Email Id');
        ?>
        <?=
            $form->field($model, 'accreditation_date', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium', 'tag' => 'div'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                'autocomplete' => 'off',
                'placeholder' => 'Accreditation Date'
            ])->label('Accreditation Date');
        ?>
        <?=
            $form->field($model, 'accreditation_expiry_date', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium', 'tag' => 'div'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'autofocus' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                'autocomplete' => 'off',
                'placeholder' => 'Accreditation Renewal Date'
            ])->label('Accreditation Renewal Date');
        ?>
        <?=
            $form->field($model, 'renewal_required', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                        [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Renewal Required');
        ?>
        <?php if(!empty($model->status_reason_id)): ?>
        <?=
                $form->field($model, 'status_reason_id', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                ->dropDownList(
                        $aiReasonDropdown, ['class' => 'chzn-select','disabled' => true,],
                )
                ->label('Change Reason');
        ?>   
        <?php endif; ?>
</div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
        <a href="<?= Url::toRoute(['study-center/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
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