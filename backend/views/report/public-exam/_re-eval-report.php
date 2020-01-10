<?php
$this->title = 'Re-evaluation Report';
$this->registerJs("ReportController.summary()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/recheck-report']) ?>">Recheck Report</a></li>
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/re-eval-report']) ?>">Re-evaluation Report</a></li>
                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Re-evaluation Report</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
                                <?=
                                $this->render('partials/_search-form.php', [
                                    'model' => $model,
                                    'target' => 're-eval-report',
                                    'isRecheckReval' => \common\models\StudentRecheckSubject::TYPE_REVALUATE,
                                ])
                                ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                           <th>#</th>
                                            <th>Region Code</th>
                                            <th>Region Name</th>
                                            <th>Course Name</th>
                                            <th>Enrollment No</th>
                                            <th>Subject Code</th>
                                            <th>Subject Name</th>
                                            <th>Exam Date</th>
                                            <th>Exam Block</th>
                                            <th>Exam Month</th>
                                            <th>Date Of Application</th>
                                            <th>Fee</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
                                            $i = 1;
                                            $total = 0;
                                            foreach ($reports as $report):
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['region_code'] ?></td>
                                                    <td><?= $report['region_name'] ?></td>
                                                    <td><?= $report['courseName'] ?></td>
                                                    <td><?= $report['enrollment_no'] ?></td>
                                                    <td><?= $report['subject_Code'] ?></td>
                                                    <td><?= $report['subjectName'] ?></td>
                                                    <td><?= $report['exam_date'] ?></td>
                                                    <td><?= $report['block_code'] ?></td>
                                                    <td><?= $report['block_code'] == common\models\Block::STREAM_1BLOCK_1_CODE ? 4 : 10; ?></td>
                                                    <td><?= $report['dateofapplication'] ?></td>
                                                    <td><?= $report['total_fee'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="5"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif; ?>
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