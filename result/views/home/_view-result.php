<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$photo = \result\models\SearchModel::getPhoto($result['enrollment_no']);
$resultPenaltyTags = \common\models\ListType::findByListType(\common\models\ListType::RESULT_PENALTY_TAG);

$params = [];
$totalMarks = 0;
if (!empty($result['exam_year'])) {
    $params ['ExamYear'] = $result['exam_year'];
}
if (!empty($result['enrollment_no'])) {
    $params ['EnrollmentNo'] = $result['enrollment_no'];
}
if (!empty($result['student_name'])) {
    $params ['Name'] = $result['student_name'];
}
if (!empty($result['mother_name'])) {
    $params ['MotherName'] = $result['mother_name'];
}
if (!empty($result['father_name'])) {
    $params ['FatherName'] = $result['father_name'];
}
foreach ($resultSubjects as $key => $subject){
    $totalMarks += $subject['total_marks'];
    $params['sub'.++$key] = $subject['subject_code']."-".$subject['total_marks']."-".\result\models\ResultSubject::getResultOutcome($subject['is_result']);
}
$params['totalMarks'] = 'Total-'.$totalMarks;
$params['result'] = result\models\Result::getFinalResult($result['final_result']);
$params = serialize($params);

?>
<style>
    img.icone {
        width: 122px;
        height: 157px;
        overflow: hidden;
    }
