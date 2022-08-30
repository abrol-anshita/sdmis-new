<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Add Short Fee';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin([
    'id' => 'short-fee-form',
    'options'=>[
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ]]); ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
                $form->field($model, 'amount', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'Enter Amount', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Amount</label>');
        ?>
    </div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
        <a class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary" href="<?= Yii::$app->request->referrer; ?>">Cancel</a>      
    </div>
<?php ActiveForm::end(); ?>