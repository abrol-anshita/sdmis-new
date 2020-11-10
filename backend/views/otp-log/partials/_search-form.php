<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>

<?php
$form = ActiveForm::begin([
            'id' => 'searchForm',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="clearfix"></div>
<div class="filters-wrapper ">
    <ul class="c-columnd c-columnd--col-5 c-columnd-xs"> 
        <li>
            <?=
            $form->field($model, 'sent_to')->textInput([
                'autofocus' => true,
                'placeholder' => 'Sent To',
            ])->label(False)
            ?>
        </li>
        <li class="action-button">
            <?= Html::submitButton( 'Search', ['class' => 'button blue small', 'name' => 'search-button']) ?>
        </li>
        <li class="action-button">  
            <a href="<?= yii\helpers\Url::toRoute(['otp-log/index']) ?>" class="button grey small">Reset</a>
        </li>
    </ul>
</div>
<?php ActiveForm::end(); ?>