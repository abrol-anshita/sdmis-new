<?php 
use common\models\ExistingStudent;

$this->title = 'STUDENT PRCATICAL CENTRE LIST';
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
                                <a href="<?= Yii::$app->request->referrer;?>"class="c-button c-button-info c-button-print">Back</a>
                                <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button>
                            </td>
                        </tr>
                    </table>
                    <table style="width:240mm" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td width="100%" style="border:1px #333 solid; width:100%; padding:2mm; text-align:center; font-weight:bold;">
                                <table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="center" width="100%"><strong><?= $this->title; ?></strong></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>


                    <!--spacer table start-->
                    <table style="width:240mm" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="width:100%; height:2mm;"> </td>
                        </tr>
                    </table>
                    <!--spacer table end-->
                    <?php if (!empty($list)): ?>
                        <table class="qpstatmenttable" style="width:240mm; border:1px #333 solid; border-top:none;" cellpadding="0" cellspacing="0" border="0" >
                            <tr>
                                <td width="5%"><strong>SR. N0.</strong></td>
                                <td width="10%"><strong>Enrollment No</strong></td>
                                <td width="15%"><strong>Student Name</strong></td>
                                <td width="9%"><strong>Exam Center</strong></td>
                                <td width="10%"><strong>Subject</strong></td>
                                <td width="15%"><strong>Practical Center</strong></td>
                                <td width="10%"><strong>Date</strong></td>
                                <td width="5%"><strong>Marks</strong></td>
                            </tr>
                            <?php $i = 1; ?>
                            <?php foreach ($list as $data): ?>
                                
                                <?php $studentInfo = []; if(!empty($data['student_id'])){ $studentInfo = $studentList[$data['student_id']]; $studentInfo = explode('-', $studentInfo); } ?>
                                <tr>
                                    <td width="5%"><strong><?= $i++; ?></strong></td>
                                    <td width="10%"><strong><?=(!empty($studentInfo[0])) ? $studentInfo[0] : '' ?></strong></td>
                                    <td width="15%"><strong><?=(!empty($studentInfo[1])) ? $studentInfo[1] : '' ?></strong></td>
                                    <td width="9%"><strong><?= $data['exam_center_code']; ?></strong></td>
                                    <td width="10%" ><strong><?= $subjectList[$data['subject_code']]; ?></strong></td>
                                    <td width="15%"><strong><?= $data['pracName'] . '-' . $data['pracAdd'] . ' '. $data['pracAdd1'] . ' '. $data['pracAdd2'] ?></strong></td>
                                    <td width="10%"><strong><?= $data['practical_date']; ?></strong></td>
                                    <td width="5%"><strong></strong></td>
                                </tr>    
                            <?php endforeach;?>
                        </table>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </page>
</body>
</html>
