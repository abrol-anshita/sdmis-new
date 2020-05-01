<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

?>
<?php
$url = !empty($eserviceId) ? \yii\helpers\Url::toRoute(['eservice-detail/save', 'eserviceId' => $eserviceId]): \yii\helpers\Url::toRoute(['eservice-detail/update', 'guid' => $model->guid]);
$form = ActiveForm::begin([
            'id' => 'EserviceDetailForm',
            'action' => $url,
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-3 col-sm-3 col-xs-12">
        <?=
        $form->field($model, 'fee')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Fee'
        ]);
        ?>
    </div>
    <div class="col-md-3 col-sm-3 col-xs-12">
        <?=
        $form->field($model, 'international_fee')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'International Fee'
        ]);
        ?>
    </div>
    <div class="col-md-3 col-sm-3 col-xs-12">
        <?=
        $form->field($model, 'with_effect_date')->textInput([
            'autofocus' => false,
            'class'=>'selectdatePicker',
            'placeholder' => 'With Effect Date'
        ]);
        ?>
    </div>
    <div class="col-md-3 col-sm-3 col-xs-12">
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
