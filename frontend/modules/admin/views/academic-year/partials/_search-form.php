<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AcademicYearForm',
    'action' => \yii\helpers\Url::toRoute(['academic-year/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Search Name'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'placeholder' => 'Search Code'
                ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>