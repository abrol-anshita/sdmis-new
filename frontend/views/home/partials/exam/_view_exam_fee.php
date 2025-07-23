<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Stream;
use common\models\BlockDate;
use common\models\Student;

$this->title = 'Exam Fee Details';

$title = '';
$activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
if (!empty($activeExamBlock)) {
    $title = $activeExamBlock['blockCode'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? "April-May " . $activeExamBlock['academicYearCode'] : "Oct-Nov " . $activeExamBlock['academicYearCode'];
    //$title = Yii::$app->params['public.exam.label'];
    //$title = 'Exam Fee (RW /RL cases)';
}

//$activeExamBlock['academicYearCode'] = 2023;
//$activeExamBlock['blockCode'] = 12;
//$title = '(RL cases)';
$this->registerJs('RegistrationController.createUpdate();');
$action = Url::to(['/payment/payu/public-exam']);
$formId = 'PayExamFeeForm';
if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_JAIL){
        $action = Url::to(['/home/final-submit-exam-fee']);
        $formId = '';
}

if($isFaExam){
    $fa = 'FA';
}else{
    $fa = '';
}
?>
<?php
$form = ActiveForm::begin([
            'action' => $action,
            'id' => $formId,
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'onsubmit' => 'return RegistrationController.validatePayExamFeeForm()'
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
                                    <div class="inner__wrapper__head text-center"><?= $fa ?> Exam Fees Details for <?= $title; ?></div>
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
                                                        <td><strong>Xth Passing Year</strong></td>  
                                                        <td><?= $studentModel->x_passing_year; ?></td>  
                                                    </tr>
                                                    <?php if (!empty($studentModel->x_passing_month)): ?>
                                                        <tr>
                                                            <td><strong>Xth Passing Month</strong></td>  
                                                            <td><?= $studentModel->x_passing_month == \common\models\Student::X_PASSING_MONTH_APRIL ? 'April' : 'October'; ?></td>  
                                                        </tr>
                                                    <?php endif; ?>
                                                    <tr>
                                                        <td colspan="2" valign="middle" style="background: #efefef; line-height: 2.6;"><strong>The <?= $fa ?> Subjects for which you have applied for Examination are. </strong><span><a id="edit-subject" class="button button--right-res-full button--small button--radius blue" name="button" href="<?= Url::toRoute(['/home/pay-exam-fee', 'guid' => $studentModel->guid, 'isFaExam' => $isFaExam]) ?>"><span class="fa fa-pencil mr-1"></span>Edit Subjects</a></span></td>   
                                                    </tr> 
                                                    <tr>
                                                        <td><strong>Selected <?= $fa ?> Subjects</strong></td>
                                                        <td colspan="2">
                                                            <?php if (!empty($examSubjects)): ?>
                                                                <?php foreach ($examSubjects as $subject): ?>
                                                                    <?= common\models\Subject::getName($subject) . ' (' . $subject . ')' . "<br>" ?>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </td>   
                                                    </tr>
                                                    <?php if (!empty($fee)): ?>
                                                        <tr>
                                                            <td><strong><?= $fa ?> Exam Fee Details</strong></td>  
                                                            <td>
                                                                <table class="table table-bordered table-responsive">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>
                                                                                Total Exam Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($fee['examFees']) ? Student::currencySign($studentModel->admission_type) . $fee['examFees'] : '0'; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($fee['applicationFees']) ? Student::currencySign($studentModel->admission_type) . (int) $fee['applicationFees'] : '0'; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="right">
                                                                                <?= !empty($fee['totalFees']) ? Student::currencySign($studentModel->admission_type) . (int) $fee['totalFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>

                                                                </table>
                                                            </td>  
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <input type="hidden" id="guid" name="guid" value="<?= $studentModel->guid; ?>">
                                        <input type="hidden" id="guid" name="feeId" value="<?= $studentFeeModel['id']; ?>">
                                        
                                        <?php if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_JAIL): ?>
                                             <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Final Submit</button>
                                        <?php else: ?>   
                                        <?php if ($studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN): ?>
                                            <div class="is__review-section">
                                                <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                                                <div class="row mt-2">
                                                    <div class="col-12">
                                                        <div class="is__form__sub-head bg-warning">
                                                            <div class="is__form__sub-head--title">
                                                                Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <ul class="is__review-section__payment-mode">
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" checked>
                                                                <span for="exampleRadios2">HDFC</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio">
                                                                <span for="exampleRadios4">SYNDICATE</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="row">
                                                <div class="col-12"> 
                                                    <div class="is__button__container is__button__container--right"> 
                                                        <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Pay in USD</button>
                                                        <a href="javascript:;" class="button button--right-res-full button--small button--radius blue" data-toggle="modal" data-target="#inrPaymentExamModal">
                                                            Pay in INR
                                                        </a>                                          
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="is__review-section">
                                                <div class="is__review-section--title"><span class="text">Payment Gateways</span></div> 
                                                <?php 
                                                $shuffledPGArr = \common\models\StudentFee::publicExamFeePaymentMethods();
                                                 ?>
                                                <p id="paymentMethodError" class="help-block help-block-error" style="color:red"></p>
                                                <ul class="is__review-section__payment-mode">
                                                    <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio">
                                                                <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                                            </label>
                                                            
                                                        </div>
                                                        <input class="payu" name="appModule" value="<?= \common\models\StudentFee::MODULE_EXAM_FEE; ?>" type="hidden">
                                                    </li>
                                                    <?php endforeach; ?>
                                                    <!--<li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios1" value="" type="radio">
                                                                <span for="exampleRadios1">UBI</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios2" value="" type="radio">
                                                                <span for="exampleRadios2">IDBI</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios3" value="" type="radio">
                                                                <span for="exampleRadios2">HDFC</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios5" value="<?='' // \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                                <span for="exampleRadios5">ICICI</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input class="payu" name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET ?>" type="radio">
                                                                <span for="exampleRadios4">CSC WALLET</span>
                                                            </label>
                                                        </div>
                                                        <input class="payu" name="appModule" value="<?= \common\models\StudentFee::MODULE_EXAM_FEE; ?>" type="hidden">
                                                    </li>-->
                                                </ul>
                                                <p class="info-csc-wallet-exam hide">NOTE: Rs. 30 would be paid by citizen as facilitation charge to VLE.</p>
                                            </div>
                                            <div class="page__head m-0 mb-4"> 
                                                <div class="page__head-detail">
                                                    <span>Dear Learners of Senior Secondary Course (Class 12th),</span></br></br>
                                                    <span>Kindly note that there should be minimum two year gap between passing 10th and passing 12th class hence, it is the responsibility of the learners (who have passed class 10th after October 2022 ( April 2023, Oct 2023 or April 2024) and are registered to appear in class 12th) to submit the exam fee for not more than 4 subjects for the public exams for Senior Secondary courses to be held in Oct-Nov 2024 session. Result of the learners who submit the fee for more then 4 subjects will not be declared if the mandatory gap of two years as mentioned above is not completed. For details, you may refer the Prospectus available on the website.</span> 
                                                </div> 
                                            </div>
                                            <div class="row">
                                                <div class="col-12"> 
                                                    <div class="is__button__container is__button__container--right"> 
                                                        <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Make Payment</button>                                            
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                        <!-- <div class="row">
                                            <div class="col-12"> 
                                                <div class="is__button__container is__button__container--right"> 
                                                    <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Make Payment</button>                                            
                                                </div>
                                            </div>
                                        </div>  -->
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

<?php
if ($studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN) {
    echo $this->render('_inr_payment_exam_modal.php', [
        'action' => $action,
        'feeDetails' => $fee,
        'studentFeeModel' => $studentFeeModel,
        'studentModel' => $studentModel
    ]);
}
?>