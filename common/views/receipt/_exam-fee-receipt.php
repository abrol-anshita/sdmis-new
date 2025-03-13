<?php

use common\models\Student;
use common\models\Stream;
use common\models\BlockDate;
use common\models\StudentExamSubject;

$title = '';
if ($type == Student::TMA_REGISRTATION) {
    $this->title = 'TMA Fee Receipt';
    $header = 'TMA Fee Receipt';
    $applicationStatus = 'TMA Fee Confirmed';
}elseif($type == Student::EXAM_REGISRTATION){
    $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
    if(!empty($activeExamBlock)){
       $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May ". $activeExamBlock['academicYearCode'] : "Oct-Nov ". $activeExamBlock['academicYearCode'];
    }else{
        $title = Yii::$app->params['public.exam.label'];
    }
    if(isset($examBlock) && !empty($examBlock)){
        $examMonths = StudentExamSubject::getExamMonthArr();
        $title = $examMonths[$examBlock];
    }
    $this->title = 'Exam Fee Receipt';
    $header = 'Exam Fees Receipt for '. $title;
    $applicationStatus = 'Exam Fee Confirmed';

    if($isFaExam){
        $this->title = 'FA Exam Fee Receipt';
        $header = 'FA Exam Fees Receipt for '. $title;
        $applicationStatus = 'FA Exam Fee Confirmed';
    }
}
?>
<style>
    @media print {  
        .logo__print {
            border-bottom: 1px solid #e9e9e9 !important;
        }
        .logo__print figure {
            width: 100%;
            text-align: center;
        }
        .logo__print figure img {
            margin: 0 auto 0px auto !important;
        }
        .logo__print p {
            width: 100%;
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
            text-transform: uppercase;
        }
        .inner__wrapper__head {
            background: #e9e9e9 none repeat scroll 0 0;
            padding: 10px;
            text-align:center;
            font-size: 11pt;
            margin: 15px 0px;
            font-weight: bold;
        } 
    }
</style>
<div class="page-bodySection">
    <div class="student-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="student-dashboard__content">
                        <div class="inner__wrapper static__inner">
                            <div class="row">
                                <div class="col-12">
                                    <div class="logo__print d-none d-print-block">
                                        <figure>
                                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024.png" alt="National Institute of Open Learning" class="img-responsive">
                                        </figure>
                                        <p>A 24/25,INSTITUTIONAL AREA, SECTOR-62,NOIDA-201309,(U.P)</p>
                                    </div>
                                    <div class="inner__wrapper__head text-center"><?= $header; ?></div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4"> 
                                            <div class="page__head-applied">
                                                <span>Payment Details</span> 
                                            </div> 
                                        </div> 
                                        <div class="data--table">
                                            <table class="table table-bordered table-responsive"> 
                                                <tbody>  
                                                    <tr>
                                                        <td style="width: 30%;"><strong>Enrolment No</strong></td>  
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
                                                     <?php if ($studentModel['course_code'] == \common\models\Course::SENIOR_SECONDARY): ?>
                                                    <tr>
                                                        <td><strong>Year of Passing 10th</strong></td>  
                                                        <td><?= $studentModel['x_passing_month'] . " - " . $studentModel['x_passing_year']?></td>  
                                                    </tr>
                                                     <?php endif; ?>
                                                    <tr>
                                                        <td><strong>Selected Subjects</strong></td>
                                                        <td colspan="2">
                                                            <?php if (!empty($subjects)): ?>
                                                                <?php foreach ($subjects as $subject): ?>
                                                                    <?= $subject['subjectName'] . ' (' . $subject['subject_code'] . ')' . "<br>" ?>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </td>   
                                                    </tr>
                                                    <?php if (!empty($studentFee)): 
                                                        if($isFaExam){
                                                            $examFeeTitle = 'FA Exam Fee Details';
                                                        }else{
                                                            $examFeeTitle = 'Exam Fee Details';
                                                        }
                                                        ?>
                                                        <tr> 
                                                            <td><strong><?= $examFeeTitle ?></strong></td>
                                                            <td>
                                                                <table class="table table-bordered table-responsive">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>
                                                                                Total Exam Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentFee['fees']) ? Student::currencySign($studentModel['admission_type'])  .$studentFee['fees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentFee['applicationFees']) ? Student::currencySign($studentModel['admission_type']). (int) $studentFee['applicationFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentFee['totalFees']) ? Student::currencySign($studentModel['admission_type']) .(int) $studentFee['totalFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>

                                                                </table>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                    <tr>
                                                        <td><strong>Application Status</strong></td>  
                                                        <td><?= $applicationStatus; ?></td>  
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Transaction Details</strong></td>
                                                        <?php if (!empty($transactions)): ?>
                                                            <td>
                                                                <table class="table table-bordered table-responsive">
                                                                    <tbody>
                                                                    <?php  foreach($transactions as $transaction): ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?=  $transaction['transaction_id'] ?>
                                                                            </td>
                                                                            <td>
                                                                                <?=  $transaction['type'] ?>
                                                                            </td>
                                                                            <td align="right">
                                                                                <?=date("Y-m-d h:i:s A",$transaction['created_on']);?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php   endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                        <?php endif; ?>
                                                    </tr>
                                                    
                                                    <?php if ($type == Student::EXAM_REGISRTATION): ?>
                                                        <tr>
                                                            <td colspan="2">
                                                                <strong>NOTE:</strong> Kindly note that there should be minimum two year gap between passing 10th and passing 12th class hence, it is the responsibility of the learners (who have passed class 10th after Oct 2022 (April 2023, Oct 2023 or April 2024) and are registered to appear in class 12th) to submit the exam fee for not more than 4 subjects for the public exams for Senior Secondary courses to be held in Oct-Nov 2024 session. Result of the learners who submit the fee for more then 4 subjects will not be declared if the mandatory gap of two years as mentioned above is not completed. For details, you may refer the Prospectus available on the website.
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                       <tr>
                                                            <td colspan="2">
                                                                 For queries related with exam fee, you may contact your Regional Centre. Visit https://sdmis.nios.ac.in/home/regional-center 
                                                            </td>
                                                        </tr>   
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div> 
                                    <a href="javascript:;" onclick="window.print()" class="button blue button--small button--radius pull-right print d-print-none">Print</a>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('.print').on('click', function () {
        window.print();
    });
</script>