<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseSearchForm',
    'action' => \yii\helpers\Url::toRoute(['course-group-subject/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'course_group_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    ['' => 'Select Course Group']+common\models\CourseGroup::getParentCourseListDropdown(), ['class' => 'chzn-select']
                )->label('Course Group');
            ?>
        </li>
        <li>
            <div class="cog-select">
                <?=
                    $form->field($model, 'course_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['' => 'Select Course']+common\models\Course::getCourseDropdown(), ['class' => 'chzn-select']
                    )->label('Course');
                ?>
            </div>
        </li>
        <li>
            <div class="cog-select">
               <?=
                    $form->field($model, 'subject_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        ['' => 'Select Subject']+  common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select']
                    )->label('Subject');
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>