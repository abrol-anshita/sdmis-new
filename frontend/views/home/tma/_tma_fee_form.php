<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;

$this->title = 'Apply for TMA';
$this->registerJs('ExamFeeController.selectSubject();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'recheckSubjectForm',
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
                                                    <?php if (!empty($tmaSubjects)): ?>
                                                        <tr>
                                                            <td><strong>Selected TMA Subjects</strong></td>  
                                                            <td>
                                                                <?php
                                                                foreach ($tmaSubjects as $subject) {
                                                                    echo common\models\Subject::getName($subject) . "-" . $subject . "<br/> ";
                                                                }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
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
                                                                <div class="row mt-3">
                                                                    <div class="is__form--head">
                                                                        Choose Subjects (Please click against the checkbox for the subject you want to apply for TMA)
                                                                    </div>
                                                                </div>
                                                                <div class="row"> 
                                                                    <div class="col-12 col-md-12"> 
                                                                        <div class="exam-wrapper__details--result">
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered table-striped">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>Subject Code</th>
                                                                                            <th>Subject Name</th>
                                                                                            <!--<th>TMA Marks</th>-->
                                                                                            <th>TMA</th>

                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php foreach ($studentSubjects as $studentSubject): ?>
                                                                                            <?php if (!in_array($studentSubject['subject_code'], $tmaSubjects)): ?>
                                                                                                <tr>
                                                                                                    <td><?= Html::encode($studentSubject['subject_code']) ?></td>
                                                                                                    <td><?= Html::encode(strtoupper($studentSubject['name'])) ?></td>
                                                                                                    <!--<td><?php //echo Html::encode(strtoupper($studentSubject['tma_marks']))     ?></td>-->
                                                                                                    <td>
                                                                                                        <?php if (empty($studentSubject['tma_marks'])): ?>
                                                                                                            <div class="form-group section__inline">
                                                                                                                <div class="checkbox pull-left">
                                                                                                                    <label>
                                                                                                                        <input class="checkbox__subject" name="TmaFeeForm[subject][]" id="<?= 'checkBoxSubject-' . $studentSubject['subject_code']; ?>" value="<?= $studentSubject['subject_code']; ?>" type="checkbox" <?= in_array($studentSubject['subject_code'], $tmaSubjects) ? 'checked' : '' ?>>
                                                                                                                        <span for="subject"></span>
                                                                                                                    </label>
                                                                                                                </div>  
                                                                                                            </div>
                                                                                                        <?php endif; ?>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            <?php endif; ?>
                                                                                        <?php endforeach; ?>
                                                                                    </tbody>
                                                                                </table>
                                                                                <div class="is__form__sub-head--optionSet">
                                                                                    <div class="checkbox pull-left field-RememberMe">
                                                                                        <label>
                                                                                            <input id="declaration" name="TmaFeeForm[declaration]" value="1" type="checkbox">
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
                                                                <div class="page__head m-0 mb-4"> 
                                                                    <div class="page__head-detail">
                                                                        <span>
                                                                            <strong>As per the notification no 31/2021 dated 26th May 2021:  </strong>
                                                                        </span> 
                                                                    </div> 
                                                                </div> 
                                                                <div class="data--table mb-5">
                                                                    <table class="table table-bordered table-responsive"> 
                                                                        <tbody>
                                                                            <tr>
                                                                                <td><strong>1.</strong></td> 
                                                                                <td> The result of Secondary Examination June 2021 shall be compiled and declared soon on the
basis of assessment criteria to enable learners for vertical mobility.</td>  
                                                                            </tr> 
                                                                            <tr>
                                                                                <td><strong>2.</strong></td>
                                                                                <td>The learners who have not yet submitted their Tutor Marked Assignment (TMAs) may submit
their original TMAs at their respective Regional Centre only along with the payment receipt of
TMA late fee which is to be paid online only through their dashboard on the Student Portal
(<a href = 'https://sdmis.nios.ac.in'>https://sdmis.nios.ac.in</a>).</td>
                                                                            </tr> 
                                                                                                                                                        <tr>
                                                                                <td><strong>3.</strong></td> 
                                                                                <td> The last date for submission of TMAs along with the TMA late fee is 31st May 2021.</td>  
                                                                            </tr> 
                                                                            <tr>
                                                                                <td><strong>4.</strong></td>
                                                                                <td> TMA(s) of learners submitted till 31st May 2021 will only be accepted for assessment criteria
and result computation of learners who have registered for June 2021 Public examinations at
the Secondary level.</td>
                                                                            </tr> 
                                                                        </tbody>
                                                                    </table>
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