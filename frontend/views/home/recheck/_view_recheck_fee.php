<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Recheck/Re-evaluation subject Details';

if(!empty($type) && $type == Student::PE_RECHECK_REGISRTATION){
    $editUrl = Url::toRoute(['/home/pay-public-exam-recheck', 'guid' => $studentModel->guid]);
}else{
    $editUrl = Url::toRoute(['/home/pay-recheck-fee', 'guid' => $studentModel->guid]);
}
$admissionType = $studentModel->admission_type;
$this->registerJs('RegistrationController.createUpdate();');
$action = '/payment/payu/recheck';
?>
<?php
$form = ActiveForm::begin([
            'action' => [$action],
            'id' => 'PayRecheckFeeForm',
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
                                    <div class="inner__wrapper__head text-center">Recheck/Re-evaluation subject Details</div>
                                    <div class="inner__wrapper__main">
                                        <div class="page__head m-0 mb-4"> 
                                            <div class="page__head-applied">
                                                <span>Following are the details.</span> 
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
                                                        <td colspan="2" valign="middle" style="background: #efefef; line-height: 2.6;"><strong>The Subjects for which you have applied for Recheck/Re-evaluation are. </strong><span><a id="edit-subject" class="button button--right-res-full button--small button--radius blue" name="button" href="<?= $editUrl; ?>"><span class="fa fa-pencil mr-1"></span>Edit Subjects</a></span></td>   
                                                    </tr>
                                                    <?php if (!empty($subjectList)): ?>

                                                        <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK])): ?>
                                                            <tr>
                                                                <td><strong>Recheck Subjects</strong></td>  
                                                                <td>

                                                                    <?php
                                                                    foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK] as $subject) {
                                                                        echo $subject . ", ";
                                                                    }
                                                                    ?>

                                                                </td>
                                                            </tr>

                                                        <?php endif; ?>
                                                        <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE])): ?>
                                                            <tr>
                                                                <td><strong>Re-evaluation Subjects</strong></td>  
                                                                <td>

                                                                    <?php
                                                                    foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE] as $subject) {
                                                                        echo $subject . ", ";
                                                                    }
                                                                    ?>

                                                                </td>
                                                            </tr>                

                                                        <?php endif; ?>

                                                    <?php endif; ?> 
                                                    <tr>
                                                        <td><strong>Total Fees</strong></td>  
                                                        <td><?= Student::currencySign($admissionType) . $studentFeeModel['total_fee']; ?></td>  
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php if ($admissionType == Student::ADMISSION_TYPE_FOREIGN): ?>
                                            <div class="is__review-section">
                                                <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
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
                                                        <a href="javascript:;" class="button button--right-res-full button--small button--radius blue" data-toggle="modal" data-target="#inrPaymentRecheckModal">
                                                            Pay in INR
                                                        </a>                                          
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                        <?php else: ?>
                                            <div class="is__review-section">
                                                <div class="is__review-section--title"><span class="text">Payment Gateways</span></div> 
                                                <ul class="is__review-section__payment-mode">
                                                    <?php 
                                                        $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_HDFC,\common\models\StudentFee::PAYMENT_MODE_IDBI,\common\models\StudentFee::PAYMENT_MODE_ICICI];
                                                        shuffle($shuffledPGArr);
                                                    ?>
                                                    <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio">
                                                                <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <?php endforeach; ?>
<!--                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                                <span for="exampleRadios2">IDBI</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                                                <span for="exampleRadios2">HDFC</span>
                                                            </label>
                                                        </div>
                                                    </li>
                                                    <li class="is__form is__form__check-inc">
                                                        <div class="radio pull-left">
                                                            <label>
                                                                <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                                <span for="exampleRadios2">ICICI</span>
                                                            </label>
                                                        </div>
                                                    </li>-->
                                                </ul>
                                            </div>
                                            <div class="row">
                                            <div class="col-12"> 
                                                <div class="is__button__container is__button__container--right">
                                                    <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Make Payment</button>                                            
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <input type="hidden" id="guid" name="guid" value="<?= $studentModel->guid; ?>">
                                        <?php if(!empty($feeId)): ?>
                                            <input type="hidden" id="feeId" name="feeId" value="<?= $feeId; ?>">
                                        <?php endif; ?>
                                         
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
    echo $this->render('_inr_payment_recheck_modal.php', [
        'action' => $action,
        // 'feeDetails' => $fee,
        'studentFeeModel' => $studentFeeModel,
        'studentModel' => $studentModel
    ]);
}
?>