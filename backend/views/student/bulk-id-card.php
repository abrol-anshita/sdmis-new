<?php
use common\models\Stream;
use yii\helpers\ArrayHelper;
use common\models\Course;
use components\Security;

$academicYearList = common\models\AcademicYear::getAllAcademicYears();
$blockList = \common\models\Block::getBlockStreamDropdown();
$mediumList = \common\models\Medium::getStudyMediumDropdown();
$courseList = \common\models\Course::getCourseDropdown();

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>::Student ID-CARD::</title>
    <link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/print.css"  />
<style type="text/css">
* {
  margin: 0px;
  padding: 0px;
  font-family: Arial, Helvetica, sans-serif;
}
body {
  background: #fff !important;
}
img.icone {
 width: 60px;
 height:77px;
 overflow:hidden;
}
img.sign {
 width: 42px;
 height: 23px;
 overflow:hidden;
}

img.code {
  width:100px;
  height: auto;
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
.adjust {
    margin: 15px 0px;
}
}

</style>
</head>
<body>
<div style="width:211mm; margin:auto; padding-top:10mm; ">
<?php 
    foreach ($records as $key => $model): 
        
    $icardFlag = false;
    if(!empty($model['detail']['existing_learner'])) {
        $icardFlag = true;
    }
    
    $studentAddress = '';
    if(isset($model['address']['correspondenceAddress'])){
        $districtCode = $model['address']['correspondenceAddress']['district_code'];
        $stateCode = $model['address']['correspondenceAddress']['state_code'];
        
        $pincode = !empty($model['address']['correspondenceAddress']['pincode']) ? ', '. $model['address']['correspondenceAddress']['pincode'] : '';
        $village = !empty($model['address']['correspondenceAddress']['village']) ? ', '. $model['address']['correspondenceAddress']['village'] : '';
        $district = !empty($districtCode) ? ', '. common\models\location\District::getName($districtCode) : '';
        $state = !empty($stateCode) ? ', '. common\models\location\State::getName($stateCode) : '';
        $studentAddress = $model['address']['correspondenceAddress']['house_number'] . 
                $model['address']['correspondenceAddress']['street']
                .$village.$district.$state.$pincode;
    }

