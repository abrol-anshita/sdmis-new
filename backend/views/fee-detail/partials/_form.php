<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\FeeDetail */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$url = !empty($feeId) ? \yii\helpers\Url::toRoute(['fee-detail/save', 'feeId' => $feeId]): \yii\helpers\Url::toRoute(['fee-detail/update', 'id' => $model->id]);
$form = ActiveForm::begin([
            'id' => 'FeeDetailForm',
            'action' => $url,
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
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
                        ->dropDownList(\common\models\FeeDetail::getFeeType(), ['class' => 'chzn-select', 'prompt' => 'Select Fee Type']
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'amount')->textInput([
                        'autofocus' => false,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Amount'
                    ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'no_of_days')->textInput([
                        'autofocus' => false,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'No. of Days'
                    ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>   
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label(FALSE)
                ?>
                </div>
            </div>
        </div>   
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">   
                <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
            </div>
        </div>
    </div>
</div>   
<?php ActiveForm::end(); ?>
