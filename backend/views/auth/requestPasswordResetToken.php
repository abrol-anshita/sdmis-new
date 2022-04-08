<?php
   /* @var $this yii\web\View */
   /* @var $form yii\bootstrap\ActiveForm */
   /* @var $model \common\models\LoginForm */
   
   use yii\helpers\Html;
   use yii\bootstrap\ActiveForm;
   
   $this->title = 'Login';
   $this->params['breadcrumbs'][] = $this->title;
   ?>
<?= $this->render('/layouts/partials/flash-message.php') ?>
<div class="adm-c-login__container themeClr-1  adm-c-login__container-xs">
<div class="container-fluid">
<div class="row">
<div class="col-12 p-0">
<!-- Begin adm-c-login main wrapper section -->
<div class="adm-c-login__wrap">
<!-- Begin adm-c-login left side content section -->
<div class="adm-c-login__wrap__information">
   <div class="adm-c-login__wrap__information__header">
      <a href="javascript:;" class="logo">
      <img  src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" class="img-fluid" />
      </a>
      <div class="adm-c-login__wrap__information__content">
         <div class="adm-c-login__wrap__information__content-title">Welcome to the Govt Portal</div>
         <div class="adm-c-login__wrap__information__content-description">adm-c-login with us for access the world class
            platform
         </div>
         <div class="adm-c-login__wrap__information__content-media">
            <span><img  src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icons.svg" class="img-fluid"> </span> 
         </div>
      </div>
   </div>
</div>
<!-- End adm-c-login left side content section -->
<!-- Begin Login container -->
<div class="adm-c-login__wrap__form">
   <div class="adm-c-login__wrap__container">
      <div class="adm-c-alert__customized"></div>
      <div class="adm-c-form adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
         <form id="forgotPasswodForm" class="login__content-form" action="/admin/auth/forgot-password" method="post" autocomplete="off">
            <input type="hidden" name="_csrf" value="#">                                
            <div class="form-grider cop-form design1 field-passwordresetrequestform-email required ">
               <div class="head-wrapper">
                  <div class="head-wrapper__title label-required"><label class="head-wrapper__title-label fs14__medium" for="passwordresetrequestform-email">Email</label></div>
               </div>
               <div class="cop-form--container withIcon-lt"><span class="icon fa fa-envelope"></span><input type="text" id="passwordresetrequestform-email" class="cop-form--container-field u-fieldHeight48" name="PasswordResetRequestForm[email]" autofocus="" autocomplete="off" placeholder="Enter your email address" aria-required="true" aria-invalid="true"></div>
            </div>
            <div class="buttons-multiple  cmt-20">
               <button type="submit" class="btn btn-primary adm-u-pad10_30 theme-button mb-3" name="forgot-password-button"> <i class="fa fa-check"></i> Submit</button>                                
            </div>
         </form>
      </div>
   </div>
</div>