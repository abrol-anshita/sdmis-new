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

<!-- </?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?> -->
<div class="adm-c-login__container adm-c-login__container-xs">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-0">
                <!-- Begin adm-c-login main wrapper section -->
                <div class="adm-c-login__wrap">
                    <div class="adm-c-login__wrap__information">
                        <div class="adm-c-login__wrap__information__header">
                            <a href="javascript:;" class="logo">
                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" alt="sdmis" class="img-fluid" />
                            </a>
                            <div class="adm-c-login__wrap__information__content">
                                <div class="adm-c-login__wrap__information__content-title">Welcome to the SDMIS</div>
                                <div class="adm-c-login__wrap__information__content-description">Admin login with us for access the world class platform</div>
                                <div class="adm-c-login__wrap__information__content-media">
                                    <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icons.svg" class="img-fluid" alt="sdmis"  />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="adm-c-login__wrap__form">
                        <div class="adm-c-login__wrap__container">
                            <div class="adm-c-form adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2">
                                <?php
                                    $form = ActiveForm::begin(['id' => 'admin-login-form',
                                        'options' => [
                                            'class' => 'login__content-form js-google-re-captcha',
                                            'autocomplete' => 'off'
                                        ],
                                    ]);
                                ?>
                                    <div class="adm-c-alert__customized">
                                        <?= $this->render('/layouts/partials/flash-message.php') ?>
                                    </div>
                                    <?= Html::activeHiddenInput($model, 'public_token_id') ?>
                                    <?=
                                        $form->field($model, 'username', [
                                            'options' => ['class' => 'form-grider cop-form design1'],
                                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                            'errorOptions' => ['class' => ' cop-form--help-block'],
                                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container withIcon-lt'><span class='icon fa fa-user'></span>{input}</div>{hint}\n{error}"
                                        ])->textInput([
                                            'autofocus' => true,
                                            'class' => 'cop-form--container-field adm-u-fieldHeight48',
                                            'autocomplete' => 'off',
                                            'placeholder' => 'Userame or Email'
                                        ])->label('Username');
                                    ?>

                                    <?=
                                        $form->field($model, 'password', [
                                            'options' => ['class' => 'form-grider cop-form design1'],
                                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                            'errorOptions' => ['class' => ' cop-form--help-block'],
                                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container withIcon-lt'><span class='icon fa fa-lock'></span>{input}</div>{hint}\n{error}"
                                        ])->passwordInput([
                                            'class' => 'cop-form--container-field adm-u-fieldHeight48',
                                            'autocomplete' => 'off',
                                            'placeholder' => 'Password'
                                        ])->label('Password');
                                    ?>

                                    <!-- </?=
                                        $form->field($model, 'captcha', [
                                            'options' => ['class' => 'form-grider cop-form design1'],
                                            'labelOptions' => [ 'class' => 'is__form__label fullwidth' ],
                                            'errorOptions' => ['class' => ' cop-form--help-block']
                                        ])->widget(yii\captcha\Captcha::className(), [
                                            'captchaAction' => yii\helpers\Url::toRoute(['auth/captcha'] ) ,
                                            'template' => '{image}{input}<button type="button" id="refresh-captcha" class="refresh-captcha  "><i class="fas fa-sync"></i></button>',
                                            'options' => [
                                                'class' => 'mb-0 cop-form--container-field adm-u-fieldHeight48 form-grider cop-form design1 field-loginform-password required' 
                                            ],
                                        
                                            'imageOptions' => [
                                                'id' => 'captcha-image' 
                                                
                                            ]
                                        ])->label(FALSE)
                                        
                                    ?> -->
                                  
                                    <!-- recaptcha-token -->
                                    <!-- </?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?> -->
                                    
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6 col-12">
                                            <?=
                                                $form->field($model, 'rememberMe', [
                                                    'options' => ['tag' => 'div', 'class' => 'adm-c-formSelectors design1'],
                                                    'template' => "{input}\n<label for='RememberMe'>Remember Me</label>\n{hint}\n{error}"
                                                ])->checkbox(['id' => 'RememberMe', 'hidefocus' => true], false)
                                            ?>
                                        </div>
                                        <div class="col-md-6 col-sm-6 col-12 text-right">
                                            <?= \yii\bootstrap\Html::a('Forgot your password?', ['/auth/request-password-reset'], ['class' => 'adm-u-link grey pf-regular fs14']); ?>
                                        </div>
                                    </div>

                                    <div class="form-actions buttons-multiple  cmt-20">
                                        <?= Html::submitButton('Login', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'login-button']) ?>
                                    </div>

                                <?php ActiveForm::end(); ?>
                                <a href="/auth/non-functional" target="_blank" rel="noopener noreferrer" style="text-align: center;" class="show text__blue has-margin-top-20 text-center">Click here to see the list of AIs with Renewal Fees due</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End adm-c-login main wrapper section -->
            </div>
        </div>
    </div>
</div>

<!-- //End Login container -->

<!-- </?php $this->registerJs("
    $('#loginform-captcha').val('');
    $('#captcha-image').yiiCaptcha('refresh');
    $('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        $('#loginform-captcha').val('');
        $('#captcha-image').yiiCaptcha('refresh');
    })
"); ?> -->




                                            
                             