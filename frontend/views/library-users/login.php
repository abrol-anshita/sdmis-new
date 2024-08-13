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
        <h3 class="login__content-form-title">User Authentication for Digital Library</h3>
        <?=
                $form->field($model, 'email', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-user'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => false, 'placeholder' => 'Email', 'class' => 'form-control is__form__field', 'maxlength' => true,])
                ->label('<span class="is__form__label--title">Email</span>');
        ?>
        
        <!-- </?=
        $form->field($model, 'captcha', [
            'labelOptions' => [ 'class' => 'is__form__label fullwidth']
        ])->widget(yii\captcha\Captcha::className(), [
            'captchaAction' => yii\helpers\Url::toRoute(['library-users/captcha']),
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
       
        
        <?= Html::submitButton('Login', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
    </form>
</div>
<?php ActiveForm::end(); ?>

