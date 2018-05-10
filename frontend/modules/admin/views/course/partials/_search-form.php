<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseSearchForm',
    'action' => \yii\helpers\Url::toRoute(['course/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Search'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <div class="cog-select">
                <?=
                    $form->field($model, 'is_active', [
                        'template' => "{input}",
                    ])
                    ->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select'])->label(FALSE)
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>