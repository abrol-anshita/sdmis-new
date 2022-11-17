<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?= $this->render('/layouts/partials/flash-message.php') ?>
<?php $form = ActiveForm::begin(['id' => 'login-form', 'options'=>['class'=> 'login__main', 'autocomplete' => 'off']]); ?>
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title">Login to your account</h3>
        <?=
                $form->field($model, 'reference_no', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-user'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['maxlength' => true, 'autofocus' => false, 'placeholder' => 'Reference No', 'class' => 'form-control is__form__field'])
                ->label('<span class="is__form__label--title">Reference No</span>');
        ?>
        <span class="text-center d-block">OR</span>
        <?=
                $form->field($model, 'enrollment_no', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-user'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['maxlength' => true, 'autofocus' => false, 'placeholder' => 'Enrollment No', 'class' => 'form-control is__form__field'])
                ->label('<span class="is__form__label--title">Enrollment No</span>');
        ?>
        <?=
                $form->field($model, 'date_of_birth', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy'])
                ->label('<span class="is__form__label--title">Date of Birth</span>');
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
        
        
        <?= Html::submitButton('Login', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
    </form>
</div>
<?php ActiveForm::end(); ?>
<?php $this->registerJs("
    $('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        $('#captcha-image').yiiCaptcha('refresh');
    })
    $('.date_of_birth').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    });
"); ?>