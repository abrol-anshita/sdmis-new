<?php


$this->title = "Student Admission Report"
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
                                <a href="<?= Yii::$app->request->referrer; ?>"class="c-button c-button-info c-button-print">Back</a>
                                <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button>
                            </td>
                        </tr>
                    </table>
                    <table style="width:210mm" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td width="100%" style="border:1px #333 solid; width:100%; padding:2mm; text-align:center; font-weight:bold;">
                                <table style="width:100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="center" width="100%"><strong><?= $this->title; ?> <span></span></strong></td>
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
                        <table class="qpstatmenttable" style="width:210mm; border:1px #333 solid; border-top:none;" cellpadding="0" cellspacing="0" border="0" >
                                <tr>
                                    <td width="5%"><strong>SR. N0.</strong></td>
                                    
                                        <td width="25%"><strong>Heading</strong></td>
                                    
                                    <td width="10%"><strong>Secondary Male</strong></td>
                                    <td width="10%"><strong>Secondary Female</strong></td>
                                    <td width="10%"><strong>Secondary Total</strong></td>
                                    <td width="10%"><strong>Senior Secondary Male</strong></td>
                                    <td width="10%"><strong>Senior Secondary Female</strong></td>
                                    <td width="10%"><strong>Senior Secondary Total</strong></td>
                                    <td width="10%"><strong>Total Male</strong></td>
                                    <td width="10%"><strong>Total Female</strong></td>
                                    <td width="10%"><strong>Total</strong></td>
                                </tr>
                            <?php 
                                $i= 1;
                                
                                foreach ($reports['academicYear'] as $academic => $acReport):
                                
                            ?>
                                    <tr>
                                        <td width="5%"><strong><?= $i++; ?></strong></td>
                                        <td width="25%"><strong><?=$academic;?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_male']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_female']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_male'] + $acReport['sec_female']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sen_male']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sen_female'];?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sen_male'] + $acReport['sen_female']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_male'] + $acReport['sen_male']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_female'] + $acReport['sen_female']; ?></strong></td>
                                        <td width="10%"><strong><?=$acReport['sec_male'] + $acReport['sec_female'] + $acReport['sen_male'] + $acReport['sen_female']; ?></strong></td>
                                        
                                    </tr>    
                            <?php 
                                    foreach ($acReport['addRecord'] as $addName => $addReport):

                                    ?>
                                            <tr>
                                                <td width="5%"><strong><?= $i++; ?></strong></td>
                                                <td width="25%"><strong><?=$academic;?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_male']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_female']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_male'] + $addReport['sec_female']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sen_male']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sen_female'];?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sen_male'] + $addReport['sen_female']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_male'] + $addReport['sen_male']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_female'] + $addReport['sen_female']; ?></strong></td>
                                                <td width="10%"><strong><?=$addReport['sec_male'] + $addReport['sec_female'] + $addReport['sen_male'] + $addReport['sen_female']; ?></strong></td>

                                            </tr>    
                                    <?php 
                                           foreach ($addReport['regional'] as $region => $rcReport):

                                                ?>
                                                        <tr>
                                                            <td width="5%"><strong><?= $i++; ?></strong></td>
                                                            <td width="25%"><strong><?=$region;?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_male']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_female']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_male'] + $rcReport['sec_female']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sen_male']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sen_female'];?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sen_male'] + $rcReport['sen_female']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_male'] + $rcReport['sen_male']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_female'] + $rcReport['sen_female']; ?></strong></td>
                                                            <td width="10%"><strong><?=$rcReport['sec_male'] + $rcReport['sec_female'] + $rcReport['sen_male'] + $rcReport['sen_female']; ?></strong></td>
                                                        </tr>    
                                                <?php 
                                                
                                                   foreach ($rcReport['streamCode'] as $stream => $strReport):

                                                    ?>
                                                            <tr>
                                                                <td width="5%"><strong><?= $i++; ?></strong></td>
                                                                <td width="25%"><strong><?=$stream;?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_male']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_female']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_male'] + $strReport['sec_female']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sen_male']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sen_female'];?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sen_male'] + $strReport['sen_female']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_male'] + $strReport['sen_male']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_female'] + $strReport['sen_female']; ?></strong></td>
                                                                <td width="10%"><strong><?=$strReport['sec_male'] + $strReport['sec_female'] + $strReport['sen_male'] + $strReport['sen_female']; ?></strong></td>
                                                            </tr>    
                                                    <?php 
                                                    
                                                       foreach ($strReport['blockCode'] as $block => $blkReport):
                                
                                                            ?>
                                                                    <tr>
                                                                        <td width="5%"><strong><?= $i++; ?></strong></td>
                                                                        <td width="25%"><strong><?=$block;?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_male']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_female']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_male'] + $blkReport['sec_female']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sen_male']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sen_female'];?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sen_male'] + $blkReport['sen_female']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_male'] + $blkReport['sen_male']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_female'] + $blkReport['sen_female']; ?></strong></td>
                                                                        <td width="10%"><strong><?=$blkReport['sec_male'] + $blkReport['sec_female'] + $blkReport['sen_male'] + $blkReport['sen_female']; ?></strong></td>
                                                                    </tr>    
                                                            <?php 

                                                        endforeach; 

                                                endforeach; 

                                            endforeach; 

                                    endforeach; 
                                    
                                endforeach;
                        ?>
                                   
                        </table>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </page>
</body>
</html>