?>
<table width="100%" class="adjust"  cellspacing="0" cellpadding="0" style="width:211mm;">
<tr>
<td align="left" valign="top" style="width:105mm">
<table  cellspacing="0" cellpadding="0" style="width:105mm;">
          <tr>
            <td valign="top" style="height:66mm; width:100%; border:0.264583333mm #000000 dashed;"><table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%" style="width:100%; height:53px; background:#f3f3f3;"><table style="width:100%;" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="width: 15%;" valign="middle" height="53" align="center"><img align="center" src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/nios-logo.png" /></td>
                        <td style="width: 70%;" valign="middle" height="53" align="left"><div style="color:#32327f; font-size:10pt; text-align:center; font-weight:bold;">National Institute of Open Schooling</div>
                            <div style="color:#d92600; font-size:8.5pt; text-align:center; font-weight:bold;">
                                Academic Year <?= (isset($academicYearList[$model['detail']['academic_year_code']])) ? $academicYearList[$model['detail']['academic_year_code']] : '' ?>
                                <?php 
                                    if(ArrayHelper::isIn($model['detail']['stream_code'], [Stream::STREAM_3CODE,Stream::STREAM_4CODE])) {
                                        echo '(On-Demand)';
                                    } 
                                    else {
                                        echo isset($blockList[$model['detail']['block_code']]) ? '('.$blockList[$model['detail']['block_code']].')' : '';
                                    }
                                ?>
                            </div>
                          <div style="color:#000000; font-size:8.5pt; text-align:center; font-weight:bold; padding-top:0.5pt; text-transform:uppercase">Student Identity Card <?= ($icardFlag) ? '(Dupicate)' : '' ?></div></td>
                        <td style="width: 15%; font-size:22pt; background:#e7e5e5; font-weight:bold; font-family:Arial, Helvetica, sans-serif; color:#000;" valign="middle" height="53" align="center">
                          <?= (!empty($model['detail']['disability_id']) && $model['detail']['disability_id'] != 33) ? 'D' : 'G' ?>
                        </td>
                      </tr>
                    </table></td>
                </tr>
              </table>
              
              <!--.........................-->
              
              <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td valign="top" style="padding:2mm; height: 185px; padding-bottom:0mm;" bgcolor="#ffffff"><table width="100%" cellspacing="0" cellpadding="0">
                      <tr>
                        <td align="left" ><div style="width:299px; height:185px;">
                            <table width="100%" cellspacing="0" cellpadding="0" style="font-size:8.5pt;">
                              
                              
                                <tr>
                                <td valign="top" align="left"><div style="width:49px;  font-size: 8.5pt; color:#000000;">Enrol No</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 10.5pt; color:#000000; text-decoration:none;"><?= $model['detail']['enrollment_no'] ?></strong></div></td>
                              </tr>
                              
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model['detail']['name'] ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">F/Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model['detail']['father_name'] ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">M/Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model['detail']['mother_name'] ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">DOB</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:100px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= date('d-m-Y', strtotime($model['detail']['date_of_birth'])) ?></strong></div></td>
                                <td valign="top" align="left"><div style="width:41px; font-size: 8.5pt; color:#000000;">Medium</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:80px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= (isset($mediumList[$model['detail']['medium_code']])) ? $mediumList[$model['detail']['medium_code']] : 'Hindi' ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Course</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:100px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= $courseList[$model['detail']['course_code']] ?></strong></div></td>
                                <td valign="top" align="left"><div style="width:41px; font-size: 8.5pt; color:#000000;"></div></td>
                                <td valign="top" align="left"><div style="width:10px;"></div></td>
                                <td valign="top" align="left"><div style="width:80px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Subject</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;">
                                <?php
                                    foreach ($model['subjects'] as $code => $subject) {
                                      echo $code . '&nbsp;  ';
                                    }
                                  ?>
                                </strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Address</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:200px; height:46px; overflow: hidden; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;">
                                          <?= $studentAddress ?>  
                                </strong></div></td>
                              </tr>
                            </table>
                          </div></td>
                        <td align="left" valign="top"><div style="width:79px;">
                            <table width="100%" cellspacing="0" cellpadding="0">
                              <tr>
                                <td align="center" style="padding-top:3px; text-align:center;"><img src="<?= $model['photo'] ?>" class="icone"></td>
                              </tr>
                              <tr>
                              <td>
                              <table width="79" cellspacing="0" cellpadding="0">
                              <tr>
                              <td width="10"></td>
                              <td width="59" align="center" style="border:0.264583333mm #ccc dashed; text-align:center; padding:0.2mm;"><img src="<?= $model['signature'] ?>" class="sign"></td>
                              <td width="10"></td>
                              </tr>
                              </table>
                               </td>
                              </tr>
                              
                                <tr>
                                    <td align="center" style="font-size:8pt; padding-top:1.2mm;  padding-bottom:2px; font-weight:bold; color:#000;">
                                        <img class="sign" src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/RachnaBhatia_Signature.jpg">
                                    </td>
                                </tr>
                              
                              <tr>
                                <td align="center" style="font-size:8pt;  padding-bottom:2px; font-weight:bold; color:#000;">DD (SSS)</td>
                              </tr>
                              
                            </table>
                          </div></td>
                      </tr>
                    </table></td>
                </tr>
              </table>
              <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td align="center" valign="middle" class="blueColor" style="width:100%; height:30px;  font-size:8pt; color:#fff;">
                  <?php if(!empty($model['detail']['study_center_id'])): ?>
                  Study Centre : 
                    <?= $model['studyCenter']?>
                  <?php endif; ?>
                  </td>
                </tr>
              </table></td>
          </tr>
        </table>
