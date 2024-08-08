<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Reset Password';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs("AuthController.resetpasswordencrypt();");
?>
<?php $form = ActiveForm::begin([
    'id' => 'reset-password-form',
    'options'=>[
        'class'=> 'login__main js-google-re-captcha',
        'autocomplete' => 'off'
    ]]); ?>


<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<div class="adm-c-login__container adm-c-login__container-xs themeClr-1 adm-c-login-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 p-0">
          <!-- Begin adm-c-login main wrapper section -->
          <div class="adm-c-login__wrap">
            <!-- Begin adm-c-login left side content section -->
            <div class="adm-c-login__wrap__information">
              <div class="adm-c-login__wrap__information__header">
                <a href="javascript:;" class="logo">
               <img  src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" class="img-fluid" />
                
                </a>
                <div class="adm-c-login__wrap__information__content">
                  <div class="adm-c-login__wrap__information__content-title">Welcome to the Govt Portal</div>
                  <div class="adm-c-login__wrap__information__content-description">adm-c-login with us for access the world class
                    platform</div>
                  <div class="adm-c-login__wrap__information__content-media">
     
                      <span><img  src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icons.svg" class="img-fluid"> </span> 
                  </div>
                </div>
              </div>
        </div>

<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title">Change Your Password</h3>
        <?=
                $form->field($model, 'password', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-key'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->passwordInput(['placeholder' => 'New Password', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">New Password</label>');
        ?>
        <?=
                $form->field($model, 'confirm_password', [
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