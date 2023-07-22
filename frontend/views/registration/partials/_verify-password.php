<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Verify Password';
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter js-google-re-captcha',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="inner__wrapper__head text-center">
                                        <?= $this->title;?>
                                    </div>
                                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                                    <div class="inner__wrapper__main">
                                        <div class="login__content is__form mt-5 mb-5">

                                            <h3 class="login__content-form-title">Enter your Password for the Project</h3> 
                                            <?=
                                                    $form->field($model, 'project_password', [
                                                        'template' => "{label}\n {input}\n {hint}\n{error}",
                                                        'options' => ['class' => 'form-group '],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->passwordInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Enter Password'])
                                                    ->label('<span class="is__form__label--title">Password</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>   
                                            <!-- recaptcha-token -->
                                            <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

                                            <div class="is__button__container">
                                                <button onClick="window.location.reload()" type="reset" class="button button--right-res-full button--small button--radius blue" name="reset-button" href="">Reset</button>            
                                                <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Submit</button>        
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>