<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

?>

<?php $form = ActiveForm::begin([
    'id' => 'process-refund-form',
    'options'=>[
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ]]); ?>
<div class="adm-c-tableGrid__wrapper__head">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
                $form->field($model, 'csc_transaction_id', [
                    'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
              ])  ->textInput(['placeholder' => 'CSC Txn Id',
                  'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                  'maxlength' => true,
                  ])
                ->label('<label class="is__form__label">CSC Txn Id</label>');
        ?>
    
        <?=
                $form->field($model, 'transaction_id', [
                    'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
               ]) ->textInput(['placeholder' => 'Merchamt Txn Id',
                   'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                   'maxlength' => true,
                   ])
                ->label('<label class="is__form__label">Merchamt Txn Id</label>');
        ?>
    
        <?=
                $form->field($model, 'csc_id', [
                    'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])    ->textInput(['placeholder' => 'CSC Id',
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'maxlength' => true,
                ])
                ->label('<label class="is__form__label">CSC Id</label>');
        ?>
    
        <?=
                $form->field($model, 'amount', [
                    'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])   ->textInput(['placeholder' => 'Transaction Amount',
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'maxlength' => true,
                ])
                ->label('<label class="is__form__label">Transaction Amount</label>');
        ?>
</div>
<div class="adm-u-flexed adm-u-justify-start cmt-20">    
    <?= Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
</div>            
<?php ActiveForm::end(); ?>