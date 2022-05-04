<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'User Activity Report';
$url =  Url::toRoute(['']);
$noDataClass = (count($records) <= 0) ? ' no-data' : '';
$regionalCenters = common\models\Regional::getRegionalCenterDropdown();

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
<?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
            <?= $this->render('partials/_search-activity-form.php', ['model' => $searchModel]) ?>
            
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <!-- <div class="section-head">
                                    <div class="section-head--title"><?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                               -->
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Academic Year</th>
                                            <th>Stream Block</th>
                                            <th>Region</th>
                                            <th>User Name</th>
                                            <th>Role</th>
                                            <th>Date</th>
                                            <th>Verified</th>
                                            <th>Doc. Required</th>
                                            <th>Rejected</th>
                                            <th>Approved</th>
                                            <th>All</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($records)): ?> 
                                            <?php
                                            $i = 1;
                                            $total = 0;
                                            $totalVerified = 0;
                                            $totalDocRequired = 0;
                                            $totalRejected = 0;
                                            $totalApproved = 0;
                                            foreach ($records as $record):
                                                $rowTotal = 0;
                                                $rowTotal = $record['verified'] + $record['doc_required'] + $record['rejecteded'] + $record['approved'];
                                                $total += $rowTotal;
                                                $totalVerified += $record['verified'];
                                                $totalDocRequired += $record['doc_required'];
                                                $totalRejected += $record['rejecteded'];
                                                $totalApproved += $record['approved'];
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $record['academic_year_code'] ?></td>
                                                    <td><?= 'Stream ' . $record['stream_code'] . ' Block ' . substr($record['block_code'], -1) ?></td>
                                                    <td><?= array_key_exists($record['regional_code'], $regionalCenters) ? $regionalCenters[$record['regional_code']] : ''; ?></td>
                                                    <td><?= $record['user_name'] ?></td>
                                                    <td><?= $record['role_name'] ?></td>
                                                    <td><?= 'All'; ?></td>
                                                    <td><?= $record['verified'] ?></td>
                                                    <td><?= $record['doc_required'] ?></td>
                                                    <td><?= $record['rejecteded'] ?></td>
                                                    <td><?= $record['approved'] ?></td>
                                                    <td><?= $rowTotal ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="7">
                                                    Total Count
                                                </td>
                                                <td>
                                                    <?= $totalVerified; ?>
                                                </td>
                                                <td>
                                                    <?= $totalDocRequired; ?>
                                                </td>
                                                <td>
                                                    <?= $totalRejected; ?>
                                                </td>
                                                <td>
                                                    <?= $totalApproved; ?>
                                                </td>
                                                <td>
                                                    <?= $total; ?>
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
    </section>
</div>