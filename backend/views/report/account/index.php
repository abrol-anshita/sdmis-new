<?php
$this->title = 'Account Report';

$courses = common\models\Course::getCourseDropdown();
$streams = common\models\Stream::getStreamDropdown();
$blocks = common\models\Block::getBlockDropdown();



$this->registerJs("AccountController.summary();");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Account Report (<?= date('d M Y', strtotime($model->from_date)) ?> - <?= date('d M Y', strtotime($model->to_date)) ?>)</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $model]) ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Account Head</th>
                                            <th>Month</th>
                                            <th>Regional Center</th>
                                            <th>Course</th>
                                            <th>Stream</th>
                                            <th>Block</th>
                                            <th>Bank(Mode)</th>
                                            <th class="scrolling__element head">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $total = 0;
                                        foreach($accounts as $account):?>
                                        <tr>
                                            <td><?= $account['account_head']?></td>
                                            <td><?= $account['month']?></td>
                                            <td><?= $account['regionalName']?></td>
                                            <td><?= !empty($courses[$account['course_code']]) ? $courses[$account['course_code']] : $account['course_code'] ?></td>
                                            <td><?= !empty($streams[$account['stream_code']]) ? $streams[$account['stream_code']] : $account['stream_code']?></td>
                                            <td><?= !empty($blocks[$account['block_code']]) ? $blocks[$account['block_code']] : $account['block_code']?></td>
                                            <td><?= $account['payee_bank']?></td>
                                            <td class="scrolling__element"><?= $account['amount']?></td>
                                        </tr>
                                        <?php $total = floatval($total) + floatval($account['amount']) ?>
                                        <?php endforeach;?>
                                        <tr class="bg__grey"><td colspan="7" ><b>Grand Total</b></td><td class="scrolling__element bg__grey"><strong><?= number_format($total, 2) ?></strong></td></tr>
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