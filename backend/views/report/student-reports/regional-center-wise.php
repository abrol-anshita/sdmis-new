<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;


$this->title = 'Regional Center And Study Center Wise';


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Reports', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                  <a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/regional-center-wise']) ?>"></a>

                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure">
                            <div class="table__structure__head">

                                <?=
                                $this->render('partials/_search-form.php', [
                                    'model' => $model,
                                    'target' => 'regional-center-wise',
                                    'export' => '/report/student-reports/regional-center-wise-export'])
                                ?>
                            </div>
                            
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15"><div class="grid__results-summary"><div class="summary"><div class="summary">Showing <strong>1 - 20</strong> of <strong>28</strong> items.</div></div></div><div class="summary-actions"><ul class="pagination  cmr-10"><li class="page-item prev disabled"><span>Previous</span></li>
                            <li class="page-item active"><a class="page-link" href="/admin/cms/page/index?page=1" data-page="0">1</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/page/index?page=2" data-page="1">2</a></li>
                            <li class="page-item next"><a class="page-link" href="/admin/cms/page/index?page=2" data-page="1">Next</a></li></ul></div></div>
                            
                            <div class="table-responsive">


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

