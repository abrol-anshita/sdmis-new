<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('CommonStudentController.createUpdate();');
$this->title = (isset($model->guid)) ? "Edit OBE Student Details" : "Register OBE Student";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <section class="widget__wrapper">
            <?php
            $form = ActiveForm::begin([
                        'id' => 'BasicDetailForm',
                        'options' => [
                            'class' => 'widget__wrapper-searchFilter',
                            'autocomplete' => 'off'
                        ],
            ]);
            ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'level', [
                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\ObeCourse::getLevelDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Level'])
                                ->label('<span class="is__form__label--title">Level</span>');
                        ?>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'aadhaar_number', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Aadhar No'])
                                ->label('<span class="is__form__label--title">Aadhar No</span>');
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'name', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Candidate\'s Full Name'])
                                ->label('<span class="is__form__label--title">Name of Candidate</span>');
                        ?>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'father_name', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Father\'s Name'])
                                ->label('<span class="is__form__label--title">Father\'s Name</span>');
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'mother_name', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mother\'s Name'])
                                ->label('<span class="is__form__label--title">Mother\'s Name</span>');
                        ?>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'date_of_birth', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'dd-mm-yyyy'])
                                ->label('<span class="is__form__label--title">Date of Birth</span>');
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'gender', [
                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\frontend\models\RegistrationForm::getGender(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
                                ->label('<span class="is__form__label--title">Gender</span>');
                        ?>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'guardian_name', [
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Guardian\'s/Institution\'s Name'])
                                ->label('<span class="is__form__label--title">Guardian\'s/Institution\'s Name</span>');
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'social_class_id', [
                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CATEGORY), ['class' => 'chzn-select chznSearchSingle'])
                                ->label('<span class="is__form__label--title">Social Category/Caste</span>');
                        ?>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <?=
                                $form->field($model, 'religion_id', [
                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::RELIGION), ['class' => 'chzn-select chznSearchSingle'])
                                ->label('<span class="is__form__label--title">Disadvantaged Group</span>');
                        ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <?= Html::submitButton('submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                                <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                                    <a class="button grey small" href="<?= \Yii::$app->session->get('backUrl') ?>">Cancel</a>
                                <?php endif; ?>            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </section>
    </div>
</div>


