<?php
$this->title = 'Admission Report Subject Wise';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-course-wise']) ?>"><?= 'Admission Report Course Wise'; ?></a></li>
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-subject-wise']) ?>"><?= $this->title; ?></a></li>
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
                                <?=
                                $this->render('partials/_search-form.php', [
                                    'model' => $model,
                                    'isExamFee' => true,
                                    'isPractical' => true,
                                    'subjectExport' => true,
                                    'isAdmissionReport' => true
                                ])
                                ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Regional Center</th>
                                            <th>State</th>
                                            <th>District</th>
                                            <th>Study Center</th>
                                            <?php foreach ($reports['subjectHeader'] as $subjectCode => $subjectName): ?>
                                                <th><?= $subjectName; ?></th>
                                            <?php endforeach; ?>
                                            <?php ?>
                                            <th>Total Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports['data'])): ?> 
                                            <?php
                                            $i = 1;
                                            $totalCount = 0;
                                            foreach ($reports['data'] as $report):
                                                $totalRowCount = 0;
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional'] ?></td>
                                                    <td><?= $report['stateName'] ?></td>
                                                    <td><?= $report['districtName'] ?></td>
                                                    <td><?= $report['studyCenterName'] ?></td>
                                                    <?php foreach ($report['subject'] as $total): ?>
                                                        <?php $totalRowCount += $total; ?>
                                                        <td><?= $total ?></td>
                                                    <?php endforeach; ?>
                                                    <td><?= $totalRowCount ?></td>
                                                    <?php $totalCount += $totalRowCount; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="75">
                                                    Total Count
                                                </td>
                                                <td>
                                                    <?= $totalCount; ?>
                                                </td>
                                            </tr>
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