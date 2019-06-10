<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'ResultBasketSearchForm',
    'action' => \yii\helpers\Url::toRoute(['process/queued', 'guid' => $resultStats['guid']]),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ResultBasketSearch']) && !empty($searchParams['ResultBasketSearch'])) ? "style='display:block;'": "" ?>>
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