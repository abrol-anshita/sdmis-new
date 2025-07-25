<?php

use common\models\Course;
use common\models\Block;
use components\Security;

if (!empty($studentModel->enrollment_no)) {
    $params ['enrollmentNo'] = $studentModel->enrollment_no;
}
if (!empty($studentModel->course_code)) {
    $params ['Course'] = Course::getNameByCode($studentModel->course_code);
}
if (!empty($studentModel->name)) {
    $params ['Name'] = $studentModel->name;
}
if (!empty($studentModel->father_name)) {
    $params ['FatherName'] = $studentModel->father_name;
}
if (!empty($studentModel->exam_center)) {
    $params ['ExamCenterCode'] = $studentModel->exam_center;
}
if (!empty($photo)) {
    $params ['Photo'] = $photo;
}
$activeExamBlock = \common\models\BlockDate::getActiveExamBlock($studentModel->stream_code);
//print_r($activeExamBlock);exit;

foreach ($examOnDemandModel as $key => $value) {
    $params['Subject' . ++$key] = $value->subject_code . '-' . $value->subjectCode->name;
}
$params = serialize($params);
$encrypt = Security::encrypt(Yii::$app->params['hashKey'], $params);
$params = $encrypt->getData();

$studentProfile = \common\models\StudentProfile::findByStudentId($studentModel->id);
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
        <link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/print.css"  />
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
                height: 157px;
                overflow:hidden;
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
            .signature--img {
                height: 35px;
                max-width: 120px;
                overflow: hidden;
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
                    <td width="100%"  valign="top" align="left"><table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:20%;" valign="middle" align="left"></td>
                                <td style="width:80%;" valign="middle" align="left"><img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket-2024.png" style="margin-left:10mm;"
                                                                                         /></td>
                            </tr>
                        </table></td>
                </tr>
                <tr>
                    <td width="100%"  valign="top" align="left" style="padding-top:15px; padding-bottom:22px;"><table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                  <!--            <td style="width:71%; padding:3mm; background:#bbbbbb;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                  <tr>
                                    <td valign="top" style="width:21%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;">Examination</td>
                                    <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;"> <?= $studentModel->academic_year_code; ?></td>
                                    <td valign="top"  style="width:75%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;"></td>
                                  </tr>
                                </table></td>
                              <td style="width:1%; background:#fff;" valign="top" align="left"></td>-->
                                <td style="width:62%; text-align:right; color:#fff; font-size:11pt; padding: 10px 0px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle">Hall Ticket (On Demand) <?= Block::getNameByCode($examOnDemandModel[0]['block_code']); ?> <?= $examOnDemandModel[0]['academic_year_code']; ?></td>
                                <td style="width:38%; text-align:right; color:#fff; font-size:11pt; padding: 10px 15px; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><?= date('d-F-Y h:m:s') ?></td>
                            </tr>
                        </table></td>
                </tr>
                <tr>
                    <td><table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:55%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Enrolment No</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;"><?= $studentModel->enrollment_no; ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Candidate Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $studentModel->name; ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Father's Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $studentModel->father_name; ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Mother's Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $studentModel->mother_name; ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Guardian's Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $studentProfile['guardian_name'] ? $studentProfile['guardian_name'] : 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Course</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $studentModel->courseCode->name; ?></td>
                                        </tr>
                                        <!--<tr>
                                          <td valign="top" colspan="3"  align="left"><div style="text-align:center; padding-top:4mm;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/qr-code-big.png" /></div></td>
                                        </tr>-->
                                    </table>
                                </td>
                                <td style="width: 18%; background:#fff; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left">
                                    <img style="margin-bottom: 4px;" align="center" src="<?= yii\helpers\Url::toRoute([$qrAction, 'params' => $params]); ?>" />
                                    <span style="font-size: 12px; font-weight: bold; padding-left:4px;">Do not fold or temper</span>
                                </td>
                                <td style="width:18%;  padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; color:#000;" align="center" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td align="center" style="text-align:center; border:1mm #e3e3e3 solid;" width="100%"><img src="<?= $photo ?>" class="icone" ></td>
                                        </tr>
                                        <?php if (empty($studentModel->existing_learner)): ?>
                                            <tr>
                                                <td align="center" style="text-align:center; border-left:1mm #e3e3e3 solid; padding-top:1mm; padding-bottom:1mm; border-right:1mm #e3e3e3 solid; border-bottom:1mm #e3e3e3 solid" width="100%"><img class="signature--img" src="<?= \common\models\StudentDocument::getStudentPhotoForAttendance($studentModel->id, ['type' => \common\models\StudentDocument::SIGNATURE]) ?>"></td>
                                            </tr>
                                        <?php endif; ?>
                                    </table>
                                </td>
                            </tr>
                        </table></td>
                </tr>
                <tr>
                    <td style="padding-top:5mm; padding-bottom:4mm"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:30%; font-size:11pt; font-weight:bold; padding:2mm; text-align:center;">Exam Center</td>
                                <td align="center" style="width:40%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Code & Name</td>
                                <td align="center" style="width:30%; border-left: solid 0.264583333mm #000000; font-size:11pt;  font-weight:bold; padding:2mm; font-weight:bold; text-align:center;">Exam Dates</td>
                            </tr>
                            <?php
                            $rebook = [];
                            foreach ($examOnDemandModel as $key => $studentModel):

                                $date = (!empty($studentModel->confirm_date)) ? date('d-F-Y', strtotime($studentModel->confirm_date)) : 'Not-Confirmed';

                                $rebookText = (in_array($studentModel->subject_code, $rebook)) ? ' (Re-appear)' : '';

                                if ((!empty($studentModel->confirm_date))) {
                                    $rebook[$studentModel->subject_code] = $studentModel->subject_code;
                                   
                                    $date = date('d-F-Y', strtotime($studentModel->confirm_date));
                                    $confirmDate = date('Y-m-d', strtotime($studentModel->confirm_date));
                                   /* $startDateTime =  $activeExamBlock['examStartDate'];
                                    $endDateTime = $activeExamBlock['examExtensionDate'];
                                    if($confirmDate < $startDateTime || $confirmDate > $endDateTime){
                                       // continue;
                                    }*/
                                }
                                else {
                                    $date = 'Not-Confirmed';
                                }
                                ?>
                                <tr>
                                    <td align="center" style="  font-size:11pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $studentModel->examCenterCode->name . ", " . $studentModel->examCenterCode->address; ?></td>
                                    <td align="left" style="border-top: solid 0.264583333mm #000000; font-size:11pt; padding:2mm; border-left: solid 0.264583333mm #000000;text-align:center;"><?= $studentModel->subject_code . '-' . $studentModel->subjectCode->name; ?></td>
                                    <td align="center" style="border-top: solid 0.264583333mm #000000; font-size:11pt;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= $date . $rebookText; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table></td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:2mm; text-align:center; font-size:13pt; font-weight:bold; color:#000">Important Instructions</td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:2mm; font-size:8pt; font-weight:bold; color:#000">NOTE:- PLEASE CONTACT YOUR THEORY EXAM CENTRE FOR YOUR PRACTICAL EXAM DATE AND TIME ON THE DAY OF THEORY EXAM. NO SEPARATE HALL TICKET WILL BE ISSUED FOR PRACTICAL EXAM.</td>
                </tr>
            <!--    <tr>
                  <td style="padding-bottom:4mm;"><table  cellspacing="0" style="width:100%;">
                      <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold;  text-align:center;">1. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Candidate with Hall ticket without photograph will not be allowed to appear in the exam.</td>
                      </tr>
                      <tr>
                          <td colspan="2" style="height: 6px;"></td>
                      </tr>
                      <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">2. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Bring your Identity Card issued by NIOS along with a valid photo identity proof like Aadhaar Card, passport, pan card etc.</td>
                      </tr> 
                      <tr>
                          <td colspan="2" style="height: 6px;"></td>
                      </tr>
                      <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">3. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Carrying Mobile Phones, Cameras, bags, calculators and any other electronic gadgets etc. are not allowed in the NIOS Examination Center.</td>
                      </tr> 
                      <tr>
                          <td colspan="2" style="height: 6px;"></td>
                      </tr>
                      <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">4. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold; line-height:150%;">Examination shall commence at 2:00 PM. The candidates must report at 1:30 PM. Candidate will not be allowed to appear in the exam if he/she reports after 2:30 PM.</td>
                      </tr> 
                      <tr>
                          <td colspan="2" style="height: 6px;"></td>
                      </tr>
                      <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">5. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold;line-height:150%;">Date and time of the practical examination may be confirmed from the examination center on the day of theory exam.</td>
                      </tr> 
                      <tr>
                          <td colspan="2" style="height: 6px;"></td>
                      </tr>
                    <tr>
                        <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">6. </td>
                        <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Do not fold or temper the QR Code given on the Hall ticket. The QR Code will used for marking your attendance.</td>
                      </tr> 
                    </table></td>
                </tr>-->
                <tr>
                    <td style="padding-bottom:4mm;"><table  cellspacing="0" style="width:100%;">
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold;  text-align:center;">1. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">For getting entry into the examination hall, candidate must bring the original Identity Card issued by NIOS along with the
                                    On-demand examination hall ticket and a valid photo identity proof like Aadhaar Card, Passport or PAN card etc.
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="height: 6px;"></td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">2. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Carrying Mobile Phones, Cameras, bags, calculators and any other electronic gadgets etc. are not allowed in the NIOS
                                    Examination Center. The learners may carry a personal transparent water bottle
                                    .</td>
                            </tr> 
                            <tr>
                                <td colspan="2" style="height: 6px;"></td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">3. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">All the On-Demand Examinations will be held at the designated Regional Center only.</td>
                            </tr> 
                            <tr>
                                <td colspan="2" style="height: 6px;"></td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">4. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold; line-height:150%;">At the time of entry into the exam centre, separate queue shall be formed for boys and girls and shall maintain social distance.</td>
                            </tr> 
                            <tr>
                                <td colspan="2" style="height: 6px;"></td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">5. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm;  font-weight:bold;line-height:150%;">Learners must wear face mask and/or hand gloves. There is no restriction on carrying of hand sanitizer.</td>
                            </tr> 
                            <tr>
                                <td colspan="2" style="height: 6px;"></td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">6. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The learners are advised in their own interest to reach the exam centre sufficiently in advance so that they can be permitted inside the exam hall well in time. NIOS shall not be liable and not shall disregard its procedure for the candidates arriving late. Nor shall any extra time be afforded to such learners.</td>
                            </tr> 
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">7. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">At the entry of exam centre, the temperature of each learners shall be checked and in case of learner not meeting this requirement, he/she shall not be permitted to take examination on that day.</td>
                            </tr> 
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">8. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">The learners must cooperate the invigilation staff while doing identity verification.</td>
                            </tr> 
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">9. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">On completion of exam, the candidates shall be permitted to move out in an orderly manner – One candidate at a time.</td>
                            </tr>
                            <tr>
                                <td valign="top" align="left"  style="width:5%; font-size:8pt; padding:0mm; font-weight:bold; text-align:center;">10. </td>
                                <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">Examination shall commence at 2:00 PM. The candidates will not be allowed to appear in the exam if he/she reports after 2:30 PM.</td>
                            </tr>
                        </table></td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:2mm; text-align:center; font-size:13pt; font-weight:bold; color:#000">
                        Disclaimer
                    </td>
                </tr>
                <tr>
                    <td valign="middle" align="left" style="width:95%; font-size:8pt; padding:0mm; font-weight:bold; line-height:150%;">National Institute of Open Schooling (NIOS) is not responsible for any inadvertent error that may have crept in the Hall Ticket. </td>
                </tr>
            </table>
        </div>
        <div class="buttonSection" style="width:100%; text-align:center;">
            <a href="javascript:;" class="print">Print</a>
        </div>

        <?php if (!isset($excludeJS)):
        echo $this->render('/layouts/partials/_javascript.php');
        endif;
        ?>
        <script type="text/javascript">
            $('.print').on('click', function () {
                window.print();
            });
        </script>

    </body>
</html>