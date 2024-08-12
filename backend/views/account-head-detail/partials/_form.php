<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\AccountHead;


?>
<?php
$url = !empty($accountHeadCode) ? \yii\helpers\Url::toRoute(['account-head-detail/save', 'accountHeadCode' => $accountHeadCode]): \yii\helpers\Url::toRoute(['account-head-detail/update', 'guid' => $model->guid]);
$form = ActiveForm::begin([
    'id' => 'AccountHeadDetail',
    'action' => $url,
    'options' => [
        
        'autocomplete' => 'off'
    ],
]);

?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    
    <?=
        $form->field($model, 'code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\AccountHead::getAccountHeadTitleDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Account Head']
        )->label('Account Head Code');
    ?>
    <?=
        $form->field($model, 'code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Account Sub-Head Code',
            'maxlength' => true,
        ])->label('Account Sub-Head Code');
    ?>

    <?=
        $form->field($model, 'title', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Title',
            'maxlength' => true,
        ])->label('Title');
    ?>

    <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'],
            ['class' => 'chzn-select']
        )->label('Status');
    ?>
    
</div>

<div class="adm-u-flexed adm-u-justify-start cmt-20">
    <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'user-button']) ?>
    
</div>

<?php ActiveForm::end(); ?>