<?php


$this->title = "Student Admission Report";
$type = \common\models\report\StudentReports::getReportsByDropdown();
$courseCode = \common\models\report\StudentReports::getCourseWiseDropdown();
$subjectsList = \common\models\Subject::getSubjectDropdown();
$subType = common\models\report\StudentReports::getReportWiseDropdown();
$academicYearList= common\models\AcademicYear::getAcademicYearsForFilter();
$regionalList = common\models\Regional::getRegionalCenterDropdown();
$streamList = common\models\Stream::getStreamDropdown();
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title><?= $this->title; ?></title>
        <style type="text/css">
            table.report-container {
                page-break-after:always;
                width:210mm;
            }


            * {
                margin: 0px;
                padding: 0px;
            }
            .c-button{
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
            @page {
                size: A4;
                margin: 0mm;
            }
            html, body {
                font-family: Arial, Helvetica, sans-serif;
                font-size:9pt;
            }
            td {
                font-size:9pt;
                vertical-align:top;
            }
            .centertable tr td { padding:2mm; border-left:1px #000 solid; border-top:1px #000 solid;}
            .centertable tr td:first-child {border:none; border-top:1px #000 solid;}
            .centerdetail tr td { padding:1mm 0mm; font-size:8pt; border:none;}
            .centerdetail tr td:first-child {border:none;}
            .totaltable, .totaltable tr td, .totaltable tr td:first-child  { border:none; border-top:none;} 
            .numberofstudent tr td, .numberofstudent tr td:first-child { border:none; padding:0; font-weight:bold; padding-bottom:1mm; border-top:none;}
            .qpstatmenttable tr td { padding:2mm; border-top:1px #000 solid;}
            .qpstatmenttable tr td:first-child { border-right:1px #000 solid;}
            .subjecttable tr td { border:none; padding:0px; text-transform:uppercase; }
            .subjecttable tr td:first-child { padding-left:0px; border-right:0;}
            @media print {
                html, body {
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 12px;
                }
                td {
                    font-size:9pt;
                    vertical-align:top;
                } 
                @page {
                    size: A4;
                    margin:12mm 5mm;
                }
                .c-button{
                    display: none
                }
                .qpstatmenttable {
                    page-break-after: always; 
                }
            }
        </style>
        <script>
            function myFunction() {
                window.print();
            }
        </script>
    </head>

    <body>
    <page orientation="portrait" format="A4" backtop="0mm" backbottom="0mm" >
        <table style="width:100%;" cellpadding="0" cellspacing="0" border="0">
            <tr>
                <td width="100%" align="center"> 
                    <table style="width:47%;" cellspacing="0" cellpadding="0">
                        <tr>
                            <td align="right" style="padding-bottom:2mm;padding-top: 2mm;"> 
                                <a href="<?= Yii::$app->request->referrer; ?>"class="c-button c-button-info c-button-print">Back</a>
                                <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button>
                            </td>
                        </tr>
                    </table>
                    <table style="width:210mm" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td width="100%" style="border:1px #333 solid; width:100%; text-align:center; font-weight:bold;">
                                <table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td width="100%" style="border:1px #333 solid; padding-bottom:1mm;"><strong align="center" style="font-size: 20px;"><?= $this->title; ?> <span></span></strong> <span style="float: right;"><?= date("d M,Y"); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td align="center" width="100%" style="border:1px #333 solid;"><strong><?php
                                            if(!empty($paramsVal['selection_type'])){
                                                echo "Type = ".$type[$paramsVal['selection_type']]."; &emsp;";
                                            }
                                            if($paramsVal['selection_type'] == \common\models\report\StudentReports::SUBJECT_WISE ){
                                                if(!empty($paramsVal['course_code'])){
                                                    echo "Course Type = ". $courseCode[$paramsVal['course_code']]. "; &emsp;";
                                                }
                                                if(!empty($paramsVal['subject_code'])){
                                                    echo "Subjects = ";
                                                    $i = 1;
                                                    foreach ($paramsVal['subject_code'] as $value) {
                                                        if($i != 1){
                                                            echo ", ";
                                                        }
                                                        echo $subjectsList[$value];
                                                        $i++;
                                                    }
                                                    echo "; &emsp;";
                                                }
                                            }else{
                                                 if(!empty($paramsVal['selection_wise'])){
                                                    echo "Sub Type = ". $subType[$paramsVal['selection_wise']]. "; &emsp;";
                                                }
                                            }
                                            if(!empty($paramsVal['academic_year_code'])){
                                                    echo "Academic Years = ";
                                                    $i = 1;
                                                    foreach ($paramsVal['academic_year_code'] as $value) {
                                                        if($i != 1){
                                                            echo ", ";
                                                        }
                                                        echo $academicYearList[$value];
                                                        $i++;
                                                    }
                                                    echo "; &emsp;";
                                            }
                                            if(!empty($paramsVal['regional_code'])){
                                                    echo "Regional Code = ";
                                                    $i = 1;
                                                    foreach ($paramsVal['regional_code'] as $value) {
                                                        if($i != 1){
                                                            echo ", ";
                                                        }
                                                        echo $regionalList[$value];
                                                        $i++;
                                                    }
                                                    echo "; &emsp;";
                                            }
                                            if(!empty($paramsVal['stream_arr'])){
                                                    echo "Streams = ";
                                                    $i = 1;
                                                    foreach ($paramsVal['stream_arr'] as $value) {
                                                        if($i != 1){
                                                            echo ", ";
                                                        }
                                                        echo $streamList[$value];
                                                        $i++;
                                                    }
                                                    echo "; &emsp;";
                                            }
                                        ?><span></span></strong></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <!--spacer table start-->
                    <table style="width:210mm" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="width:100%; height:2mm;"> </td>
                        </tr>
                    </table>
                    <!--spacer table end-->
                    <?php if (!empty($reports)): ?>
                        
                            <?php 
                                
                                
                                foreach ($reports['academicYear'] as $academic => $acReport):
                                    $i= 1;
                            ?>
                                <table class="qpstatmenttable" style="width:210mm; border:1px #333 solid; border-top:none;" cellpadding="0" cellspacing="0" border="0" >
                                <tr>
                                    <td width="5%" style="border:1px #333 solid;"><strong>SR. N0.</strong></td>
                                    
                                        <td width="25%" style="border:1px #333 solid;"><strong>Heading</strong></td>
                                    
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level A Male</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level A Female</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level A Total</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level B Male</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level B Female</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level B Total</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level C Male</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level C Female</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Level C Total</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Total Male</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Total Female</strong></td>
                                    <td width="10%" style="border:1px #333 solid;"><strong>Total</strong></td>
                                </tr>
                                    <tr>
                                        <td width="5%" style="text-align:right; border:1px #333 solid;"><strong><?= $i++; ?></strong></td>
                                        <td width="25%" style="text-align:right; border:1px #333 solid;"><strong><?=$academic;?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_male']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_female']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_male'] + $acReport['lvl_a_female']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_b_male']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_b_female'];?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_b_male'] + $acReport['lvl_b_female']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_c_male']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_c_female'];?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_c_male'] + $acReport['lvl_c_female']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_male'] + $acReport['lvl_b_male'] + $acReport['lvl_c_male']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_female'] + $acReport['lvl_b_female'] + $acReport['lvl_c_female']; ?></strong></td>
                                        <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$acReport['lvl_a_male'] + $acReport['lvl_a_female'] + $acReport['lvl_b_male'] + $acReport['lvl_b_female'] + $acReport['lvl_c_male'] + $acReport['lvl_c_female']; ?></strong></td>
                                        
                                    </tr>    
                            <?php 
                                    foreach ($acReport['addRecord'] as $addName => $addReport):

                                    ?>
                                            <tr>
                                                <td width="5%" style="text-align:right;"><strong><?= $i++; ?></strong></td>
                                                <td width="25%" style="border:1px #333 solid;"><strong><?=$addName;?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_male']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_female']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_male'] + $addReport['lvl_a_female']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_b_male']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_b_female'];?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_b_male'] + $addReport['lvl_b_female']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_c_male']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_c_female'];?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_c_male'] + $addReport['lvl_c_female']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_male'] + $addReport['lvl_b_male']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_female'] + $addReport['lvl_b_female']; ?></strong></td>
                                                <td width="10%" style="text-align:right; border:1px #333 solid;"><strong><?=$addReport['lvl_a_male'] + $addReport['lvl_a_female'] + $addReport['lvl_b_male'] + $addReport['lvl_b_female'] + $addReport['lvl_c_male'] + $addReport['lvl_c_female']; ?></strong></td>

                                            </tr>    
                                    <?php 
                                    endforeach; 
                                    echo "</table>";    
                                endforeach;
                        ?>
                                   
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </page>
</body>
</html>
