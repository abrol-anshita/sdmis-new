<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'SubjectSearchForm',
    'action' => \yii\helpers\Url::toRoute(['subject/index']),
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
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Code'
                ])->label(FALSE);;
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