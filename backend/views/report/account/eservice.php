<?php
$this->title = 'Eservice Report';


?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li ><a href="<?= \yii\helpers\Url::toRoute(['report/account/index']) ?>">All Fee</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/registration']) ?>">Admission</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/exam-fee']) ?>">Exam Fee</a></li>
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/account/eservice']) ?>">Eservice</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/recheck']) ?>">Recheck</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/tma-fee']) ?>">TMA</a></li>
                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Exam Fee Report</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-eservice-form.php', [
                                    'model' => $model, 
                                    'formName' => 'EserviceSearchForm',
                                    'actionUrl' => 'report/account/eservice'
                                ]) ?>
                            </div><div class="table-responsive scrolling">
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
                                            <?php if (empty($model->group_by_payment) && !empty($model->group_by_eservice)): ?>
                                                <th>Name</th>
                                            <?php endif; ?>
                                            <th>Total Students</th>
                                            <th class="scrolling__element head">Amount</th>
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
                                            <?php if (empty($model->group_by_payment) && !empty($model->group_by_eservice)): ?>
                                                <td><?= $report['eservice_name'] ?></td>
                                            <?php endif; ?>
                                            <td><?= $report['totalStudent'] ?></td>    
                                            <td class="scrolling__element"><?= $report['amount'] ?></td>
                                        </tr>
                                        <?php 
                                            $i++;
                                            $total = $total + $report['amount'];
                                            endforeach;?>
                                        
                                        <tr class="bg__grey"><td colspan="4" ><b>Grand Total</b></td><td class="scrolling__element bg__grey pull-right"><strong><?= number_format($total, 2)?></strong></td></tr>
                                        <?php else:?>
                                            <tr><td colspan="5"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>