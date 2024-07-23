<?php

use \yii\helpers\Url;
use yii\widgets\LinkPager;


$examTitle = $examType == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND ? "On Demand"  :"Public Exam" ;
$recheckTitle = $isRecheckReval == \common\models\StudentSubjectRecheck::TYPE_RECHECK ? "Recheck Report "  :"Reval Report " ;
$this->title = $recheckTitle . $examTitle;

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Report', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];


$this->registerJs("ReportController.summary()");

$examMonths = \common\models\StudentSubjectRecheck::getPublicExamBlocks();
if($examType == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND){
    $examMonths = \common\models\StudentSubjectRecheck::getOnDemandBlocks();
}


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
                <?= $this->render('partials/_search-form.php', [
                    'model' => $model, 
                    'target' => 'recheck-report-public-exam',
                    'isRecheckReval' => $isRecheckReval,
                    'exportCheck' => $exportCheck,
                    'examType' => $examType,
                    'examMonths' => $examMonths
                ]) ?>
            </div>
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                    <?php if($examType == \common\models\StudentSubjectRecheck::EXAM_TYPE_PUBLIC) : ?>
                    <li><a class="adm-c-tabbing__nav__link  <?= (isset($tab) && $tab === 'RCP')  ? 'active' : '' ?>" href="<?= \yii\helpers\Url::toRoute(['report/recheck-reval/recheck-report-public-exam']) ?>">Recheck Report Public Exam</a></li>
                    <li><a class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'RVP')  ? 'active' : '' ?> " href="<?= \yii\helpers\Url::toRoute(['report/recheck-reval/re-eval-report-public-exam']) ?>">Re-evaluation Report Public Exam</a></li>   
                     <?php endif; ?>
                    <?php if($examType == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND) : ?>
                    <li><a class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'RCD')  ? 'active' : '' ?>" href="<?= \yii\helpers\Url::toRoute(['report/recheck-reval/recheck-report-on-demand']) ?>">Recheck Report On Demand</a></li>
                    <li><a class="adm-c-tabbing__nav__link <?= (isset($tab) && $tab === 'RVD')  ? 'active' : '' ?> " href="<?= \yii\helpers\Url::toRoute(['report/recheck-reval/re-eval-report-on-demand']) ?>">Re-evaluation Report On Demand</a></li>   
                    <?php endif; ?>
                </ul>
               
                <div class="adm-c-readOnly__screen design1">
                 <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium"><?= $recheckTitle ?> <?= $examType == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND ? "On Demand"  :"Public Exam" ?></div>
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
                                            <th>Exam Year</th>
                                            <th>Exam Month</th>
                                            <th>RC</th>
                                            <th>Course</th>
                                            <th>Enrollment No</th>
                                            <th>Subject </th>
                                            <th>Applied Date</th>
                                            <th>Exam Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($reports)):?> 
                                        <?php $i = $srNo; $total = 0; foreach($reports as $report):?> 
                                        <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['exam_year'] ?></td>
                                                    <td><?= isset($examMonths[$report['exam_block']]) ? $examMonths[$report['exam_block']] : '' ?></td>
                                                    <td><?= $report['region_code'].' - '.$report['region_name'] ?></td>
                                                    <td><?= $report['courseName'] ?></td>
                                                    <td><?= $report['enrollment_no'] ?></td>
                                                    <td><?= $report['subject_Code'].' - '.$report['subjectName'] ?></td>
                                                    <td><?= date('d-m-Y', strtotime($report['dateofapplication'])) ?></td>
                                                    <td><?= date('d-m-Y', strtotime($report['examDate'])) ?></td>
                                                </tr>
                                        <?php endforeach; ?>
                                        <?php else:?>
                                            <tr><td colspan="11"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif;?>
                                    </tbody>
                                </table>
                        
                            </div>
                            
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                                <div class="grid__results-summary">
                                    <div class="summary">
                                        <div class="">Total Count <strong><?= $pages->totalCount ?></strong> items.</div>
                                    </div>
                                </div>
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