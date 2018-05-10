<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'courseGroupSubjectForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
?>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'course_group_id', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                ['' => 'Select Course Group']+common\models\CourseGroup::getParentCourseListDropdown(), ['class' => 'chzn-select']
            )->label('Course Group');
        ?>
    </div>
    
    <div class="col-md-6 col-xs-6">
        <?=
            $form->field($model, 'course_id', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                ['' => 'Select Course']+common\models\Course::getCourseDropdown(), ['class' => 'chzn-select']
            )->label('Course');
        ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'subject_id', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                ['' => 'Select Subject']+  common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select']
            )->label('Subject');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button peach small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['course-group-subject/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>