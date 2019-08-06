<?php
$this->title = 'Accreditation System';

use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
?>
<?= $this->render('partials/_navigation.php'); ?>
<div class="clearfix"></div> 

<div class="login__main">
    <div class="login__content is__form">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'check-admission-status',
                    'options' => ['class' => 'login__content-form',
                        'autocomplete' => 'off']
        ]);
        ?>
        <h3 class="login__content-form-title">Check My Registration Status</h3>

        <?=
                $form->field($model, 'application_no', [
                    'template' => "{label}\n <div class='input-icon'><i class='fa fa-file'></i>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Application No', 'class' => 'form-control is__form__field'])
                ->label(false);
        ?>        
        <div class="is__button__container">
            <?= yii\helpers\Html::a('Reset', ['home/check-registration-status'], ['class' => 'button blue button--small button--block button--radius', 'name' => 'button', 'id' => 'state-reset']) ?>
            <?= yii\helpers\Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'login-button']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>