
<!doctype html>
<html  lang="en" class="notranslate" translate="no">

<head>
  <meta charset="utf-8">
  <meta name="google" content="notranslate">
  <title>Admit Card</title>
  <link rel="stylesheet" type="text/css" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/print_new_ullas-v2.css" />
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
      width: 50px;
      height: auto;     
    }

   

    .content {
      font-size: 8pt !important;
    }

    .nios-mainwrap {
        width: 210mm;
        margin:auto;
    }
    .border-top {
        width: 100%;
        height: 11px;
        background: url(<?= Yii::$app->params['staticHttpPath'].'/dist/images/border-bg.jpg' ?>) repeat-x;
    }
    .mainsection {
        width: 736px;
        padding-left:30px;
        padding-right:30px;
        height: 1126px;
      
        
    }

    .dataview__v10 th {
      background-color: #cad9ed;
    }
    .dataview__v10 td {
      background-color:#e5eaf1 ;
    }
    @media print {
    @page {
      size: A4;
      /* DIN A4 standard, Europe */
      margin: 1mm;
    }

    table.dataview th.dataview-head span.edit-bt {
      display: none;
    }
    .before {
  page-break-before: always;
}
.after {
  page-break-after: always;
}
.avoid {
  page-break-inside: avoid;
}
  }

   
  </style>

</head>

