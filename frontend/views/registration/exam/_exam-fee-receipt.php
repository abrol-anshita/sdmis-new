<?php
use common\models\Student;

$this->title = 'Exam Fee Receipt';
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
                                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main.png" alt="National Institute of Open Learning" class="img-responsive">
                                        </figure>
                                        <p>A 24/25,INSTITUTIONAL AREA, SECTOR-62,NOIDA-201309,(U.P)</p>
                                    </div>
                                    <div class="inner__wrapper__head text-center">Exam Fees Receipt for April - May 2023</div>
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
                                                                                <?= !empty($studentExamFee['examFees']) ? Student::currencySign($studentModel['admission_type']) . $studentExamFee['examFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentExamFee['applicationFees']) ? Student::currencySign($studentModel['admission_type']) . (int)$studentExamFee['applicationFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($studentExamFee['totalFees']) ? Student::currencySign($studentModel['admission_type']) . (int)$studentExamFee['totalFees'] : ''; ?>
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
                                                        <td><strong>Transaction ID</strong></td>
                                                        <?php if(!empty($transaction)): ?>
                                                            <td><?= $transaction['transaction_id'] ?></td>  
                                                        <?php endif;?>
                                                    </tr>
                                                    <tr>
                                                        <td colspan = 2 >
                                                            Kindly note that there should be minimum two year gap between passing 10th in Oct 2021 or April 2022 and passing 12th class hence, it is the responsibility of the learners (who have passed class 10th in 2021 and are registered to appear in class 12th) to submit the exam fee for not more than 4 subjects for the public exams for Senior Secondary courses to be held in April-May 2023 session. Result of the learners who submit the fee for more then 4 subjects will not be declared if the mandatory gap of two years as mentioned above is not completed. For details, you may refer the Prospectus available on the website.
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan = "2">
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
  $('.print').on('click', function() {
    window.print();
  });
</script>