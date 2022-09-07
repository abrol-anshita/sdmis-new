<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'Re-evaluation Report';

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
                    'target' => 're-eval-report',
                    'isRecheckReval' => \common\models\StudentRecheckSubject::TYPE_REVALUATE,
                ])
                ?>
            </div>
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                    <li><a class="adm-c-tabbing__nav__link  " href="<?= \yii\helpers\Url::toRoute(['report/public-exam/recheck-report']) ?>">Recheck Report</a></li>
                    <li><a class="adm-c-tabbing__nav__link  active" href="<?= \yii\helpers\Url::toRoute(['report/public-exam/re-eval-report']) ?>">Re-evaluation Report</a></li>   
                    
                </ul>

                <div class="adm-c-readOnly__screen design1">
                 <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Re-evaluation Report</div>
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
                                            <th>Region Code</th>
                                            <th>Region Name</th>
                                            <th>Course Name</th>
                                            <th>Enrollment No</th>
                                            <th>Subject Code</th>
                                            <th>Subject Name</th>
                                            <th>Exam Date</th>
                                            <th>Exam Block</th>
                                            <th>Exam Month</th>
                                            <th>Date Of Application</th>
                                            <th>Fee</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
                                            $i = 1;
                                            $total = 0;
                                            foreach ($reports as $report):
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['region_code'] ?></td>
                                                    <td><?= $report['region_name'] ?></td>
                                                    <td><?= $report['courseName'] ?></td>
                                                    <td><?= $report['enrollment_no'] ?></td>
                                                    <td><?= $report['subject_Code'] ?></td>
                                                    <td><?= $report['subjectName'] ?></td>
                                                    <td><?= $report['exam_date'] ?></td>
                                                    <td><?= $report['block_code'] ?></td>
                                                    <td><?= $report['block_code'] == common\models\Block::STREAM_1BLOCK_1_CODE ? 4 : 10; ?></td>
                                                    <td><?= $report['dateofapplication'] ?></td>
                                                    <td><?= $report['total_fee'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="5"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                        
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
 </section>
</div>