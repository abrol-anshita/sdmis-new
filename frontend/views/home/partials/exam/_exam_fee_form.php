<?php

use yii\bootstrap\ActiveForm;
use common\models\Stream;
use common\models\BlockDate;

$this->title = 'Exam Fee Submission';
$this->registerJs('ExamFeeController.selectSubject();');

$title = '';
$activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
if(!empty($activeExamBlock)){
    $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May Examination ". $activeExamBlock['academicYearCode'] : "Oct-Nov Examination ". $activeExamBlock['academicYearCode'];
    //$title = Yii::$app->params['public.exam.label'];
}
if($isFaExam){
    $fa = 'FA';
}else{
    $fa = '';
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'ExamSubjectForm',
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
                                    <div class="inner__wrapper__head text-center"><?= $fa ?> Exam Fee Submission <?= $title;?></div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4">
                                            <div class="page__head-detail">
                                                <span>Enrollment No: <strong><?= !empty($studentModel->enrollment_no) ? $studentModel->enrollment_no : '' ?></strong></span>
                                            </div>
                                            <?php if (isset($studentModel->abc_apar_id) && !empty($studentModel->abc_apar_id)): ?>
                                                <div class="page__head-detail">
                                                    <span style="float:right">ABC/APAAR ID: <strong><?= !empty($studentModel->abc_apar_id) ? $studentModel->abc_apar_id : '' ?></strong></span> 
                                                </div>
                                            <?php else: ?>
                                                <div class="page__head-detail">
                                                    <span style="float:right"><a id="state-reset" class="button button--right-res-full button--small button--radius blue" name="button" href="<?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>">Create ABC/APAAR ID</a></span> 
                                                </div>
                                            <?php endif; ?>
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
                                                        <td><strong>Xth Passing Year</strong></td>  
                                                        <td><?= $studentModel->x_passing_year; ?></td>  
                                                    </tr>
                                                    <?php if(!empty($studentModel->x_passing_month)): ?>
                                                        <tr>
                                                            <td><strong>Xth Passing Month</strong></td>  
                                                            <td><?= $studentModel->x_passing_month == \common\models\Student::X_PASSING_MONTH_APRIL ? 'April' : 'October'; ?></td>  
                                                        </tr>
                                                    <?php endif;?>
                                                    <?php if(!empty($paidSubjects)): ?>
                                                        <tr>
                                                            <td><strong><?= $fa ?> Exam Fees Paid Subjects</strong></td>  
                                                            <td>
                                                                <?php foreach ($paidSubjects as $paidSubject): ?>
                                                                    <?= $paidSubject. "<br>" ?>
                                                                <?php endforeach; ?>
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
                                                                        Choose Subjects (Please click against the checkbox for the subject you want to appear)
                                                                    </div>
                                                                </div>
                                                                <div class="row"> 
                                                                    <div class="col-12 col-md-12"> 
                                                                        <ul class="multi__select">
                                                                            <?php foreach ($studentSubjects as $key => $studentSubject): ?>
                                                                                <li class="multi__select--item">
                                                                                    <div class="form-group section__inline">
                                                                                        <div class="checkbox pull-left">
                                                                                            <label>
                                                                                                <?php if(!empty($existingLearnerSubjects)): ?>
                                                                                                    <?php if((empty($existingLearnerSubjects[$key]) || $existingLearnerSubjects[$key] != 'S') && $existingLearnerSubjects[$key] != 'BA'): ?>
                                                                                                        <input class="checkbox__subject" id="<?= 'checkBoxSubject-' . $key; ?>" value="<?= $key; ?>" type="checkbox" <?= in_array($key, $examSubjects) ? 'checked' : '' ?>>
                                                                                                    <?php endif;?>
                                                                                                <?php else: ?>
                                                                                                    <input class="checkbox__subject" id="<?= 'checkBoxSubject-' . $key; ?>" value="<?= $key; ?>" type="checkbox" <?= in_array($key, $examSubjects) ? 'checked' : '' ?>>
                                                                                                <?php endif; ?>
                                                                                                    <span for="subject"><?= array_key_exists($key, $studentSubjectsResult) ? $studentSubject.' (Passed)' : $studentSubject ?></span>
                                                                                            </label>
                                                                                        </div>  
                                                                                    </div>
                                                                                    <?=
                                                                                    $form->field($model, 'subject[]')->hiddenInput([
                                                                                        'id' => 'subject' . $key,
                                                                                        'class' => 'form-control subject-field',
                                                                                        'value' => in_array($key, $examSubjects) ? $key : ''
                                                                                    ])->label(false);
                                                                                    ?>
                                                                                </li>
                                                                            <?php endforeach; ?>
                                                                        </ul>                                     
                                                                    </div>
                                                                </div>

                                                                                                                <div class="page__head-detail">
                                                    <span>Dear Learners of Senior Secondary Course (Class 12th),</span></br></br>                                                            
                                                    <span>Kindly note that there should be minimum two year gap between passing 10th and passing 12th class hence, it is the responsibility of the learners (who have passed class 10th after April 2023(Oct 2023, April 2024 or Oct 2024) and are registered to appear in class 12th) to submit the exam fee for not more than 4 subjects for the public exams for Senior Secondary courses to be held in April-May 2025 session. Result of the learners who submit the fee for more then 4 subjects will not be declared if the mandatory gap of two years as mentioned above is not completed. For details, you may refer the Prospectus available on the website.</span> 
                                                </div> 
                                            </div> 
                                                                <div class="row">
                                                                    <div class="col-12"> 
                                                                        <div class="is__button__container is__button__container--right">
                                                                            <a id="state-reset" class="button button--right-res-full button--small button--radius blue" name="button" href="javascript:;">Reset</a>                                                
                                                                            <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Submit</button>                                            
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