<body>
  <page orientation="portrait" format="A4" margin="2" padding="2">
    <div class="nios-mainwrap">
        <div class="print-button d-print-none" style="text-align: center;">
            <button onclick="window.print()" class="print__btn" style="background:#56bdea; padding:2mm 8mm; cursor: pointer; margin: 30px auto 15px auto; border: 0; text-align:center;  font-size:11pt;  font-weight:bold; color:#fff;">Print</button>
            </div>
        
        <div class="mainsection" style="background: url(<?= Yii::$app->params['staticHttpPath'].'/dist/images/nios_certificate-bg.jpg' ?>); background-repeat: no-repeat; background-position: left top;">
          
            
       <table  cellpadding="0" cellspacing="0" style="width: 100%;">
        <tr>
            <td class="w50" style="padding-top:10mm; padding-bottom:6mm; padding-left:8mm; font-weight: bold;">क्रम संख्या / Serial No. : <span style="display: inline-block; border-bottom: 1px #333 dotted; padding-left:5px; padding-right:5px;"><?= $studentDataModel->mhtno ?></span></td>
            <td class="w50" style="padding-top:10mm; padding-bottom:6mm; padding-right:8mm; text-align:right; font-weight: bold;">अनुक्रमांक / Roll No. : <span style="display: inline-block; border-bottom: 1px #333 dotted; padding-left:5px; padding-right:5px;"><?= $studentDataModel->enrollment_no ?></span></td>
        </tr>
        </table>

        <table  cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <td class="w10" align="left" vertical-align="top">
                    <img src="<?= Yii::$app->params['staticHttpPath'].'/dist/images/nios-left-logo.jpg' ?>" width="60" height="95"/> 
                </td>
                <td class="w80" align="left" vertical-align="top">
                    <div style="text-align: center; font-size: 20px; font-weight: bold; padding-bottom: 1mm; color:black;">राष्ट्रीय मुक्त विद्यालयी शिक्षा संस्थान</div>
                    <div style="text-align: center; font-size: 20px; font-weight: bold; padding-bottom: 1mm; color:black;">National Institute of Open Schooling</div>
                    <div style="text-align: center; font-size: 15px; color:#333; padding-bottom: 1mm;">(शिक्षा मंत्रालय, भारत सरकार के अधीन एक सवायत संस्था)</div>
                    <div style="text-align: center; font-size: 15px; color:#333; padding-bottom: 1mm;">(An autonomous Organization under Ministry of Education, Government of India)</div>
                    <div style="text-align: center; font-size: 15px; padding-top: 4mm; color:#333; font-weight: bold; padding-bottom: 1mm;">एवं / And</div>
                </td>
                <td class="w10" align="right" vertical-align="top">
                    <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-new.png" width="63" height="92"/>
                </td>
            </tr>
            </table>


            <table  cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td class="w10" align="left" vertical-align="top"></td>
                    <td class="w80" align="left" vertical-align="top">
                        <div style="text-align: center; padding-top: 4mm; font-size: 18px; font-weight: bold; padding-bottom: 1mm; color:black;">राष्ट्रीय साक्षरता मिशन प्राधिकरण </div>
                        <div style="text-align: center; font-size: 18px; font-weight: bold; padding-bottom: 1mm; color:black;">National Literacy Mission Authority</div>
                        <div style="text-align: center; font-size: 15px; color:#333; padding-bottom: 1mm;">स्कूल शिक्षा एवं साक्षरता विभाग, शिक्षा मंत्रालय, भारत सरकार </div>
                        <div style="text-align: center; font-size: 15px; color:#333; padding-bottom: 1mm;">Department of School Education & Literacy, Ministry of Education, Goverment of India </div>
                        
                    </td>
                    <td class="w10" align="right" vertical-align="top"></td>
                </tr>
                </table>


                <table  cellpadding="0" cellspacing="0" style="width: 100%;">
                    <tr>
                        <td class="w10" align="center" vertical-align="top" style="text-align: center; padding-top: 8mm; font-size: 16px; font-weight: bold; padding-bottom: 1mm; color:black;">अंकपत्र-सह-प्रमाण पत्र / Marksheet-Cum-Certificate</td>
                       
                    </tr>
                    </table>

                    <table  cellpadding="0" cellspacing="0" style="width: 100%;">
                        <tr>
                            <td class="w10" align="left" vertical-align="top" style="text-align: left; word-spacing: 4px; padding-top: 3mm; font-size: 15px; line-height: 32px; padding-bottom: 8mm; color:black;">यह प्रमाणित किया जाता है की This is to Certify that श्री/श्रीमती/कुमारी Mr/Mrs/Ms
                            <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 190px; font-weight: bold;"></span> पुत्र/पुत्री/पत्नी Son/Daughter/Wife of  श्री/श्रीमती Mr/Mrs <span style="display:inline-block; border-bottom:1px #333 solid; min-width:370px; font-weight: bold;"><?= $studentDataModel->first_name . ' ' . $studentDataModel->last_name ?></span>, आयु/age  <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 100px; font-weight: bold;"><?=$studentDataModel->age?></span> वर्ष/year,
                            अनुक्रमांक/Roll No. <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= $studentDataModel->enrollment_no ?></span> ने दिनांक   <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"><?= date('d-m-Y', strtotime($studentDataModel->exam_date)) ?></span> को <strong>पढ़ना लिखना अभियान योजना FYs <?= $studentDataModel->exam_year . '-' . ($studentDataModel->exam_year+1) ?></strong>  के अंतर्गत आयोजित बुनियादी साक्षरता आंकलन परीक्षा न्यूनतम सिखने के परिणामो पर शिक्षार्थियों को बढ़ावा मूल्यांकन परीक्षा में भाग लिया और निम्रलिखित अंक प्राप्त किए / has participated in the Basic Literacy Assessment Test/Promotion of Learners on Minimum Learning Outcomes Test organised under <strong>padhna Likhna Abhiyank scheme FYs <?= $studentDataModel->exam_year . '-' . ($studentDataModel->exam_year+1) ?></strong> held on <span style="display:inline-block; border-bottom:1px #333 solid; min-width: 120px; font-weight: bold;"></span> and secured the following marks:
                            </td>
                           
                        </tr>
                        </table>


                        <table  cellpadding="0" cellspacing="0" class="dataview dataview__v10">
                            <tr>
                              <th class="w15 txt-center">कोड / Code</th>
                              <th class="w20 txt-center">विषय(कौशल) /  Subject(Skill) </th>
                              <th class="w10 txt-center">पूर्णाक / Total Marks</th>   
                              <th class="w15 txt-center">प्राप्तांक / Marks Obtained </th>   
                              <th class="w15 txt-center">ग्रेस अंक / Grace Marks</th>   
                              <th class="w25 txt-center">परिणाम / Result </th>   
                            </tr>
                        
                            <tr>
                              <td class="w15 txt-center">101</td>
                              <td class="w20 txt-center">पढ़ना / Reading</td>
                              <td class="w10 txt-center">50</td>
                              <td class="w15 txt-center"><?= $studentDataModel->reading ?></td>
                              <td class="w15 txt-center"><?= ($studentDataModel->reading_grace_mark > 0 ? $studentDataModel->reading_grace_mark : '') ?></td>
                              <td rowspan="4" class="w25 txt-center"><strong><?= ($studentDataModel->result == \result\models\MarksheetSearchModel::PASS) ? "सफल / Pass" : "सुधार की आवश्यकता/Needs Improvement"  ?></strong></td>
                            </tr>
                            <tr>
                                <td class="w15 txt-center">102</td>
                                <td class="w20 txt-center"> लिखना / Writing</td>
                                <td class="w10 txt-center">50</td>
                                <td class="w15 txt-center"><?= $studentDataModel->writing ?></td>
                                <td class="w15 txt-center"><?= ($studentDataModel->writing_grace_mark > 0 ? $studentDataModel->writing_grace_mark : '') ?></td>
                                <!-- <td class="w15 txt-center">---</td>                               -->
                              </tr>
                              <tr>
                                <td class="w15 txt-center">103</td>
                                <td class="w20 txt-center">संख्यात्मक  / Numeracy</td>
                                <td class="w10 txt-center">50</td>
                                <td class="w15 txt-center"><?= $studentDataModel->numeracy ?></td>
                                <td class="w15 txt-center"><?= ($studentDataModel->numeracy_grace_mark > 0 ? $studentDataModel->numeracy_grace_mark : '') ?></td>
                                
                              </tr>

                              <tr>
                                <th colspan="2" class="txt-center"><strong>Total / </strong></th>
                                <th class="txt-center">150</th>
                                <th class="txt-center"><?= $studentDataModel->total_marks ?></th>
                                <th class="txt-center"></th> 
                                
                                
                              </tr>
                        
                          </table>


                          <table  cellpadding="0" cellspacing="0" style="width: 100%;">
                            <tr>
                                <td class="w60" style="width:70%;  font-size: 13px; padding-bottom: 6mm; font-weight: bold; color: #333;">
                                    राज्य/State : <?= $studentDataModel->state ?></td>
                                <td class="w40"  style="text-align:left; width:30%; padding-bottom: 6mm;  font-size: 13px; font-weight: bold; color: #333;" >
                                    ज़िला / District : <?= $studentDataModel->district ?></td>
                            </tr>

                            <tr>
                                <td class="w60" style="width:70%;  font-size: 13px; line-height: 20px; padding-bottom: 6mm;  color: #333;">
                                    <span style="font-size: 14px; font-weight: bold;">निदेशक (प्रौढ़ शिक्षा) </span><br/>
                                    <span style="font-size: 13px;">Director (Adult Education)	</span><br/>
                                    <span style="font-size: 13px;">राष्ट्रीय साक्षरता मिशन प्राधिकरण</span> <br/>
                                    <span style="font-size: 13px;">National Literacy Mission Authority</span>

                                </td>
                                <td class="w40"  style="text-align:left; width:30%; padding-bottom: 6mm;  font-size: 13px;  color: #333;" >
                                    <span style="font-size: 14px; font-weight: bold;">निदेशक (मूल्यांकन), एन.आई.ओ.एस
                                    </span><br/>
                                    <span style="font-size: 13px;">Director (Evaluation), NIOS</span>
                                    </td>
                            </tr>   


                            <tr>
                                <td class="w60" style="width:70%;  font-size: 13px; padding-bottom: 6mm; font-weight: bold; color: #333;">
                                    दिनांक/Date: <?= date('d-m-Y',strtotime($studentDataModel->result_date)) ?><br/> नोएडा/NOIDA </td>
                                <td class="w40"  style="text-align:left; width:30%; padding-bottom: 6mm;  font-size: 13px; font-weight: bold; color: #333;" >
                                     </td>
                            </tr> 

                          </table>    


        </div>
       
    </div>
  
  </page>
</body>

</html>