</td>
<td align="left"  valign="top" style="width:1mm">&nbsp;</td>
<td align="left"  valign="top" style="width:105mm">
<table  cellspacing="0" cellpadding="0" style="width:105mm;">
          <tr>
            <td valign="top" style="height:66mm; width:100%; border:0.264583333mm #000000 dashed; background:#FFF;">
            
            <table width="100%" cellspacing="0" cellpadding="0"> 
                <tr>
                  <td align="center" valign="middle" style="height: 53px; background:#f3f3f3;">
                    <img  src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/hallticket__final.png" width="225" height="44">
                  </td>
                </tr>
                
              </table>
             
                <table width="100%" cellspacing="0" cellpadding="0">
                    <tr>
                        <td style="padding:2mm; height: 185px; padding-bottom:0mm;">
                             <table width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td valign="top" style="width:100%; height: 62px; font-size:8.5pt; color:#202070; font-weight: bold; line-height:120%; text-align:center;">
                                        Regional Centre: <?= $model['regionalCenterName'];  ?><br/>
                                        <?= $model['regionalCenterAddress'];  ?>
                                    </td>
                                </tr>
                              </table>
                              <table width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                  <td valign="top" width="100%" style="width:100%; ">
                                  <table style="width:100%; padding-bottom:1mm;" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td style="width: 68%;  padding-top:2mm; font-size:10pt;" valign="top"  align="left">

                                         <table width="100%" cellspacing="0" cellpadding="0">



                                        <tr>
                                        <td valign="top" colspan="2" align="left"><div  style=" width:255px;  font-size:10pt; font-weight:bold;">Note</div></td>
                                        </tr>

                                        <tr>
                                        <td valign="top" colspan="2"><div  style=" height:2mm;"></div></td>
                                        </tr>

                                         <tr>
                                        <td valign="top" align="left"><div  style="width:25px;font-size:8pt; font-weight:bold;">1.</div></td>
                                        <td valign="top" align="left"><div  style="width:230px;font-size:8pt; line-height:130%;">Valid for 5 years from the year of Registration</div></td>
                                        </tr>


                                        <tr>
                                        <td valign="top" colspan="2"><div  style=" height:2mm;"></div></td>
                                        </tr>

                                         <tr>
                                        <td valign="top" align="left"><div  style="width:25px;font-size:8pt; font-weight:bold;">2.</div></td>
                                        <td valign="top" align="left"><div  style="width:230px;font-size:8pt; line-height:130%;">You will be allowed only twice to download the icard from the dashboard. After that the download of the icard will be charged @Rs.100/- each times.</div></td>
                                        </tr>


                                         </table>

                                        </td>
                                        <td style="width: 32%;  font-size:10pt;  color:#000" valign="top" align="left">
                                        <div style="width:120px; padding-top:2mm; text-align:center;">
                                          <img align="center" src="<?= yii\helpers\Url::toRoute(['/student/qrcode', 'params' => $model['qrParams']]);?>"  width="100" height="100" class="code"/> 
                                        </div>
                                        </td>

                                      </tr>
                                    </table></td>
                                </tr>
                              </table>
                        </td>
                    </tr>
                </table> 
              
              
            
              <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td class="blueColor" width="100%" style="width:100%; height:30px;"><table style="width:100%;" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="width: 50%; padding-left:2mm; font-size:10pt; color:#fff;" valign="middle" height="30" align="left"><strong style="font-size:10pt; color:#fff; text-decoration:none;">Helpline No:  1800&minus;180&minus;9393</strong></td>
                        <td style="width: 50%; padding-right:2mm; font-size:10pt;  color:#fff;" valign="middle" height="30" align="right"><strong>Website: www.nios.ac.in</strong></td>
                        
                      </tr>
                    </table></td>
                </tr>
              </table>
              
              </td>
          </tr>
        </table>
</td>
</tr>
</table>
<?php if(($key+1) % 3 == 0): ?>
<div style="clear:both!important;"/></div>
<div style="page-break-after:always"></div> 
<div style="clear:both!important;"/> </div>
<?php endif; ?>
<br/>
<?php endforeach; ?>
</div>

<div class="buttonSection" style="width:100%; text-align:center;">
  <a href="javascript:;" class="print">Print</a>
</div>
<?= $this->render('../layouts/partials/_javascript.php') ?>
<script type="text/javascript">
  $('.print').on('click', function() {
    window.print();
  });
</script>
</body>
</html>