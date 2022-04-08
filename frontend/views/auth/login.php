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

<!-- Begin Login container -->
<div class="login__content">
    <?php
    $form = ActiveForm::begin(['id' => 'admin-login-form',
                'options' => [
                    'class' => 'login__content-form',
                    'autocomplete' => 'off'
                ],
    ]);
    ?>
    <h3 class="login__content-form-title">Login to your account</h3>
    <?= Html::activeHiddenInput($model, 'public_token_id') ?>
    <?=
        $form->field($model, 'username', [
            'template' => "{label}\n<div class='input-icon'><i class='fa fa-user'></i>\n{input}\n{hint}\n{error}</div>"
        ])->textInput([
            'autofocus' => false,
            'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off',
            'placeholder' => 'Username / Email'
        ])->label('<span class="is__form__label--title">Username / Email<span>');
        ?>
    <?=
        $form->field($model, 'password', [
            'template' => "{label}\n<div class='input-icon'><i class='fa fa-lock'></i>\n{input}\n{hint}\n{error}</div>"
        ])->passwordInput([
            'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off',
            'placeholder' => 'Password'
        ])->label('<span class="is__form__label--title">Password<span>');
        ?>
     <?=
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
        ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-6 mob-fullwidth-599">
            <?=
            $form->field($model, 'rememberMe', [
                'options' => ['tag' => 'div', 'class' => 'custom-checkbox pull-left'],
                'template' => "<label>\n{input}\n<span for='RememberMe'>Remember Me</span></label>\n{hint}\n{error}"
            ])->checkbox(['id' => 'RememberMe', 'hidefocus' => true], false)
            ?>
        </div>
        <?= \yii\bootstrap\Html::a('Reset Password', ['/auth/request-password-reset'], ['class' => 'pull-right']); ?>
    </div>
    <div class="form-actions">
        <?= Html::submitButton('<i class="fa fa-check"></i>Login', ['class' => 'button blue  button-block  button-medium', 'name' => 'login-button']) ?>
    </div>
    <?php ActiveForm::end(); ?>
    <a href="/auth/non-functional" target="_blank" style="text-align: center;" class="show text__blue has-margin-top-20 text-center">Click here to see the list of AIs with Renewal Fees due</a>
</div>
<!-- //End Login container -->

<?php $this->registerJs("
    $('#loginform-captcha').val('');
    $('#captcha-image').yiiCaptcha('refresh');
    $('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        $('#loginform-captcha').val('');
        $('#captcha-image').yiiCaptcha('refresh');
    })
"); ?>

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

<!-- Begin Login container -->
<div class="login__content">
    <?php
    $form = ActiveForm::begin(['id' => 'admin-login-form',
                'options' => [
                    'class' => 'login__content-form',
                    'autocomplete' => 'off'
                ],
    ]);
    ?>
    <h3 class="login__content-form-title">Login to your account</h3>
    <?= Html::activeHiddenInput($model, 'public_token_id') ?>
    <?=
        $form->field($model, 'username', [
            'template' => "{label}\n<div class='input-icon'><i class='fa fa-user'></i>\n{input}\n{hint}\n{error}</div>"
        ])->textInput([
            'autofocus' => false,
            'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off',
            'placeholder' => 'Username / Email'
        ])->label('<span class="is__form__label--title">Username / Email<span>');
        ?>
    <?=
        $form->field($model, 'password', [
            'template' => "{label}\n<div class='input-icon'><i class='fa fa-lock'></i>\n{input}\n{hint}\n{error}</div>"
        ])->passwordInput([
            'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off',
            'placeholder' => 'Password'
        ])->label('<span class="is__form__label--title">Password<span>');
        ?>
     <?=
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
        ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-6 mob-fullwidth-599">
            <?=
            $form->field($model, 'rememberMe', [
                'options' => ['tag' => 'div', 'class' => 'custom-checkbox pull-left'],
                'template' => "<label>\n{input}\n<span for='RememberMe'>Remember Me</span></label>\n{hint}\n{error}"
            ])->checkbox(['id' => 'RememberMe', 'hidefocus' => true], false)
            ?>
        </div>
        <?= \yii\bootstrap\Html::a('Reset Password', ['/auth/request-password-reset'], ['class' => 'pull-right']); ?>
    </div>
    <div class="form-actions">
        <?= Html::submitButton('<i class="fa fa-check"></i>Login', ['class' => 'button blue  button-block  button-medium', 'name' => 'login-button']) ?>
    </div>
    <?php ActiveForm::end(); ?>
    <a href="/auth/non-functional" target="_blank" style="text-align: center;" class="show text__blue has-margin-top-20 text-center">Click here to see the list of AIs with Renewal Fees due</a>
</div>
<!-- //End Login container -->

<?php $this->registerJs("
    $('#loginform-captcha').val('');
    $('#captcha-image').yiiCaptcha('refresh');
    $('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        $('#loginform-captcha').val('');
        $('#captcha-image').yiiCaptcha('refresh');
    })
"); ?>

