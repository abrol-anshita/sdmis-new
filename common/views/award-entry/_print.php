<?php

$regionalList = common\models\Regional::getRegionalCenterDropdown();
$subjectList = common\models\Subject::getSubjectDropdown();

?>

<style type="text/css">
* {
	margin: 0px;
	padding: 0px;
	font-family: Arial, Helvetica, sans-serif;
}
table {
	width: 100%;
}
.sheet {
	margin: auto;
	overflow: hidden;
	position: relative;
	box-sizing: border-box;
	page-break-after: always;
}
.sheet.padding-1mm {
	padding: 1mm
}
.listtable tr {
	page-break-inside: avoid;
}
body {
	background: #fff !important;
}
img.photograph {
	width: 90px;
	height: 116px;
	overflow: hidden;
}
img.signature {
	width: 60px;
	height: 34px;
	overflow: hidden;
}
.blueColor {
	background: #333280;
}
.orangeColor {
	background: #dd2a02;
}
.c-button {
	border: none;
	outline: none;
	background: none;
	cursor: pointer;
	padding: 10px 16px;
	font-size: .75rem;
	line-height: .9rem;
	line-height: 1.5;
	font-weight: 600;
	transition: all 0.3s ease;
	-moz-transition: all 0.3s ease;
	-o-transition: all 0.3s ease;
	-webkit-transition: all 0.3s ease;
	-ms-transition: all 0.3s ease;
	display: -webkit-inline-box;
	display: -webkit-inline-flex;
	display: -moz-inline-flex;
	display: -ms-inline-flexbox;
	display: inline-flex;
	-webkit-box-align: center;
	-ms-flex-align: center;
	-webkit-align-items: center;
	-moz-align-items: center;
	align-items: center;
	-webkit-box-pack: center;
	-ms-flex-pack: center;
	-webkit-justify-content: center;
	-moz-justify-content: center;
	justify-content: center;
	color: #fff !important;
	min-width: 100px;
	letter-spacing: 1px;
	vertical-align: top;
}
.c-button-info {
	background: #00bcd4;
}
.page-break {
	display: none;
}
.border-table {
	border-top: 1px #333 solid;
	width: 100%;
}
.border-table td {
	border-left: solid 0.264583333mm #333;
	padding-top: 0.6mm;
	padding-top: 0.6mm;
	padding-left: 2mm;
	padding-right: 2mm;
	border-top: solid 0.264583333mm #333;
	border-bottom: solid 0.264583333mm #333;
	color: #000;
	font-size: 9pt;
	text-align: center;
	font-family: Arial, Helvetica, sans-serif;
	vertical-align: top;
}
.border-table td:last-child {
	border-right: solid 0.264583333mm #333;
}
.markstable { margin-bottom:20px;}
.markstable td { padding:1.2mm; font-size:13px; text-align:center; height:auto;} 

.signaturetable td { padding:2mm;}
.signaturetable td table td { padding:0px;}

.detailtable td {
	padding:2mm;
	font-size:13px; text-align:center; height:auto;
}

.detailtable td table {
	width:100%; 
	border:1px #ccc solid;
}

