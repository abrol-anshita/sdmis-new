<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'TMA Report';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', [
                    'model' => $model, 
                    'target' => 'tma',
                    'isTmaFee' => true
                ]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table-responsive scrolling">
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
                                <tr><td colspan="7"><p class="no-data text-center">No data found.</p></td></tr>
                            <?php endif;?>
                        </tbody>
                    </table>
                </div> 
            </div>
        </div>
    </section>
</div>