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
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'fee_type_id', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(\common\models\FeeDetail::getFeeType(), ['class' => 'chzn-select', 'prompt' => 'Select Fee Type']
            )->label('Fee Type');
        ?>
    </div>
    <div class="col-md-2 col-sm-2 col-xs-12">
        <?=
        $form->field($model, 'amount')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Amount'
        ]);
        ?>
    </div>
    <div class="col-md-2 col-sm-2 col-xs-12">
        <?=
        $form->field($model, 'no_of_days')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'No. of Days'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
