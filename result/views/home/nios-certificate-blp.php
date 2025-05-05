<!doctype html>
<html  lang="en" class="notranslate" translate="no">

<head>
  <meta charset="utf-8">
  <meta name="google" content="notranslate">
  <title>Nios Certificate Ullas</title>
  <meta name="viewport" content="width=device-width,maximum-scale=1.0">
  <style type="text/css" media="screen"></style>
  <link rel="stylesheet" type="text/css" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/print_new_ullas.css" />
  <style>
    @page {
      margin-top: 5mm;
      margin-bottom: 5mm;
      margin-left: 5mm;
      margin-right: 5mm;
    }
    body { 
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }
    .maintablenew {
      border: 2px solid #000000 !important;
      padding: 2mm;
    }

    .studentimg {
      width: 122px;
      height: auto;
    }

    .sign {
      width: auto;
      height: 40px;     
    }

   

    .content {
      font-size: 8pt !important;
    }

    .nios-mainwrap {
       width: 297mm;
        margin:auto;
    }
    .border-top {
        width: 100%;
        height: 11px;
        background: url(<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/border-bg.jpg) repeat-x;
    }
    .mainsection {
        width: 1062px;
        padding-left:30px;
        padding-right:30px;
        background: url(<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/middle-border.jpg) repeat-y;
        
    }

    table.dataview__v10 td, table.dataview__v10 tr {
      padding: 2mm 1mm !important;
    }


    /* @page {size:landscape}  */ 
    @media print {
    @page {size: A4 landscape;}
    }

  </style>

</head>

