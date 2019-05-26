<?php

use yii\helpers\Html;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/css/print.css"  />
        <style>
            * {
                margin: 0px;
                padding: 0px;
                font-family: Arial, Helvetica, sans-serif;

            }
            body {
                background: #fff !important;
            }
            img.icone {
                width: 122px;
                height: 157px;
                overflow:hidden;
            }
            img.sign {
                width: 50px;
                height: 43px;
                overflow:hidden;
            }
            .blueColor {
                background: #333280;
            }
            .orangeColor {
                background: #dd2a02;
            }
        </style>
    </head>
    <body>
        <!-- page [[page_cu]]/[[page_nb]]-->
        <div style="width:710px; padding:10px;  margin:auto; margin-top:5mm; border:1px #dddddd solid; ">
            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                <tr>
                    <td width="100%"  valign="top" align="left"><table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:100%;" valign="middle" align="center"><img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" 
                                                                                            /></td>
                            </tr>
                        </table></td>
                </tr>

                <tr>
                    <td align="center" style="text-align:center; font-size:13pt; color:#30307e; font-weight:bold; padding-top:4mm;"><?= $result->OLROLL[8] == 3 ? 'Senior Secondary': 'Secondary'?> School Examination (<?= $result->OLROLL[8] == 3 ? 'Class XII': 'Class X'?>) - 2018</td>
                </tr>
                <tr>
                    <td style="padding-top:8mm;">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td valign="top" style="width:20%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178">Enrollment Number</td>
                                <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178"> :</td>
                                <td valign="top"  style="width:76%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; font-weight:bold; color:#1c79b4; text-decoration:underline;"> <?= Html::encode($result->OLROLL) ?></td>
                            </tr>


                            <tr>
                                <td valign="top" colspan="3"><div style="height:4mm"></div></td>
                            </tr>



                            <tr>
                                <td valign="top" style="width:20%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178">Candidate Name</td>
                                <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178"> :</td>
                                <td valign="top"  style="width:76%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#692f31"> <?= Html::encode($result->NAME) ?> </td>
                            </tr>

                            <tr>
                                <td valign="top" colspan="3"><div style="height:4mm"></div></td>
                            </tr>

                            <tr>
                                <td valign="top" style="width:20%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178">Mother’s Name</td>
                                <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178"> :</td>
                                <td valign="top"  style="width:76%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#692f31"> <?= Html::encode($result->MNAME) ?> </td>
                            </tr>

                            <tr>
                                <td valign="top" colspan="3"><div style="height:4mm"></div></td>
                            </tr>

                            <tr>
                                <td valign="top" style="width:20%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178">Father’s Name</td>
                                <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178"> :</td>
                                <td valign="top"  style="width:76%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#692f31"> <?= Html::encode($result->FNAME) ?> </td>
                            </tr>

                            <tr>
                                <td valign="top" colspan="3"><div style="height:4mm"></div></td>
                            </tr>

                            <tr>
                                <td valign="top" style="width:20%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178">Examination Year</td>
                                <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#636178"> :</td>
                                <td valign="top"  style="width:76%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:10pt; color:#692f31"> <?= Html::encode($result->EX_YR) ?> </td>
                            </tr>


                            <tr>
                                <td valign="top" colspan="3"><div style="height:6mm"></div></td>
                            </tr>

                        </table>
                    </td>
                </tr>




                <tr>
                    <td style="padding-top:5mm;"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #dddddd;">
                            <tr>
                                <td  style="width:15%; font-size:10pt;  padding:2mm;   font-weight:bold;  color:#636584">Sub Code </td>
                                <td  style="width:30%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold;    padding:2mm; color:#636584">Sub Name</td>
                                <td  style="width:15%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold; padding:2mm; color:#636584 ">Theory</td>
                                <td style="width:10%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold; padding:2mm; color:#636584">Practical </td>
                                <td  style="width:10%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold; padding:2mm; color:#636584">TMA</td>

                                <td  style="width:10%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold; padding:2mm; color:#636584">Total </td>
                                <td  style="width:10%; border-left: solid 0.264583333mm #dddddd; font-size:10pt;  font-weight:bold; padding:2mm; color:#636584">Result</td>

                            </tr>


                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT1) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES1) ?> </td>
                            </tr>


                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT2) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES2) ?> </td>
                            </tr>

                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT3) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES3) ?> </td>
                            </tr>

                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT4) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES4) ?> </td>
                            </tr>

                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT5) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES5) ?> </td>
                            </tr>

                            <tr>
                                <td align="left" style="  font-size:10pt; border-top: solid 0.264583333mm #dddddd; padding:2mm; color:#333333"><?= Html::encode($result->OLSUB6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->SUBNAME6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TH6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->PR6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333"><?= Html::encode($result->TMA6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;   padding:2mm; border-left: solid 0.264583333mm #dddddd; color:#333333 "><?= Html::encode($result->OLTOT6) ?> </td>
                                <td align="left" style="border-top: solid 0.264583333mm #dddddd; font-size:10pt;  padding:2mm; border-left: solid 0.264583333mm #dddddd; font-weight:bold; color:#333333 "><?= Html::encode($result->OLRES6) ?> </td>
                            </tr>
                        </table></td>
                </tr>
                <tr>
                    <td  style="height:1mm"></td>
                </tr>
                <tr>
                    <td align="center" style="padding-top:3mm; color:#8d8c9b; text-align:center; font-size:12pt; line-height:150%;" ><span style="color:#333333">Note : Abbreviations used against Result:</span><br/>
                        P -- Pass, AB-- Absent SYC -- Subject Yet Clear, TMA  -- Tutor Marked Assignments</td>
                </tr>
                <tr>
                    <td align="center" style="padding-top:5mm;">
                        <table  cellspacing="0" style="width:100%;">
                            <tr>
                                <td valign="top" align="left"  style="width:12%; font-size:10pt;  font-weight:bold;  color:#333333">Disclaimer</td>
                                <td valign="top" align="left"  style="width:88%; font-size:10pt; line-height:140%;  color:#6c6c6c">The Result published on the NET is provisional and subject to confirmation by National Institute of Open Schooling (NIOS).NIOS is not
                                    responsible for any inadvertent error that may have cept in the Result being published on NET. The details published on NET are for
                                    immediate information to the Learners.</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>