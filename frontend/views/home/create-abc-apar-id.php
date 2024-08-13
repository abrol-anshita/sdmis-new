<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Create ABC(Academic Bank of Credits) APAAR(Automated Permanent Academic Account Registry) ID';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('RegistrationController.createUpdate();');
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php $form = ActiveForm::begin([
    'id' => 'check-admission-status', 
    'method' => 'POST',
    'options'=>['class'=> 'login__main js-google-re-captcha',
    'autocomplete' => 'off']
    ]); ?>
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title"><?= $this->title; ?></h3>
        <?= $this->render('/layouts/partials/flash-message.php') ?> 
        <?=
                $form->field($model, 'aadhaar_name', [
                    'options' => ['class' => 'form-group '],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info is__form__label__required']])
                ->textInput(['class' => 'form-control is__form__field', 'placeholder' => 'Aadhar Name', 'maxlength' => true,])
                ->label('<span class="is__form__label--title">Name of Candidate (as given in Aadhaar)</span>');
        ?>
        <?=
                $form->field($model, 'aadhaar_number', [
                    'options' => ['class' => 'form-group '],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info is__form__label__required']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Aadhar Number'])
                ->label('<span class="is__form__label--title">Aadhaar Number</span>');
        ?>
        <?=
                $form->field($model, 'dob', [
                    'options' => ['class' => 'form-group '],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd/mm/yyyy'])
                ->label('<span class="is__form__label--title">Date of Birth (as given in Aadhaar)</span>');
        ?>
        <?=
                $form->field($model, 'gender', [
                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                    'options' => ['class' => 'form-group '],
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(['M' => 'Male', 'F' => 'Female', 'T' => 'Transgender'], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                ->label('<span class="is__form__label--title">Gender</span>');
        ?>
        <?=
                $form->field($model, 'mobile', [
                'options' => ['class' => 'form-group '],
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mobile Number'])
                ->label('<span class="is__form__label--title">Mobile Number (linked with Aadhaar)</span>');
        ?>
        <!-- recaptcha-token -->
        <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

        <div class="is__button__container">
            <?= Html::a('Reset', ['home/create-abc-apar-id'], ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
            <?= Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
        </div>
        
    </form>
</div>
<?php ActiveForm::end(); ?>