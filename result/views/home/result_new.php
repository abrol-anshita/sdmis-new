<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Result';
$resultSetting = result\models\ResultSetting::getSettings($type);
$photo = \result\models\SearchModel::getPhoto($result->OLROLL);

$params = [];
$course = \result\models\SearchModel::getCourseName($result->OLROLL);
$totalMarks = 0;
if (!empty($result->EX_YR)) {
    $params ['ExamYear'] = $result->EX_YR;
}
if (!empty($result->OLROLL)) {
    $params ['EnrollmentNo'] = $result->OLROLL;
}
if (!empty($result->NAME)) {
    $params ['Name'] = $result->NAME;
}
if (!empty($result->MNAME)) {
    $params ['MotherName'] = $result->MNAME;
}
if (!empty($result->FNAME)) {
    $params ['FatherName'] = $result->FNAME;
}
if($result->OLSUB1 > 0){
    if(is_numeric($result->OLTOT1)){
        $totalMarks += $result->OLTOT1;
    }
    $params['sub1'] = $result->OLSUB1."-".$result->OLTOT1."-".$result->OLRES1;
}
if($result->OLSUB2 > 0){
    if(is_numeric($result->OLTOT2)){
        $totalMarks += $result->OLTOT2;
    }
    $params['sub2'] = $result->OLSUB2."-".$result->OLTOT2."-".$result->OLRES2;
}
if($result->OLSUB3 > 0){
    if(is_numeric($result->OLTOT3)){
        $totalMarks += $result->OLTOT3;
    }
    $params['sub3'] = $result->OLSUB3."-".$result->OLTOT3."-".$result->OLRES3;
}
if($result->OLSUB4 > 0){
    if(is_numeric($result->OLTOT4)){
        $totalMarks += $result->OLTOT4;
    }
    $params['sub4'] = $result->OLSUB4."-".$result->OLTOT4."-".$result->OLRES4;
}
if($result->OLSUB5 > 0){
    if(is_numeric($result->OLTOT5)){
        $totalMarks += $result->OLTOT5;
    }
    $params['sub5'] = $result->OLSUB5."-".$result->OLTOT5."-".$result->OLRES5;
}
if($result->OLSUB6 > 0){
    if(is_numeric($result->OLTOT6)){
        $totalMarks += $result->OLTOT6;
    }
    $params['sub6'] = $result->OLSUB6."-".$result->OLTOT6."-".$result->OLRES6;
}
if($result->OLSUB7 > 0){
    if(is_numeric($result->OLTOT7)){
        $totalMarks += $result->OLTOT7;
    }
    $params['sub7'] = $result->OLSUB7."-".$result->OLTOT7."-".$result->OLRES7;
}
$params['totalMarks'] = 'Total-'.$totalMarks;
$params['result'] = $result->OLTRES;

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
<div style="width:710px; padding:10px; background: #ffffff;  margin:auto; margin-top:5mm; border:1px #000 solid; " id="exam-wrapper__container" data-rollnumber="<?= $result->OLROLL ?>">
    <table style="width:100%" width="100%" cellspacing="0" cellpadding="0">
        <tbody>
            <tr>
                <td width="70%" valign="top" align="left">
                    <table style="width:100%;" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                <td style="width:25%; vertical-align: middle;" valign="middle" align="left"><?= isset($result->result_date) ? 'Result Declaration Date-'.$result->result_date : '' ?></td>
                                <td style="width:50%;" valign="middle" align="left"><img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" style="margin-left:10mm;" align="middle"></td>
                                <td style="width:25%; vertical-align: middle;" valign="middle" align="left">Print Date-<?= date('d-m-Y') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="padding-top:10px; padding-bottom:10px;" width="100%" valign="top" align="left">
                    <table style="width:100%;" cellspacing="0" cellpadding="0">
                        <tbody><tr>
                                <td style="width:100%; text-align:center; color:#ffffff; font-size:11pt; padding: 10px 0px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><?= $resultSetting->result_detail_heading ?></td>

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
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Enrolment No</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;" valign="top"><?= Html::encode($result->OLROLL) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Course</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;" valign="top">
                                                    <?= $course; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Candidate Name</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= Html::encode($result->NAME) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">DOB</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <?php
                                                $code = $result->OLROLL[0] . '' . $result->OLROLL[1];
                                                if ($code == '92' || $code == '93') {
                                                    if ($result->OLROLL[6] !== 3 && !empty($result->BDATE)) {
                                                        $date = \DateTime::createFromFormat('d/m/Y', $result->BDATE);
                                                        ?>
                                                        <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= !empty($date) ? $date->format("d-m-Y") : $result->BDATE ?></td> 
                                                        <?php
                                                    }
                                                }
                                                else {
                                                    if ($result->OLROLL[8] !== 3 && !empty($result->BDATE)) {
                                                        ?>
                                                        <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= $result->BDATE ?></td> 

                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Mother's Name</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= Html::encode($result->MNAME) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Father's Name</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= Html::encode($result->FNAME) ?></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Examination Year</td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top"><?= Html::encode($result->EX_YR) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" valign="top"><div style="height:3mm"></div></td>
                                            </tr>
                                            <tr>
                                                <td style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top">Examination Month/ Block </td>
                                                <td style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;" valign="top" align="left"> :</td>
                                                <td style="width:61%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;" valign="top">
                                                    <?= Html::encode($result->ODE_MONTH); ?>
                                                    <?php
//                                                        if ($result->ODE_MONTH == 'JUN-18A') {
//                                                            echo "June 2018(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'JUN-18B') {
//                                                            echo "June 2018(16-30)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'JUL-18A') {
//                                                            echo "July 2018(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'JUL-18B') {
//                                                            echo "July 2018(16-30)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'AUG-18A') {
//                                                            echo "August 2018(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'AUG-18B') {
//                                                            echo "August 2018(16-30)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'SEP-18A') {
//                                                            echo "September 2018(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'SEP-18B') {
//                                                            echo "September 2018(16-30)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'DEC-18A') {
//                                                            echo "December 2018(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'DEC-18B') {
//                                                            echo "December 2018(16-31)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'JAN-19A') {
//                                                            echo "January 2019(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'JAN-19B') {
//                                                            echo "January 2019(16-31)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'FEB-19A') {
//                                                            echo "February 2019(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'FEB-19B') {
//                                                            echo "February 2019(16-28)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'MAR-19A') {
//                                                            echo "March 2019(01-15)";
//                                                        }
//                                                        elseif ($result->ODE_MONTH == 'MAR-19B') {
//                                                            echo "March 2019(16-31)";
//                                                        }
                                                    ?>
                                                </td>
                                            </tr> 
                                        </tbody>
                                    </table>
                                </td>
                                <td style="width:15%; padding-left:0mm; vertical-align:top; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="right">
                                    <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td style="vertical-align:top; text-align:right; ">
                                            <img src="<?= $photo; ?>" class="icone">
                                            
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td style="width:15%; padding-left:0mm; vertical-align:top; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="right">
                                    <table width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td style="vertical-align:top; text-align:right; ">
                                            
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
                                <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">TMA / Internal</td>
                                <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Total</td>
                                <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Result</td>
                                <?php if(!empty($recheckNotification)): ?>
                                    <td style="width:8%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:left;">Recheck/Reval Status</td>
                                <?php endif;    ?>
                                
                            </tr>
                            <?php if ($result->OLSUB1 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB1) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME1) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH1) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR1) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA1) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT1) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES1) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB1]) ? $recheckNotification[$result->OLSUB1] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB2 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB2) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME2) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH2) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR2) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA2) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT2) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES2) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB2]) ? $recheckNotification[$result->OLSUB2] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB3 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB3) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME3) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH3) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR3) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA3) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT3) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES3) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB3]) ? $recheckNotification[$result->OLSUB3] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB4 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB4) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME4) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH4) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR4) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA4) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT4) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES4) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB4]) ? $recheckNotification[$result->OLSUB4] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB5 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB5) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME5) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH5) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR5) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA5) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT5) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES5) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB5]) ? $recheckNotification[$result->OLSUB5] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <?php if ($result->OLSUB6 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB6) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME6) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH6) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR6) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA6) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT6) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES6) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB6]) ? $recheckNotification[$result->OLSUB6] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>

                            <?php if ($result->OLSUB7 > 0): ?>
                                <tr> 
                                    <td style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000;  padding:2mm; font-weight:bold; text-align:left;"><?= Html::encode($result->OLSUB7) ?></td>
                                    <td style="width:40%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->SUBNAME7) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TH7) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->PR7) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->TMA7) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:right;" align="right"><?= Html::encode($result->OLTOT7) ?></td>
                                    <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= Html::encode($result->OLRES7) ?></td>
                                    <?php if(!empty($recheckNotification)): ?>
                                        <td style="width:8%; border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; font-size:9pt; padding:2mm; font-weight:bold; text-align:left;" align="center"><?= !empty($recheckNotification[$result->OLSUB7]) ? $recheckNotification[$result->OLSUB7] : '' ?></td>
                                    <?php endif;    ?>
                                </tr>
                            <?php endif; ?>
                            <tr> 
                                <td colspan="<?= !empty($recheckNotification) ? 8 : 7; ?>" style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000; background: #efefef;  padding:2mm; font-weight:bold; text-align:center;">Result: <span><?= $result->OLTRES ?></span></td>
                            </tr>
                            <?php if(!empty($penaltyType) && !empty($penaltyType->name)): ?>
                                <tr> 
                                    <td colspan="7" style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000; background: #efefef;  padding:2mm; font-weight:bold; text-align:center;">Note: <span><?= !empty($penaltyType->name) ? $penaltyType->name : ''?></span></td>
                                </tr>
                            <?php endif;?>
                            <tr> 
                                <td colspan="7" style="width:20%; font-size:9pt; border-top: solid 0.264583333mm #000000; background: #efefef;  padding:2mm; font-weight:bold; text-align:center;">Note: <span><?= 'Marksheet-cum-Passing certificate will be issued to only those students who have completely passed (minimum 5 subjects including minimum one language) for certification. Read the prospectus for details.' ?></span></td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr> 
        </tbody>
    </table>
    <div class="exam-wrapper__details--result--optionSet">
        <a class="hide" href="javascript:;"><span class="icon fa fa-phone"></span>Get result via SMS</a>
        <a class="hide" href="javascript:;"><span class="icon fa fa-envelope"></span>Get result via email</a>
        <?php
        // $form = ActiveForm::begin([
        //             'id' => 'resultform',
        //             'action' => ['result-pdf'],
        //             'enableClientValidation' => true,
        //             'enableAjaxValidation' => false,
        // ]);
        // echo Html::hiddenInput('rollNumber', $result->OLROLL);
        ?> 

        <?php // Html::submitButton('<span class="icon fa fa-download"></span>Download PDF', ['class' => 'button', 'name' => 'sumbitBtn'])  ?>
        <?php // ActiveForm::end(); ?>

    </div>
    <div class="data--wrap">
        <table style="width:100%;" cellspacing="0" cellpadding="0">
            <?php
                $message = NULL;
                if ($result->OLTRES == 'RW'){
                    if ($result->PTAG == 'FC') {
                        $message = 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                    }
                    elseif ($result->PTAG == 'MC') {
                        $message = 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                    }
                    elseif ($result->PTAG == 'FA') {
                        $message = 'Result withheld due to involved in Mass Copying/Group copying in the subjects';
                    }
                    elseif ($result->PTAG == 'IT') {
                        $message = 'Result withheld due to involved in Copying/use of unfairmeans';
                    }
                    elseif ($result->PTAG == 'CN') {
                        $message = 'Result withheld due to Admission cancelled';
                    }
                    elseif ($result->PTAG == 'OL') {
                        $message = 'Result withheld';
                    }
                    elseif ($result->PTAG == 'AW') {
                        $message = 'Result withheld';
                    }elseif($result->PTAG == 'CC'){
                        $message = 'Result withheld';
                    }elseif($result->PTAG == 'MP'){
                        $message = 'Mass copying/Group copying in Practical';
                    }
                }
            ?>
            <?php if(!empty($message)): ?>
                <tr>
                    <td colspan="2" style="text-align: center; font-size: 10pt; ">
                        <strong><?= $message; ?></strong>
                    </td>
                </tr>
            <?php endif; ?>
            <?php
                $message = NULL;
                    if (in_array($result->PTAG, ['IT, MC, CC', 'FC']) && $result->OLTRES == 'RL') {
                        $message = 'Result Later';
                    }
            ?>
            <?php if(!empty($message)): ?>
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
            
            <tr>
                <td colspan="2"  style="text-align: center; font-size: 9pt; color: #000000;">
                    P -- Passed, NC -- Not computable as the required data for result calculation is unavailable, AB -- Absent, SYC -- Subject Yet to be Cleared, SYCT -- Subject Yet to be Cleared in Theory, SYCP -- Subject Yet to be Cleared in Practical, TMA -- Tutor Marked Assignments  IMPR -- Pass and Appeared for Improvement  ADDL -- Pass and Appeared for Additional Subject, RW -- Result Withheld, RL -- Result Later, SF - Short Fee pending, UFM -- Unfair Means Case.
                </td>
            </tr>
			 <tr><td colspan="2"  height="10px"></td></tr>
            <tr>
                <td colspan="2"  style="text-align: center; font-size: 9pt; color: #000000;">
                   For result related queries send email to rcell@nios.ac.in along with complete supporting documents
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
<div class="buttonSection hidden-print" style="width:100%; text-align:center;">
    <a onclick="window.print();" href="javascript:;" class="print">Print</a>
</div>
    </div>