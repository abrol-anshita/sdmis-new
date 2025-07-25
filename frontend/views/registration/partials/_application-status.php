<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Transaction;
use common\models\StudentSubject;
use common\models\StudentExamSubject;
use common\models\caching\ModelCache;
use common\models\StudentFee;
use common\models\Stream;

$this->title = 'Admission Status';
$eserviceList = \common\models\Eservice::getList();
$studentExamFee = StudentFee::getStudentExamFee($studentModel['id']);
$activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
if(isset($activeExamBlock) && !empty($activeExamBlock)){
    $examSubjects = StudentExamSubject::findByStudentId($studentModel['id'], [
        'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
        'resultCount' => ModelCache::RETURN_ALL,
        'joinWithSubject' => 'innerJoin',
        'orderBy' => ['subject.code' => SORT_ASC],
        'academicYearCode' => $activeExamBlock['academicYearCode'],
        'blockCode' => $activeExamBlock['blockCode']
    ]);
}

$examSubjectsArchive = common\models\StudentExamSubjectArchieve::findByStudentId($studentModel['id'], [
    'selectCols' => ['student_exam_subject_archieve.*', 'subject.name as subjectName'],
    'resultCount' => ModelCache::RETURN_ALL,
    'joinWithSubject' => 'innerJoin',
    'orderBy' => ['subject.code' => SORT_ASC]
]);

if(!isset($studentProfileModel)){
    $studentProfileModel = \common\models\StudentProfile::findByStudentId($studentModel['id']);
}
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-list-alt"></span><?= $this->title; ?></div>
                <div class="is__review-container">
                    <div class="is__button__container">
                        <?= Html::a('Back', Yii::$app->homeUrl, ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Admission Details</span></div>
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Course</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Course::getNameByCode($studentModel['course_code']) ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Stream</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['stream_code'] ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Reference No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['reference_no'] ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Enrollment No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['enrollment_no'] ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Admission Status</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentData['applicationStatus']) ? $studentData['applicationStatus'] : '';?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Academic Year</span>
                                <span class="is__review-section__list--detail"><?= $studentModel['academic_year_code'] ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Alloted Study Centre</span>
                                <span class="is__review-section__list--detail"><?= $studentData['studyCentre'] ?></span>
                            </li>
                        </ul>    
                    </div>
                    <?php if (!empty($studentData['comments'])) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">RC Comments</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Comment</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php //print_r($studentData['comments']) ; exit;?>
                                            <?php $i = 0; foreach($studentData['comments'] as $key => $value): ?>
                                                <?php
                                                    $class = '';
//                                                    if($value['type'] == 'DOC_REQUIRED'){
//                                                        $class = 'bg__red';
//                                                    }elseif($value['type'] == 'CONFIRM'){
//                                                        $class = 'bg__green';
//                                                    }elseif($value['type'] == 'PROVISIONAL_CONFIRM'){
//                                                        $class = 'bg__green';
//                                                    }elseif($value['type'] == 'REJECT'){
//                                                        $class = 'bg__red';
//                                                    }elseif($value['type'] == 'SHORT_FEE'){
//                                                        $class = 'bg__orange';
//                                                    }
                                                    $eservice = '';
                                                    if(!empty($value['student_eservice_id'])){
                                                        $eservice = common\models\StudentEservice::findById($value['student_eservice_id']);
                                                    }
                                                ?>
                                                <tr>
                                                    <td class="<?= $class ?>"><?= ++$key; ?></td>
                                                    <td class="<?= $class ?>"><?= !empty($eservice) ? $eserviceList[$eservice['eservice_id']]. "-":'' ; ?> <?= !empty($value['message']) ? $value['message']: $value['type'] ; ?></td>
                                                    <td class="<?= $class ?>"><?= date('d-m-Y', $value['created_on']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Basic Details</span></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel['name']); ?></span>
                            </li>
<!--                            <li>
                                <span class="is__review-section__list--field">Date of Birth</span>
                                <span class="is__review-section__list--detail"><?php //echo date('d-m-Y', strtotime($studentModel['date_of_birth'])); ?> </span>
                            </li>-->
                            <li>
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel['father_name']); ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel['mother_name']); ?></span>
                            </li>
<!--                            <li>
                                <span class="is__review-section__list--field">Email</span>
                                <span class="is__review-section__list--detail">
                                    <?php if($studentModel['course_code'] == \common\models\Course::SENIOR_SECONDARY 
                                            && !empty($studentModel['parent_child_id'])): ?>
                                            <?php $email = $studentModel['alternate_email']; ?>
                                    <?php else: ?>
                                        <?php $email = $studentModel['email']; ?>
                                    <?php endif;?>
                                    <?php
                                       if (!empty($email)) {
                                           $emailArr = explode('@', $email);
                                           $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                           echo $maskData . '@' . $emailArr[1];
                                       }
                                    ?>
                                </span>
                            </li> -->
