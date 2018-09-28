<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ID-CARD::</title>
<link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>admin//dist/images/favicon/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-16x16.png">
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
}

</style>
</head>
<body>
<?php
use common\models\Stream;
use yii\helpers\ArrayHelper;
?>
<div style="width:211mm; margin:auto; padding-top:10mm; ">
<table width="100%"  cellspacing="0" cellpadding="0" style="width:211mm;">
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
                            <div style="color:#d92600; font-size:8.5pt; text-align:center; font-weight:bold;">Academic Year 2018-19 (<?= "stream " ?> <?= (ArrayHelper::isIn($model->stream_code, [Stream::STREAM_3CODE,Stream::STREAM_4CODE])) ? 'On-Demand' : $model->stream_code; ?>)</div>
                          <div style="color:#000000; font-size:8.5pt; text-align:center; font-weight:bold; padding-top:0.5pt; text-transform:uppercase">Student Identity Card</div></td>
                        <td style="width: 15%; font-size:22pt; background:#e7e5e5; font-weight:bold; font-family:Arial, Helvetica, sans-serif; color:#000;" valign="middle" height="53" align="center">
                          <?= ($model->disability_id == 33) ? 'G' : 'D' ?>
                        </td>
                      </tr>
                    </table></td>
                </tr>
              </table>
              
              <!--.........................-->
              
              <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td valign="top" style="padding:2mm; padding-bottom:0mm;" bgcolor="#ffffff"><table width="100%" cellspacing="0" cellpadding="0">
                      <tr>
                        <td align="left" ><div style="width:299px; height:185px;">
                            <table width="100%" cellspacing="0" cellpadding="0" style="font-size:8.5pt;">
                              
                              
                                <tr>
                                <td valign="top" align="left"><div style="width:49px;  font-size: 8.5pt; color:#000000;">Enrol No</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model->enrollment_no ?></strong></div></td>
                              </tr>
                              
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model->name ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">F/Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model->father_name ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">M/Name</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" colspan="4" align="left"><div style="width:231px; font-size: 8.5pt; color:#000000; text-decoration:none;"><strong style="font-size: 8.5pt; color:#000000; text-decoration:none;"><?= $model->mother_name ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">DOB</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:100px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= date('d-m-Y', strtotime($model->date_of_birth)) ?></strong></div></td>
                                <td valign="top" align="left"><div style="width:41px; font-size: 8.5pt; color:#000000;">Medium</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:80px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= (isset($model->mediumCode->name))? $model->mediumCode->name : '' ?></strong></div></td>
                              </tr>
                              <tr>
                                <td valign="top" colspan="6"><div style="height:1mm"></div></td>
                              </tr>
                              <tr>
                                <td valign="top" align="left"><div style="width:49px; font-size: 8.5pt; color:#000000;">Course</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:100px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= $model->courseCode->name ?></strong></div></td>
                                <td valign="top" align="left"><div style="width:41px; font-size: 8.5pt; color:#000000;">Region</div></td>
                                <td valign="top" align="left"><div style="width:10px;">&nbsp;:&nbsp;</div></td>
                                <td valign="top" align="left"><div style="width:80px; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= $model->regionalCode->code;  ?></strong></div></td>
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
                                    foreach ($subjects as $code => $subject) {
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
                                <td valign="top" colspan="4" align="left"><div style="width:200px; height:46px; overflow: hidden; font-size: 8.5pt; color:#000000;"><strong style="font-size: 8.5pt; color:#000000;"><?= 'H.No.-' . $model->house_number . ' St.No. ' . $model->street. ', ' . $model->village; ?></strong></div></td>
                              </tr>
                            </table>
                          </div></td>
                        <td align="left" valign="top"><div style="width:79px;">
                            <table width="100%" cellspacing="0" cellpadding="0">
                              <tr>
                                <td align="center" style="padding-top:3px; text-align:center;"><img src="<?= $document['photo'] ?>" class="icone"></td>
                              </tr>
                              <tr>
                              <td>
                              <table width="79" cellspacing="0" cellpadding="0">
                              <tr>
                              <td width="10"></td>
                              <td width="59" align="center" style="border:0.264583333mm #ccc dashed; text-align:center; padding:0.2mm;"><img src="<?= $document['signature'] ?>" class="sign"></td>
                              <td width="10"></td>
                              </tr>
                              </table>
                               </td>
                              </tr>
                              
                                <tr>
                                    <td align="center" style="font-size:8pt; padding-top:1.2mm;  padding-bottom:2px; font-weight:bold; color:#000;">
                                        <img src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/sign-js-sd.jpg">
                                    </td>
                                </tr>
                              
                              <tr>
                                <td align="center" style="font-size:8pt;  padding-bottom:2px; font-weight:bold; color:#000;">JD (SSS)</td>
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
                  <?php if(!empty($model->study_center_id)): ?>
                  Study Center : 
                    <?= $model->studyCenter->name. ', '. 
                        $model->studyCenter->address1. ' '.
                        $model->studyCenter->address2. ' '.
                        $model->studyCenter->pincode; 
                    ?>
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
                  <td height="74" align="center" valign="middle" style="height:74px; background:#f3f3f3;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;">
                    <tr>
                    <td valign="top" align="left" width="34" style="width:34px;">&nbsp;</td>
                    <td valign="top" align="left" width="44"><img src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/nios-logo-left.jpg" width="44" height="64"></td>
                    <td valign="top" align="left" width="282">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;">
                    <tr><td valign="top"><img  src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/logo-text.jpg" width="282" height="40"></td></tr>
                   <tr>  
                   <td valign="top" style="width:100%; font-size:8.5pt; color:#202070; line-height:120%; text-align:center;">
                   <?= $model->regionalCode->address;  ?>
                   </td>
                   </tr>
                    </table>
                    </td>
                    <td valign="top" align="left" width="34">&nbsp;</td>
                    </tr>
                    </table>
                  </td>
                </tr>
                
              </table>
              
              <table width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td valign="top" width="100%" style="width:100%; height:171px;">
                  <table style="width:100%; padding-bottom:4mm;" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="width: 68%; padding-left:2mm; padding-top:2mm; font-size:10pt;" valign="top"  align="left">
                        
                         <table width="100%" cellspacing="0" cellpadding="0">
                         
                        
                         
                        <tr>
                        <td valign="top" colspan="2" align="left"><div  style=" width:255px;  font-size:10pt; font-weight:bold;">Note</div></td>
                        </tr>
                        
                        <tr>
                        <td valign="top" colspan="2"><div  style=" height:2mm;"></div></td>
                        </tr>
                        
                         <tr>
                        <td valign="top" align="left"><div  style="width:25px;font-size:8.5pt; font-weight:bold;">1.</div></td>
                        <td valign="top" align="left"><div  style="width:230px;font-size:8.5pt; line-height:130%;">Valid for 5 years from the year of Registration</div></td>
                        </tr>
                        
                        
                        <tr>
                        <td valign="top" colspan="2"><div  style=" height:2mm;"></div></td>
                        </tr>
                        
                         <tr>
                        <td valign="top" align="left"><div  style="width:25px;font-size:8.5pt; font-weight:bold;">2.</div></td>
                        <td valign="top" align="left"><div  style="width:230px;font-size:8.5pt; line-height:130%;">You will be allowed only twice to download the icard from the dashboard. After that the download of the icard will be charged @Rs.100/- each times.</div></td>
                        </tr>
            
                         
                         </table>
                        
                        </td>
                        <td style="width: 32%; padding-right:2mm; font-size:10pt;  color:#000" valign="top" align="left">
                        <div style="width:120px; padding-top:8mm; text-align:center;">
                          <img src="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/images/qr-code-big.png" width="100" height="100" class="code"> </div>
                        </td>
                        
                      </tr>
                    </table></td>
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
</div>

<?php if(empty($pdf)): ?>
<div class="buttonSection" style="width:100%; text-align:center;">
  <a href="javascript:;" class="print">Print</a>
</div>
<?= $this->render('/layouts/partials/_javascript.php') ?>
<script type="text/javascript">
  $('.print').on('click', function() {
    window.print();
  });
</script>
<?php endif; ?>

</body>
</html>