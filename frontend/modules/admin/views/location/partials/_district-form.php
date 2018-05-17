<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

$hide = (isset($model->id) && ($model->id) > 0 ) ? 'hide' : '';
$stateDropDownList = common\models\location\State::getStateDropdown();
$regionalCenterDropDownList = common\models\RegionalCenter::getRegionalCenterDropdown();
?>
<?php
$form = ActiveForm::begin([
            'id' => 'stateForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <?=
                $form->field($model, 'state_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($stateDropDownList, ['class' => 'chzn-select']
                )->label('State')
        ?>
    </div>


</div>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ])->label('Name')
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Code'
        ])->label('Code')
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'is_study_center_district', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
                )->label('Is Study Center District')
        ?>
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status')
        ?>
    </div>
</div>
<div class="row">

    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'regional_center_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([], ['class' => 'chzn-select']
                )->label('Regional Center')
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'region_code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Region Code'
        ])->label('Region Code')
        ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button peach small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['location/district']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>