<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Reset Password';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin([
    'id' => 'reset-password-form',
    'options'=>[
        'class' => '',
        'autocomplete' => 'off'
    ]]); ?>


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    
    <?=
        $form->field($model, 'new_password', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])  ->passwordInput(['placeholder' => 'New Password', 'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
        ])->label('<label class="is__form__label">New Password</label>');
    ?>

<?=
        $form->field($model, 'confirm_new_password', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])  ->passwordInput(['placeholder' => 'Confirm New Password', 'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
        ])->label('<label class="is__form__label">Confirm New Password</label>');
    ?>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-2 mb-3', 'name' => 'button']) ?>
     <a class="adm-u-pad10_30 ml-3 mb-3 btn-secondary" href="<?= \yii\helpers\Url::to(['view-details', 'guid' => $guid]); ?>">Cancel</a>              
</div>

</div>
  

<?php ActiveForm::end(); ?>