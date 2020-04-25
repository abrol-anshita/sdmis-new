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
<?= $this->render('/layouts/partials/flash-message.php') ?>
<div class="row">
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'csc_transaction_id', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'CSC Txn Id', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">CSC Txn Id</label>');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'transaction_id', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'Merchamt Txn Id', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Merchamt Txn Id</label>');
        ?>
    </div>
    <div class="col-md-2 col-sm-12">
        <?=
                $form->field($model, 'csc_id', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'CSC Id', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">CSC Id</label>');
        ?>
    </div>
    <div class="col-md-2 col-sm-12">
        <?=
                $form->field($model, 'amount', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['placeholder' => 'Transaction Amount', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Transaction Amount</label>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>