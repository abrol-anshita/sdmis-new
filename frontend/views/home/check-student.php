<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Check Student';
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php $form = ActiveForm::begin([
    'id' => 'check-admission-status', 
    'method' => 'get',
    'options'=>['class'=> 'login__main js-google-re-captcha',
    'autocomplete' => 'off']
    ]); ?>
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title"><?= $this->title; ?></h3>
        <?=
                $form->field($model, 'name', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-envelope'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Name', 'class' => 'form-control is__form__field', 'maxlength' => true,])
                ->label('<label class="is__form__label">Name</label>');
        ?>
        
        <?=
                $form->field($model, 'father_name', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-file'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Father Name', 'class' => 'form-control is__form__field', 'maxlength' => true,])
                ->label('<label class="is__form__label">Father Name</label>');
        ?>
        <span class="text-center d-block">OR</span>
        <?=
                $form->field($model, 'mother_name', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-file'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Mother Name', 'class' => 'form-control is__form__field', 'maxlength' => true,])
                ->label('<label class="is__form__label">Mother Name</label>');
        ?>
        <!-- recaptcha-token -->
        <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

        <div class="is__button__container">
            <?= Html::a('Reset', ['home/check-student'], ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
            <?= Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
        </div>
        
    </form>
</div>
<?php ActiveForm::end(); ?>