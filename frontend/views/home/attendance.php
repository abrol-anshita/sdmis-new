<style type="text/css">
    * {
        margin: 0px;
        padding: 0px;
        font-family: Arial, Helvetica, sans-serif;
    }
    body {
        background: #fff !important;
    }
    img.photograph {
        width: 90px;
        height: 116px;
        overflow:hidden;
    }
    img.signature {
        width:60px;
        height: 34px;
        overflow:hidden;
    }
    .blueColor {
        background: #333280;
    }
    .orangeColor {
        background: #dd2a02;
    }
    .student--data {
        color: #797979;  
    }
    .student--data span {
        font-weight: bold;
        color: #000000;
        font-size: 10pt;
    }
    .student--table td {
        font-size: 9pt;
    }
    .student--table tr {
        margin-bottom: 3mm;
    }
    .user--photo {
        position: relative;
    }
    .user--photo span { 
        position: absolute;
        top: 0;
        left: 0;
        background: #ffffff;
        color: #000000;
        font-size: 10pt;
        text-align: center;  

    }
    .user--photo img {
        margin-top: 18px; 
    }
    @media print {
        .page--break {
            page-break-before: always;
        }
        @page {
            margin:10mm 5mm;
        }
        .page--header {
            display: fixed;
            top: 0;
            width: 100%;
            left: 0;
        }
        .page--footer { 
            display: fixed;
            bottom: 0;
            width: 100%;
            left: 0; 
        }
         
    }
</style>
<script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>"></script>
<page backtop="45mm" backbottom="10mm">
    <table width="100%" cellspacing="0" cellpadding="0" class="student--main">
        <thead>
            <tr>
                <td colspan="3" width="100%">
                    <div class="page--header">
                        <table style="width: 100%;">
                            <tr>

                                <td style="text-align: center; padding-bottom: 2mm;  width: 100%">
                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024-new.png" class="img-fluid" style="margin-bottom:2mm;"><br>
                                    <span>October - November 2018 Examination</span>
                                </td>

                            </tr>
                        </table> 
                        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%; padding-bottom: 5mm;">
                            <tr>
                                <td style="width:71%; padding:3mm; background:#bbbbbb;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:21%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;">Exam Center</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;"> :</td>
                                            <td valign="top"  style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;">856985689</td>
                                            <td valign="top" align="right" style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;">29 September, 2018</td>
                                        </tr>
                                    </table></td>
                                <td style="width:1%; background:#fff;" valign="top" align="left"></td>
                                <td style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;" valign="middle">
                                    Secoundry
                                    </span></td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td colspan="3">
                    <div class="page--footer">
                        <table class="pagefooter" style="width: 100%;">
                            <tr>
                                <td style="text-align: left; font-size: 8pt; width: 49%; height: 50px; border: 1px solid #bbbbbb; padding: 15px;  text-align: left;">
                                    Invigilator's Signature
                                </td>
                                <td style="text-align: left; width: 2%; height: 50px;"><span class="loading" style="background:#FFFF00;"></span></td>
                                <td style="text-align: left; font-size: 8pt; width: 49%; height: 50px; border: 1px solid #bbbbbb; padding: 15px;  text-align: left;">
                                    1Sign &amp; Seal of Center Supdt
                                </td>
                            </tr>
                        </table>
                    </div> 
                </td>
            </tr>
        </tfoot>
        <tbody>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td colspan="3" width="100%" style="height: 5px;"><!-- Blank --></td></tr>
            <tr>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>01</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
                <td width="2%" style=""><!-- Blank --></td>
                <td width="49%" style="padding:11px; border: 1px solid #bbbbbb;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                        <tr>
                            <td valign="top" style="width: 31%;" class="user--photo">
                                <span>02</span>
                                <img src="https://nios-asg.s3.ap-south-1.amazonaws.com/2018/Sep/26/mTDfdPvfxYZwAytH1z8G.jpeg" class="photograph">  
                            </td>
                            <td valign="top" style="width: 69%;" class="user--data">
                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="student--table">
                                    <tr>
                                        <td width="65" valign="top">Name : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>Mahima Kataria kumari</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Enroll : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span>100060103001</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="5"><!-- blank--></td>
                                    </tr>
                                    <tr>
                                        <td width="65" valign="top">Subject : </td>
                                        <td class="student--data" valign="top" style="margin-bottom:3mm;"><span class="subject--code">216</span>, <span class="subject--name">Hindi</span></td> 
                                    </tr>
                                    <tr>
                                        <td height="10"><!-- blank--></td>
                                    </tr>
                                    <tr> 
                                        <td colspan="2" height="45" align="center" valign="middle" style="border: 1px solid #bbbbbb;">Signature Here</td>
                                    </tr> 

                                </table> 
                            </td>  
                        </tr>
                    </table>
                </td>
            </tr>
              
             
        </tbody>
    </table> 

</page>
