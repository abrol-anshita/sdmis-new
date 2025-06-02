<?php

use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\StudentExamSubject;
use yii\helpers\Html;

$title = '';
if ($type == Student::EXAM_REGISRTATION) {
    $title = Yii::$app->params['public.exam.label'];
    if(!empty($activeExamBlock)){
        $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May ". $activeExamBlock['academicYearCode'] : "Oct-Nov ". $activeExamBlock['academicYearCode'];
    }
    
   // print_r($title);exit;
  $this->title = !empty($receipt) ? 'Download Fee Receipt' : "Exam Fee Registration for {$title}  Examination ";
   // $this->title = !empty($receipt) ? 'Download Fee Receipt' : "Exam Fee Oct/Nov 2023 (RL Cases)";
}
if ($type == Student::EXAM_REGISRTATION_FA) {
     $title = Yii::$app->params['public.exam.label'];
    if(!empty($activeExamBlock)){
        $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May ". $activeExamBlock['academicYearCode'] : "Oct-Nov ". $activeExamBlock['academicYearCode'];
    }
    
  $this->title = !empty($receipt) ? 'Download Fee Receipt' : "Formative Assessment Exam Fee Registration for {$title}  Examination ";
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

                                            <h3 class="login__content-form-title">Enter Your 12 digit Enrollment No.</h3> 
                                            <?=
                                                    $form->field($model, 'enrolment_no', [
                                                        'template' => "{label}\n {input}\n {hint}\n{error}",
                                                        'options' => ['class' => 'form-group '],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Enter Enrollment No'])
                                                    ->label('<span class="is__form__label--title">Enrollment No</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?> 
                                             <?php if ($type != Student::EXAM_REGISRTATION && $type != Student::EXAM_REGISRTATION_FA && $type!=  Student::TMA_REGISRTATION && $type != Student::PE_RECHECK_REGISRTATION && !$onDemand): ?>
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
                                        <?php if ($type == Student::EXAM_REGISRTATION_FA): ?>
                                        <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    <span>Eligibility and important points:</span></br></br>
                                                    <ul class="list__card">
                                                        <li class="news-item">1. Formative Assessment is applicable only for the leaners of Stream 1.</li>
                                                        <!-- <li class="news-item">2. The fee per subject having practical component shall be submitted only by the learners of Stream 1 if the leaner was not able to appear in the 5 mandatory PCP for getting the Formative Assessment (FA) marks.</li> -->
                                                        <li class="news-item">2. Students registered for Stream 1 Block 1 of 2023 and prior (not prior to Stream 1 Block 2 of 2019) whose FA is not awarded are eligible to submit FA exam fee.</li>
                                                        <li class="news-item">3. The Formative Assessment (FA) is applicable only in the practical subjects opted by the learner to study in NIOS.</li>
                                                        <li class="news-item">4. The learner shall pay the exam fee for FA only if they have not been awarded the FA marks. Improvement in FA marks is not allowed hence if the FA marks are already awarded, the learner will not be awarded the FA marks again.</li>
                                                    </ul>
                                                </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($type == Student::EXAM_REGISRTATION): ?>
                                        
                                           <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    <span>The next Public Examination of NIOS for Secondary and Senior Secondary courses is scheduled to be
conducted during October-November 2025. The schedule for registration and payment of examination fee
for Secondary and Senior Secondary courses of this examination is as under:</span> 
                                                </div> 
                                            </div>
                                            <div class="data--table" style="padding-left: 4%;">
                                           <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/exam_fee_instructions_english_oct_nov_2025.jpeg" class="img-fluid">
                                            </div>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    

<span>The learners of Senior Secondary Course must ensure a compulsory gap of two years from the block/session and year of passing the Secondary examination for the purpose of obtaining passing certificate. If the learner does not have the requisite gap of two years, he/she shall register only in a maximum of four subjects (including the subjects already passed) for the forthcoming October–November 2025 examinations. The learners may therefore carefully select the subject(s) accordingly to appear in the examinations. The requisite examination fee is to be paid only through online mode by visiting the NIOS website: sdmis.nios.ac.in</span> 
                                                </div> 
                                            </div> 
<!--                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>  
                                                        <tr>
                                                            <td>(1)</td> 
                                                            <td>For learners enrolled in stream-1, Block-1 
for April 2023 and unsuccessful eligible learners of previous examinations  </td> 
                                                            <td>Without late fee </td> 
                                                            <td><strong>1st Dec, 2022 to 10th Jan, 2023.</strong></td>  
                                                        </tr>
                                                         <tr>
                                                            <td>(2)</td> 
                                                            <td>For learners registered/appeared in Oct/Nov 2022 examination </td> 
                                                            <td>Without late fee </td> 
                                                            <td><strong>26th Dec, 2022 to 10th Jan, 2023.</strong></td>  
                                                        </tr>
                                                        <tr>
                                                            <td>(3)</td> 
                                                            <td>For all learners</td> 
                                                            <td>With late fee Rs. 100/- per subject</td> 
                                                            <td><strong>11th Jan, 2023 to 17th Jan, 2023.</strong></td>  
                                                        </tr>
                                                        <tr>
                                                            <td>(4)</td> 
                                                            <td>For all learners</td> 
                                                            <td>With consolidated late fee Rs. 1500/-</td> 
                                                            <td><strong>18th Jan, 2023 to 25th, Jan 2023.</strong></td>  
                                                        </tr> 
                                                    </tbody>
                                                </table>-->
                                             
<!--                                            <div class="data--table">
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
                                            </div> -->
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
                                                            <td>400</td>
                                                            <td>1000</td> 
                                                        </tr> 
                                                        <tr>
                                                            <td>Sr. Secondary</td> 
                                                            <td>400</td>
                                                            <td>1000</td>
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
                                                        <td>400</td>
                                                        <td>1200</td> 
                                                    </tr> 
                                                    <tr>
                                                        <td>Sr. Secondary</td> 
                                                        <td>400</td>
                                                        <td>1200</td>
                                                    </tr>   
                                                </tbody>
                                            </table>
                                            <p style="font-size: 12px; color: #bababa;">*Rs. 50/- will be charged as online processing fee</p>
                                        <?php endif; ?>
                                            
                                        <?php if ($type == Student::TMA_REGISRTATION): ?>
                                            <div class="data--table mb-5">
                                                <table class="table table-bordered table-responsive"> 
                                                    <tbody>
<!--                                                        <tr>
                                                            <td><strong>1.</strong></td> 
                                                            <td> The Senior Secondary and Secondary learners who have not submitted the TMA for any reason but they have already submitted the examination fee for Oct/Nov 2021 public Examination are only being allowed to submit their Original TMAs at their respective Regional Centre along with the payment receipt of TMA late fee which is to be paid online only through their dashboard on the student portal 
(<a href = 'https://sdmis.nios.ac.in'>https://sdmis.nios.ac.in</a>) </td>  
                                                        </tr> 
                                                        <tr>
                                                            <td><strong>2.</strong></td>
                                                            <td>The last date for submission of TMAs along with the TMA late fee at respective Regional Centre is 28th Sept, 2021 </td>
                                                        </tr>  -->
                                                        <tr>
                                                                                <td><strong>1.</strong></td>
                                                                                <td>TMA late fee is Rs 1500/- per subject. Rs. 50/- will be charged for each transaction </td>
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