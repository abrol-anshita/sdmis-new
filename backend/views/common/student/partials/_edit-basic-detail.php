<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Course;
use common\models\Stream;
use common\models\Block;
use common\models\caching\ModelCache;
use common\models\Student;

$this->registerJs('CommonStudentController.createUpdate();');

if($studentModel->course_code == Course::SECONDARY){
    $initialDate = '31-07-'. ($studentModel->academic_year_code - 14); 
    if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($studentModel->academic_year_code - 13);
    }
}else{
    $initialDate = '31-07-'. ($studentModel->academic_year_code - 15);
    if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($studentModel->academic_year_code - 14);
    }
}
$scenario = $model->scenarios()[$model->scenario];
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [

                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?php if (in_array('name', $scenario)): ?>
    <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Name'
        ])  ->label('<span class="is__form__label--title">Name of Candidate</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('father_name', $scenario)): ?>
    <?=
        $form->field($model, 'father_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'maxlength' => true, 
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Father\'s Name'
        ])  ->label('<span class="is__form__label--title">Father\'s Name</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('mother_name', $scenario)): ?>
     <?=
        $form->field($model, 'mother_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'maxlength' => true, 
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Mother\'s Name'
        ])  ->label('<span class="is__form__label--title">Mother\'s Name</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('date_of_birth', $scenario)): ?>
     <?=
        $form->field($model, 'date_of_birth', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'maxlength' => true, 
            'class' => 'date_of_birth cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'placeholder' => 'dd-mm-yyyy'
        ])  ->label('<span class="is__form__label--title">Date of Birth</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('gender', $scenario)): ?>
    <?=
        $form->field($model, 'gender', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList(\frontend\models\RegistrationForm::getGender(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
        ->label('<span class="is__form__label--title">Gender</span>');
    ?> 
    <?php endif; ?>
    <?php if (in_array('guardian_name', $scenario)): ?>
        <?=
        $form->field($model, 'guardian_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'maxlength' => true, 
            'class' => 'date_of_birth cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' =>  'Guardian\'s/Institution\'s Name'
        ])  ->label('<span class="is__form__label--title">Guardian\'s/Institution\'s Name</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('social_class_id', $scenario)): ?>
        <?=
        $form->field($model, 'social_class_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CATEGORY), ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Social Category/Caste</span>');
      ?> 
    <?php endif; ?>
    <?php if (in_array('disadvantage_group_id', $scenario)): ?>
    <?=
        $form->field($model, 'disadvantage_group_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::DISADVANTAGED_GROUP), ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Disadvantaged Group</span>');
    ?> 
    <?php endif; ?>
    <?php if (in_array('persuing_pilot_licence', $scenario)): ?>
    <?=
        $form->field($model, 'persuing_pilot_licence', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList([Student::IS_PILOT_YES => 'Yes', Student::IS_PILOT_NO => 'No'], ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Persuing Pilot Licence</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('part_admission', $scenario)): ?>
    <?=
        $form->field($model, 'part_admission', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList([Student::IS_PART_ADMISSION_YES => 'Yes', Student::IS_PART_ADMISSION_NO => 'No'], ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Part Admission</span>');
    ?> 
    <?php endif; ?>
    <?php if (in_array('previous_qualification_id', $scenario)): ?>   
     <?=
        $form->field($model, 'previous_qualification_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL, ['courseCode' => $model->course_code]), ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Previous Qualification</span>');
    ?>
    <?php endif; ?>
    <?php if (in_array('previous_qualification_status', $scenario)): ?>
     <?=
        $form->field($model, 'previous_qualification_status', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])
        ->dropDownList([Student::PREVIOS_QUAL_STATUS_PASS => 'Passed', ModelCache::IS_ACTIVE_NO => 'Failed/Compartment'], ['class' => 'chzn-select chznSearchSingle'])
        ->label('<span class="is__form__label--title">Previous Qualification Status</span>');
    ?> 
    <?php endif; ?>
    <?php if(in_array('master_name', $scenario) && (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())) : ?>
     <?=
        $form->field($model, 'master_name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'maxlength' => true, 
            'class' => 'date_of_birth cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' =>  'Guardian\'s/Institution\'s Name'
        ])  ->label('<span class="is__form__label--title">Master Name</span>');;
    ?>
    <?php endif; ?>
  
</div>
<div class="adm-u-flexed adm-u-justify-start cmt-20">
 <?= Html::submitButton('Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
 <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
     <a class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary " href="<?= \Yii::$app->session->get('backUrl') ?>">Cancel</a>
    <?php endif; ?>  
</div>

   
<?php ActiveForm::end(); ?>