.detailtable td table th { background:#ccc; color:#333;  padding:2mm; text-align:center; font-weight:bold;}
.detailtable td table td {
 padding:1mm;
 font-size:13px;
 color:#333;	
}
.subjectdetail { margin-bottom:15px;}
.subjectdetail td { width:33.33%; font-size:13px; color:#333;}
@media print {
@page {
	margin: 0mm 0mm;
}
thead {
	display: table-header-group;
	top: 0;
	height: 150px;
}
tfoot {
	display: table-footer-group;
	position: relative;
	bottom: 0;
	width: 100%;
	height: 60px;   /* Height of the footer */
	
}
.pagefooter {
	display: none;
	
}
.page-break {
	display: block;
	page-break-before: always;
}
.c-button {
	display: none
}

.markstable td { padding:1.2mm; font-size:13px; text-align:center; height:auto;} 

.signaturetable td { padding:2mm;}
.signaturetable td table td { padding:0px;}

}
</style>
<script>
    function myFunction() {
        window.print();
    }
</script>

<body class="A4">
<page orientation="portrait" format="A4" backtop="0mm" backbottom="0mm" >
  <div class="sheet padding-1mm" style="width:210mm;">
    <table style="width:100%;" cellspacing="0" cellpadding="0">
      <tr>
        <td align="right" style="padding-bottom:2mm;padding-top: 2mm;"><a href="<?= Yii::$app->request->referrer; ?>"class="c-button c-button-info c-button-print">Back</a>
          <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button></td>
      </tr>
    </table>
    <table style="height: 100%;">
      <thead>
        <tr>
          <td valign="top"><table style="width: 100%;">
              <tr>
                <td style="text-align: center;    width: 100%"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024.png" class="logotop" ></td>
              </tr>
            </table>
            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
              <tbody>
                <tr>
                  <td width="100%"  valign="top" align="left" style="padding-top:22px; padding-bottom:22px;"><table style="width:100%;" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="width:71%; padding:3mm; background:#bbbbbb;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td valign="top" style="width:100%; text-align:center; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;">Online award Entry & Monitoring</td>
                            </tr>
                            <tr>
                              <td style="text-align:center; font-size:13px; padding-top:5px; padding-bottom:5px;">On Demand Examination (June - September 2020)</td>
                            </tr>
                          </table></td>
                      </tr>
                    </table></td>
                </tr>
              </tbody>
            </table></td>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td valign="top">
        <?php     
            if(!empty($records)){
                $regionCount = count($records);
                $rCounter = 1;
                foreach($records as $regionalCode => $rsubdata){
                    if(!empty($rsubdata)){
                        $subjectCount = count($rsubdata);
                        $sCounter = 1;
                        foreach($rsubdata as $subjectCode => $rSerialInfo){
                            if(!empty($rSerialInfo)){
                                $serialCount = count($rSerialInfo);
                                $srCounter = 1;
                                foreach($rSerialInfo as $serialNumber => $sSerialInfo){
                                    if(!empty($sSerialInfo)){
                                        $i = 1;
                                        $countRecord = count($sSerialInfo);
                                        $totalMarks = 0;
                                        $below33 = 0;
                                        $above33 = 0;
        ?>
             
            <table class="subjectdetail">
              <tr>
                <td><strong>Serial No. :</strong>  <?=$serialNumber;?></td>
                <td align="center"><strong>Subject :</strong> <?=$subjectList[$subjectCode];?></td>
                <td align="right"><strong>Region : </strong> <?=$regionalList[$regionalCode];?></td>
                
              </tr>
            </table> 
            
          <table>
              <tr>
                <td style="font-size:12px; font-style:italic; padding-bottom:1mm; color:#333;">Maximum Marks 100 Minimum Marks 33</td>
              </tr>
            </table>
            <table  cellspacing="0" cellpadding="0" class="border-table listtable markstable" align="center" class="data" data-practical="" data-start="" data-to="" style="border-top:none;">
                <tbody>
            <tr>
              <td valign="middle" align="center"  style="font-size:11pt;  font-weight:bold; padding:2mm; text-align:center;">SR NO.</td>
              <td valign="middle" align="center" style="border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  padding:2mm;  font-weight:bold;">ROLL NUMBER </td>
              <td valign="middle" align="center" style="border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold;  padding:2mm;  text-align:center;">SET </td>
              <td valign="middle" align="center" style=" border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold;  padding:2mm;  text-align:center;">MARKS</td>
            </tr>                                        
        <?php
                                        foreach($sSerialInfo as $data){
        ?>

            <tr>
          <td> <?=$i;?></td>
          <td> <?=$data['roll_no'];?></td>
          <td> </td>
          <td> <?php if($ifMarks){
                        echo $data['marks'];  
                        $totalMarks = $totalMarks + $data['marks'];
                        if($data['marks'] > 33){
                            $above33++;
                        }else{
                            $below33++;
                        }
              
          }?>
          </td>
        </tr>
             
              
        <?php        
                                            $i++;
                                        }
        ?>
</tbody>
    </table>     
    <table class="detailtable">
         <tr>
         <td style=" padding-left:0;">
         <table>
         <tr>
         <th>Marks Total</th>
         </tr>
         <tr>
         <td><?=$totalMarks;?></td>
         </tr>
         </table>
         </td>
         <td>
         <table>
         <tr>
         <th>Below 33%</th>
         </tr>
         <tr>
         <td><?=$below33;?></td>
         </tr>
         </table>
         </td>
         <td>
         <table>
         <tr>
         <th>Above 33%</th>
         </tr>
         <tr>
         <td><?=$above33;?></td>
         </tr>
         </table>
         </td>
         
         <td>
         <table>
         <tr>
         <th>Total AB</th>
         </tr>
         <tr>
         <td></td>
         </tr>
         </table>
         </td>
         
         <td style=" padding-right:0;">
         <table>
         <tr>
         <th>Total UFM</th>
         </tr>
         <tr>
         <td></td>
         </tr>
         </table>
         </td>
         </tr>
         </table>
        <?php
                                        if($rCounter == $regionCount && $sCounter == $subjectCount && $srCounter == $serialCount) {}else{ ?>
                                            <!--Page break-->

                                            <table class="page-break">
                                            <tr>
                                            <td class="page-break" style="font-size:0;">Page break</td>
                                            </tr>
                                            </table>
                                            <!--Page break-->

              
        <?php 
                                        }
                                    }
                                    $srCounter++;
                                }
                            }
                            $sCounter++;
                        }
                    }
                    $rCounter++;
                }
            }

        ?>      
        
		 
    </td>
    </tr>
    </tbody>
    <tfoot>
      <tr>
        <td valign="top">
        <table class="signaturetable">
         <tr>
         <td style=" padding-left:0;">
         <table>
          <tr> <td style="height:50px;  border:1px #333 solid; width:100%;"></td></tr>
          <tr> <td style="padding-top:1mm; color:#333; text-align:center;">Signature of Co-ordinator</td></tr>
         </table>
         </td>
         <td>
          <table>
          <tr> <td style="height:50px; border:1px #333 solid; width:100%;"></td></tr>
          <tr> <td style="padding-top:1mm; color:#333; text-align:center;">Singature of Team Leader</td></tr>
         </table>
         </td>
          <td style=" padding-right:0;">
          <table>
          <tr> <td style="height:50px; border:1px #333 solid; width:100%;"></td></tr>
          <tr> <td style="padding-top:1mm; color:#333; text-align:center;">Signature of Regional Director</td></tr>
         </table>
          </td>
          
         </tr>
        </table>
        
        </td>
      </tr>
    </tfoot>
    </table>
  </div>
</page>
</body>
