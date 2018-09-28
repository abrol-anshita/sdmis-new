<?php
use common\models\Course;

$studentPhoto = frontend\models\HallTicketForm::findStudentPhoto($student['ROLLNO_N']);
if(!$studentPhoto) {
    if($student['COURSE_CODE'] == common\models\Course::SECONDARY) {
       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
    }
    else {
       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
    }
}
if (!components\Helper::isUrlExist($studentPhoto)) {
    $studentPhoto = Yii::$app->params['staticHttpPath'].'/dist/images/avatar.png';
}
$params = [
    'enrollmentNo' => Yii::$app->security->hashData($student['ROLLNO_N'], Yii::$app->params['hashKey']), 
    'Course' => Yii::$app->security->hashData(Course::getNameByCode($student['COURSE_CODE']), Yii::$app->params['hashKey']), 
    'Name' => Yii::$app->security->hashData($student['NAME'], Yii::$app->params['hashKey']), 
    'FatherName' => Yii::$app->security->hashData($student['FNAME'], Yii::$app->params['hashKey']),
    'ExamCenterCode' => Yii::$app->security->hashData($student['CENT'], Yii::$app->params['hashKey']),
    'Photo' => Yii::$app->security->hashData($studentPhoto, Yii::$app->params['hashKey']),  
];
if(!empty($student['EX_SUB1'])){
    $params['subject1'] = Yii::$app->security->hashData($student['EX_SUB1'].'-'.$student['SUBNAME1'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB2'])){
    $params['subject2'] = Yii::$app->security->hashData($student['EX_SUB2'].'-'.$student['SUBNAME2'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB3'])){
    $params['subject3'] = Yii::$app->security->hashData($student['EX_SUB3'].'-'.$student['SUBNAME3'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB4'])){
    $params['subject4'] = Yii::$app->security->hashData($student['EX_SUB4'].'-'.$student['SUBNAME4'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB5'])){
    $params['subject5'] = Yii::$app->security->hashData($student['EX_SUB5'].'-'.$student['SUBNAME5'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB6'])){
    $params['subject6'] = Yii::$app->security->hashData($student['EX_SUB6'].'-'.$student['SUBNAME6'], Yii::$app->params['hashKey']);
}
if(!empty($student['EX_SUB7'])){
    $params['subject7'] = Yii::$app->security->hashData($student['EX_SUB7'].'-'.$student['SUBNAME7'], Yii::$app->params['hashKey']);
}
$params = serialize($params);                                                       
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Hall Ticket</title>
        <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-16x16.png">
        <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
          
        <link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/print.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"/>
        <style>
            * {
                margin: 0px;
                padding: 0px;
                font-family: Arial, Helvetica, sans-serif;
            }
            body {
                background: #fff !important;
            }
            img.icone {
                width: 122px;
                height: 140px;
                overflow:hidden;
                -webkit-object-fit: cover;
                -moz-object-fit: cover;
                -o-object-fit: cover;
                -ms-object-fit: cover;
                object-fit: cover;              
            }
            img.sign {
                width: 50px;
                height: 43px;
                overflow:hidden;
            }
            .blueColor {
                background: #333280;
            }
            .orangeColor {
                background: #dd2a02;
            }

            @media print {
                @page {
                    background:#CCC;
                    size:portrait;
                }
            }

        </style>
    </head>
    <body>
        <!-- page [[page_cu]]/[[page_nb]]-->
        <div style="width:710px; padding:10px;  margin:auto; margin-top:5mm; border:1px #000 solid; ">
            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                <tr>
                    <td width="100%"  valign="top" align="left">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:20%;" valign="middle" align="left"></td>
                                <td style="width:80%;" valign="middle" align="left">
                                    <img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket.png" style="margin-left:10mm;"/>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td width="100%"  valign="top" align="left" style="padding-top:15px; padding-bottom:22px;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:25%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--type">Hall Ticket - Theory</span></td>
                                <td style="width:50%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info">Sept - Oct 2018 Examination</span></td>
                                <td style="width:25%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; border-right: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--course"><?= ($student['COURSE_CODE'] == 2) ? 'Secondary' : 'Sr. Secondary' ?></span></td>
                            </tr>
<!--                            <tr> 
                                <td style="width:28%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle">Examination Hall Ticket Theory <span style="float: right; "><?= ($student['COURSE_CODE'] == 2) ? 'Secondary' : 'Sr. Secondary' ?></span></td>
                            </tr>-->
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:64%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Roll No</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;"><?= $student['ROLLNO_N'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['NAME'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Father's Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['FNAME'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Mother’s Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['MNAME'] ?></td>
                                        </tr>  
                                    </table>
                                </td>
                                <td style="width: 18%; background:#fff; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left">
                                    <img align="center" src="<?= yii\helpers\Url::toRoute(['/search/qrcode', 'params' => $params]);?>"/>
                                </td>
                                <td style="width:18%;  padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; color:#000;" align="center" valign="top">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td align="center" style="text-align:center; border:1mm #e3e3e3 solid;" width="100%"><img src="<?= $studentPhoto ?>" class="icone" ></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table  cellspacing="0" style="width:100%; margin-top: 20px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:130px; border-right: 1px solid #000000;  font-size:9pt; font-weight:bold; padding:1mm; text-align:center;">Exam Center<br>Address</td>
                                <td align="center"  style="width:81.5%; font-size:9pt; line-height:1.5;  padding:1mm; text-align:left;">
                                    <span class="center-number"><strong><?=  ($student['COURSE_CODE'] == Course::SECONDARY) ? $student['CENT_NOX'] : $student['CENT_NOXII'] ?></strong></span><br><span class="address" style="font-weight: bold;"><?= $student['CENT_NAME'] ?> <?= $student['CENT_ADD1'] ?> <?= (!empty($student['CENT_ADD2'])) ? $student['CENT_ADD2'] : '' ?><?= (!empty($student['CENT_ADD3'])) ? $student['CENT_ADD3'] : '' ?><?= (!empty($student['CENT_ADD4'])) ? $student['CENT_ADD4'] : '' ?><?= (!empty($student['CENT_ADD5'])) ? $student['CENT_ADD5'] : '' ?><?= (!empty($student['CENT_PIN'])) ? '  ' . $student['CENT_PIN'] : '' ?></span>
                                </td>
                            </tr> 
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:5mm; padding-bottom:4mm"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:14%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                <td align="center" style="width:40%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                <td align="center" style="width:22%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Date of Exam</td>
                            </tr> 
                            <?php if (!empty($student['EX_SUB1'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB1'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME1'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE1']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB2'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB2'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME2'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE2']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB3'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB3'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME3'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE3']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB4'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB4'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME4'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE4']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB5'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB5'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME5'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE5']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB6'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB6'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME6'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE6']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($student['EX_SUB7'])): ?>
                                <tr>
                                    <td align="center" style="  font-size:ppt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $student['EX_SUB7'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $student['SUBNAME7'] ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= \components\Helper::convertNetworkTimeZone(strtotime($student['DATE7']), 'D, j M Y', Yii::$app->timeZone, 'UTC') ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:1mm; text-align:left; font-size:11pt; font-weight:bold; color:#000">Important Instructions</td>
                </tr>
                <tr>
                    <td style="padding-bottom:4mm;">
                        <table  cellspacing="0" style="width:100%;">
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">1.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">For getting entry into the examination hall, candidate must bring the original Identity Card issued by NIOS along with the examination hall ticket and a valid photo identity proof like Aadhaar Card, Passport or PAN card etc.</td>
                            </tr> 
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">2.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Carrying Mobile Phones, Cameras, bags, calculators and any other electronic gadgets etc. are not allowed in the NIOS Examination Center. </td>
                            </tr>
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">3.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Examination shall commence at 2:30 PM to 5:30 PM. The candidates must report at 1:30 PM </td>
                            </tr>
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">4.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Candidate will not be allowed to appear in the exam if he/she reports after 2:30 PM. </td>
                            </tr>
                            <tr>
                                <td colspan="2" style=""></td>
                            </tr>
                        </table>
                    </td>
                </tr> 
                <tr>
                    <td align="center" style="padding-bottom:1mm; text-align:left; font-size:11pt; font-weight:bold; color:#000">Disclaimer</td>
                </tr>
                <tr>
                    <td style="padding-bottom:4mm;"><table  cellspacing="0" style="width:100%;">
                            <tr> 
                                <td valign="top" align="left" style="width:100%; font-size:9pt; padding:1mm; line-height:150%;">National Institute of Open Schooling (NIOS) is not responsible for any inadvertent error that may have crept in the Hall Ticket.</td>
                            </tr>
                            <tr>
                                <td colspan="2" style=""></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
        <div class="buttonSection" style="width:100%; text-align:center;">
            <a href="javascript:;" class="print">Print</a>
            <a href="<?= yii\helpers\Url::toRoute(['search/index']) ?>" style="background: #db524b none repeat scroll 0 0;">Back</a>
        </div>

        <?= $this->render('../layouts/partials/_javascript.php') ?>
        <script type="text/javascript">
            $('.print').on('click', function () {
                window.print();
            });
        </script>

    </body>
</html>