<body>
  <page orientation="landscape" format="A4" margin="0" padding="0">
    
    <div class="nios-mainwrap">
        <div class="print-button d-print-none" style="text-align: center;">
            <button onclick="window.print()" class="print__btn" style="background:#56bdea; padding:2mm 8mm; cursor: pointer; margin: 30px auto 15px auto; border: 0; text-align:center;  font-size:11pt;  font-weight:bold; color:#fff;">Print</button>
            </div>
        <div class="border-top"></div>
        <div class="mainsection">
          
            
       <table  cellpadding="0" cellspacing="0" style="width: 100%;">
        <tr>
            <td class="w40" style="padding-top:2mm; padding-bottom:8mm; font-weight: bold;">क्रम संख्या / Serial No. : <span style="display: inline-block; border-bottom: 1px #333 dotted; padding-left:5px; padding-right:5px;"><?= $studentDataModel->mhtno ?></span></td>
            <td class="w20" style="text-align:center;">  <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/satyme.jpg" width="80"/> </td>
            <td class="w40" style="padding-top:2mm; padding-bottom:8mm; text-align:right; font-weight: bold;">अनुक्रमांक / Roll No. : <span style="display: inline-block; border-bottom: 1px #333 dotted; padding-left:5px; padding-right:5px;"><?= $studentDataModel->roll ?></span></td>
        </tr>
        </table>

        <table  cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <td class="w10" align="left" vertical-align="top" style="vertical-align: top;">
                    <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/ullas-logo.png" width="150"/> 
                </td>
                <td class="w80" align="left" vertical-align="top" style="vertical-align: top;">
               
                    <div style="text-align: center; font-size: 18px; font-weight: bold; padding-bottom: 1mm; color:black;">स्कूल शिक्षा और साक्षरता विभाग<br/>
                      एवं<br/>
                      राष्ट्रीय मुक्त विद्यालयी शिक्षा संस्थान</div>
                   
                    <div style="text-align: center; font-size: 14px; color:#333; padding-bottom: 1mm; font-weight: bold;">(अंकपत्र-सह साक्षरता प्रमाण-पत्र/ Marksheet-cum-Literacy Certificate)
                    </div>
                    
                </td>
                <td class="w10" align="right" vertical-align="top" style="vertical-align: top;">
                    <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo1.jpg" width="150"/>
                </td>
            </tr>
            </table>


          <table  cellpadding="0" cellspacing="0" style="width: 100%;">
              <tr>
                  <td class="w10" align="left" vertical-align="top" style="text-align: left; word-spacing: 4px; padding-top: 5mm; font-size: 15px; line-height: 28px; padding-bottom: 5mm; color:black;">यह प्रमाणित किया जाता है की This is to Certify that श्री/श्रीमती/कुमारी Mr/Mrs/Ms
                  <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 190px; font-weight: bold;"><?= $studentDataModel->name ?></span> पुत्र/पुत्री/पत्नी Son/Daughter/Wife of  श्री/श्रीमती Mr/Mrs <span style="display:inline-block; border-bottom:1px #333 solid; min-width:370px; font-weight: bold;"><?= !empty($studentDataModel->fname)? $studentDataModel->fname : $studentDataModel->mname ?></span>, आयु/age  <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 100px; font-weight: bold;"><?= $studentDataModel->age ?></span> वर्ष/year,
                  अनुक्रमांक/Roll No. <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= $studentDataModel->roll ?></span> ने दिनांक   <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= $studentDataModel->exam_date ?></span> को <strong>उल्लास - नव भारत साक्षरता </strong>कार्यक्रम के अंतर्गत <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= $studentDataModel->exam_date ?></span> को आयोजित बुनियादी साक्षरता एंव संख्यात्मक ज्ञान मूल्यांकन परीक्षा में भाग लिया और निम्नलिखित अंक प्राप्त किए/has participated in the Foundational
                    Literacy and Numeracy Assessment Test organized under <strong>ULLAS - Nav Bharat Saksharta</strong> Karyakram on <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= $studentDataModel->exam_date ?></span> and secured the following marks:
                  </td>
                  
              </tr>
              </table>


              <table  cellpadding="0" cellspacing="0" class="dataview dataview__v10">
                  <tr>
                    <th class="w15 txt-center">कोड / Code</th>
                    <th class="w20 txt-center">विषय(कौशल) /  Subject(Skill) </th>
                    <th class="w10 txt-center">पूर्णाक / Total Marks</th>   
                    <th class="w15 txt-center">प्राप्तांक / Marks Obtained </th>   
                    <th class="w15 txt-center">अनुग्रह अंक / Grace Marks</th>   
                    <th class="w25 txt-center">परिणाम / Result </th>   
                  </tr>
              
                  <tr>
                    <td class="w15 txt-center">101</td>
                    <td class="w20 txt-center">पढ़ना / Reading</td>
                    <td class="w10 txt-center">50</td>
                    <td class="w15 txt-center"><?= $studentDataModel->mrk_read ?></td>
                    <td class="w15 txt-center">---</td>
                    <td rowspan="4" class="w25 txt-center"><strong><?= ($studentDataModel->result == \result\models\MarksheetSearchModel::PASS) ? "सफल / Pass" : "सुधार की आवश्यकता/Needs Improvement"  ?><br/> </strong></td>
                  </tr>
                  <tr>
                      <td class="w15 txt-center">102</td>
                      <td class="w20 txt-center"> लिखना / Writing</td>
                      <td class="w10 txt-center">50</td>
                      <td class="w15 txt-center"><?= $studentDataModel->mrk_write ?></td>
                      <td class="w15 txt-center">---</td>
                      
                    </tr>
                    <tr>
                      <td class="w15 txt-center">103</td>
                      <td class="w20 txt-center">संख्यात्मक  / Numeracy</td>
                      <td class="w10 txt-center">50</td>
                      <td class="w15 txt-center"><?= $studentDataModel->mrk_numer ?></td>
                      <td class="w15 txt-center">---</td>
                      
                    </tr>

                    <tr>
                      <td colspan="2" class="txt-center"><strong>Total / कुल</strong></td>
                      <td class="txt-center">150</td>
                      <td class="txt-center"><?= $studentDataModel->mrk_total ?></td>
                      <td class="txt-center"></td> 
                      
                      
                    </tr>
              
                </table>


                <table  cellpadding="0" cellspacing="0" style="width: 100%;">
                  <tr>
                      <td class="w60" style="width:70%;  font-size: 13px; padding-bottom: 4mm; font-weight: bold; color: #333;">
                          राज्य/State : <?= $studentDataModel->state ?></td>
                      <td class="w40"  style="text-align:right; width:30%; padding-bottom: 4mm;  font-size: 13px; font-weight: bold; color: #333;" >
                          ज़िला / District : <?= $studentDataModel->distt ?></td>
                  </tr>

                  <tr>
                      <td class="w60" style="width:70%;  font-size: 13px; line-height: 20px; padding-bottom: 4mm;  color: #333;">
                      
                          <span style="font-size: 14px; font-weight: bold;">निदेशक (प्रौढ़ शिक्षा) </span><br/>
                          <span style=""><img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/Sign_Director_AE_Bureau_MoE_Final.png" class = "sign"/></span><br/>
                          <span style="font-size: 13px;">Director (Adult Education)	</span><br/>
                          <span style="font-size: 13px;">(Education For All)</span></td>
                      <td class="w40"  style="text-align:right; width:30%; padding-bottom: 4mm;  font-size: 13px;  color: #333;" >
                           <?php if($studentDataModel->program_id == \result\models\MarksheetSearchModel::NILP_PROGRAME_ID): ?>
                                    <span style=""><img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/KarnailSingh_Sign.jpeg" class = "sign"/></span><br/>
                                  <?php endif; ?>
                                  <?php if($studentDataModel->program_id == \result\models\MarksheetSearchModel::BLP_PROGRAME_ID): ?>
                                    <span style=""><img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/mht-sign.jpg" class = "sign"/></span><br/>
                                  <?php endif; ?>
                          <span style="font-size: 14px; font-weight: bold;">निदेशक (मूल्यांकन), एन.आई.ओ.एस
                          </span><br/>
                          <span style="font-size: 13px;">Director (Evaluation), NIOS</span>
                          </td>
                  </tr>   


                  <tr>
                      <td class="w60" style="width:70%;  font-size: 13px; padding-bottom: 6mm; font-weight: bold; color: #333;">
                          दिनांक/Date:  <?= $studentDataModel->date_dec ?><br/> नोएडा/NOIDA </td>
                      <td class="w40"  style="text-align:left; width:30%; padding-bottom: 6mm;  font-size: 13px; font-weight: bold; color: #333;" >
                            </td>
                  </tr> 

                </table>    


        </div>
        <div class="border-top"></div>
    </div>
  
  </page>
</body>

</html>


