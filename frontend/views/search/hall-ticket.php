<?php
use common\models\Course;
use components\Security;
//1-admission_expire, 2-less than 2 year gap between 10th and 12th, 3-subject not eligible in this exam session, 4-more than one subject on a day
$restrictedDescription = array(
    '1' => 'admission_expire',
    '2' => 'less than 2 year gap between 10th and 12th',
    '3' =>'subject not eligible in this exam session',
    '4' => 'more than one subject on a day');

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

$currentDateTime = date('d-m-Y H:i:s');
$ip_address = \components\Helper::GetUserIp();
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
                                <td style="width:70%;"  align="left">
                                    <img align="left" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/NIOSlogo_MoE_without_ISO_2025.png" style="margin-left:0mm; height:90px"/>
                                </td>
                                <td style="width:30%;" valign="middle" align="left">
                                    <img align="" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/viksit-bharat-official-logo.jpg" style="margin-left:-2mm; height:100px"/>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td width="100%"  valign="top" align="left" style="padding-top:11px; padding-bottom:18px;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:25%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--type">Hall Ticket - Theory</span></td>
                                <td style="width:50%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info"> <?= \Yii::$app->params['public.exam.hallticketlabel'] ?> Examination</span></td>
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
                                <td style="width:50%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Enrollment No</td>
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
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <?php if($student['course'] == 'Senior Secondary'): 
                                        if($passingMonth == 12){
                                            $passingMonth = 'OCT';
                                        }elseif($passingMonth == 11){
                                            $passingMonth = 'APRIL';
                                        }else{
                                            $passingMonth;
                                        }
                                             
                                            ?>
                                         <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">X Passing Month & Year</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $passingMonth ." - ".$passingYear ?></td>
                                        </tr> 
                                        <?php endif; ?>
                                    </table>
                                </td>
                                <td style="width: 18%; background:#fff; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm;" valign="top" align="left">
                                    <img align="center" src="<?= yii\helpers\Url::toRoute(['/search/qrcode', 'params' => $params]);?>"/>
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td style="padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:9pt; font-weight:bold;">VPK : <?= $student['examStudentId'] ?>-<?= $student['studentId'] ?></td>
                                        </tr>
                                    </table>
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
                        <table  cellspacing="0" style="width:100%; margin-top: 15px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:50%; border-right: 1px solid #000000; font-size:9pt; font-weight:bold; padding:1mm; text-align:left;">Hall Ticket Download Date/Time - (<?= $currentDateTime ?>)</td>
                                <td align="center"  style="width:50%; font-size:9pt; font-weight:bold; padding:1mm; text-align:left;">IP Address - (<?= $ip_address ?>)</td>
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
                        <td style="padding-top:2mm; padding-bottom:1mm">
                            <table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                                <tr>
                                    <td align="center"  style="width:18%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                    <td align="center" style="width:47%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                    <td align="center" style="width:35%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Date/Time of Exam</td>
                                </tr> 
                                <?php foreach ($student['subjects'] as $key => $value): ?>
                                     <?php 
                                        if(!empty($value['restricted_category'])){
                                            continue;
                                        } 
                                     ?>
                                    <tr>
                                        <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?php $data = explode('-', $value['name']); echo $data[0] ?></td>
                                        <?php 
                                        $text = '';
                                        ?>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($text)? '*' : ''?><?php $data = explode('-', $value['name']); echo $data[1]. $text; ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $value['date'] ?></td>
                                    </tr>
                                <?php endforeach;?>
                            </table>
                        </td>
                    </tr>
                <?php endif; ?>
                
                <?php if (!empty($restrictedSubjects)): ?>
                <tr>
                    <td style="padding-top:1mm; padding-bottom:3mm"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:18%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                <td align="center" style="width:47%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                <td align="center" style="width:35%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Restricted Category</td>
                            </tr>
                                <?php foreach ($restrictedSubjects as $key => $val): ?>
                                    <tr>
                                        <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?php $data = explode('-', $val['name']); echo $data[0] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?php $data = explode('-', $val['name']); echo $data[1] ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $val['restricted_category'] ?> - <?= $restrictedDescription[$val['restricted_category']] ?></td>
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
                    <td align="center" style="padding-bottom:1mm; padding-top:2mm; text-align:left; font-size:9pt; font-weight:bold; color:#000">Learners will be granted an additional 15 minutes of reading time before commencement of the examination. This reading time is provided to enable the learners to thoroughly review the question paper without writing any answers during this period.</td>
                </tr>
                <tr>

                    <td style="padding-bottom:2mm;">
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
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Theory Examination in India and Abroad will be as per the Indian Time Schedule given in the table above. The candidate must reach atleast one hour before the commencement of the exam.</td>
                            </tr>
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">4.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">No Learner who is late by more than 30 minutes should be allowed to take the examination. No learner is allowed to leave the Examination Hall or take away the question paper before the expiry of half time allotted to a particular paper.</td>
                            </tr>
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">5.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">For any query / clarification, kindly contact your Regional Centre, NIOS</td>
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
                    <td style="padding-bottom:2mm;"><table  cellspacing="0" style="width:100%;">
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