<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Stream wise counters';
$url =  Url::toRoute(['/medium/save']);


$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
// $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
// $this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="page-main-content">
    <section class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive withScroll">
                      
                
                            <div class="grid-view">
                                <div class="c-table__elements c-table__elements--withborder">
                                <div class="c-table__elements-gridinfo">
                                    <div class="c-table__elements-gridinfo">
                                    <div class="grid__results">
                                        <div class="grid__results-summary d-none">
                                            <div class="summary">
                                            <div class="summary">Showing <strong>1 - 5</strong> of <strong>5</strong> items.</div>
                                        </div>             
                                    </div>    
                                  
                                 </div>
                                    </div>
                                </div>
                                <div class="table-responsive table-responsive-xl js-table-scrolling ">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Total</th>
                                                <th>Unpaid</th>
                                                <th>Paid</th>
                                                <th>Approved</th>
                                                <th>Verified</th>
                                                <th>Approved(%)</th>
                                                <th>Verified(%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($counters as $key => $classWise): ?>
                                                <?php if($key  != 'grand-total'): ?>
                                                    <tr>
                                                        <td colspan="8" class="title_center table-secondary"><?= strtoupper($key) ?></td>
                                                    </tr>
                                                    <?php foreach ($classWise as $class => $count): ?>
                                                        <tr>
                                                            <td class="<?= ($class == 'total') ? 'info' : '' ?>"><?= strtoupper($class) ?></td>
                                                            <td class="total <?= ($class == 'total') ? 'info' : '' ?>"><?= $count['total']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'info' : '' ?>"><?= $count['unpaid']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'info' : '' ?>"><?= $count['paid']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'info' : '' ?>"><span class="fa fa-check-circle check_box"></span><?= $count['approved']; ?></td>
                                                            <td class="approve <?= ($class == 'total') ? 'info' : '' ?>"><span class="fa fa-check-circle check_box"></span><?= $count['verified']; ?></td>
                                                            <td class="<?= ($class == 'total') ? 'info' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['approved']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                            <td class="<?= ($class == 'total' ) ? 'info' : '' ?>">
                                                                <?= (!empty($count['paid'])) ? round(sprintf('%0.2f', (($count['verified']/$count['paid'])*100))) .'%' : 0 . '%'; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr class="table-success"> 
                                                        <td class="total-count d2 table-bottom">Grand Total</td>
                                                        <td class="total-count d2"><?= $classWise['total']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['unpaid']; ?></td>
                                                        <td class="total-count d2"><?= $classWise['paid']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle check_box"></span><?= $classWise['approved']; ?></td>
                                                        <td class="total-count d2 approve"><span class="fa fa-check-circle check_box"></span><?= $classWise['verified']; ?></td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['approved']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                        <td class="total-count d2">
                                                            <?= (!empty($classWise['paid'])) ? round(sprintf('%0.2f', (($classWise['verified']/$classWise['paid'])*100))) . '%' : 0 . '%'; ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                             </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
