<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'OndemandMediaSearchForm',
            'action' => \yii\helpers\Url::toRoute(['award-entry/media-index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
            $form->field($model, 'filename')->textInput([
                'placeholder' => 'Filename'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>