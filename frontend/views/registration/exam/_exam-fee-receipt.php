<?php
$this->title = 'Exam Fee Receipt';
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
                                    <div class="inner__wrapper__head text-center">Exam Fees Receipt for March-April 2019</div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4"> 
                                            <div class="page__head-applied">
                                                <span>Following are the registrations you have made. The status of the Application is being shown.</span> 
                                            </div> 
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>  
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Enrolment No</strong></td>  
                                                        <td style="width: 70%;"><?= $studentModel['enrollment_no']?></td>  
                                                    </tr> 
                                                     <tr>
                                                        <td><strong>Name</strong></td>  
                                                        <td><?= $studentModel['name']?></td>  
                                                    </tr>
                                                     <tr>
                                                        <td><strong>Father's Name</strong></td>  
                                                        <td><?= $studentModel['father_name']?></td>  
                                                    </tr> 
                                                     <tr>
                                                        <td><strong>Mother's Name</strong></td>  
                                                        <td><?= $studentModel['mother_name']?></td>  
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Selected Subjects</strong></td>
                                                        <td colspan="2">
                                                            <?php if (!empty($examSubjects)): ?>
                                                                <?php foreach ($examSubjects as $subject): ?>
                                                                    <?= $subject['subjectName'].' (' .$subject['subject_code'] . ')' . "<br>" ?>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </td>   
                                                    </tr>
                                                    <?php if(!empty($studentExamFee)): ?>
                                                        <tr>
                                                            <td><strong>Exam Fee Details</strong></td>
                                                            <td>
                                                                <table class="table table-bordered table-responsive">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>
                                                                                Total Exam Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentExamFee['examFees']) ? $studentExamFee['examFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentExamFee['applicationFees']) ? (int)$studentExamFee['applicationFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentExamFee['totalFees']) ? (int)$studentExamFee['totalFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    <?php endif;?>
                                                    <tr>
                                                        <td><strong>Application Status</strong></td>  
                                                        <td>Examination Fee Confirmed</td>  
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Bank Transaction Ref No(Valid for Online Payment)</strong></td>
                                                        <?php if(!empty($transaction)): ?>
                                                            <td><?= !empty($transaction['gateway_id']) ? $transaction['gateway_id'] : $transaction['transaction_id'] ?></td>  
                                                        <?php endif;?>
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