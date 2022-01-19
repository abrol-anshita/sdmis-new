<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'SubjectSearchForm',
    'action' => \yii\helpers\Url::toRoute(['subject/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper"  <?= (isset($searchParams['SubjectSearch']) && !empty($searchParams['SubjectSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Code'
                ])->label(FALSE);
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
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Name'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
               $form->field($model, 'is_practical', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Practical']
               )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
               $form->field($model, 'is_vocational', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Vocational']
               )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
               $form->field($model, 'on_demand', [
                   'template' => "{label}\n{input}\n{hint}\n{error}",
               ])
               ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'On Demand']
               )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/subject/index']) ?>" class="button grey small">Reset</a>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>