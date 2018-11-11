<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
]);

$showHideDiv = '';
if ($model->course_code > 0 || $model->subject_code > 0) {
    $showHideDiv = 'style="display: block;"';
}
?>
<div class="filters-wrapper" <?= $showHideDiv?>>
    <ul>
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
             <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>