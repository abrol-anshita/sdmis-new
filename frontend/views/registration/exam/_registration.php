<?php

use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\StudentExamSubject;

$title = '';
if ($type == Student::EXAM_REGISRTATION) {
    if(!empty($activeExamBlock)){
        $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May ". $activeExamBlock['academicYearCode'] : "Oct-Nov ". $activeExamBlock['academicYearCode'];
    }
    $title = Yii::$app->params['public.exam.label'];
    $this->title = !empty($receipt) ? 'Download Fee Receipt' : "Registration for {$title}  Examination ";
}

if ($type == Student::PE_RECHECK_REGISRTATION) {
    $this->title = 'Re-check/Re-evaluate result';
}

if(!empty($onDemand) && $onDemand == true){
    $this->title = 'Re-check/Re-evaluate On-demand exam result';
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
                                        <?= $this->title;?>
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
                                             <?php if ($type == Student::EXAM_REGISRTATION): ?>
                                            <?= 
                                                $form->field($model, 'academic_year', [
                                                    'template' => "{label}\n {input}\n {hint}\n{error}",
                                                    'options' => ['class' => 'form-group '],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(StudentExamSubject::getAcademicYearArr())
                                                ->label('<span class="is__form__label--title">Academic Year</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');  
                                            ?>
                                            <?= 
                                                $form->field($model, 'block_code', [
                                                    'template' => "{label}\n {input}\n {hint}\n{error}",
                                                    'options' => ['class' => 'form-group '],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(StudentExamSubject::getExamMonthArr())
                                                ->label('<span class="is__form__label--title">Block</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');  
                                            ?>
                                            <?php endif; ?>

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
                                                    <span>The schedule for registration and payment of examination fee for Secondary and Senior Secondary examination to be conducted during <?= $title; ?> is as under:</span> 
                                                </div> 
                                            </div> 
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>  
                                                        <tr>
                                                            <td>(1)</td> 
                                                            <td>For all learners </td> 
                                                            <td>Without late fee </td> 
                                                            <td><strong>01st March 2021 to 31st March 2021.</strong></td>  
                                                        </tr>
                                                        <tr>
                                                            <td>(2)</td> 
                                                            <td>For all learners</td> 
                                                            <td>With late fee Rs. 100/- per subject</td> 
                                                            <td><strong>01st April 2021 to 07th April 2021.</strong></td>  
                                                        </tr>
                                                        <tr>
                                                            <td>(3)</td> 
                                                            <td>For all learners</td> 
                                                            <td>With consolidate late fee Rs. 1500/-</td> 
                                                            <td><strong>08th April 2021 to 13th April 2021.</strong></td>  
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                            </div> 
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>  
                                                        <tr>
                                                            <td>(1)</td> 
                                                            <td>Examination Fee </td> 
                                                            <td>Rs. 250/- per subject (Theory) </td> 
                                                        </tr>
                                                        <tr>
                                                            <td>(2)</td> 
                                                            <td>Additional fee for Practicals in subjects having both theory and practicals</td> 
                                                            <td>Rs. 120/- per subject</td>  
                                                        </tr> 
                                                        <tr>
                                                            <td>(3)</td> 
                                                            <td>Note: </td> 
                                                            <td>Additional Rs. 50/- will be charged for each transaction</td>  
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                            </div> 
                                        <?php endif; ?>
                                        <?php if ($type == Student::RECHECK_REGISRTATION || $type == Student::PE_RECHECK_REGISRTATION): ?>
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
                                            
                                        <?php if ($type == Student::TMA_REGISRTATION): ?>
                                            <div class="page__head m-0 mb-4"> 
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
                                                            <td> The result of Secondary Examination June 2021 shall be compiled and declared soon on the
basis of assessment criteria to enable learners for vertical mobility. </td>  
                                                        </tr> 
                                                        <tr>
                                                            <td><strong>2.</strong></td>
                                                            <td>The learners who have not yet submitted their Tutor Marked Assignment (TMAs) may submit
their original TMAs at their respective Regional Centre only along with the payment receipt of
TMA late fee which is to be paid online only through their dashboard on the Student Portal
(<a href = 'https://sdmis.nios.ac.in'>https://sdmis.nios.ac.in</a>). </td>
                                                        </tr>  
                                                         <tr>
                                                            <td><strong>1.</strong></td> 
                                                            <td> The last date for submission of TMAs along with the TMA late fee is 31st May 2021. </td>  
                                                        </tr> 
                                                         <tr>
                                                            <td><strong>1.</strong></td> 
                                                            <td> TMA(s) of learners submitted till 31st May 2021 will only be accepted for assessment criteria
and result computation of learners who have registered for June 2021 Public examinations at
the Secondary level. 
 </td>  
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                            </div>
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