<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'remarkForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col12">
        <?=
        $form->field($model, 'message')->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            // 'readonly' => !$model->isNewRecord,
            'placeholder' => 'Add Remark',
            'maxlength' => true,
        ])->label('Remark');
        ?>
    </div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">    
        <?= Html::submitButton('Add', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
        <a href="<?= Url::toRoute(['study-center/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
    </div>
<?php ActiveForm::end(); ?>