<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs("AuthController.authenticate()");
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?= $this->render('/layouts/partials/flash-message.php') ?>
<?php $form = ActiveForm::begin(['id' => 'login-form', 'options'=>['class'=> 'login__main', 'autocomplete' => 'off']]); ?>
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title">Login to your account</h3>
        <?=
                $form->field($model, 'username', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-user'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => false, 'placeholder' => 'Username/Email', 'class' => 'form-control is__form__field','maxlength' => true,])
                ->label('<span class="is__form__label--title">Username / Email</span>');
        ?>
        <?=
                $form->field($model, 'password', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-key'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label  is__form__label__required']])
                ->passwordInput(['placeholder' => 'Password', 'class' => 'form-control is__form__field'])
                ->label('<span class="is__form__label--title">Password</span>');
        ?>
        <!-- </?=
        $form->field($model, 'captcha', [
            'labelOptions' => [ 'class' => 'is__form__label fullwidth']
        ])->widget(yii\captcha\Captcha::className(), [
            'captchaAction' => yii\helpers\Url::toRoute(['auth/captcha']),
            'template' => '{image}{input}<button type="button" id="refresh-captcha" class="refresh-captcha"><i class="fa fa-refresh"></i></button>',
            'options' => [
                'class' => 'form-control is__form__field'
            ],
            'imageOptions' => [
                'id' => 'captcha-image'
            ]
        ])->label(FALSE)
        ?> -->
        <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>
       <div class="form-group section__inline">
            <div class="checkbox pull-left field-RememberMe">
                <label>
                    <input id="same_as_permanent_address" name="LoginForm[rememberMe]" value="1" type="checkbox">
                    <span for="RememberMe">Remember Me</span>
                </label>
            </div>
            <?= \yii\bootstrap\Html::a('Reset Password', ['/auth/request-password-reset']); ?>
            
        </div>
        <div class="form-group text-center">
            <?= \yii\bootstrap\Html::a('login via Reference No or Enrollment No', ['/auth/other-login']); ?>
        </div>
        <?= Html::submitButton('Login', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
    </form>
</div>
<?php ActiveForm::end(); ?>
<div class="container">
    <div class="row">
        <div class="col-12 col-md-1">
        </div>
        <div class="col-12 col-md-10">
            <?= \yii\bootstrap\Html::a('Online Course Material', 'https://nios.ac.in/online-course-material.aspx',['class' => 'button button--small button--radius grey mt-3', 'target'=>'_blank']); ?>
        
            <?= \yii\bootstrap\Html::a('Tutor Marked Assignment', 'https://nios.ac.in/student-information-section/tutor-mark-assignment-status.aspx',['class' => 'button button--small button--radius mt-3', 'style' =>'background:#acbd23 ; box-shadow: 0 4px 0 0 #8e9d1c; color: #fff;','target'=>'_blank']); ?>
        
            <?= \yii\bootstrap\Html::a('Result (Secondary, Senior Secondary and OBE Courses)', 'https://results.nios.ac.in/',['class' => 'button button--small button--radius mt-3','style' =>'background:#42a529 ; box-shadow: 0 4px 0 0 #2f8319; color: #fff;', 'target'=>'_blank']); ?>
        </div>
        <div class="col-12 col-md-1">
        </div>
    </div>
</div>
<?php 
//$this->registerJs("
//    $('#loginform-captcha').val('');
//    $('#captcha-image').yiiCaptcha('refresh');
//    $('#refresh-captcha').on('click', function(e){
//        e.preventDefault();
//        $('#loginform-captcha').val('');
//        $('#captcha-image').yiiCaptcha('refresh');
//    })
//"); 
?>