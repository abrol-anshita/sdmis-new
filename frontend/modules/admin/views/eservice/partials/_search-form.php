<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'EserviceForm',
    'action' => \yii\helpers\Url::toRoute(['eservice/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'type')
                ->dropDownList(\common\models\Eservice::getTypeList(), ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'title')->textInput([
                    'placeholder' => 'Title'
                ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
