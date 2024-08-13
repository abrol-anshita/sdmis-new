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
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                    <?=
                        $form->field($model, 'fee_type', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                        ])
                        ->dropDownList(\common\models\FeeDetail::getFeeType(), ['class' => 'chzn-select', 'prompt' => 'Select Fee Type']
                        )->label('Fee Type');
                    ?>
                                    <?=
                    $form->field($model, 'amount', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                            ])->textInput([
                        'autofocus' => false,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Amount',
                        'maxlength' => true,
                    ])->label('Amount');
                    ?>

                    <?=
                    $form->field($model, 'no_of_days', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                ])->textInput([
                        'autofocus' => false,
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'No. of Days',
                        'maxlength' => true,
                    ])->label('No Of Days');
                    ?>

                    <?=
                    $form->field($model, 'is_active', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(
                            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                    )->label('Status');
                    ?>
            </div>
            <div class="adm-u-flexed adm-u-justify-start ">
                            <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
            </div>  
<?php ActiveForm::end(); ?>
