<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

$this->title = 'Regional Center And Study Center Wise';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/regional-center-wise']) ?>"><?= $this->title; ?></a></li>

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
                                    'target' => 'regional-center-wise',
                                    'export' => '/report/student-reports/regional-center-wise-export'])
                                ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Regional Center</th>
<!--                                            <th>State</th>
                                            <th>District</th>-->
                                            <th>Study Center</th>
                                            <th>Secondary</th>
                                            <th>Senior Secondary</th>
                                            <th>Total Count</th>
<!--                                            <th>Religion</th>
                                            <th>Social Category</th>
                                            <th>Type Of Disability</th>
                                            <th>Subject Name</th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
//                                            echo "<pre>";print_r(Yii::$app->request->get('page'));exit;
                                            if (is_null(Yii::$app->request->get('page')) || Yii::$app->request->get('page') == intval(1) || empty(Yii::$app->request->get('page'))) {
                                                $i = 1;
                                            }
                                            else {
                                                $a = Yii::$app->request->get('page') * intval(10);
                                                $b = $a - intval(19);
                                                $i = $a + $b;
                                            }
                                            $total = 0;
                                            $totalSecondary = 0;
                                            $totalSeniorSecondary = 0;
                                            foreach ($reports as $report):
                                                $total += $report['totalCount'];
                                                $totalSecondary += $report['secondary'];
                                                $totalSeniorSecondary += $report['seniorSecondary'];
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional'] ?></td>
        <!--                                                    <td><?= $report['stateName'] ?></td>
                                                    <td><?= $report['districtName'] ?></td>-->
                                                    <td><?= $report['studyCenterName'] ?></td>
                                                    <td><?= $report['secondary'] ?></td>
                                                    <td><?= $report['seniorSecondary'] ?></td>
                                                    <td><?= $report['totalCount'] ?></td>
        <!--                                                    <td><?= $report['ReligionName'] ?></td>
                                                    <td><?= $report['SocialName'] ?></td>
                                                    <td><?= $report['disabilityName'] ?></td>
                                                    <td><?= $report['SubjectName'] ?></td>-->
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="3">
                                                    Total Count
                                                </td>
                                                <td>
                                                    <?= $totalSecondary; ?>
                                                </td>
                                                <td>
                                                    <?= $totalSeniorSecondary; ?>
                                                </td>
                                                <td>
                                                    <?= $total; ?>
                                                </td>
                                            </tr>
                                            <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?> 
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

