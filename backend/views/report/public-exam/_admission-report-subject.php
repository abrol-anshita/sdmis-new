<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;


$this->title = 'Admission Report Subject Wise';


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Report', 'url' => Url::toRoute(['home/index'])];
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
                <?=
                $this->render('partials/_search-form.php', [
                    'model' => $model,
                    'isExamFee' => true,
                    'isPractical' => true,
                    'subjectExport' => true,
                    'isAdmissionReport' => true,
                    'target' => 'admission-subject-wise',
                ])
                ?>
            </div>
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                    <li><a class="adm-c-tabbing__nav__link  " href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-course-wise']) ?>">Admission Report Course Wise</a></li>
                    <li><a class="adm-c-tabbing__nav__link active " href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-subject-wise']) ?>"><?= $this->title; ?></a></li>   
                    
                </ul>

                <div class="adm-c-readOnly__screen design1">
                 <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium"><?= $this->title; ?></div>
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
                                            <th>Regional Center</th>
                                            <th>State</th>
                                            <th>District</th>
                                            <th>Study Center</th>
                                            <?php foreach ($reports['subjectHeader'] as $subjectCode => $subjectName): ?>
                                                <th><?= $subjectName; ?></th>
                                            <?php endforeach; ?>
                                            <?php ?>
                                            <th>Total Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports['data'])): ?> 
                                            <?php
                                            $i = 1;
                                            $totalCount = 0;
                                            foreach ($reports['data'] as $report):
                                                $totalRowCount = 0;
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional'] ?></td>
                                                    <td><?= $report['stateName'] ?></td>
                                                    <td><?= $report['districtName'] ?></td>
                                                    <td><?= $report['studyCenterName'] ?></td>
                                                    <?php foreach ($report['subject'] as $total): ?>
                                                        <?php $totalRowCount += $total; ?>
                                                        <td><?= $total ?></td>
                                                    <?php endforeach; ?>
                                                    <td><?= $totalRowCount ?></td>
                                                    <?php $totalCount += $totalRowCount; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="75">
                                                    Total Count
                                                </td>
                                                <td>
                                                    <?= $totalCount; ?>
                                                </td>
                                            </tr>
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