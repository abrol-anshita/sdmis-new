<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

use common\models\report\TmaReports;
$tmaStatusArr = TmaReports::getTmsStatusDropdown();
$this->title = $tmaStatusArr[$model->received_by];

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
                    'target' => 'tma-report/tma-recieved-ai',
                ]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table-responsive scrolling">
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
                                <tr><td colspan="9"><p class="no-data text-center">No data found.</p></td></tr>
                            <?php endif;?>
                        </tbody>
                    </table>
                </div> 
            </div>
        </div>
    </section>
</div>