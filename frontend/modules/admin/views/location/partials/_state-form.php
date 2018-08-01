<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$hide = (isset($model->code) && ($model->code) > 0 ) ? 'hide' : '';
$countryDropDownList = common\models\location\Country::getCountryDropdown();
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
    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'country_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($countryDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Country']
                )->label('Country')
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ])->label('Name')
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Code'
        ])->label('State Code')
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'pincode')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Pincode'
        ])->label('Pincode')
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
                $form->field($model, 'is_aadhaar_state', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
                )->label('Aadhaar State')
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
                $form->field($model, 'is_study_center_state', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
                )->label('Study Center State')
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
                $form->field($model, 'is_permanent', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
                )->label('Show In Permanent')
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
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
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->code) || $model->code <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['location/state']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>