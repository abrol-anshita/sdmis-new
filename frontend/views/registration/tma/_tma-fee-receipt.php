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
                                    <div class="inner__wrapper__head text-center">TMA Fees Receipt</div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4"> 
                                            <div class="page__head-applied">
                                                <span>Following are the details of TMA transactions.</span> 
                                            </div> 
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>  
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Enrollment No</strong></td>  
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
                                                            <?php if (!empty($tmaSubjects)): ?>
                                                                <?php foreach ($tmaSubjects as $subject): ?>
                                                                    <?= $subject['subjectName'].' (' .$subject['subject_code'] . ')' . "<br>" ?>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </td>   
                                                    </tr>
                                                    <?php if(!empty($studentTmaFee)): ?>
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
                                                                                <?= !empty($studentTmaFee['tmaFees']) ? $studentTmaFee['tmaFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentTmaFee['applicationFees']) ? (int)$studentTmaFee['applicationFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentTmaFee['totalFees']) ? (int)$studentTmaFee['totalFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    <?php endif;?>
                                                    <tr>
                                                        <td><strong>Application Status</strong></td>  
                                                        <td>TMA Fee Confirmed</td>  
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Bank Transaction Ref No(Valid for Online Payment)</strong></td>
                                                        <?php if(!empty($transaction)): ?>
                                                            <td><?= !empty($transaction['gateway_id']) ? $transaction['gateway_id'] : $transaction['transaction_id'] ?></td>  
                                                        <?php endif;?>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                            <strong>NOTE:</strong> Learner is suggested to submit the Tutor Marked Assignment (TMA) along with the printed Payment Receipt at the Regional Centre within 10 days from the date of TMA fee payment.
                                                        </td>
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