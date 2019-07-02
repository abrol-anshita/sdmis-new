<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'FeesForm',
    'action' => \yii\helpers\Url::toRoute(['fees/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
