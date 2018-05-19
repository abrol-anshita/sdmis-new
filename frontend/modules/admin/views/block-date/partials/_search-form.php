<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'BlockDateForm',
    'action' => \yii\helpers\Url::toRoute(['block-date/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'stream_code')->textInput([
                    'placeholder' => 'Stream'
                ])->label(FALSE)
            ?>
        </li>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
