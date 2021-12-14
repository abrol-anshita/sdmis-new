<?php 
$regionalList = \common\models\Regional::getRegionalCenterList()
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>PCP CENTRE DETAILS</title>
        <style type="text/css">
            * {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 9pt;
            }
            
            .sheet {
                width: 297mm;
                margin:auto;
            }
            
            table.report-container {
                width: 210mm;
            }
            td {
                white-space: normal;
                word-break: break-word;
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
            * {
                margin: 0px;
                padding: 0px;
            }
            @page {
                size: A4 landscape;
                margin: 0mm;
            }
            html, body {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 9pt;
            }
            td {
                font-size: 9pt;
                vertical-align: top;
            }
            .centertable tr td {
                padding: 2mm;
                border-right: 1px #000 solid;
                border-bottom: 1px #000 solid;
            }
            .centertable tr td:first-child {
                border: none;
                border-left: 1px #000 solid;
                border-right: 1px #000 solid;
                border-bottom: 1px #000 solid;
            }
            .centerdetail tr td {
                padding: 1mm 0mm;
                font-size: 8pt;
                border: none;
            }
            .centerdetail tr td:first-child {
                border: none;
            }
            .totaltable, .totaltable tr td, .totaltable tr td:first-child {
                border: none;
                border-top: none;
            }
            .numberofstudent tr td, .numberofstudent tr td:first-child {
                border: none;
                padding: 0;
                font-weight: bold;
                padding-bottom: 1mm;
                border-top: none;
            }
            .centertable > tr {
                page-break-inside: avoid;
                page-break-after: auto
            }
            @media print {
                html, body {
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 12px;
                }
                td {
                    font-size: 9pt;
                    vertical-align: top;
                }
                @page {
                    size: A4 landscape;
                    margin:12mm 5mm;
                }
                .c-button-print {
                    display: none;
                }
                .centertable > tr {
                    page-break-inside: avoid;
                    page-break-after: auto
                }
                tr {
                    page-break-inside: avoid;
                    page-break-after: auto
                }
                td {
                    page-break-inside: avoid;
                    page-break-after: auto
                }
                thead {
                    display: table-header-group
                }
                tfoot {
                    display: table-footer-group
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
    <page orientation="landscape" format="A4" backtop="0mm" backbottom="0mm" >
        <div class="sheet">
        <table class="maintable">
            <thead>
                <tr>
                    <td><div class="header">
                            <table style="width:100%;" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="right" style="padding-bottom:2mm;"> 
                                        <a href="<?= Yii::$app->request->referrer; ?>"class="c-button c-button-info c-button-print">Back</a>
                                        <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button>
                                    </td>
                                </tr>
                            </table>
                            <table style="width:297mm" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="100%" style="border:1px #333 solid; width:100%; padding:2mm; text-align:center; font-weight:bold;">
                                        <table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="left" width="20%"><strong>Region:</strong> <?= !empty($regionalList[$searchModel['regional_center_code']]) ? $regionalList[$searchModel['regional_center_code']] : '' ?></td>
                                                <td align="center" width="60%"><strong>PCP CENTRE NOTIFICATION <?= strtoupper(\Yii::$app->params['public.exam.label'])?> ACADEMIC EXAMINATIONS</strong></td>
                                                <td align="right"  width="20%"><strong><?= date('d-m-Y') ?></strong></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!--spacer table start-->
                            <table style="width:297mm" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="width:100%; height:2mm;"></td>
                                </tr>
                            </table>
                            <!--spacer table end-->

                            <table class="centertable" style="width:297mm; border:1px #333 solid; border-left:none; border-right:none;" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="24%"><table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="40%" style="padding:0; border:none;">
                                                    <strong>State Name <br/>
                                                        No of Students
                                                    </strong>
                                                </td>
                                                <td width="30%" align="center"  style="padding:0; border:none;">
                                                    <strong>AI_NO</strong>
                                                </td>
                                                <td width="30%" colspan="2" align="right"  style="padding:0; border:none;">
                                                    <strong>Cent_nox <br/>
                                                        Cent_noxii 
                                                    </strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="38%">
                                        <strong>Name of the Centre & address</strong>
                                    </td>
                                    <td width="38%">
                                        <strong>
                                            Subject Wise Student
                                        </strong>
                                    </td>
                                </tr>
                            </table>
                        </div></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><div class="content">
                            <table class="centertable" style="width:297mm; border:1px #333 solid; border-left:none; border-right:none;" cellpadding="0" cellspacing="0" border="0">
                                <?php if (isset($reportData) && !empty($reportData)): ?>
                                    <?php $regionalTotal = 0; $i = 1; foreach ($reportData as $record): ?>
                                        <?php if (isset($record) && !empty($record)) : ?>
                                            <tr>
                                                <td style="padding:0; border:none;" colspan="5"><table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="4%" >
                                                                <strong><?= $i++; ?></strong>
                                                            </td>
                                                            <td  width="20%" rowspan="2">
                                                                <table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <tr>
                                                                        <td width="100%" style="padding:0; border:none;">
                                                                            <strong><?= !empty($record['state']) ? $record['state'] : '' ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <table class="numberofstudent" style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <tr>
                                                                        <td style="padding-bottom:2mm;"><?= !empty($record['district']) ? $record['district'] : '' ?></td>
                                                                    </tr>
                                                                    <?php $secTotal = 0; $srSecTotal = 0; if (!empty($record['studyCentres'])): ?>
                                                                        <?php foreach ($record['studyCentres'] as $code => $studyCenter): ?>
                                                                            <tr>
                                                                                <?php if (!empty($studyCenter['totalSecondary']) && !empty($studyCenter['totalSrSecondary'])): ?>
                                                                                    <td>
                                                                                        <?php $secTotal +=$studyCenter['totalSecondary']; $srSecTotal += $studyCenter['totalSrSecondary']?>
                                                                                        <?= $code ?> = <?= $studyCenter['totalSecondary'] ?>S + <?= $studyCenter['totalSrSecondary'] ?>SS
                                                                                    </td>
                                                                                <?php elseif (!empty($studyCenter['totalSecondary'])): ?>
                                                                                    <?php $secTotal +=$studyCenter['totalSecondary'];?>
                                                                                    <td><?= $code ?> = <?= $studyCenter['totalSecondary'] ?>S</td>
                                                                                <?php elseif (!empty($studyCenter['totalSrSecondary'])): ?>
                                                                                    <?php $srSecTotal += $studyCenter['totalSrSecondary']?>
                                                                                    <td><?= $code ?> = <?= $studyCenter['totalSrSecondary'] ?>SS</td>
                                                                                <?php endif; ?>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                            <tr>
                                                                                <td> Total</td>
                                                                                <td><?= $secTotal + $srSecTotal; ?></td>
                                                                            </tr>
                                                                </table>
                                                            </td>
                                                            <td width="38%"><strong><?= $record['name'] ?></strong><br/>
                                                                <strong><?= $record['head_name'] ?> <br/><?= $record['designation'] ?></strong><br/>
                                                                <?= $record['address1']. ' '. $record['address2']. ' '. $record['address3'] ?><br/>
                                                                <strong> State:</strong>  <?= !empty($record['state']) ? $record['state'] : '' ?><br/>
                                                                <strong> District:</strong> <?= !empty($record['district']) ? $record['district'] : '' ?><br/>
                                                                <strong> PinCode:</strong> <?= !empty($record['pincode']) ? $record['pincode'] : '' ?><br/>
                                                                <strong> Std Code:</strong> <?= !empty($record['std_code']) ? $record['std_code'] : '' ?><br/>
                                                                <strong> Phone:</strong> <?= !empty($record['phone_no']) ? $record['phone_no'] : '' ?><br/>
                                                                <strong> Mobile:</strong> <?= !empty($record['mobile_no']) ? $record['mobile_no'] : '' ?><br/>
                                                            </td>
                                                            <td width="38%">
                                                                <table class="numberofstudent" style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <?php $centreTotal = 0;
                                                                        if(!empty($record['subjectCount'])): ?>
                                                                        <?php foreach($record['subjectCount'] as $value): ?>
                                                                        <?php 
                                                                            $total = !empty($value['total_student']) ? $value['total_student'] : 0;
                                                                            $centreTotal += $total;  
                                                                        ?>
                                                                            <tr>
                                                                                <td width="70%"><?= $value['subject_name']; ?> :</td>
                                                                                <td style="text-align: right" width="30%"><?= $total; ?></td>
                                                                            </tr>
                                                                        <?php endforeach;?>
                                                                            <tr>
                                                                                <td width="70%"><strong>Total</strong> </td>
                                                                                <td width="30%" style="text-align: right"><?= $centreTotal; ?></td>
                                                                            </tr>
                                                                            <?php $regionalTotal += $centreTotal; ?>
                                                                    <?php endif;?>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                            <tr>
                                                <td><strong>Grand Total</strong></td>
                                                <td style="text-align: right"><strong><?= $regionalTotal; ?></strong></td>
                                            </tr>
                                    <!--Loop end here--> 
                                <?php endif; ?>
                                <!--Loop end here-->   
                            </table>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
            </div>
    </page>
</body>
</html>
