<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use common\models\StudentExamSubjectApril20;
use common\models\Regional;
use common\models\ExamCenter;
use frontend\models\OdeConsentForm;

$this->title = 'Consent for On Demand Exam (Theory)';
$this->registerJs('ExamFeeController.selectSubject();');
$this->registerJs('RegistrationController.createUpdate();');

$regionalCenters = ExamCenter::getRcExamCenterDropdown();
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ODEConsentForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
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
                                    <div class="inner__wrapper__head text-center"><?= $this->title; ?></div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4">
                                            <div class="page__head-detail">
                                                <span>Enrollment No: <strong><?= !empty($studentModel->enrollment_no) ? $studentModel->enrollment_no : '' ?></strong></span> 
                                            </div>
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Name of Candidate</strong></td>  
                                                        <td style="width: 70%;"><?= $studentModel->name; ?></td>  
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Father's Name</strong></td>  
                                                        <td><?= $studentModel->father_name; ?></td>  
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Mother's Name</strong></td>  
                                                        <td><?= $studentModel->mother_name; ?></td>  
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Exam</strong></td>  
                                                        <td>April-May 2020</td>  
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="is__accordion">
                                            <div id="accordion">
                                                <div class="card">
                                                    <div class="card-header is__accordion__header is__accordion__header--noIcon">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> 
                                                                <span class="is__accordion__header--title">Fill below details</span>
                                                            </button>
                                                        </h5>
                                                    </div>
                                                    <div class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                                        <div class="card-body">
                                                            <div class="is__form white--bg">
                                                                <div class="row">
                                                                    <div class="col-12 col-md-4">
                                                                        <?=
                                                                                $form->field($model, 'regional_centre_code', [
                                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                                ->dropDownList($regionalCenters, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select'])
                                                                                ->label('<span class="is__form__label--title">Select Your Preference of Exam Centre</span>');
                                                                        ?>
                                                                    </div>
                                                                    <div class="col-12 col-md-4">
                                                                        <?=
                                                                                $form->field($model, 'is_nta', [
                                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                                ->dropDownList([OdeConsentForm::IS_NTA_YES => 'Yes', OdeConsentForm::IS_NTA_NO => 'No'], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select'])
                                                                                ->label('<span class="is__form__label--title">Have you applied for NEET/JEE?</span>');
                                                                        ?>
                                                                    </div>
                                                                    <div class="col-12 col-md-4">
                                                                        <?=
                                                                                $form->field($model, 'enrollment', [
                                                                                    'template' => "{label}\n {input}\n{hint}\n{error}",
                                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Enrollment No'])
                                                                                ->label('<span class="is__form__label--title">NEET/JEE Enrollment No</span>');
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <?=
                                                                                $form->field($model, 'score_sheet', [
                                                                                    'template' => "{label}\n <div class='custom-upload'><input id='scoreSheetUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span>\n{hint}\n{error}",
                                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']]
                                                                                )
                                                                                ->fileInput(['class' => 'd-none upload',])
                                                                                ->label('<span class="is__form__label--title">JEE/NEET Score Sheet</span>')
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-3">
                                                                    <div class="is__form--head">
                                                                        Choose Subjects (Please click against the checkbox for the subject you want to submit your consent for OD Exam)
                                                                    </div>
                                                                </div>
                                                                <div class="row"> 
                                                                    <div class="col-12 col-md-12">
                                                                        <div class="exam-wrapper__details--result">
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered table-striped">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th class="text-center">Subject Code</th>
                                                                                            <th class="text-center">Subject Name</th>
                                                                                            <th>ODE Consent</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php foreach ($studentExamSubjects as $studentExamSubject): ?>
                                                                                                <?php if($studentExamSubject->subjectCode->on_demand): ?>
                                                                                                    <tr>
                                                                                                        <td class="text-center"><?= Html::encode($studentExamSubject->subject_code) ?></td>
                                                                                                        <td class="text-center"><?= Html::encode(strtoupper($studentExamSubject->subjectCode->name)) ?></td>
                                                                                                        <td>
                                                                                                            <div class="form-group section__inline">
                                                                                                                <div class="checkbox pull-left">
                                                                                                                    <label>
                                                                                                                        <input class="checkbox__subject" name="OdeForm[subject][]" id="<?= 'checkBoxSubject-' . $studentExamSubject->subject_code; ?>" value="<?= $studentExamSubject->subject_code; ?>" type="checkbox" <?= $studentExamSubject->is_consent == StudentExamSubjectApril20::IS_CONSENT_YES ? 'checked' : '' ?>>
                                                                                                                        <span for="subject"></span>
                                                                                                                    </label>
                                                                                                                </div>  
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                <?php endif;?>
                                                                                        <?php endforeach; ?>
                                                                                    </tbody>
                                                                                </table>
                                                                                <div class="is__form__sub-head--optionSet">
                                                                                    <div class="checkbox pull-left field-RememberMe">
                                                                                        <label>
                                                                                            <input id="declaration" name="OdeForm[declaration]" value="1" type="checkbox">
                                                                                            <span for="RememberMe">I have read the instructions and agree to the terms and conditions mentioned here.</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>                                     
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12"> 
                                                                        <div class="is__button__container is__button__container--right">
                                                                            <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Submit</button>                                            
                                                                        </div>
                                                                    </div>
                                                                </div>
<!--                                                                <div class="page__head m-0 mb-4"> 
                                                                    <div class="page__head-detail">
                                                                        <span>
                                                                            <strong>As per the directions from Director SSS and Director Evaluation, this is to inform that: </strong>
                                                                        </span> 
                                                                    </div> 
                                                                </div> 
                                                                <div class="data--table mb-5">
                                                                    <table class="table table-bordered table-responsive"> 
                                                                        <tbody>
                                                                            <tr>
                                                                                <td><strong>1.</strong></td> 
                                                                                <td> The TMAs submitted (with Late Fee) after declaration of notification dated 10th July 2020 shall not be considered for result calculation for the public examination March/April 2020.</td>  
                                                                            </tr> 
                                                                            <tr>
                                                                                <td><strong>2.</strong></td>
                                                                                <td>The TMA submitted after issue of the notification dated 10th July 2020 shall only be reflected as TMA marks as per NIOS norms.</td>
                                                                            </tr>   
                                                                        </tbody>
                                                                    </table>
                                                                </div>-->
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
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>