<!--                            <li>
                                <span class="is__review-section__list--field">Mobile No</span>
                                <span class="is__review-section__list--detail">
                                    <?php if($studentModel['course_code'] == \common\models\Course::SENIOR_SECONDARY 
                                            && !empty($studentModel['parent_child_id'])): ?>
                                            <?php $mobile = $studentModel['alternate_mobile']; ?>
                                    <?php else: ?>
                                        <?php $mobile = \components\Helper::mask($studentModel['mobile_no'], 0, 7); ?>
                                    <?php endif;?>
                                    
                                    <?= !empty($mobile)?  \components\Helper::mask($mobile, 0, 7) : '' ?>
                                </span>
                            </li> -->
                            <li>
                                <span class="is__review-section__list--field">Gender</span>
                                <span class="is__review-section__list--detail">
                                    <?= ucfirst($studentModel['gender']) ?>
                                </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Social Category</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentModel['social_class_id']); ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Previous Qualification</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentModel['previous_qualification_id']); ?> </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Previous Qualification Status</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentModel['previous_qualification_status']) ? 'Passed' : 'Failed/Compartment' ; ?> </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Medium of Study</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Medium::getName($studentModel['medium_code']); ?> </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Book Status</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentProfileModel['is_books_sent']) ? 'Sent' : 'Not Sent'; ?> </span>
                            </li> 
                            <li>
                                <span class="is__review-section__list--field">Book Tracking No.</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentProfileModel['tracking_no']) ? $studentProfileModel['tracking_no'] : ''; ?> </span>
                            </li> 
                        </ul>  
                    </div>
                    <?php if ($studentModel['course_code'] == \common\models\Course::SENIOR_SECONDARY) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Xth Board Exam Details</span></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Year of Passing</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel['x_passing_year']; ?></span>
                                </li>
                                <?php if(!empty($studentModel['x_passing_month'])): ?>
                                    <li>
                                        <span class="is__review-section__list--field">Month of Passing</span>
                                        <span class="is__review-section__list--detail"><?= $studentModel['x_passing_month'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October'; ?></span>
                                    </li>
                                <?php endif;?>
                                <li>
                                    <span class="is__review-section__list--field">Roll Number</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel['x_roll_number']; ?></span>
                                </li> 
                                <li>
                                    <span class="is__review-section__list--field">Board</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\Board::getName($studentModel['x_board']); ?></span>
                                </li>

                            </ul>    
                        </div>
                    <?php } ?>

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
                                <span class="is__review-section__list--detail"><?= isset($studentModel['previous_board']) ? \common\models\Board::getName($studentModel['previous_board']) : NULL; ?></span>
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
                                                <th class="text-right">Theory Marks</th>
                                                <th class="text-right">Practical Marks</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentPreviousSubjects as $key => $studentPrevSubject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $studentPrevSubject['subject_name']; ?></td>
                                                    <td><?= $studentPrevSubject['is_transfer_of_credit'] == 1 ? 'Yes' : 'No'; ?></td>
                                                    <td class="text-right"><?= $studentPrevSubject['transfer_of_credit_thory_mark'] ?></td>
                                                    <td class="text-right"><?= $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                    <td class="text-right"><?= ($studentPrevSubject['transfer_of_credit_thory_mark'] + $studentPrevSubject['transfer_of_credit_practical_mark']).'.00' ?></td>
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
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <?php if($studentModel['stream_code'] == Stream::STREAM_1CODE): ?>
                                    <div class="adm-c-sectionHeader design4">
                                    <div class="adm-c-sectionHeader__container">
                                        <div class="adm-c-sectionHeader__label">
                                        <div class="adm-c-sectionHeader__label__title fs14__medium" style="color: #d31515;">Remark: TMA carries 20% weightage of Maximum Theory marks for each Academic subject. TMA marks are proportionately reflected in the marksheet based on the formula (20% weightage of Maximum Theory marks). Kindly see the prospectus for details. </div>
                                        </div>
                                    </div>
                                    </div>
                                    <?php endif; ?>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Subject</th>
                                                <th>Result Status</th>
                                                <?php if($studentModel['stream_code'] == Stream::STREAM_1CODE): ?>
                                                <th>Applied For TMA</th>
                                                <th>Tma Submission Status</th>
                                                <th>Allocation Status</th>
                                                <th>Evaluation Status</th>
                                                <th>TMA Marks</th>
                                                <!-- <th>Weightage Marks</th> -->
                                                <th>View Tma</th>
                                                <th>TMA Upload Date</th>
                                                  <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($subjects as $key => $subject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $subject['subject_code']."-".$subject['name']; ?></td>
                                                    <td><?= $subject['result'] == StudentSubject::IS_RESULT_PASS ? 'Passed' : '';?></td>
                                                    <?php if($studentModel['stream_code'] == Stream::STREAM_1CODE): ?>
                                                    <td><?= $subject['is_tma'] == StudentSubject::IS_TMA_YES? 'Yes' : '' ?></td>
                                                    
                                                    <td>
                                                        <?= $subject['result'] != StudentSubject::IS_RESULT_PASS &&  $subject['is_vocational'] != common\models\Subject::IS_VOCATIONAL_YES && !empty(StudentSubject::getTmsStatus()[$subject['tma_received']]) ? 
                                                            StudentSubject::getTmsStatus()[$subject['tma_received']] : 'Not Applicable';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        
                                                        $status = ($subject['tma_allocation_status'] == common\models\StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED) ? 'Tma Allocated' : 'Tma Allocation Pending';
                                                        if($subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                                            echo $status;
                                                        }else{
                                                            echo '-';
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        
                                                        $status = ($subject['tma_evaluation_status'] == common\models\StudentSubject::TMA_EVALUATION_STATUS_COMPLETED) ? 'Tma Evaluated' : 'Evaluation in Progress';
                                                        if($subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                                            echo $status;
                                                        }else{
                                                            echo '-';
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        
                                                        echo !empty($subject['tma_marks']) ? $subject['tma_marks'] :'-';  ?>
                                                    </td>
                                                    <!-- <td>
                                                        </?php 
                                                        
                                                        echo !empty($subject['tma_weightage_marks']) ? round($subject['tma_weightage_marks'], 1) :'-';  ?>
                                                    </td> -->
                                                    <td>
                                                    <?php
                                                        $urlTma = Html::a('<i class="fa fa-eye"></i>', yii\helpers\Url::toRoute(['/home/tma-marks', 'studentId' => $studentModel['id'], 'subjectCode' => $subject['subject_code']]),['class' => 'media',
                                                    ]);
                                                    ?>
                                                    <?php if(!empty($subject['tma_media_id'])) :?>
                                                      <?= $urlTma ;?>
                                                    <?php endif; ?>
                                                    <?php endif; ?>
                                                    </td>
                                                    <td>
                                   <?php 
                                        if(empty($subject['tma_upload_date']) && empty($subject['tma_reupload_date']))
                                        {
                                           echo "-";
                                            }
                                        elseif(!empty($subject['tma_reupload_date'])){
                                                echo $subject['tma_reupload_date'];
                                        }else{
                                                echo $subject['tma_upload_date'];
                                        }
                                   ?>
                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php } ?>
                    <?php // $this->render('_public-exam-subhects', ['studentModel' => $studentModel]);?>
                    <?php if (yii\helpers\ArrayHelper::isIn($studentModel['stream_code'], [common\models\Stream::STREAM_1CODE, common\models\Stream::STREAM_2CODE, common\models\Stream::STREAM_5CODE]) && !empty($studentStudyCentes)) { ?>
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
                            <div class="is__review-section--title"><span class="text">Exam Center</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Exam Center Name</th>
                                                <th>Subject Name</th>
                                                <th>Proposed Date</th>
                                                <th>Confirm Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentExamCentes as $key => $examCenter): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $examCenter['name']; ?></td>
                                                    <td><?= $examCenter['subject_code'] ?> - <?= $examCenter['subjectName'] ?></td>
                                                    <td><?= !empty($examCenter['proposed_date']) ? date('d-M-Y', strtotime($examCenter['proposed_date'])) : '' ?></td>
                                                    <td><?= !empty($examCenter['confirm_date']) ? date('d-M-Y', strtotime($examCenter['confirm_date'])) : '' ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php } ?>
                    
                    <?php if (!empty($examSubjects)) { ?>    
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Public Exam Subjects</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Subject Name</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($examSubjects as $key => $subject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $subject['subjectName']."-".$subject['subject_code']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php } ?>
                    <?php if (!empty($examSubjectsArchive)) { ?>    
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Archived Public Exam Subjects</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Subject Name</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($examSubjectsArchive as $key => $subject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $subject['subjectName']."-".$subject['subject_code']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php } ?>
                    <?php if(!empty($studentTransaction)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                           
                            <div class="table-responsive-sm table-scroll">          
                            <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>PayU ID</th>
                                                <th>Module</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                                <th>Consumed</th>
                                                <th>Transaction Date</th>
                                                <th>Is Chargeback</th>
                                                <th>Chargeback Remark</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentTransaction as $key => $value): ?>
                                                <tr class="<?= $value['status'] == common\models\Transaction::TYPE_STATUS_PAID ? 'bg-success' : ''?>">
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $value['transaction_id']; ?></td>
                                                    <td><?= $value['gateway_id']; ?></td>
                                                    <td><?= ($value['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $value['module']; ?> <?= !empty($value['eservice_id']) ? ' ('.common\models\Eservice::getName($value['eservice_id']).')' : ''?> <?= $value['module'] == \common\models\StudentFee::MODULE_EXAM_FEE && !empty($value['isFaExam']) && $value['isFaExam'] == 1 ? ' ( FA )' : '' ?></td>
                                                    <td><?= $value['type'] ?></td>
                                                    <td><?= $value['amount'] ?></td>
                                                    <td><?= $value['payment_mode'] ?></td>
                                                    <td><?= $value['status'] ?></td>
                                                    <td><?= !empty(Transaction::getIsconsumedStatus()[$value['is_consumed']]) ? Transaction::getIsconsumedStatus()[$value['is_consumed']] : ''; ?></td>
                                                    <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                                    <td><?= ($value['is_chargeback'] == 1)? 'Yes':'No' ; ?></td>
                                                    <td><?= $value['chargeback_remark']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                
                            </div>   
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>
