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
                                    <div class="inner__wrapper__head text-center">
                                        Registration of Option to appear for On-Demand Examination 
                                            for learners of March/April 2020 Examinations 
                                    </div>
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
                                                                    <div>
                                                                        <p>
                                                                            In compliance with the Notification 19 of 2020 dated 10.07.2020, and Circular dated 31.8.2020, the learners may submit consent to appear in On Demand Examination for improvement of performance.
                                                                        </p>
                                                                    </div>
                                                                    <table class="table table-bordered table-responsive"> 
                                                                        <tbody>
                                                                            <tr>
                                                                                <td><strong>1.</strong></td> 
                                                                                <td> 
                                                                                    1.	The last date to register the consent is 10.09.2020.
                                                                                </td>  
                                                                            </tr> 
                                                                            <tr>
                                                                                <td><strong>2.</strong></td>
                                                                                <td>2.	The marks obtained in this examination shall however be taken as final.</td>
                                                                            </tr>   
                                                                            <tr>
                                                                                <td><strong>3.</strong></td>
                                                                                <td>
                                                                                    3.	Since, the schools are yet to open, only the theory part of the examination shall be conducted. 
                                                                                </td>
                                                                            </tr>   
                                                                            <tr>
                                                                                <td><strong>4.</strong></td>
                                                                                <td>
                                                                                    4.	The theory examination shall therefore be held at NIOS Headquarter and Regional Centres only. The learner may opt for any of the available  examination centre to appear for examination.  
                                                                                </td>
                                                                            </tr>   
                                                                            <tr>
                                                                                <td><strong>4.</strong></td>
                                                                                <td>
                                                                                    5.	This is the responsibility of the learner to register his/her consent and no further extension shall be entertained.
                                                                                </td>
                                                                            </tr>   
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="row">
                                                                    <?php if($isConsent): ?>
                                                                        <div class="flash--message">
                                                                                <div class="alert alert-success alert-dismissible in" role="alert" style="width: 94%;margin-left: 35px;">
                                                                                <p style="margin-bottom:0px;"><i class="fa fa-envelope-o" aria-hidden="true"></i> Your consent has already been saved. Please click on "Select Subjects" to edit your consent.</p>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif;?>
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