<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseSearchForm',
    'action' => \yii\helpers\Url::toRoute(['medium/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Name'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'placeholder' => 'Code'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>