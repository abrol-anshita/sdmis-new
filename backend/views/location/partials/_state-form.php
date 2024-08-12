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
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);
?>




<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

    <?=
        $form->field($model, 'country_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList($countryDropDownList, ['class' => 'chzn-select', 'prompt' => 'Select Country']
        )->label('Country')
     ?>


    <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Name',
            'maxlength' => true,
        ])->label('Name');
    ?>

    
<?=
        $form->field($model, 'code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Code',
            'maxlength' => true,
        ])->label('State Code');
    ?>

    
<?=
        $form->field($model, 'pincode', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Pincode',
            'maxlength' => true,
        ])->label('Pincode');
    ?>


    <?=
        $form->field($model, 'is_aadhaar_state', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
          )->label('Aadhaar State')
     ?>
    
    <?=
        $form->field($model, 'is_study_center_state', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(
            ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
        )->label('Study Center State')
     ?>
      <?=
        $form->field($model, 'is_permanent', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            ['1' => 'YES', '0' => 'NO'], ['class' => 'chzn-select']
         )->label('Show In Permanent')
     ?>
    <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
      )->label('Status')
     ?>

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= Html::submitButton((!isset($model->code) || $model->code <= 0) ? 'Create' : 'Update', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['location/state']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a>  
            </div>
        </diV>

</div>


<?php ActiveForm::end(); ?>