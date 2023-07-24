    <?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Change Password';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs("AuthController.authenticate()");
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php $form = ActiveForm::begin([
    'id' => 'change-password-form',
    'options'=>[
        'class'=> 'login__main js-google-re-captcha',
        'autocomplete' => 'off'
    ]]); ?>
<div class="login__content is__form">
    <div class="adm-c-alert__customized" style="position:relative;top:-20px;left:-30px;">
   <?= $this->render('/layouts/partials/flash-message.php') ?>
  </div>
    <form class="login__content-form">
        <h3 class="login__content-form-title">Change Your Password</h3>
        <?=
                $form->field($model, 'current_password', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-key'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'Current Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Current Password</label>');
        ?>
        <?=
                $form->field($model, 'new_password', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-key'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'New Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">New Password</label>');
        ?>
        <?=
                $form->field($model, 'confirm_new_password', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-key'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'Confirm New Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Confirm New Password</label>');
        ?>
        <!-- recaptcha-token -->
        <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

        <?= Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
    </form>
</div>
<?php ActiveForm::end(); ?>