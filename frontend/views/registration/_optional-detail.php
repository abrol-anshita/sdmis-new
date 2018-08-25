<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$filled_basic = Yii::$app->session->get('filled_basic');
$filled_state = Yii::$app->session->get('filled_state');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'OPtionalDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('partials/_tabs.php', ['optionalDetail' => 1]) ?>
            <div class="is__section-head">Online Registration Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
            <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Optional Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row"> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'disadvanteged_group', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::DISADVANTAGED_GROUP), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Disadvantaged Group</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'mother_tongue', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::MOTHER_TONUGE), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Mother Tongue</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'nationality', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::NATIONALITY), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Nationality</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'religion', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::RELIGION), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Religion </span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'father_qualification', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::EDUCATIONAL_QUALIFICATION), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Father\'s Qualification</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'mother_qualification', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::EDUCATIONAL_QUALIFICATION), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Mother\'s Qualification</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'residence_place', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::RESIDENCE_PLACE), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Place of Residence</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'geographical_area', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::GEOGRAPHICAL_AREA), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Your Geographical Area</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'employment', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::EMPLOYMENT), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Employment</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'extra_curricular', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::CURRICULAR), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Extra Curricular </span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'family_income', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::ANNUAL_FAMILY_INCOME), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Annual Family Income</span>');
                                            ?>
                                        </div> 
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <?=
                                                $form->field($model, 'economically_backward', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::ECONOMICALLY_BACKWORDS), ['class' => 'chzn-search chznSearchSingle'])
                                                ->label('<span class="is__form__label--title">Economically Backward Class </span>');
                                            ?>
                                        </div>

                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['basic-detail'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
