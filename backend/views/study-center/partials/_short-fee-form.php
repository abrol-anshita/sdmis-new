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
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'amount', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'Enter Amount', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Amount</label>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a class="button grey small" href="<?= Yii::$app->request->referrer; ?>">Cancel</a>      
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>