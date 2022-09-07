<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;


$this->title = 'Admission Report Course Wise';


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
                <?= $this->render('partials/_search-form.php', [
                    'model' => $model, 
                    'isExamFee' => true, 
                    'isAdmissionReport' => true,
                    'target' => 'admission-course-wise',
                    ]) 
                ?>
            </div>
            <div class="adm-c-tabbing adm-c-tabbing-xs design5 withBorder flash_message-ajax">
                <ul class="adm-c-tabbing__nav js-navTabs nav-tabs nav u-flexed">
                    <li><a class="adm-c-tabbing__nav__link  active" href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-course-wise']) ?>"><?= $this->title; ?></a></li>
                    <li><a class="adm-c-tabbing__nav__link  " href="<?= \yii\helpers\Url::toRoute(['report/public-exam/admission-subject-wise']) ?>">Admission Report Subject Wise</a></li>   
                    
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
                                            <th>Secondary</th>
                                            <th>Senior Secondary</th>
                                            <th>Total Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php if(!empty($reports)):?> 
                                            <?php 
                                                $i = 1; 
                                                $total = 0;
                                                $totalSecondary = 0;
                                                $totalSeniorSecondary = 0; 
                                                foreach($reports as $report): 
                                                    $total += $report['totalCount'];
                                                    $totalSecondary += $report['secondary'];
                                                    $totalSeniorSecondary += $report['seniorSecondary'];
                                            ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $report['regional'] ?></td>
                                                    <td><?= $report['stateName'] ?></td>
                                                    <td><?= $report['districtName'] ?></td>
                                                    <td><?= $report['studyCenterName'] ?></td>
                                                    <td><?= $report['secondary'] ?></td>
                                                    <td><?= $report['seniorSecondary'] ?></td>
                                                    <td><?= $report['totalCount'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                                <tr>
                                                    <td colspan="5">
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
                                        <?php else:?>
                                            <tr><td colspan="8"><p class="no-data text-center">No data found.</p></td></tr>
                                        <?php endif;?>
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