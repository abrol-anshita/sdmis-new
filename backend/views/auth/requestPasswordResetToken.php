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
    <h3 class="login__content-form-title">Send Reset Password Link</h3>                        
    <?=
        $form->field($model, 'email', [
            'template' => "{label}\n<div class='input-icon'><i class='fa fa-user'></i>\n{input}\n{hint}\n{error}</div>"
        ])->textInput([
            'autofocus' => false,
            'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off',
            'placeholder' => 'Enter registered email'
        ])->label('<span class="is__form__label--title">Email<span>');
    ?>
    <div class="form-actions">
        <?= Html::submitButton('<i class="fa fa-check"></i>Submit', ['class' => 'button blue  button-block  button-medium', 'name' => 'login-button']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>