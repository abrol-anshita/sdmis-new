<?php
use common\models\Course;
use components\Security;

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

if(!empty($studentPhoto)){
    $params ['Photo'] = $studentPhoto;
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
                    <td width="100%"  valign="top" align="left" style="padding-top:15px; padding-bottom:22px;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:35%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--type">Hall Ticket - Formative Assessment (FA)</span></td>
                                <td style="width:30%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info"> March 2025 Examination</span></td>
                                <td style="width:35%; padding:12px; text-align:center; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; border-right: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--course"><?= $student['course']; ?></span></td>
                            </tr>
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
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $otherStudentData['motherName'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">X Passing Year</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $otherStudentData['XpassingYear'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Student Admission Year</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $otherStudentData['admissionYear'] ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <?php
                                        $stream = common\models\Stream::getStreamDropdown(); 
                                        $streamName = array_key_exists($student['stream'], $stream) ? $stream[$student['stream']] : NULL;

                                        $block = common\models\Block::getBlockStreamDropdown(); 
                                        $blockName = array_key_exists($student['block'], $block) ? $block[$student['block']] : NULL;
                                        ?>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Stream</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $streamName ?></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" colspan="3"><div style="height:3mm"></div></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;">Block </td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt;"> :</td>
                                            <td valign="top"  style="width:71%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; text-transform:uppercase;"><?= $blockName ?></td>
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
                <?php if (!empty($student['studyCenter'])): ?>
                <tr>
                    <td>
                        <table  cellspacing="0" style="width:100%; margin-top: 20px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:130px; border-right: 1px solid #000000;  font-size:9pt; font-weight:bold; padding:1mm; text-align:center;">Student’s Study Centre<br>Address</td>
                                <td align="center"  style="width:81.5%; font-size:9pt; line-height:1.5;  padding:1mm; text-align:left;">
                                    <span class="center-number"><strong><?=  $student['studyCenter']['code'] ?></strong></span><br><span class="address" style="font-weight: bold;"><?= $student['studyCenter']['name'] ?> <?= $student['studyCenter']['address1'].', ' ?> <?= (!empty($student['studyCenter']['address2'])) ? $student['studyCenter']['address2'].', ' : '' ?><?= (!empty($student['studyCenter']['address3'])) ? $student['studyCenter']['address3'].', ' : '' ?><?= (!empty($student['studyCenter']['districtName'])) ? $student['studyCenter']['districtName'].', ' : '' ?><?= (!empty($student['studyCenter']['stateName'])) ? $student['studyCenter']['stateName'].', ' : '' ?><?= (!empty($student['studyCenter']['pincode'])) ? '  ' . $student['studyCenter']['pincode'] : '' ?></span>
                                </td>
                            </tr> 
                        </table>
                    </td>
                </tr>
                <?php endif;?>
                <tr>
                    <td>
                        <table  cellspacing="0" style="width:100%; margin-top: 20px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:50%; border-right: 1px solid #000000; font-size:9pt; font-weight:bold; padding:1mm; text-align:left;">Hall Ticket Download Date/Time - (<?= $currentDateTime ?>)</td>
                                <td align="center"  style="width:50%; font-size:9pt; font-weight:bold; padding:1mm; text-align:left;">IP Address - (<?= $ip_address ?>)</td>
                            </tr> 
                            
                        </table>
                    </td>
                </tr>
                <?php if (!empty($student['examCenter'])): ?>
                <tr>
                    <td>
                        <table  cellspacing="0" style="width:100%; margin-top: 20px;  border: solid 0.264583333mm #000000;">
                            <tr>
                                <td align="center"  style="width:130px; border-right: 1px solid #000000;  font-size:9pt; font-weight:bold; padding:1mm; text-align:center;">Student’s FA Centre<br>Address</td>
                                <td align="center"  style="width:81.5%; font-size:9pt; line-height:1.5;  padding:1mm; text-align:left;">
                                    <span class="center-number"><strong><?=  $student['examCenter']['code'] ?></strong></span><br><span class="address" style="font-weight: bold;"><?= $student['examCenter']['name'] ?> <?= $student['examCenter']['address1'].', ' ?> <?= (!empty($student['examCenter']['address2'])) ? $student['examCenter']['address2'].', ' : '' ?><?= (!empty($student['examCenter']['address3'])) ? $student['examCenter']['address3'].', ' : '' ?><?= (!empty($student['examCenter']['districtName'])) ? $student['examCenter']['districtName'].', ' : '' ?><?= (!empty($student['examCenter']['stateName'])) ? $student['examCenter']['stateName'].', ' : '' ?><?= (!empty($student['examCenter']['pincode'])) ? '  ' . $student['examCenter']['pincode'] : '' ?></span>
                                </td>
                            </tr> 
                        </table>
                    </td>
                </tr>
                <?php endif;?>
                
                <?php if (!empty($student['subjects'])): ?>
                    <tr>
                        <td style="padding-top:5mm; padding-bottom:3mm">
                            <table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                                <tr>
                                    <td align="center"  style="width:14%; font-size:9pt; font-weight:bold; padding:2mm; text-align:center;">Subject Code</td>
                                    <td align="center" style="width:39%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject Name</td>
                                    <td align="center" style="width:23%; text-align: left; border-left: solid 0.264583333mm #000000; font-size:9pt;  font-weight:bold; padding:2mm; font-weight:bold;">Date/Time of Exam</td>
                                </tr> 
                                <?php foreach ($student['subjects'] as $key => $value): ?>
                                    <tr>
                                        <td align="center" style="  font-size:9pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?php $data = explode('-', $value['name']); echo $data[0] ?></td>
                                        <?php 
                                        $text = '';
                                        ?>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($text)? '*' : ''?><?php $data = explode('-', $value['name']); echo $data[1]. $text; ?></td>
                                        <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:9pt; padding:2mm; border-left: solid 0.264583333mm #000000;">Please Contact Your Study Centre For Further Information</td>
                                    </tr>
                                <?php endforeach;?>
                            </table>
                        </td>
                    </tr>
                <?php endif; ?>
                
                
                
                <tr>
                    <td align="center" style="padding-bottom:1mm; padding-top:2mm; text-align:left; font-size:11pt; font-weight:bold; color:#000">Important Instructions</td>
                </tr>
                <tr>
                    <td style="padding-bottom:4mm;">
                        <table  cellspacing="0" style="width:100%;">
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">1.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Formative Assessment (FA) is applicable only in the practical subjects for the learners of Stream 1. Formative Assessment (FA) carries 50% weightage of the total Practical Marks of the subject.</td>
                            </tr> 
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">2.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">Attending five (5) Practical PCPs is mandatory for the learners. Learners must visit the FA Centre (as mentioned above) to know the schedule of five (5) PCPs of Practical Subjects. </td>
                            </tr>
                            <tr> 
                                <td valign="top" align="left" style="width:15px; font-size:9pt; padding:1mm; line-height:150%;">3.</td>
                                <td valign="top" align="left" style="font-size:9pt; padding:1mm; line-height:150%;">In place of Formative Assessment (FA), Internal Assessment (IA) is applicable for Vocational Subjects integrated with Academic courses. </td>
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