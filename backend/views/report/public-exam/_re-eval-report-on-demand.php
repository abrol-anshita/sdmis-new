<?php

use \yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Re-evaluation Report On-Demand';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Report', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];


$this->registerJs("ReportController.summary()");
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
                <?=
                $this->render('partials/_search-form.php', [
                    'model' => $model,
                    'target' => 're-eval-report-on-demand',
                    'isRecheckReval' => \common\models\StudentRecheckSubject::TYPE_REVALUATE,
                    'exportCheck' => \common\models\StudentRecheckSubject::EXPORT_RE_EVAL_ON_DEMAND,
                ])
                ?>
            </div>
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                    <li><a class="adm-c-tabbing__nav__link  " href="<?= \yii\helpers\Url::toRoute(['report/public-exam/recheck-report-on-demand']) ?>">Recheck Report On-Demand</a></li>
                    <li><a class="adm-c-tabbing__nav__link  active" href="<?= \yii\helpers\Url::toRoute(['report/public-exam/re-eval-report-on-demand']) ?>">Re-evaluation Report On-Demand</a></li>   
                    
                </ul>

                <div class="adm-c-readOnly__screen design1">
                 <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Re-evaluation Report On-Demand</div>
                        </div>
                    </div>
                 </div>
                 <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                    <div class="adm-c-tableGrid__wrapper">
                        <div class="adm-c-tableGrid__container">
                            <div class="adm-c-tableGrid__box table-responsive withScroll">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Region Code/Name</th>
                                            <th>Course Name</th>
                                            <th>Enrollment No</th>
                                            <th>Subject Code/Name</th>
                                            <th>Exam Date</th>
                                            <th>Exam Block</th>
                                            <th>Exam Month</th>
                                            <th>Date Of Application</th>
                                            <th>Academic Year</th>
                                            <th>Account Head</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
                                            $i = 1;
                                            $total = 0;
                                            foreach ($reports as $report):
                                                if($report['block_code'] == common\models\Block::STREAM_3BLOCK_1_CODE){
                                                    $block = 'Stream-3 Block-1';
                                                }elseif($report['block_code'] == common\models\Block::STREAM_3BLOCK_2_CODE){
                                                    $block = 'Stream-3 Block-2';
                                                }elseif($report['block_code'] == common\models\Block::STREAM_4BLOCK_1_CODE){
                                                    $block = 'Stream-4 Block-1';
                                                }elseif($report['block_code'] == common\models\Block::STREAM_4BLOCK_2_CODE){
                                                    $block = 'Stream-4 Block-2';
                                                }
                                                
                                                $months = [
                                                    'JAN',
                                                    'FEB',
                                                    'MAR',
                                                    'APRIL',
                                                    'MAY',
                                                    'JUN',
                                                    'JUL',
                                                    'AUG',
                                                    'SEP',
                                                    'OCTOBER',
                                                    'NOV',
                                                    'DEC'
                                                ];
                                                
                                                $explodedHead = explode('_', $report['AccountHead']);
                                                $examMonth = array_filter($explodedHead,function ($month) use ($months) {
                                                    return in_array($month, $months);
                                                });
                                                $examMonthKey = array_keys($examMonth)[0];
                                                $monthBlock = !empty($explodedHead[$examMonthKey + 1]) ? ('_'.$explodedHead[$examMonthKey + 1]) : '';
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['region_code'].'-'.$report['region_name'] ?></td>
                                                    <td><?= $report['courseName'] ?></td>
                                                    <td><?= $report['enrollment_no'] ?></td>
                                                    <td><?= $report['subject_Code'].'-'.$report['subjectName'] ?></td>
                                                    <td><?= $report['exam_date'] ?></td>
                                                    <td><?= $block ?></td>
                                                    <td><?= array_values($examMonth)[0]. $monthBlock ?></td>
                                                    <td><?= $report['dateofapplication'] ?></td>
                                                    <td><?= $report['academic_year_code'] ?></td>
                                                    <td><?= $report['AccountHead'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="11"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                        
                            </div>
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                                <div class="summary-actions">
                                    <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
 </section>
</div>