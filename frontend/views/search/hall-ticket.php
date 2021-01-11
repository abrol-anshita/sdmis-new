<?php
use common\models\Course;
use components\Security;

//$studentPhoto = frontend\models\HallTicketForm::findStudentPhoto($student['ROLLNO_N']);
//if(!$studentPhoto) {
//    if($student['COURSE_CODE'] == common\models\Course::SECONDARY) {
//       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
//    }
//    else {
//       $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
//    }
//}
//if (!components\Helper::isUrlExist($studentPhoto)) {
//    $studentPhoto = Yii::$app->params['staticHttpPath'].'/dist/images/avatar.png';
//}
if(!empty($student['enrollmentNo'])){
    $params ['enrollmentNo'] = $student['enrollmentNo'];
}
if(!empty($student['course'])){
    $params ['Course'] = $student['course'];
}
if(!empty($student['name'])){
    $params ['Name'] = $student['name'];
}
if(!empty($student['fatherName'])){
    $params ['FatherName'] = $student['fatherName'];
}
if(!empty($student['examCenter']['code'])){
    $params ['ExamCenterCode'] = $student['examCenter']['code'];
}
if(!empty($studentPhoto)){
    $params ['Photo'] = $studentPhoto;
}
$restrictedSubjects = [];
$i = 0;
if(!empty($student['subjects'])){
    foreach($student['subjects'] as $key => $subject){
        $params['subject'.++$i] = $subject['name'];
        if(!empty($subject['restricted_category'])){
            $restrictedSubjects[] = ['name' => $subject['name'], 'restricted_category' => $subject['restricted_category']];
            unset($student['subjects'][$key]);
        }
    }
}
$params = serialize($params);
$encrypt = Security::encrypt(Yii::$app->params['hashKey'], $params);
$params = $encrypt->getData();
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
                -webkit-object-fit: contain;
                -moz-object-fit: contain;
                -o-object-fit: contain;
                -ms-object-fit: contain;
                object-fit: contain;              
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
                                <td style="width:50%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info"><?= \Yii::$app->params['public.exam.label'] ?> Examination</span></td>
                                <td style="width:25%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; border-right: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--course"><?= $student['course']; ?></span></td>
                            </tr>
