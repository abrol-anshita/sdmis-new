<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'MediumSearchForm',
    'action' => \yii\helpers\Url::toRoute(['medium/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['MediumSearch']) && !empty($searchParams['MediumSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'code')->textInput([
                    'placeholder' => 'Code'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Name'
                ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>