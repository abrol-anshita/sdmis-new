<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;

$form = ActiveForm::begin([
            'id' => 'AccreditationForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="col-12">
    <div class="is__form white--bg is__form-designTwo">
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-head d2">
                    Bank Details
                </div>
            </div>
        </div>

        <div class="row">
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'bank_account_holder_name', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Bank Account Holder Name</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'bank_name', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Bank Name</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'bank_account_number', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">Bank Account Number</span>');
                ?>
            </div>
            <div id="" class="col-12 col-md-4">
                <?=
                        $form->field($model, 'ifsc_code', [
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                        ->label('<span class="is__form__label--title">IFSC Code</span>');
                ?>
            </div>
            <div class="col-12">
                <p>The Bank details will not be shared with anyone and will be kept in the encrypted form.</p>
            </div>
        </div>
        <div class="next-section">
            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <a id="state-reset" href="<?= yii\helpers\Url::toRoute(['registration/society-details']) ?>" class="button button--right-res-full button--small button--radius blue" name="button">Back</a>
                        <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>