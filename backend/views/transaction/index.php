<?php
use yii\helpers\Url;
$this->title = 'Check Status For Transaction';
$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->registerJs('ExamCenterController.calendar();');
?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
              
                <!-- Begin tabbing section -->
                <div class="adm-c-tableGrid__wrapper__head  ">
                    
                       <a  href="#transactionTab">Search Transaction</a>
                  
                    <div class="tab-content">
                        <div id="transactionTab" class="tab-pane fade active show">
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