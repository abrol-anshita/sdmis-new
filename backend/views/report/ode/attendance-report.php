<?php

use common\models\ExamOnDemand;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;

// print_r($model);
$this->title = 'ODE Attendance Summary';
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
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <ul class="nav nav-tabs" style="background: #ddd;">
                        <li class="active"><a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/regional-center-wise']) ?>"><?= $this->title; ?></a></li>

                    </ul>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search hide"></i>Filters <i class="icon fa fa-search"></i></div>
                                    </div>
                                </div>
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
    </section>
</div>

