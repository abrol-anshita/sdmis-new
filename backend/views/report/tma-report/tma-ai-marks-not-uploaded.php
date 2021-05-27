<?php
use yii\helpers\Html;
use common\models\report\TmaReports;
$tmaStatusArr = TmaReports::getTmsStatusDropdown();
$this->title = $tmaStatusArr[$model->received_by];
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                   <ul class="nav nav-tabs" style="background: #ddd;">
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/tma']) ?>"><?= $this->title; ?></a></li>
                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <diva class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', [
                                    'model' => $model, 
                                    'target' => 'tma-report/tma-recieved-ai',
                                ]) ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Region</th>
                                            <th>AI</th>
                                            <th>Enrollment No</th>
                                            <th>Course Name</th>
                                            <th>TMA Marks by AI</th>
                                            <th>TMA Marks by RC</th>
                                            <th>TMA Redd By</th>
                                            <th>Total Subject</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php $i = 1; $total = 0; foreach($reports as $report):?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional_code'] .'-'. $report['RCName'] ?></td>
                                                    <td><?= $report['code'] .'-'. $report['AIName'] ?></td>
                                                    <td><?= $report['enrol'] ?></td>
                                                    <td><?= $report['Course'] ?></td>
                                                    <td><?= $report['TMAMarksbyAI'] ?></td>
                                                    <td><?= $report['TMAMarksbyRC'] ?></td>
                                                    <td><?= $report['TMAReddBy'] ?></td>
                                                    <td><?= $report['totsub'] ?></td>
                                                </tr>
                                        <?php endforeach; ?>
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