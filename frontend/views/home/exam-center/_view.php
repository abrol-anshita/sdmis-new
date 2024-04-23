<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'View Change Details';
$centerList = [];
if(!empty($centerData) &&  !empty($centerData['listOfExamCenters'])){
    $centerList = yii\helpers\ArrayHelper::map($centerData['listOfExamCenters'], 'id', 'name');
}
asort($centerList);
?>
<?php
$form = ActiveForm::begin([
            'action' => ['/payment/payu/eservice'],
            'id' => 'ChangeExamCenter',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-money"></span>Pay Change Exam Centre Fee</div>
                <div class="is__review-container">
                    <div class="is__review-section"> 
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= $model->name; ?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail"><?= $model->father_name; ?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail"><?= $model->mother_name; ?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Allocated Centre</span>
                                <span class="is__review-section__list--detail"><?= !empty($centerData['name']) ? ucfirst($centerData['name']) : ''?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Change Requested Centre</span>
                                <span class="is__review-section__list--detail"><?= !empty($centerList[$selectedCentreId]) ? ucfirst($centerList[$selectedCentreId]) : ''?></span>
                            </li>
                            <li class="single">
                                <span class="is__review-section__list--field">Amount</span>
                                <span class="is__review-section__list--detail"><?= $studentFee['totalFees']; ?></span>
                            </li>
                        </ul>  
                    </div>
                    <?php if (!empty($studentFee['totalFees'])) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div> 
                            <ul class="is__review-section__payment-mode">
                                <?php 
                                    $shuffledPGArr = [\common\models\StudentFee::PAYMENT_MODE_UBI,\common\models\StudentFee::PAYMENT_MODE_HDFC,\common\models\StudentFee::PAYMENT_MODE_IDBI];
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
<!--                                <li class="is__form is__form__check-inc">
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
                        <input type="hidden" id="guid" name="guid" value="<?= $model->guid; ?>">
                        <input type="hidden" id="guid" name="feeId" value="<?= $studentFee['studentFeeId']; ?>">
                        <div class="row">
                            <div class="col-12"> 
                                <div class="is__button__container is__button__container--right pull-right">
                                    <a href="<?= Yii::$app->request->referrer; ?>" class="button button--right-res-full button--small button--radius grey">Go Back</a>
                                    <button type="submit" class="button button--right-res-full button--small button--radius blue" name="button">Make Payment</button>                                           
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>