</style>
<div class="col-md-10 col-xs-12 col-centered">
    <div style="width:710px; padding:10px; background: #ffffff;  margin:auto; margin-top:5mm; border:1px #000 solid; " id="exam-wrapper__container" data-rollnumber="<?= $result['enrollment_no'] ?>">
        <table style="width:100%" width="100%" cellspacing="0" cellpadding="0">
            <tbody>
                <tr>
                    <td width="100%" valign="top" align="left">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="width:20%;" valign="middle" align="left"></td>
                                    <td style="width:80%;" valign="middle" align="left"><img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" style="margin-left:10mm;" align="middle"></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:15px; padding-bottom:22px;" width="100%" valign="top" align="left">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tbody><tr>
                                    <td style="width:100%; text-align:center; color:#ffffff; font-size:11pt; padding: 10px 0px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle">Academic Examination Result</td>

                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="width:70%; float: left; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left"><table width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tbody>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Enrolment No</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;" valign="top"><?= $result['enrollment_no'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Course</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;" valign="top"><?php
                                                        $code = $result['enrollment_no'][0] . '' . $result['enrollment_no'][1];
                                                        if ($code == '92' || $code == '93') {
                                                            echo $result['enrollment_no'][6] == 3 ? 'Senior Secondary' : 'Secondary';
                                                        }
                                                        else {
                                                            echo $result['enrollment_no'][8] == 3 ? 'Senior Secondary' : 'Secondary';
                                                        }
                                                        ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Candidate Name</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= Html::encode($result['student_name']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">DOB</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <?php
                                                    $code = $result['enrollment_no'][0] . '' . $result['enrollment_no'][1];
                                                    if ($code == '92' || $code == '93') {
                                                        if ($result['enrollment_no'][6] !== 3 && !empty($result['date_of_birth'])) {
                                                            $date = \DateTime::createFromFormat('d/m/Y', $result['date_of_birth']);
                                                            ?>
                                                            <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= !empty($date) ? $date->format("d-m-Y") : $result['date_of_birth'] ?></td> 
                                                            <?php
                                                        }
                                                    }
                                                    else {
                                                        if ($result['enrollment_no'][8] !== 3 && !empty($result['date_of_birth'])) {
                                                            ?>
                                                            <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= $result['date_of_birth'] ?></td> 

                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Mother's Name</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= ucwords($result['mother_name']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Father's Name</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= ucwords($result['father_name']) ?></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Examination Year</td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= $result['exam_year'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Examination Month/ Block </td>
                                                    <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                    <td style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top">
                                                        <?php
                                                        $publicExamCode = \result\models\ResultBasket::publicExamMonthCodeList($result['exam_month']);
                                                        if (empty($publicExamCode)) {
                                                            $publicExamCode = \result\models\ResultBasket::onDemandExamMonthCodeList($result['exam_month']);
                                                        }
                                                        echo $publicExamCode;
                                                        ?>

                                                    </td>
                                                </tr> 
                                            </tbody>
                                        </table>
                                    </td> 
                                    <td style="width:30%; padding-left:0mm; vertical-align:top; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="right">
                                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="vertical-align:top; text-align:right; ">
                                                <img src="<?= $photo; ?>" class="icone">
                                                <img style="margin-bottom: 4px;" src="<?= yii\helpers\Url::toRoute(['home/qrcode', 'params' => $params]); ?>" />
                                                <span style="font-size: 12px; display:block; font-weight: bold; margin-bottom: 4px;">Do not fold or temper</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:5mm; padding-bottom:4mm">
                        <table style="width:100%;  border: solid 0.264583333mm #000000;" cellspacing="0">
                            <tbody>

                                <tr> 
                                    <td style="width:20%; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Subject Code</td>
                                    <td style="width:40%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Subject Name</td>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Theory</td>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Practical</td>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">TMA</td>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Total</td>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Result</td>
                                </tr>
                                <?php foreach ($resultSubjects as $subject): ?>
                                    <tr> 
                                        <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= $subject['subject_code'] ?></td>
                                        <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= $subject['subjectName'] ?></td>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= $subject['theory_marks'] ?></td>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= $subject['practical_marks'] ?></td>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= $subject['tma_marks'] ?></td>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= $subject['total_marks'] ?></td>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= $subject['total_marks'] ?></td>
                                        <!-- <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= \result\models\ResultSubject::getResultOutcome($subject['is_result']) ?></td> -->
                                    </tr>
                                <?php endforeach; ?>
                                <tr> 
                                    <td colspan="7" style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000; background: #efefef;  padding:2mm; font-weight:bold; text-align:center;">Result: <span><?= result\models\Result::getFinalResult($result['final_result']) ?></span></td>
                                </tr>
                                <?php if (!empty($penaltyType) && !empty($penaltyType->name)): ?>
                                    <tr> 
                                        <td colspan="7" style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000; background: #efefef;  padding:2mm; font-weight:bold; text-align:center;">Note: <span><?= !empty($penaltyType->name) ? $penaltyType->name : '' ?></span></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </td>
                </tr> 
            </tbody>
        </table>
        <div class="data--wrap">
            <table style="width:100%;" cellspacing="0" cellpadding="0">
                <?php
                $message = null;
                if (!empty($result['penalty_tag'])) {
                    foreach ($resultPenaltyTags as $tags) {
                        if ($result['penalty_tag'] == $tags['name']) {
                            $message = $tags['description'];
                        }
                    }
                }
                ?>
                <?php if (!empty($message)): ?>
                    <tr>
                        <td colspan="2" style="text-align: center; font-size: 10pt; ">
                            <strong><?= $message; ?></strong>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="2" style="text-align: center; font-size: 10pt; ">
                        <a href="<?= Yii::$app->request->referrer; ?>" style="cursor: pointer;"><strong> Check Another Result </strong></a>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center; font-size: 10pt; ">
                        <strong>Note: Abbreviations used against Result:</strong>
                    </td>

                </tr>
                <tr><td colspan="2"  height="10px"></td></tr>
                <tr>
                    <td colspan="2"  style="text-align: center; font-size: 9pt; color: #000000;">
                        P -- Passed, NC -- Not computable as the required data for result calculation is unavailable, AB -- Absent, SYC -- Subject Yet to be Cleared, SYCT -- Subject Yet to be Cleared in Theory, SYCP -- Subject Yet to be Cleared in Practical, TMA -- Tutor Marked Assignments  IMPR -- Pass and Appeared for Improvement  ADDL -- Pass and Appeared for Additional Subject, RW -- Result Withheld, RL -- Result Later, SF - Short Fee pending, UFM -- Unfair Means Case.
                    </td>
                </tr>
                <tr><td colspan="2"  height="10px"></td></tr>
                <tr>
                    <td style="font-size: 10pt; font-weight: bold;" valign="top">Disclaimer</td>
                    <td style="text-align: center; font-size: 9pt; color: #000000;">
                        The Result published on the website is provisional and subject to confirmation by National Institute of Open Schooling. NIOS is not responsible for any inadvertent error that might have crept in the Result published on the website. The details published on the website are for immediate information only.
                    </td>
                </tr>

            </table>
            <p></p>
        </div>
    </div>

</div>
<div class="buttonSection hidden-print" style="width:100%; text-align:center;">
    <a onclick="window.print();" href="javascript:;" class="print">Print</a>
</div>
</div>