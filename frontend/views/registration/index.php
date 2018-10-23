<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$filled_state = Yii::$app->session->get('filled_state');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'StateSelection',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?=
            $this->render('partials/_tabs.php', [
                'filled_state' => NULL
            ])
            ?>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Please Choose the following</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'state_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown([
                                                        'isPermanent' => 1
                                                    ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT']
                                                    )->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'identity_type', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($model->getIdentityType(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Identity Type']
                                                    )->label('<span class="is__form__label--title">Identity Type</span>');
                                            ?>
                                        </div>
                                        <div id="other-identity-name" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'other_identity_name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Other Identity Document Name</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'identity_no', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Identity No</span>');
                                            ?>
                                        </div>
                                        <div id="existing__learner" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'existing_learner', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\frontend\models\RegistrationForm::getYesNo(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select']
                                                    )->label('<span class="is__form__label--title">Are You an Existing NIOS Learner</span>');
                                            ?>
                                        </div>
                                        <div id="enrolment__no" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'enrolment_no', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Enrolment No</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'course_code', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course']
                                                    )->label('<span class="is__form__label--title">Course Applying For</span>');
                                            ?>
                                        </div>
                                        <?php if($model->is_nepia == 1) { ?>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'command_id', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList(\frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Command']
                                                        )->label('<span class="is__form__label--title">Command Name</span>');
                                                ?>
                                            </div>
                                        <?php } ?>
                                        <?= $form->field($model, 'stream_code')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'is_nepia')->hiddenInput()->label(false); ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-12"> 
                                            <div class="is__button__container is__button__container--right">
                                                <?= Html::button('Reset', ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                                                <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'stateButton']) ?>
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
