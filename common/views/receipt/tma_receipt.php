<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

use common\models\Student;
use common\models\Stream;
use common\models\BlockDate;

$title = '';
    $this->title = 'TMA Fee Receipt';
    $header = 'TMA Fee Receipt';
    $applicationStatus = 'TMA Fee Confirmed';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>::Payment Receipt::</title>
        <link rel="stylesheet" type="text/css"  href=""  />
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
                height: auto;
            }
            img.sign {
                width: 50px;
                height: auto;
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
        <div style="width:740px;  margin:auto; margin-top:2mm;">
            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                <tr>
                    <td align="center"><table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                            <tr>
                                <td  align="center"  style="width:100%; text-align:center;" ><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main.png" width="400" height="81" alt="" /></td>
                            </tr>
                            <tr>
                                <td width="100%" style="height:5mm;"></td>
                            </tr>
                            <tr>
                                <td style="width:100%; background:#56bdea; padding-top:2mm; padding-bottom:2mm; text-align:center;  font-size:11pt;  font-weight:bold; color:#000;">Online Payment Receipt</td>
                            </tr>
                            <tr>
                                <td width="100%" style="height:7mm;"></td>
                            </tr>
                            <tr>
                                <td style="width:100%; text-align:center; font-size:11pt; color:#333; line-height:140%; ">Thank You Please Quote this transaction reference number for any queries in future related to this transaction<br/>
                                    <strong>Transaction Details</strong></td>
                            </tr>
                            <tr>
                                <td width="100%" style="height:7mm;"></td>
                            </tr>
                            <tr>
                                <td width="100%" style="width:100%"><table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                                        <tr>
                                            <td valign="top" align="left" style="width:10%;"></td>
                                            <td valign="top" align="left" style="width:80%;"><table  cellspacing="0" cellpadding="0" style="width: 100%; border: solid 0.264583333mm #000000;" align="center">
                                                    <tbody>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; ">Enrollment Number</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $studentModel['enrollment_no'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Name</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $studentModel['name'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Father's Name</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $studentModel['father_name'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Mother's Name</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $studentModel['mother_name'] ?></td>
                                                        </tr>
                                                        
                                                        <tr>
                                                          <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Selected Subjects</td>
                                                          <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">                                                            <?php if (!empty($subjects)): ?>
                                                                    <?php foreach ($subjects as $subject): ?>
                                                                        <?= $subject['subjectName'] . ' (' . $subject['subject_code'] . ')' . "<br>" ?>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Application Status</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $applicationStatus; ?></td>
                                                        </tr>
                                                          <?php if (!empty($studentFee)): ?>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Exam Fee Details</strong></td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">
                                                                                Total Exam Fee
                                                                            </td>
                                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                                <?= !empty($studentFee['fees']) ? Student::currencySign($studentModel['admission_type']) . $studentFee['fees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">
                                                                                Online Processing Fee
                                                                            </td>
                                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                                <?= !empty($studentFee['applicationFees']) ? Student::currencySign($studentModel['admission_type']) .(int) $studentFee['applicationFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">
                                                                                Total Fees
                                                                            </td>
                                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                                <?= !empty($studentFee['totalFees']) ? Student::currencySign($studentModel['admission_type']) . (int) $studentFee['totalFees'] : ''; ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>

                                                                </table>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                        
                                                        
                                                        
                                                        
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Bank Transaction Ref No(Valid for Online Payment)</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                               <?php if (!empty($transaction)): ?>
                                                                 <?= !empty($transaction['gateway_id']) ? $transaction['gateway_id'] : $transaction['transaction_id'] ?>   
                                                               <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" colspan="2" style="width:100%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;"><strong>NOTE:</strong> Learner is suggested to submit the Tutor Marked Assignment (TMA) along with the printed Payment Receipt at the Regional Centre within 10 days from the date of TMA fee payment.</td>
                                                        </tr>
      

                                                    </tbody>
                                                </table></td>
                                            <td valign="top" align="left" style="width:10%;"></td>
                                        </tr>
                                    </table></td>
                            </tr>

                            <tr>
                                <td width="100%" style="height:12mm;"></td>
                            </tr>






                        </table></td>
                </tr>
            </table>
            <div class="print-button d-print-none hidden-print" style="text-align: center;">
                <button onclick="myFunction()" class="print__btn" style="background:#56bdea; padding:2mm 8mm; cursor: pointer; margin: 30px auto 15px auto; border: 0; text-align:center;  font-size:11pt;  font-weight:bold; color:#fff;">Print</button>
            </div>
        </div>
    </body>
</html>
<script>
    function myFunction() {
        window.print();
    }
</script>
