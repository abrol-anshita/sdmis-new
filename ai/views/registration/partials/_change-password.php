<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Reset Password';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin([
    'id' => 'reset-password-form',
    'options'=>[
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ]]); ?>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'new_password', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'New Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">New Password</label>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'confirm_new_password', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'Confirm New Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Confirm New Password</label>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a class="button grey small" href="<?= \yii\helpers\Url::to(['view-details', 'guid' => $guid]); ?>">Cancel</a>      
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>