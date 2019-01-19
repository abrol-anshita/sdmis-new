<?php

use yii\helpers\Html;

$this->title = 'TMA Fee Receipt';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>&nbsp;&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div>
                                    <table class="table table-bordered"> 
                                        <tbody>  
                                            <tr>
                                                <td style="width: 30%;"><strong>Enrollment No</strong></td>  
                                                <td style="width: 70%;"><?= $studentModel['enrollment_no'] ?></td>  
                                            </tr> 
                                            <tr>
                                                <td><strong>Name</strong></td>  
                                                <td><?= $studentModel['name'] ?></td>  
                                            </tr>
                                            <tr>
                                                <td><strong>Father's Name</strong></td>  
                                                <td><?= $studentModel['father_name'] ?></td>  
                                            </tr> 
                                            <tr>
                                                <td><strong>Mother's Name</strong></td>  
                                                <td><?= $studentModel['mother_name'] ?></td>  
                                            </tr>
                                            <tr>
                                                <td><strong>Selected Subjects</strong></td>
                                                <td colspan="2">
                                                    <?php if (!empty($tmaSubjects)): ?>
                                                        <?php foreach ($tmaSubjects as $subject): ?>
                                                            <?= $subject['subjectName'] . ' (' . $subject['subject_code'] . ')' . "<br>" ?>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </td>   
                                            </tr>
                                            <?php if (!empty($studentTmaFee)): ?>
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
                                                                        <?= !empty($studentTmaFee['applicationFees']) ? (int) $studentTmaFee['applicationFees'] : ''; ?>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        Total Fees
                                                                    </td>
                                                                    <td align="right">
                                                                        <?= !empty($studentTmaFee['totalFees']) ? (int) $studentTmaFee['totalFees'] : ''; ?>
                                                                    </td>
                                                                </tr>
                                                            </tbody>

                                                        </table>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><strong>Application Status</strong></td>  
                                                <td>TMA Fee Confirmed</td>  
                                            </tr>
                                            <tr>
                                                <td><strong>Bank Transaction Ref No(Valid for Online Payment)</strong></td>
                                                <?php if (!empty($transaction)): ?>
                                                    <td><?= !empty($transaction['gateway_id']) ? $transaction['gateway_id'] : $transaction['transaction_id'] ?></td>  
                                                <?php endif; ?>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>