<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'BoardSearchForm',
    'action' => \yii\helpers\Url::toRoute(['board/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['BoardSearch']) && !empty($searchParams['BoardSearch'])) ? "style='display:block;'": "" ?>>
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