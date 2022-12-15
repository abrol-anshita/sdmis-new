<?php
 use \yii\helpers\Url;
$this->title = 'Eservice Report';

$this->registerJs("AccountController.summary();");
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Report', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" > <?= $this->render('/layouts/partials/flash-message.php') ?> </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_search-eservice-form.php', [
                                        'model' => $model, 
                                        'formName' => 'EserviceSearchForm',
                                        'actionUrl' => 'report/account/eservice'
                                    ]) ?>
                </div> 
                <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                    <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                        <li ><a  class="adm-c-tabbing__nav__link" href="<?= \yii\helpers\Url::toRoute(['report/account/index']) ?>">All Fee</a></li>
                        <li><a   class="adm-c-tabbing__nav__link "href="<?= \yii\helpers\Url::toRoute(['report/account/registration']) ?>">Admission</a></li>
                        <li><a  class="adm-c-tabbing__nav__link" href="<?= \yii\helpers\Url::toRoute(['report/account/exam-fee']) ?>">Exam Fee</a></li>
                        <li><a  class="adm-c-tabbing__nav__link active" href="<?= \yii\helpers\Url::toRoute(['report/account/eservice']) ?>">Eservice</a></li>
                        <li><a class="adm-c-tabbing__nav__link" href="<?= \yii\helpers\Url::toRoute(['report/account/recheck']) ?>">Recheck</a></li>
                        <li><a class="adm-c-tabbing__nav__link" href="<?= \yii\helpers\Url::toRoute(['report/account/tma-fee']) ?>">TMA</a></li>
                    </ul>
                    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                      <div class="adm-c-tableGrid__wrapper">
                         <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                           <div class="">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <?php if (empty($model->group_by_payment) && !empty($model->group_by_eservice)): ?>
                                                <th>Eservice ID</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->regional_code)): ?>
                                                <th>Regional Center</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->type) || !empty($model->group_by_payment)): ?>
                                                <th>Bank</th>
                                            <?php endif; ?>
                                            <?php if (!empty($model->group_by_eservice)): ?>
                                                <th>Name</th>
                                            <?php endif; ?>
                                            <th>Total Students</th>
                                            <th class="">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php $i = 1; $total = 0; foreach($reports as $report):?> 
                                        <tr>
                                            <td><?= $i; ?></td>
                                            <?php if (empty($model->group_by_payment) && !empty($model->group_by_eservice)): ?>
                                                <td><?= $report['eservice_id'] ?></td>
                                            <?php endif; ?>
                                            <?php if (!empty($model->regional_code)): ?>
                                                <td><?= $report['regionalName'] ?></td>
                                             <?php endif; ?>
                                            <?php if (!empty($model->type) || !empty($model->group_by_payment)): ?>
                                                <td><?= $report['payee_bank'] ?></td>
                                            <?php endif; ?>
                                            <?php if (!empty($model->group_by_eservice)): ?>
                                                <td><?= $report['eservice_name'] ?></td>
                                            <?php endif; ?>
                                            <td><?= $report['totalStudent'] ?></td>    
                                            <td class="scrolling__element"><?= $report['amount'] ?></td>
                                        </tr>
                                        <?php 
                                            $i++;
                                            $total = $total + $report['amount'];
                                            endforeach;?>
                                        
                                        <tr class="bg__grey"><td colspan="2" ><b>Grand Total</b></td>
                                            <td  class="scrolling__element" colspan="3">
                                                <strong><?= number_format($total, 2)?></strong>
                                            </td>
                                        </tr>
                                        <?php else:?>
                                            <tr><td colspan="2"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
               <div>
            </div>
        </div>
 
</div>