<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Check Eservice Status';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('RegistrationController.createUpdate();');
?>
<?= $this->render('@common/views/google-re-captcha/google-re-captcha.php') ?>
<?php $form = ActiveForm::begin(['id' => 'locate-ai-form','class'=>'js-google-re-captcha', 'options'=>['autocomplete' => 'off']]); ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header is__accordion__header--noIcon">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-sticky-note"></i></span>
                                    <span class="is__accordion__header--title"><?= $this->title; ?></span>
                                </button>
                            </h5>
                        </div>
                        <div class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'email', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
                                                    ->label('<span class="is__form__label--title">Email</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'reference_no', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Reference No'])
                                                    ->label('<span class="is__form__label--title">Reference No</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'enrollment_no', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Enrollment No'])
                                                    ->label('<span class="is__form__label--title">Enrollment No</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                    </div>
                                    <!-- recaptcha-token -->
                                    <?php echo Html::activeHiddenInput($model, 'google_recapcha_response',['id' => 'google_recapcha_response']) ?>

                                    <div class="row">
                                        <div class="col-12"> 
                                            <div class="is__button__container is__button__container--right">
                                                <?= Html::a('Reset', [''], ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                                                <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row studycenter__main">
                                            <?= $this->render('partials/_eservice-status', [
                                                'studentEservices' => $studentEservices,
                                                'model' => $model,
                                                'msgtext' => $msgtext,
                                                    ]) ?>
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