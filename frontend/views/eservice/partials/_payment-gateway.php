<?php
use common\models\Student;
use yii\helpers\Html;
?>
<div class="card-header is__accordion__header" id="headingFour">
    <h5 class="mb-0">
        <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
            <span class="is__accordion__header--icon"><i class="fa fa-money"></i></span>
            <span class="is__accordion__header--title">Payment Mode</span>
        </button>
    </h5>
</div>
<div id="collapseFour" class="collapse show" aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <ul class="is__review-section__payment-mode">
                                        <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN ): ?>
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
                                        <?php else: ?>
                                            <?php 
                                                $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_BOI,\common\models\StudentFee::PAYMENT_MODE_HDFC,\common\models\StudentFee::PAYMENT_MODE_ICICI];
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
<!--                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_BOI ?>" type="radio">
                                                        <span for="exampleRadios4">BOI</span>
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
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                        <span for="exampleRadios2">IDBI</span>
                                                    </label>
                                                </div>
                                            </li>-->
                                            
                                            
                                        <?php endif;?>
                                    </ul>
                                </div>
                            </div>
                        </div>

<?= $this->render('_inr_payment_modal.php', [
    'studentFees' => isset($eserviceFees) ? $eserviceFees : []
]);
// NOTE:: view already has internal condition to only render for student ADMISSION_TYPE_FOREIGN
?>