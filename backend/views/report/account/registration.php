<?php
$this->title = 'Registration Report';

$streamList = common\models\Stream::getStreamDropdown();
$blockList = \common\models\Block::getBlockDropdown();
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
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/account/registration']) ?>">Admission</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/exam-fee']) ?>">Exam Fee</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/eservice']) ?>">Eservice</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/recheck']) ?>">Recheck</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/account/tma-fee']) ?>">TMA</a></li>
                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Registration Report</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>&nbsp;&nbsp; <i class="icon fa fa-angle-down hide"></i></div>
                                    </div>
                                </div>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Stream</th>
                                            <th>Block</th>
                                            <th>Type</th>
                                            <th>Total Students</th>
                                            <th class="scrolling__element head">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php $i = 1; $total = 0; foreach($reports as $report):?> 
                                        <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><?= $streamList[$report['stream_code']] ?></td>
                                                    <td><?= $blockList[$report['block_code']] ?></td>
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