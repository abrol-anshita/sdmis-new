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


<div class="adm-c-login__container adm-c-login__container-xs themeClr-1 adm-c-login-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 p-0">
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
                                <div class="adm-c-login__wrap__information__content-description">adm-c-login with us for access the world class platform</div>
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
        <div class="adm-c-alert__customized">
        </div>
         
            <div class="adm-c-form adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 ">
                <?php
                    $form = ActiveForm::begin(['id' => 'admin-login-form',
                        'options' => [
                            'class' => 'login__content-form',
                            'autocomplete' => 'off'
                        ],
                    ]);
                ?>
                <div class="form-grider  design1 required" >
                    
                    <!-- <h3 class="login__content-form-title">Login to your account</h3>-->
                    <?= Html::activeHiddenInput($model, 'public_token_id') ?>
                    <?=
                        $form->field($model, 'username', [
                            'template' => "{label}\n<div class='cop-form--container withIcon-lt'><i class='icon fa fa-user'></i>\n{input}\n{hint}\n{error}</div>"
                        ])->textInput([
                            'autofocus' => false,
                            'class' => 'form-grider cop-form design1 field-loginform-username required has-error form-control placeholder-no-fix cop-form--container-field adm-u-fieldHeight48 ',
                            'autocomplete' => 'off',
                            'placeholder' => 'Username / Email'
                        ])->label('<span class="head-wrapper__title-label fs14 pf-medium">Username / Email<span>');
                    ?>
                    <?=
                        $form->field($model, 'password', [
                            'template' => "{label}\n<div class='cop-form--container withIcon-lt'><i class='icon fa fa-lock'></i>\n{input}\n{hint}\n{error}</div>"
                        ])->passwordInput([
                            'class' => 'cop-form--container-field adm-u-fieldHeight48 form-grider cop-form design1 field-loginform-password required ',
                            'autocomplete' => 'off',
                            'placeholder' => 'Password'
                        ])->label('<span class="head-wrapper__title-label fs14 pf-medium">Password<span>');
                    ?>
                    <?=
                        $form->field($model, 'captcha', [
                            'labelOptions' => [ 'class' => 'is__form__label fullwidth' ]
                        ])->widget(yii\captcha\Captcha::className(), [
                            'captchaAction' => yii\helpers\Url::toRoute(['auth/captcha'] ) ,
                            'template' => '{image}{input}<button type="button" id="refresh-captcha" class="refresh-captcha  "><i class="fa fa-refresh"></i></button>',
                            'options' => [
                                'class' => 'mb-0 cop-form--container-field adm-u-fieldHeight48 form-grider cop-form design1 field-loginform-password required' 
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
                                'options' => ['tag' => 'div', 'class' => 'adm-c-formSelectors design1 field-RememberMe '],
                                'template' => "<label>\n{input}\n<span for='RememberMe'>Remember Me</span></label>\n{hint}\n{error}"
                            ])->checkbox(['id' => 'RememberMe', 'hidefocus' => true], false)
                            ?>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6 mob-fullwidth-599">
                        <?= \yii\bootstrap\Html::a('Reset Password', ['/auth/request-password-reset'], ['class' => 'adm-u-link grey pf-regular fs14 pull-right']); ?>
                            </div>
                    </div>
                    
                    <div class="form-actions buttons-multiple  cmt-20">
                        <?= Html::submitButton('Login', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'login-button']) ?>
                    </div>

                </div>
                <?php ActiveForm::end(); ?>
                <a href="/auth/non-functional" target="_blank" style="text-align: center;" class="show text__blue has-margin-top-20 text-center">Click here to see the list of AIs with Renewal Fees due</a>
            </div>
        </div>
    </div>
    </div>
    </div>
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



                                            
                             