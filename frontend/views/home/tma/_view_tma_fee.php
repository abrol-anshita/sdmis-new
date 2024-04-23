<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'TMA subject Details';
?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu/tma'],
            'id' => 'PayTmakFeeForm',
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
                                    <div class="inner__wrapper__head text-center">TMA subject Details</div>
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
                                                        <td colspan="2" valign="middle" style="background: #efefef; line-height: 2.6;"><strong>The Subjects for which you have applied for TMA are. </strong><span><a id="edit-subject" class="button button--right-res-full button--small button--radius blue" name="button" href="<?= Url::toRoute(['/home/pay-tma-fee', 'guid' => $studentModel->guid]) ?>"><span class="fa fa-pencil mr-1"></span>Edit Subjects</a></span></td>   
                                                    </tr>
                                                    <?php if (!empty($tmaSubjects)): ?>
                                                        <tr>
                                                            <td><strong>Selected TMA Subjects</strong></td>  
                                                            <td>
                                                                <?php
                                                                foreach ($tmaSubjects as $subject) {
                                                                    echo common\models\Subject::getName($subject)."-".$subject . "<br/> ";
                                                                }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?> 
                                                    <tr>
                                                        <td><strong>Total Fees</strong></td>  
                                                        <td><?= $fee['totalFees']; ?></td>  
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="is__review-section">
                                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div> 
                                            <ul class="is__review-section__payment-mode">
                                                <?php 
                                                    $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_IDBI, \common\models\StudentFee::PAYMENT_MODE_HDFC];
                                                    shuffle($shuffledPGArr);
                                                ?>
                                                <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>
                                                <li class="is__form is__form__check-inc">
                                                    <div class="radio pull-left">
                                                        <label>
                                                            <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio" checked>
                                                            <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                                        </label>
                                                    </div>
                                                </li>
                                                <?php endforeach; ?>
<!--                                                <li class="is__form is__form__check-inc">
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
                                                </li>-->
                                            </ul>
                                        </div>
                                        <input type="hidden" id="guid" name="guid" value="<?= $studentModel->guid; ?>">
                                        <input type="hidden" id="guid" name="feeId" value="<?= $studentFeeModel['id']; ?>">
                                        <div class="row">
                                            <div class="col-12"> 
                                                <div class="is__button__container is__button__container--right">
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
<?php ActiveForm::end(); ?>