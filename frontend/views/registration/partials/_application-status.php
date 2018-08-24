<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Admission Status';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-list-alt"></span><?= $this->title; ?></div>
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Admission Details</span></div>
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Status</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentData['applicationStatus']) ? $studentData['applicationStatus'] : ''; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">RC Comments</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentData['applicationRcComment']) ? $studentData['applicationRcComment'] : ''; ?></span>
                            </li>
                        </ul>    
                    </div>
                    <?php if (!empty($studentData['documentComments'])) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Document Comments</span></div>
                            <ul class="is__review-section__list">
                                <?php foreach($studentData['documentComments'] as $key => $value):?>
                                    <li>
                                        <span class="is__review-section__list--field"><?= \common\models\StudentDocument::getTypeName($key)?></span>
                                        <span class="is__review-section__list--detail"><?= $value; ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>    
                        </div>
                    <?php } ?>
                    
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Basic Details</span></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['name']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Stream</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['stream_code']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Reference No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['reference_no']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Enrollment No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['enrollment_no']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['father_name']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['mother_name']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Email</span>
                                <span class="is__review-section__list--detail">
                                 <?php
                                    if (!empty($studentModel['email'])) {
                                        $emailArr = explode('@', $studentModel['email']);
                                        $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                        echo $maskData . '@' . $emailArr[1];
                                    }
                            ?>
                            </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Mobile No</span>
                                <span class="is__review-section__list--detail">
                                    <?= !empty($studentModel['mobile_no'])?  \components\Helper::mask($studentModel['mobile_no'], 0, 7) : '' ?>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Date of Birth</span>
                                <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($studentModel['date_of_birth'])); ?> </span>
                            </li> 
                        </ul>  
                    </div>

                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Previous Qualification Details</span></div>
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Roll No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['previous_roll_number']; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Year of Passing</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['previous_year_of_passing']; ?></span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Board</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Board::getName($studentModel['previous_board']); ?></span>
                            </li>

                        </ul>    
                    </div>
                    <?php if(!empty($studentPreviousSubjects)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Previous Subject Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Subject</th>
                                                <th>TOC</th>
                                                <th>Theory Marks</th>
                                                <th>Practical Marks</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentPreviousSubjects as $key => $studentPrevSubject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $studentPrevSubject['subject_name']; ?></td>
                                                    <td><?= $studentPrevSubject['is_transfer_of_credit'] == 1 ? 'Yes' : 'No'; ?></td>
                                                    <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] ?></td>
                                                    <td><?= $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                    <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] + $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($subjects)) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Subjects</span></div>
                            <?php $i = 0 ?>
                                <ul class="is__review-section__list">
                                    <?php foreach ($subjects as $value): ?>
                                        <li class="third">
                                            <span class="is__review-section__list--field">Subject <?= ++$i ?></span>
                                            <span class="is__review-section__list--detail"><?= $value ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                        </div>
                    <?php } ?>
                    <?php if ($studentModel['stream_code'] <= 2 && !empty($studentStudyCentes)) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Study Centers</span></div>
                                <?php foreach ($studentStudyCentes as $studyCenter): ?>
                                    <ul class="is__review-section__list">
                                        <li class="single">
                                            <span class="is__review-section__list--field">Name</span>
                                            <span class="is__review-section__list--detail"><?= $studyCenter['name']; ?></span>
                                        </li>
                                        <li class="">
                                            <span class="is__review-section__list--field">Address</span>
                                            <span class="is__review-section__list--detail"><?= $studyCenter['address1'] . ', ' . $studyCenter['address2'] . ', ' . $studyCenter['address3']; ?></span>
                                        </li>
                                        <li class="">
                                            <span class="is__review-section__list--field">Preference</span>
                                            <span class="is__review-section__list--detail"><?= $studyCenter['perference']; ?></span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                        </div>
                    <?php } ?>
                    
                    <?php if ($studentModel['stream_code'] >= 3 && !empty($studentExamCentes)) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Exam Centers</span></div>
                                <?php foreach ($studentExamCentes as $examCenter): ?>
                                    <ul class="is__review-section__list">
                                        <li class="single">
                                            <span class="is__review-section__list--field">Exam Center</span>
                                            <span class="is__review-section__list--detail"><?= $examCenter['name'] ?></span>
                                        </li>
                                        <li>
                                            <span class="is__review-section__list--field">Subject</span>
                                            <span class="is__review-section__list--detail"><?= $examCenter['subject_code'] ?> - <?= $examCenter['subjectName'] ?></span>
                                        </li>
                                        <li>
                                            <span class="is__review-section__list--field">Proposed Date</span>
                                            <span class="is__review-section__list--detail"><?= date('d-M-Y', strtotime($examCenter['proposed_date'])) ?></span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                        </div>
                    <?php } ?>
                    
                    <?php if(!empty($studentTransaction)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>Transaction Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentTransaction as $key => $value): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $value['transaction_id']; ?></td>
                                                    <td><?= $value['type'] ?></td>
                                                    <td><?= $value['amount'] ?></td>
                                                    <td><?= $value['payment_mode'] ?></td>
                                                    <td><?= !empty($value['modified_on']) ? date('d-m-Y', $value['modified_on']) : '' ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>
