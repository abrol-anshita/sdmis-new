<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->registerJs('BlockDateController.createUpdate();');
?>

<?php
$form = ActiveForm::begin([
            'id' => 'BulktransactionSearchForm',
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
            $form->field($searchModel, 'transaction_id')->textInput([
                'autofocus' => true,
                'class' => 'form-control',
                'placeholder' => 'Transaction Id'
            ])->label(False)
            ?>
        </li>
        <li>
            <?=
            $form->field($searchModel, 'gateway_id')->textInput([
                'autofocus' => true,
                'class' => 'form-control',
                'placeholder' => 'Gateway Id'
            ])->label(False)
            ?>
        </li>
        <li>
            <?=
                    $form->field($searchModel, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Transaction::getTypeDropdown(), ['class' => 'chosen-select', 'prompt' => 'Select Type']
                    )->label(False)
            ?>
        </li>
        <li>
            <?=
                    $form->field($searchModel, 'status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Transaction::getStatusDropdown(), ['class' => 'chosen-select', 'prompt' => 'Select Status']
                    )->label(False)
            ?>
        </li>
        <li>
            <?=
            $form->field($searchModel, 'from_date')->textInput([
                'autofocus' => true,
                'class' => 'form-control from__date',
                'placeholder' => 'From Date'
            ])->label(False)
            ?>
        </li>
        <li>
            <?=
            $form->field($searchModel, 'to_date')->textInput([
                'autofocus' => true,
                'class' => 'form-control to__date',
                'placeholder' => 'To Date'
            ])->label(False)
            ?>
        </li>
        <li class="action-button">
            <?= Html::submitButton('Search', ['class' => 'c-button c-button-outline c-button-outline-themeblue small', 'name' => 'transaction-button']) ?>
            <a href="<?= yii\helpers\Url::toRoute(['bulk-transaction/index']) ?>" class="c-button c-button-outline c-button-outline-inverse small">Reset</a>
            <input type="submit" class="c-button c-button-outline c-button-outline-themeblue small" value="Export" formaction="<?= Url::to([$export]); ?>">           
<!--            <a href="<?= yii\helpers\Url::toRoute(['bulk-transaction/update-payment']) ?>" class="c-button c-button-outline c-button-outline-inverse small">Update Payment</a>-->
        </li>
    </ul>
</div>
<?php ActiveForm::end(); ?>