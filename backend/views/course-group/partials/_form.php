<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'courseGroupForm',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'course_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\Course::getCourseDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Type']
           
        )->label('Course');
    ?>
    <?=
        $form->field($model, 'parent_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\CourseGroup::getParentCourseListDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Parent Group']
           
        )->label('Parent Group');
    ?>
 
    <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Name',
            'maxlength' => true,
        ])->label('Name');
    ?>

    <?=
        $form->field($model, 'max_limit', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Maximum Limit',
            'maxlength' => true,
        ])->label('Maximum Limit');
    ?>
 
    
    <?=
        $form->field($model, 'subject_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList([],['class' => 'chzn-multi', 'multiple' => 'multiple']
        )->label('Subject');
    ?>
 
    <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList([
                '1' => 'Active', 
                '0' => 'Inactive'
            ],['class' => 'chzn-select', 'prompt' => 'Select Status']
        )->label('Status');
    ?>
   
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['course-group/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<?php
$this->registerJs('
    $("#coursegroup-course_code").on("change", function(){
        if(!$(this).val()){
            return;
        }
        var id = $(this).data("id");
        $.post( "' . Yii::$app->urlManager->createUrl('/course-group/get-subject?code=') . '"+$(this).val()+"&courseGroupId="+id, function( data ) {  
            $("#coursegroup-subject_code").html(data);
            $("#coursegroup-subject_code").trigger("chosen:updated");
        });
    });
    $("#coursegroup-course_code").trigger("change");
');
?>