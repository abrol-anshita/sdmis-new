<?php
use yii\helpers\Html;

$this->title = 'TMA Report';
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
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', [
                                    'model' => $model, 
                                    'target' => 'tma',
                                    'isTmaFee' => true
                                ]) ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Region</th>
                                            <th>Course Name</th>
                                            <th>Enrollment No</th>
                                            <th>Subject Name</th>
                                            <th>Fee Date</th>
                                            <th>Fee Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php $i = 1; $total = 0; foreach($reports as $report):?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional'] ?></td>
                                                    <td><?= $report['courseName'] ?></td>
                                                    <td><?= $report['enrollmentNo'] ?></td>
                                                    <td><?= $report['subjectName'] ?></td>
                                                    <td><?= date('d-m-Y', $report['feeDate']) ?></td>
                                                    <td><?= Html::a('<i class="icon fa fa-download"></i> Receipt', ['/report/public-exam/tma-fee-receipt', 'enrollmentNo' => $report['enrollmentNo']], ['target' => '_blank']) ?></td>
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