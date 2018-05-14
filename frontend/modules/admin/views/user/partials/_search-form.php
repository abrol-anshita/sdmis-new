<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'userSearchForm',
            'action' => \yii\helpers\Url::toRoute(['user/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Search'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>