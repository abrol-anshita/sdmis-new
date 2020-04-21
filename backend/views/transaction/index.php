<?php
$this->title = 'Check Status For Transaction';

$this->registerJs('ExamCenterController.calendar();');
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a  href="#transactionTab">Search Transaction</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="transactionTab" class="tab-pane fade active in">
                            <?= $this->render('_form.php') ?>

                            <?php if (!empty($transaction) && $method != \common\models\Transaction::PAYMENT_TYPE_ICICI): ?>
                                <div class="is__review-container">
                                    <div class="is__review-section">
                                        <div class="is__review-section--title"><span class="text">Transaction Details</span></div> 
                                        <ul class="is__review-section__list">
                                            <?php foreach ($transaction['transaction_details'] as $transactionData): ?>
                                                <?php foreach ($transactionData as $transKey => $trans): ?>
                                                    <li>
                                                        <span class="is__review-section__list--field"><?= $transKey ?> </span>
                                                        <span class="is__review-section__list--detail"><?php  if(in_array($transKey ,['transaction_amount','amt', 'net_amount_debit','additional_charges', 'disc'])){ echo common\models\Student::currencySign($admission_type); } echo  $trans ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>

                                        </ul>
                                    </div>    
                                </div>
                            <?php else: ?>
                                <div class="is__review-container">
                                    <div class="is__review-section">
                                        <div class="is__review-section--title"><span class="text">Transaction Details</span></div> 
                                        <ul class="is__review-section__list">
                                            <?php foreach ($transaction as $transKey => $trans): ?>
                                                <li>
                                                    <span class="is__review-section__list--field"><?= $transKey ?> </span>
                                                    <span class="is__review-section__list--detail"><?= $trans ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>    
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>