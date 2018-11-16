<?php

use yii\helpers\Url;

$this->title = 'Exam Fee Details';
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
                                    <div class="inner__wrapper__head text-center">Exam Fees Details for April-2019</div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4"> 
                                            <div class="page__head-applied">
                                                <span>Following are the Exam Fees details.</span> 
                                            </div> 
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody> 
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Enrollment No</strong></td>  
                                                        <td style="width: 70%;"><?= !empty($studentModel->enrollment_no) ? $studentModel->enrollment_no : '' ?></td>  
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Name</strong></td>  
                                                        <td><?= $studentModel->name; ?></td>  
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
                                                        <td colspan="2"><strong>The Subjects for which you have applied for Examination are. </strong></td>   
                                                    </tr> 
                                                    <tr>
                                                        <td colspan="2">
                                                            <?php if (!empty($examSubjects)): ?>
                                                                <?php foreach ($examSubjects as $subject): ?>
                                                                    <?= $subject['subjectName'].' (' .$subject['subject_code'] . ')' . "<br>" ?>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </td>   
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Total Exam Fees</strong></td>  
                                                        <td><?= $fee['totalFees']; ?></td>  
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="col-12"> 
                                                <div class="is__button__container is__button__container--right">
                                                    <a id="edit-subject" class="button button--right-res-full button--small button--radius blue" name="button" href="<?= Url::toRoute(['/home/pay-exam-fee']) ?>"><span class="fa fa-pencil mr-1"></span>Update</a>
                                                    <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Make Payment</button>                                            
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