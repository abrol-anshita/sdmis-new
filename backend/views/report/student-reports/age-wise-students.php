<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\data\Pagination;
$this->title = 'Age Wise Students'; 

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Reports', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$connection = Yii::$app->getDb();
$command = $connection->createCommand("SELECT 
CASE WHEN `rpt_enrollment_detail`.`rpt_sub_type` <8 THEN '<8'
WHEN `rpt_enrollment_detail`.`rpt_sub_type` >40 THEN '>40' ELSE `rpt_enrollment_detail`.`rpt_sub_type` END age,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 2 AND `rpt_enrollment`.gender = 1 THEN 	rpt_enrollment_detail.`no_of_student`	END) secondary_male,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 2 AND `rpt_enrollment`.gender = 2 THEN 	rpt_enrollment_detail.`no_of_student`	END) secondary_female,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 2 AND `rpt_enrollment`.gender = 3 THEN 	rpt_enrollment_detail.`no_of_student`	END) secondary_transgender,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 3 AND `rpt_enrollment`.gender = 1 THEN 	rpt_enrollment_detail.`no_of_student`	END) sr_secondary_male,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 3 AND `rpt_enrollment`.gender = 2 THEN 	rpt_enrollment_detail.`no_of_student`	END) sr_secondary_female,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 3 AND `rpt_enrollment`.gender = 3 THEN 	rpt_enrollment_detail.`no_of_student`	END) sr_secondary_transgender,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 11 AND `rpt_enrollment`.gender = 1 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_a_male,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 11 AND `rpt_enrollment`.gender = 2 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_a_female,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 11 AND `rpt_enrollment`.gender = 3 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_a_transgender,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 21 AND `rpt_enrollment`.gender = 1 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_b_male,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 21 AND `rpt_enrollment`.gender = 2 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_b_female,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 21 AND `rpt_enrollment`.gender = 3 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_b_transgender,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 31 AND `rpt_enrollment`.gender = 1 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_c_male,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 31 AND `rpt_enrollment`.gender = 2 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_c_female,
SUM(CASE WHEN `rpt_enrollment`.`course_code` = 31 AND `rpt_enrollment`.gender = 3 THEN 	rpt_enrollment_detail.`no_of_student`	END) obe_c_transgender
FROM rpt_enrollment
JOIN rpt_enrollment_detail ON rpt_enrollment.id = rpt_enrollment_detail.`rpt_enrollment_id`
WHERE rpt_enrollment.`academic_year_code`= 2021
GROUP BY CASE WHEN `rpt_enrollment_detail`.`rpt_sub_type` <8 THEN '<8'
WHEN `rpt_enrollment_detail`.`rpt_sub_type` >40 THEN '>40' ELSE `rpt_enrollment_detail`.`rpt_sub_type` END
ORDER BY  `rpt_enrollment_detail`.`rpt_sub_type`");

$arrKeys = ['secondary_male' ,'secondary_female', 'secondary_transgender', 'sr_secondary_male', 'sr_secondary_female', 'sr_secondary_transgender', 'obe_a_male', 'obe_a_female', 'obe_a_transgender', 'obe_b_male', 'obe_b_female', 'obe_b_transgender', 'obe_c_male', 'obe_c_female', 'obe_c_transgender']; //'age', 

$reports = $command->queryAll();
// echo '<pre>'; print_r($reports);die;

?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
      <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
                 <a href="<?= \yii\helpers\Url::toRoute(['report/student-reports/age-wise-students']) ?>"></a>

                    <section class="adm-c-tableGrid__container">
                        <div class="adm-c-tableGrid__box table-responsive">
                            <div class="table__structure__head">    
                                <?php
                                // $this->render('partials/_search-form.php', [
                                //     'model' => $model,
                                //     'target' => 'rc-wise-students',
                                //     'export' => '/report/student-reports/rc-wise-students-export'])
                                ?>
                            </div>      
                            <style>
                                th {
                                    text-align: center !important;
                                    border: 1px solid #000 !important;
                                }
                                td {
                                    text-align: right !important;
                                    border: 1px solid #000 !important;
                                }
                            </style>                      
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th colspan="17">Enrolment by Age - Year 2021-22 (Courses Level A, Level B, Level C, Secondary and Sr Secondary)</th>
                                        </tr>
                                        <tr>
                                            <!-- <th></th> -->
                                            <th></th>
                                            <th colspan="3">Secondary</th>
                                            <th colspan="3">Sr Secondary</th>
                                            <th colspan="3">Level A Class 3</th>
                                            <th colspan="3">Level B Class 5</th>
                                            <th colspan="3">Level A Class 8</th>
                                        </tr>
                                        <tr>
                                            <!-- <th>Sr No</th> -->
                                            <th>Age</th>
                                            <th>Female</th>
                                            <th>Male</th>
                                            <th>Transgender</th>
                                            <th>Female</th>
                                            <th>Male</th>
                                            <th>Transgender</th>
                                            <th>Female</th>
                                            <th>Male</th>
                                            <th>Transgender</th>
                                            <th>Female</th>
                                            <th>Male</th>
                                            <th>Transgender</th>
                                            <th>Female</th>
                                            <th>Male</th>
                                            <th>Transgender</th>
                                            <th>Grand Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reports)): ?> 
                                            <?php
                                            $grandTotal = 0;
                                            $rowTotal = 0;
                                            $colTotalArr = [];
                                            foreach ($reports as $ri=> $report):
                                                $rowTotal = 0;
                                                $ageKey = $report['age'];
                                                unset($report['age']);
                                                ?>
                                                <tr>
                                                    <!-- <td><?= $ri++; ?></td> -->
                                                    <td><?= $ageKey; ?></td>
                                                    <?php
                                                    foreach($arrKeys as $rk):
                                                        $rv = (int) $report[$rk];
                                                        $rowTotal += $rv;
                                                        if (!isset($colTotalArr[$rk])) {
                                                            // var_dump($rk)
                                                            $colTotalArr[$rk] = $rv;
                                                        } else {
                                                            $colTotalArr[$rk] += $rv;
                                                        }
                                                    ?>
                                                    <td><?= ($rv?$rv:'-') ?></td>
                                                    <?php endforeach; ?>
                                                    <td><?= $rowTotal ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr>
                                                <td>Grand Total</td>
                                                <?php foreach($arrKeys as $rk): 
                                                    $grandTotal += (int) $colTotalArr[$rk];
                                                    ?>
                                                    <td><?= ($colTotalArr[$rk]?$colTotalArr[$rk]:'-') ?></td>
                                                <?php endforeach; ?>
                                                <td><?= $grandTotal ?></td>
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

