<?php

use common\models\ExamOnDemand;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;
$this->title = 'ODE Attendance Summary';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Exam Center Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

// print_r($model);

$queryParam = Yii::$app->request->queryParams;
$queryString = '?';
foreach ($queryParam as $key => $value) {
    if(!empty($value)) {
        foreach($value as $keyVal => $val){
            if(!empty($val)){
                $queryString .= $key . '[' .$keyVal.']=' . $val . '&';
            }
        }
    }
}

// print_r($queryString); die;
?>


<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head  flash_message-ajax">
                  
                  <a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/regional-center-wise']) ?>"></a>

                 
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                 <?=
                                $this->render('partials/_search-form.php', [
                                    'model' => $model,
                                    'target' => 'attendance',
                                    'export' => '/report/ode/regional-center-wise-export'
                                    ])
                                ?>
                            </div><div class="table-responsive scrolling">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>
                                            <?php if(isset($reports[0]['regional'])) : ?>
                                                Regional
                                            <?php elseif(isset($reports[0]['examCenter'])) : ?>
                                                ExamCenter
                                            <?php elseif(isset($reports[0]['subject'])) : ?>
                                                Subject
                                            <?php elseif(isset($reports[0]['enrollment_no'])) : ?>
                                                Student 
                                            <?php endif; ?>
                                            </th>
                                            <th>Present</th>
                                            <th>Absent</th>
                                            <th>Unfair</th>
                                            <?php if(!isset($reports[0]['enrollment_no'])) : ?>
                                                <th>Total Count</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
                                            $i =1;
                                            $total = 0;
                                            $present = 0;
                                            $absent = 0;
                                            $unfair = 0;
                                            foreach ($reports as $report):
                                                
                                                if(isset($report['enrollment_no'])){
                                                    if(!empty($report['present'])){
                                                        ++$present;
                                                    }elseif(!empty($report['absent'])){
                                                        ++$absent;
                                                    }elseif(!empty($report['unfair'])){
                                                        ++$unfair;
                                                    }
                                                }else{
                                                    $total += $report['total'];
                                                    $present += $report['present'];
                                                    $absent += $report['absent'];
                                                    $unfair += $report['unfair'];
                                                }
                                                ?> 
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td>
                                                        <?php if(isset($report['regional'])) : ?>
                                                            <a style="color: #337ab7" href="<?= $queryString . 'OdeReport[regional_code]=' . $report['regionalCode'] ?>"><?= $report['regional']; ?></a> 
                                                        <?php elseif(isset($report['examCenter'])) : ?>
                                                            <a style="color: #337ab7" href="<?= $queryString . 'OdeReport[exam_center_code]=' . $report['examCenterCode'] ?>"><?= $report['examCenter']; ?></a> 
                                                        <?php elseif(isset($report['subject'])) : ?>
                                                            <a style="color: #337ab7" href="<?= $queryString . 'OdeReport[subject_code]=' . $report['subjectCode'] ?>"><?= $report['subject']; ?></a> 
                                                         <?php else: ?>
                                                            <?= $report['enrollment_no'].'</br>'. $report['name'] ?>
                                                        <?php endif; ?> 
                                                    </td>
                                                    <td><?= $report['present'] ?></td>
                                                    <td><?= $report['absent'] ?></td>
                                                    <td><?= $report['unfair'] ?></td>
                                                    <?php if(!isset($report['enrollment_no'])) : ?>
                                                    <td><?= $report['total'] ?></td>
                                                    <?php endif; ?>

                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td colspan="2">
                                                    Total Count
                                                </td>
                                                <td>
                                                    <?= $present; ?>
                                                </td>
                                                <td>
                                                    <?= $absent; ?>
                                                </td>
                                                <td>
                                                    <?= $unfair; ?>
                                                </td>
                                                <?php if(!isset($reports[0]['enrollment_no'])) : ?>
                                                    <td>
                                                        <?= $total; ?>
                                                    </td>
                                                <?php endif; ?>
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

