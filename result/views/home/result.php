<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$resultSetting = app\models\ResultSetting::getSettings($type);
$photo = \app\models\SearchModel::getPhoto($result->OLROLL);
?>
<div class="col-md-10 col-xs-12 col-centered">
    <div class="exam-wrapper__container" data-rollnumber="<?= $result->OLROLL ?>">
        <div class="exam-wrapper--heading">
            <span class="logo">
                <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="NIOS logo" class="img-responsive" />
            </span>
            <?= $resultSetting->result_detail_heading ?>
        </div>
        <div class="exam-wrapper__details">
            <div class="exam-wrapper__details--personal-info">
                <ul>
                    <li>
                        <span class="title">Enrollment Number</span>
                        <span class="info"><?= Html::encode($result->OLROLL) ?></span>
                    </li>
                    <li>
                        <span class="title">Course</span>
                        <span class="info"><?php
                            $code = $result->OLROLL[0] . '' . $result->OLROLL[1];
                            if ($code == '92' || $code == '93') {
                                echo $result->OLROLL[6] == 3 ? 'Senior Secondary' : 'Secondary';
                            }
                            else {
                                echo $result->OLROLL[8] == 3 ? 'Senior Secondary' : 'Secondary';
                            }
                            ?></span>
                    </li>
                    <li>
                        <span class="title">Candidate Name</span>
                        <span class="info"><?= Html::encode($result->NAME) ?></span>
                    </li>
                    <?php
                    $code = $result->OLROLL[0] . '' . $result->OLROLL[1];
                    if ($code == '92' || $code == '93') {
                        if ($result->OLROLL[6] !== 3 && !empty($result->BDATE)) {
                            $date = \DateTime::createFromFormat('d/m/Y', $result->BDATE);
                            ?>
                            <li>
                                <span class="title">DOB</span>
                                <span class="info"><?= !empty($date) ? $date->format("d-m-Y") : $result->BDATE ?></span>
                            </li>  
                            <?php
                        }
                    }
                    else {
                        if ($result->OLROLL[8] !== 3 && !empty($result->BDATE)) {
                            ?>
                            <li>
                                <span class="title">DOB</span>
                                <span class="info"><?= $result->BDATE ?></span>
                            </li> 
                            <?php
                        }
                    }
					?>
                    <li>
                        <span class="title">Mother's Name</span>
                        <span class="info"><?= Html::encode($result->MNAME) ?></span>
                    </li>
                    <li>
                        <span class="title">Father's Name</span>
                        <span class="info"><?= Html::encode($result->FNAME) ?></span>
                    </li>
                    <li>
                        <span class="title">Examination Year</span>
                        <span class="info"><?= Html::encode($result->EX_YR) ?></span>
                    </li>
                    <li>
                        <span class="title">Examination Month/ Block</span>
                        <span class="info">
                            <?php
                            if ($result->ODE_MONTH == 'JUN-18A') {
                                echo "June 2018(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'JUN-18B') {
                                echo "June 2018(16-30)";
                            }
                            elseif ($result->ODE_MONTH == 'JUL-18A') {
                                echo "July 2018(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'JUL-18B') {
                                echo "July 2018(16-30)";
                            }
                            elseif ($result->ODE_MONTH == 'AUG-18A') {
                                echo "August 2018(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'AUG-18B') {
                                echo "August 2018(16-30)";
                            }
                            elseif ($result->ODE_MONTH == 'SEP-18A') {
                                echo "September 2018(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'SEP-18B') {
                                echo "September 2018(16-30)";
                            }
                            elseif ($result->ODE_MONTH == 'DEC-18A') {
                                echo "December 2018(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'DEC-18B') {
                                echo "December 2018(16-31)";
                            }
                            elseif ($result->ODE_MONTH == 'JAN-19A') {
                                echo "January 2019(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'JAN-19B') {
                                echo "January 2019(16-31)";
                            }
                            elseif ($result->ODE_MONTH == 'FEB-19A') {
                                echo "February 2019(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'FEB-19B') {
                                echo "February 2019(16-28)";
                            }
                            elseif ($result->ODE_MONTH == 'MAR-19A') {
                                echo "March 2019(01-15)";
                            }
                            elseif ($result->ODE_MONTH == 'MAR-19B') {
                                echo "March 2019(16-31)";
                            }
                            ?>
                        </span>
                    </li>
                </ul>
            </div>
            <div class="exam-wrapper__details--personal-photo">
                <div class="candidate--photo">
                    <figure><img src="<?= $photo; ?>" class="img-responsive" alt=""></figure>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="exam-wrapper__details--result">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Theory</th>
                                <th>Practical</th>
                                <th>TMA</th>
                                <th>Total</th>
                                <th>Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->OLSUB1 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB1) ?></td>
                                    <td><?= Html::encode($result->SUBNAME1) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH1) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR1) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA1) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT1) ?></td>
                                    <td><?= Html::encode($result->OLRES1) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB2 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB2) ?></td>
                                    <td><?= Html::encode($result->SUBNAME2) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH2) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR2) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA2) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT2) ?></td>
                                    <td><?= Html::encode($result->OLRES2) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB3 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB3) ?></td>
                                    <td><?= Html::encode($result->SUBNAME3) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH3) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR3) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA3) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT3) ?></td>
                                    <td><?= Html::encode($result->OLRES3) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB4 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB4) ?></td>
                                    <td><?= Html::encode($result->SUBNAME4) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH4) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR4) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA4) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT4) ?></td>
                                    <td><?= Html::encode($result->OLRES4) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB5 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB5) ?></td>
                                    <td><?= Html::encode($result->SUBNAME5) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH5) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR5) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA5) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT5) ?></td>
                                    <td><?= Html::encode($result->OLRES5) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB6 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB6) ?></td>
                                    <td><?= Html::encode($result->SUBNAME6) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH6) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR6) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA6) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT6) ?></td>
                                    <td><?= Html::encode($result->OLRES6) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB7 > 0): ?>
                                <tr>
                                    <td><?= Html::encode($result->OLSUB7) ?></td>
                                    <td><?= Html::encode($result->SUBNAME7) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TH7) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->PR7) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->TMA7) ?></td>
                                    <td align="right" style="text-align: right;"><?= Html::encode($result->OLTOT7) ?></td>
                                    <td><?= Html::encode($result->OLRES7) ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
                                    <div class="status">Result: <span class="status--bold"><?= $result->OLTRES ?></span></div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="exam-wrapper__details--result--optionSet">
                    <a class="hide" href="javascript:;"><span class="icon fa fa-phone"></span>Get result via SMS</a>
                    <a class="hide" href="javascript:;"><span class="icon fa fa-envelope"></span>Get result via email</a>
                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'resultform',
                                'action' => ['result-pdf'],
                                'enableClientValidation' => true,
                                'enableAjaxValidation' => false,
                    ]);
                    echo Html::hiddenInput('rollNumber', $result->OLROLL);
                    ?> 

                    <?php // Html::submitButton('<span class="icon fa fa-download"></span>Download PDF', ['class' => 'button', 'name' => 'sumbitBtn'])  ?>
                    <?php ActiveForm::end(); ?>

                </div>
                <div class="exam-wrapper__details--result--abbrivation--title text-center">
                    <?php 
                        if ($result->OLTRES == 'RW'){
                            if ($result->PTAG == 'FC') {
                                echo 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                            }
                            elseif ($result->PTAG == 'MC') {
                                echo 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                            }
                            elseif ($result->PTAG == 'FA') {
                                echo 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                            }
                            elseif ($result->PTAG == 'IT') {
                                echo 'Result withheld due to involved in Copying/use of unfairmeans';
                            }
                            elseif ($result->PTAG == 'CN') {
                                echo 'Result withheld due to Admission cancelled';
                            }
                            elseif ($result->PTAG == 'OL') {
                                echo 'Result withheld';
                            }
                            elseif ($result->PTAG == 'AW') {
                                echo 'Result withheld';
                            }
                            else {
                                echo '';
                            }
                        }
                        ?>
                </div>
                <div class="exam-wrapper__details--result--check-another">
                    <a onclick="location.reload();" style="cursor: pointer;">Check Another Result</a>
                </div>
                <div class="exam-wrapper__details--result--abbrivation">
                    <div class="exam-wrapper__details--result--abbrivation--title">Note: Abbreviations used against Result:</div>
                    <div class="exam-wrapper__details--result--abbrivation--list">
                        <span>P -- Passed</span>,
                        <span>AB -- Absent</span>,
                        <span>SYC -- Subject Yet to be Cleared</span>,
                        <span>SYCT -- Subject Yet to be Cleared in Theory</span>,
                        <span>SYCP -- Subject Yet to be Cleared in Practical</span>,
                        <span>TMA -- Tutor Marked Assignments</span>
                    </div>
                </div>
                <div class="exam-wrapper__details--result--disclaimer">
                    <div class="title">Disclaimer</div>
                    <div class="text">The Result published on the NET is provisional and subject to confirmation by <a href="http://www.nios.ac.in/" target="_blank">National Institute of Open Schooling</a> (NIOS).<span>NIOS is not responsible for any inadvertent error that may have cept in the Result being published on</span>NET. The details published on NET are for immediate information to the Learners.</div>
                </div>
            </div>
        </div>
    </div>
</div>
