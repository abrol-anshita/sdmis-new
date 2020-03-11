<?php

use yii\helpers\Url;
use \ai\models\form\RegistrationForm;

$applicationStatus = \common\models\CenterRegistrationActivity::getApplicationStatusByRegistrationId(Yii::$app->user->identity->id);
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$this->title = "Dashboard";

$url = '/registration/review';
$formStep = $model->form_step;
$formStep = ($formStep == RegistrationForm::FORM_STEP_6 || $formStep > RegistrationForm::FORM_STEP_6) ? RegistrationForm::FORM_STEP_6 : $formStep+1;
$action = \ai\models\form\RegistrationForm::getFormStepsArr(($formStep));
if(!empty($action)) {
    $url = '/registration/'.$action;
}

?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php'); ?>
                    
                    <div class="counters__wrapper">
                        <div class="row">  
                            <div class="col-12">
                                <?= $this->render('/layouts/partials/flash-message.php') ?> 
                                <div class="counters__wrapper__main">
                                    <div class="counters__wrapper__main--tile clr7"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-user-secret"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Application Number
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><?= $model->application_no ?> </li>
                                            </ul>
                                            <?php if(Yii::$app->user->identity->pay_status == common\models\CenterRegistration::PAY_STATUS_PAID): ?>
                                                <a target="_blank" class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['registration/print-form', 'guid' => Yii::$app->user->identity->guid]) ?>"><span class="fa fa-print"></span>Print Form</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr8"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-sticky-note"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Application Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>Status : <?= \common\models\CenterRegistrationActivity::getApplicationStatusName($applicationStatus) ?> </li>
                                            </ul>
                                            
                                            <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute([$url]) ?>"><span class="fa fa-eye"></span>Review Form</a>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr9"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-rupee"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Payment Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>
                                                    <?php if(Yii::$app->user->identity->pay_status == common\models\CenterRegistration::PAY_STATUS_PAID): ?>
                                                        <strong>Status : Paid</strong>
                                                    <?php else: ?>
                                                        <a href="<?= Url::toRoute(['/registration/payment'])?>">
                                                            <strong>Status : <span class="new--highlighterV2">Payment Pending</span></strong>
                                                        </a>
                                                    <?php endif; ?>
                                                </li>
                                            </ul>
                                            <?php if(Yii::$app->user->identity->pay_status == common\models\CenterRegistration::PAY_STATUS_PAID): ?>
                                                <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/home/payment-history']); ?>" target="_blank"><span class="fa fa-download"></span>Payment History</a>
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
</div>