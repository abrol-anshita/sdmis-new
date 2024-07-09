<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\location\Country;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu/ondemand', 'subjectCode' => $subjectCode],
            'id' => 'ExamCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Exam Center Preference</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg"> 
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Please Choose State/UT &amp; District for your Exam Center</div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12 col-md-12">
                                            <?=
                                                $form->field($model, 'subject_code')->hiddenInput(['value'=> $subjectCode, 'id' => 'bookexamdate-subject_code'])->label(false);
                                            ?>
                                            <input type="hidden" id="bookexamdate-date" name="RegistrationForm[proposeDate]" >
                                        </div>                                        
                                        
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'exam_center_country', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList([Country::INDIA_COUNTRY => 'India'], ['class' => 'chzn-search chznSearchSingle', 'id' => 'bookexamdate-exam_center_country'])
                                                    ->label('<span class="is__form__label--title">Country</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'exam_center_state', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT', 'id' => 'bookexamdate-exam_center_state'])
                                                    ->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'exam_center_district', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District', 'id' => 'bookexamdate-exam_center_district'])
                                                    ->label('<span class="is__form__label--title">District</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'exam_center', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(\common\models\ExamCenter::getExamCenterDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Exam Center', 'id' => 'bookexamdate-exam_center'])
                                                    ->label('<span class="is__form__label--title">Exam Center</span>');
                                            ?> 
                                        </div>
                                    </div>
                                </div>
                                <div class="is__calendar p-0 pt-3">
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Select dates for subjects. Then click on the "Next" button at the bottom of the list</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 bookdate-calendar__view">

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
<div id="selectDatePaymentMethod"></div>
<?php ActiveForm::end(); ?>
<?= $this->render('partials/_exam-center-instructions-modal.php'); ?>