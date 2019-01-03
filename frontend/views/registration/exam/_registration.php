<?php

use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;

if ($type == Student::EXAM_REGISRTATION) {
    $this->title = !empty($receipt) ? 'Download Receipt' : 'Registration for March-April 2019 Examination';
}

if ($type == Student::RECHECK_REGISRTATION) {
    $this->title = 'Re-check/Re-evaluate public exam result';
}

if ($type == Student::TMA_REGISRTATION) {
    $this->title = !empty($receipt) ? 'Download TMA Receipt' : 'Apply for TMA';
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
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
                                    <div class="inner__wrapper__head text-center">
                                        <?php
                                        if ($type == Student::EXAM_REGISRTATION) {
                                            $str = !empty($receipt) ? 'Download Receipt' : 'Registration';
                                            echo $str . ' for March-April 2019 Examination';
                                        }
                                        if ($type == Student::RECHECK_REGISRTATION) {
                                            echo 'Recheck/Re-evaluate public exam result';
                                        }

                                        if ($type == Student::TMA_REGISRTATION) {
                                            echo $this->title;
                                        }
                                        ?>
                                    </div>
                                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                                    <div class="inner__wrapper__main">
                                        <div class="login__content is__form mt-5 mb-5">

                                            <h3 class="login__content-form-title">Enter Your 12 digit Enrolment No.</h3> 
                                            <?=
                                                    $form->field($model, 'enrolment_no', [
                                                        'template' => "{label}\n {input}\n {hint}\n{error}",
                                                        'options' => ['class' => 'form-group '],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Enter Enrollment No'])
                                                    ->label('<span class="is__form__label--title">Enrollment No</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>         
                                            <div class="is__button__container">
                                                <button onClick="window.location.reload()" type="reset" class="button button--right-res-full button--small button--radius blue" name="reset-button" href="">Reset</button>            
                                                <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Submit</button>        
                                            </div>
                                            <div class="form-group section__inline mt-4"> 
                                                <a href="/registration/check-admission-status">Click here to check Enrollment No</a>        </div>
                                        </div>
                                        <?php if ($type == Student::EXAM_REGISRTATION): ?>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    <span>The schedule for registration and payment of examination fee for Secondary and Senior Secondary examination to be conducted during March-April 2019 is as under:</span> 
                                                </div> 
                                            </div> 
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>
                                                        <tr>
                                                            <td align="center"><strong>Eligibility</strong></td> 
                                                            <td><strong>Fee</strong></td>  
                                                            <td><strong>Late fee</strong></td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>For fresh and unsuccessful learners of previous Examination</td>
                                                            <td>20th Nov. to 31st Dec. 2018 </td>
                                                            <td>Without Late fees</td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>For learners who have been unsuccessful in the preceding examination i.e. October 2018 Examination</td> 
                                                            <td>16th Dec. to 31st Dec. 2018</td>
                                                            <td>Without Late fees</td>
                                                        </tr> 
                                                        <tr>
                                                            <td>For all learners</td> 
                                                            <td>01st Jan. to 07th Jan. 2019</td> 
                                                            <td>with late fee of Rs. 100/- per subject</td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>For all learners</td> 
                                                            <td>08th Jan. to 15th Jan. 2019</td> 
                                                            <td>with consolidated late fee of Rs. 1500/-</td> 
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail text-center">
                                                    <span><strong>Examination Fee details</strong></span> 
                                                </div> 
                                            </div> 
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody> 
                                                        <tr>
                                                            <td><strong>Fee per Subject for Theory</strong></td> 
                                                            <td><strong>Fee per Subject for Practical</strong></td>
                                                        </tr> 
                                                        <tr>
                                                            <td>Rs. 250/-</td>
                                                            <td>Rs. 120/-</td>
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($type == Student::RECHECK_REGISRTATION): ?>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    <span><strong>Rechecking/Re-evaluation charges (per subject) for Public Examination</strong>*</span> 
                                                </div> 
                                            </div> 
                                            <div class="data--table mb-5">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Course</strong></td> 
                                                            <td><strong>Rechecking</strong></td>  
                                                            <td><strong>Re-evaluation</strong></td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>Secondary</td>
                                                            <td>300</td>
                                                            <td>Not Applicable</td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>Sr. Secondary</td> 
                                                            <td>300</td>
                                                            <td>800</td>
                                                        </tr>   
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail text-center">
                                                    <span><strong>Rechecking/Re-evaluation charges (per subject) for On Demand Examination</strong>*</span> 
                                                </div> 
                                            </div> 
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Course</strong></td> 
                                                        <td><strong>Rechecking</strong></td>  
                                                        <td><strong>Re-evaluation</strong></td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>Secondary</td>
                                                        <td>300</td>
                                                        <td>Not Applicable</td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>Sr. Secondary</td> 
                                                        <td>300</td>
                                                        <td>1000</td>
                                                    </tr>   
                                                </tbody>
                                            </table>
                                            <p style="font-size: 12px; color: #bababa;">*Rs. 50/- will be charged as online processing fee</p>
                                        <?php endif; ?>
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