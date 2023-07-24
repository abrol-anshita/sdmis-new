<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Check Admission Status';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('RegistrationController.createUpdate();');
?>

<?php $form = ActiveForm::begin([
    'id' => 'check-admission-status', 
    'options'=>['class'=> 'login__main ',
    'autocomplete' => 'off']
    ]); ?>
<div class="login__content is__form">
    <form class="login__content-form">
        <h3 class="login__content-form-title"><?= $this->title; ?></h3>
        <?=
                $form->field($model, 'email', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-envelope'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Email', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Email</label>');
        ?>
        <span class="text-center d-block">OR</span>
        <?=
                $form->field($model, 'reference_no', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-file'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Reference No', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Reference No</label>');
        ?>
        <span class="text-center d-block">OR</span>
        <?=
                $form->field($model, 'enrollment_no', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-file'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Enrollment No', 'class' => 'form-control is__form__field'])
                ->label('<label class="is__form__label">Enrollment No</label>');
        ?>
       
        <div class="is__button__container">
            <?= Html::a('Reset', ['registration/check-admission-status'], ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
            <?= Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
        </div>
        
    </form>
</div>
<?php ActiveForm::end(); ?>