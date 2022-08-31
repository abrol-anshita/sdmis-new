<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'FeeDetailForm',
    'action' => \yii\helpers\Url::toRoute(['fee-detail/index']),
    'method' => 'GET',
]);
?>

<div class="filters-wrapper adm-u-pad7_10">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'fee_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\FeeDetail::getFeeType(), 
                    ['class' => 'chzn-select', 'prompt' => 'Select Type']
                    )->label(FALSE)
                ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
            </div>
        </div>
    </div>
</div>       
<?php \yii\bootstrap\ActiveForm::end(); ?>