<!--                            <tr> 
                                <td style="width:28%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle">Examination Hall Ticket Theory <span style="float: right; "><?= $student['course'] ?></span></td>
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
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold;"><?= strtoupper($student['enrollmentNo']); ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['name'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Father's Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['fatherName'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Mother’s Name</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $student['motherName'] ?></td>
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
                <?php if (!empty($student['subjects'])): ?>
                <tr>
                    <td>
                        <table  cellspacing="0" style="width:100%; margin-top: 20px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:130px; border-right: 1px solid #000000;  font-size:9pt; font-weight:bold; padding:1mm; text-align:center;">Exam Center<br>Address</td>
                                <td align="center"  style="width:81.5%; font-size:9pt; line-height:1.5;  padding:1mm; text-align:left;">
                                    <span class="center-number"><strong><?=  $student['examCenter']['code'] ?></strong></span><br><span class="address" style="font-weight: bold;"><?= $student['examCenter']['name'] ?> <?= $student['examCenter']['address1'].', ' ?> <?= (!empty($student['examCenter']['address2'])) ? $student['examCenter']['address2'].', ' : '' ?><?= (!empty($student['examCenter']['address3'])) ? $student['examCenter']['address3'].', ' : '' ?><?= (!empty($student['examCenter']['address4'])) ? $student['examCenter']['address4'].', ' : '' ?><?= (!empty($student['examCenter']['districtName'])) ? $student['examCenter']['districtName'].', ' : '' ?><?= (!empty($student['examCenter']['stateName'])) ? $student['examCenter']['stateName'].', ' : '' ?><?= (!empty($student['examCenter']['pincode'])) ? '  ' . $student['examCenter']['pincode'] : '' ?></span>
                                </td>
                            </tr> 
                        </table>
                    </td>
                </tr>
                <?php endif;?>
                
                <?php if (!empty($student['subjects'])): ?>
                    <tr>
                        <td style="padding-top:5mm; padding-bottom:4mm">
                            <table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                                <tr>
                                    <td align="center"  style="width:14%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                    <td align="center" style="width:40%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                    <td align="center" style="width:22%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Date of Exam</td>
                                </tr> 
                                <?php foreach ($student['subjects'] as $key => $value): ?>
                                     <?php 
                                        if(!empty($value['restricted_category'])){
                                            continue;
                                        } 
                                     ?>
                                    <tr>
                                        <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?php $data = explode('-', $value['name']); echo $data[0] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $value['name'] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $value['date'] ?></td>
                                    </tr>
                                <?php endforeach;?>
                            </table>
                        </td>
                    </tr>
                <?php endif; ?>
                
                <?php if (!empty($restrictedSubjects)): ?>
                <tr>
                    <td style="padding-top:5mm; padding-bottom:4mm"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:14%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                <td align="center" style="width:40%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                <td align="center" style="width:22%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Restricted Category</td>
                            </tr>
                                <?php foreach ($restrictedSubjects as $key => $val): ?>
                                    <tr>
                                        <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?php $data = explode('-', $val['name']); echo $data[0] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $val['name'] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $val['restricted_category'] ?></td>
                                    </tr>
                                <?php endforeach;?>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:1mm; text-align:left; font-size:11pt; font-weight:bold; color:#000">Restricted Categories Description</td>
                </tr>
                <tr>
                    <td align="center" style="padding-bottom:1mm; text-align:left; font-size:9pt;">1-admission_expire, 2-less than 2 year gap between 10th and 12th, 3-subject not eligible in this exam session, 4-more than one subject on a day</td>
                </tr>
                <?php endif; ?>
                <br/>
                <tr>
                    <td align="center" style="padding-bottom:1mm; padding-top:2mm; text-align:left; font-size:11pt; font-weight:bold; color:#000">Important Instructions</td>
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
            <div style="width:710px; padding:10px;  margin:auto; margin-top:15px; border:1px #000 solid; ">
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">

                      <tr>
                    <td align="center" style="padding-bottom:5mm; padding-top:10mm; text-align:center; font-size:13pt; font-weight:bold; color:#000">Important Instructions to learners with special reference to Covid-19 Pandemic</td>
                  </tr>

                   <tr>
                    <td style="padding-bottom:5mm;"><table  cellspacing="0" style="width:100%;">
                        <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">1. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">Learner must wear face mask and/or hand gloves and may carry a small transparent hand sanitizer bottle. </td>
                        </tr>

                        <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">2. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">At the time of entry into the examination centre, separate queue shall be formed for boys and girls and social distance of 02 meters shall be maintained.  </td>
                        </tr>


                         <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">3. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">At the entry gate of examination centre, the temperature of each learner shall be checked by thermal screening and in case a learner fails to meet the criteria of temperature, he/she shall not be permitted to take examination on that day. </td>
                        </tr>

                         <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">4. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">Learner having symptoms of fever, cough and cold shall be either seated in a separate room or shall not be allowed to appear in the exam on that day. </td>
                        </tr>

                         <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">5. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">5.	For entering the examination centre, candidate must bring the original Identity Card issued by NIOS along with Public Examination hall ticket for January-February, 2021 and another valid photo identity proof like Aadhar Card, Passport or PAN card etc.</td>
                        </tr>


                         <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">6. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">Carrying Mobile Phones, Cameras, bags, calculators and any other electronic gadgets etc. to the NIOS Examination Centre is prohibited. The learner may carry a personal transparent water bottle. </td>
                        </tr>

                         <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">7. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">The learner is advised to reach the examination centre sufficiently in advance.  </td>
                        </tr>

                          <tr>
                          <td valign="top" align="left"  style="width:5%; font-size:11pt; padding:2mm; text-align:center;">8. </td>
                          <td valign="top" align="left" style="width:95%; font-size:11pt; padding:2mm; line-height:150%;">On completion of exam, the learner should move out in an orderly manner – One candidate at a time.</td>
                        </tr>

                        </table>
                        </td>
                        </tr>


                </table>
              </div>
        <div class="buttonSection" style="width:100%; text-align:center;">
            <a href="javascript:;" class="print">Print</a>
            <a href="<?= Yii::$app->request->referrer; ?>" style="background: #db524b none repeat scroll 0 0;">Back</a>
        </div>

        <?= $this->render('../layouts/partials/_javascript.php') ?>
        <script type="text/javascript">
            $('.print').on('click', function () {
                window.print();
            });
        </script>

    </body>
</html>