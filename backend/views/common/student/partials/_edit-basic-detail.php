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
        $initialDate = '31-01-'. ($model->academic_year_code - 13);
    }
}else{
    $initialDate = '31-07-'. ($studentModel->academic_year_code - 15);
    if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE){
        $initialDate = '31-01-'. ($studentModel->academic_year_code - 14);
    }
}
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
</div>


<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'mother_name', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mother\'s Name'])
                ->label('<span class="is__form__label--title">Mother\'s Name</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'date_of_birth', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $model->course_code, 'data-initial' => date('d-m-Y', strtotime($initialDate))])
                ->label('<span class="is__form__label--title">Date of Birth</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'gender', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\frontend\models\RegistrationForm::getGender(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
                ->label('<span class="is__form__label--title">Gender</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'guardian_name', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Guardian\'s/Institution\'s Name'])
                ->label('<span class="is__form__label--title">Guardian\'s/Institution\'s Name</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'social_class_id', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CATEGORY), ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Social Category/Caste</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'disadvantage_group_id', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::DISADVANTAGED_GROUP), ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Disadvantaged Group</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'part_admission', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList([Student::IS_PART_ADMISSION_YES => 'Yes', Student::IS_PART_ADMISSION_NO => 'No'], ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Part Admission</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'persuing_pilot_licence', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList([Student::IS_PILOT_YES => 'Yes', Student::IS_PILOT_NO => 'No'], ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Persuing Pilot Licence</span>');
        ?>
    </div>

</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'previous_qualification_id', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL, ['courseCode' => $model->course_code]), ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Previous Qualification</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'previous_qualification_status', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList([Student::PREVIOS_QUAL_STATUS_PASS => 'Passed', ModelCache::IS_ACTIVE_NO => 'Failed/Compartment'], ['class' => 'chzn-select chznSearchSingle'])
                ->label('<span class="is__form__label--title">Previous Qualification Status</span>');
        ?>
    </div>
</div>
<div class="row">
<?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) : ?>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'master_name', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Master Name'])
                ->label('<span class="is__form__label--title">Master Name</span>');
        ?>
    </div>
<?php endif; ?>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                    <a class="button grey small" href="<?= \Yii::$app->session->get('backUrl') ?>">Cancel</a>
                <?php endif; ?>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
