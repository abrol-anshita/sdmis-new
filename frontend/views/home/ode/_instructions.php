<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use common\models\StudentExamSubjectApril20;

$this->title = 'Instructions for Consent of On Demand Exam (Theory)';
$this->registerJs('ExamFeeController.selectSubject();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ODEConsentForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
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
                                        <div class="is__accordion">
                                            <div id="accordion">
                                                <div class="card">
                                                    <div class="card-header is__accordion__header is__accordion__header--noIcon">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> 
                                                                <span class="is__accordion__header--title">Read the instructions carefully.</span>
                                                            </button>
                                                        </h5>
                                                    </div>
                                                    <div class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                                        <div class="card-body">
                                                            <div class="is__form white--bg">
                                                                <div class="data--table mb-5">
                                                                    <table class="table table-bordered table-responsive"> 
                                                                        <tbody>
                                                                            <tr>
                                                                                <td><strong>1.</strong></td> 
                                                                                <td> 
                                                                                    Public exams for Secondary and Sr. Secondary courses were to be 
                                                                                    held in March/April 2020 but were cancelled due to COVID-19. 
                                                                                    Result for the examinees was computed based on the Alternative 
                                                                                    Assessment Scheme.
                                                                                </td>  
                                                                            </tr> 
                                                                            <tr>
                                                                                <td><strong>2.</strong></td>
                                                                                <td>Further, in order to provide opportunity to the learners who were 
                                                                                    registered to appear in the above said public exam and wish to 
                                                                                    appear in the On-Demand Exams to improve their performance, 
                                                                                    NIOS plans to open the On Demand Examination in a restricted 
                                                                                    manner due to corona virus pandemic. After thorough deliberations,
                                                                                    it has been decided to open the link for learners to register 
                                                                                    their option for improvement of performance by way of On Demand 
                                                                                    Examination at NIOS Regional centres and Headquarter only. 
                                                                                    The portal will open from 01st Sept. 2020 to 10th Sept. 2020 for 
                                                                                    learners to log in and register their consent.   
                                                                                    This option shall be available to only those learners who 
                                                                                    registered for March/April 2020 Public examinations. 
                                                                                    It may also be noted that the examination of only theory part of the subject shall be conducted as of now; and practical shall not be conducted in view of non-opening of schools.</td>
                                                                            </tr>   
                                                                            <tr>
                                                                                <td><strong>3.</strong></td>
                                                                                <td>
                                                                                    Learners opting for improvement examination through this special On Demand Examination shall in due course be 
                                                                                    given the option to choose the exam centre, exam dates and pay the requisite exam fee wherever applicable. 
                                                                                </td>
                                                                            </tr>   
                                                                            <tr>
                                                                                <td><strong>4.</strong></td>
                                                                                <td>
                                                                                    The learners intending to improve may register their consent online through their dashboard after logging on to 
                                                                                    NIOS student portal. 
                                                                                </td>
                                                                            </tr>   
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12"> 
                                                                        <div class="is__button__container is__button__container--right">
                                                                            <a href="<?= \yii\helpers\Url::toRoute(['home/ode-consent'])?>" class="button button--right-res-full button--small button--radius blue">Select Subjects</a>                                            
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
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>