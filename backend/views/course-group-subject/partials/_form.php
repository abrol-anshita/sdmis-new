<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'courseGroupSubjectForm',
    'options' => [
        'autocomplete' => 'off'
    ],
]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'course_group_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\CourseGroup::getParentCourseListDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Course
        Group']
           
        )->label('Course Group');
    ?>
       
    <?=
        $form->field($model, 'subject_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\Subject::getSubjectDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Subject ']
           
        )->label('Subject');
    ?>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="adm-u-flexed adm-u-justify-start cmt-20">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['course-group-subject/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>