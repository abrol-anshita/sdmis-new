<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'ResultSearchForm',
    'action' => \yii\helpers\Url::toRoute(['result/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ResultSearch']) && !empty($searchParams['ResultSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
           <?=
            $form->field($model, 'enrollment')->textInput([
                'placeholder' => 'Enrollment',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
         <li>
             <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Search by name, father/mother name',
                'autocomplete' => 'off'
            ])->label(false)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php yii\bootstrap\ActiveForm::end(); ?>