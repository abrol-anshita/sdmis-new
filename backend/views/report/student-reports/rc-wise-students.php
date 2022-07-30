<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;
$this->title = 'Regional Center Wise'; 

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Reports', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
      <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
                 <a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/rc-wise-students']) ?>"></a>

                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
    
                                <?=
                                $this->render('partials/_search-form.php', [
                                    'model' => $model,
                                    'target' => 'rc-wise-students',
                                    'export' => '/report/student-reports/rc-wise-students-export'])
                                ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Regional Center</th>
                                            <th>Secondary</th>
                                            <th>Senior Secondary</th>
                                            <th>Total Count</th>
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
                                                    <td><?= $report['secondary'] ?></td>
                                                    <td><?= $report['seniorSecondary'] ?></td>
                                                    <td><?= $report['totalCount'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="2">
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
                                      
</div>

