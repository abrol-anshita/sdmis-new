<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'FeeDetailForm',
    'action' => \yii\helpers\Url::toRoute(['fee-detail/index']),
    'method' => 'GET',
]);
?>

<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'fee_type_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(\common\models\FeeDetail::getFeeType(), 
                ['class' => 'chzn-select', 'prompt' => 'Select Type']
                )->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>