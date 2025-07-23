<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;


$this->title = 'Online Admission-NIOS';
if (!isset($scenario) || $scenario !== 'api')
    $this->registerJs('RegistrationController.createUpdate();');

$typesList = \common\models\Eservice::getList();
$deliveryModes = \common\models\Eservice::getDeliveryType();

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
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($studentModel->enrollment_no) ? $studentModel->enrollment_no : 'NA'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Reference Number</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= !empty($studentModel->reference_no) ? $studentModel->reference_no : 'NA'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Student Name</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $studentModel->name; ?></td>
                                                        </tr>
                                                        <?php if(!empty($paymentDetails['request_id'])): ?>
                                                            <tr>
                                                                <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Request Id</td>
                                                                <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $paymentDetails['request_id']; ?></td>
                                                            </tr>
                                                        <?php endif; ?>
                                                        
                                                        <?php if(!empty($paymentDetails['eservice_id'])): ?>
                                                            <tr>
                                                              <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">E-Service Type</td>
                                                              <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $typesList[$paymentDetails['eservice_id']]; ?></td>
                                                            </tr>
                                                        <?php endif; ?>
                                                        <tr>
                                                            
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Transaction By</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $paymentDetails['type']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Transaction Reference Number</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $paymentDetails['transaction_id']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Gateway Id</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $paymentDetails['gateway_id']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Module</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= ($paymentDetails['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $paymentDetails['module']; ?> <?= !empty($paymentDetails['eservice_id']) ? ' ('.common\models\Eservice::getName($paymentDetails['eservice_id']).')' : ''?>
                                                            <?php
                                                                if(isset($otherDetails) && !empty($otherDetails) && $paymentDetails['module'] == 'E_SERVICES'){
                                                                    $otherDetails = reset($otherDetails);
                                                                    echo ' ('.common\models\Eservice::getName($otherDetails['eservice_id']).')';    
                                                                }
                                                            ?>
                                                            <?= $paymentDetails['module'] == \common\models\StudentFee::MODULE_EXAM_FEE && !empty($paymentDetails['isFaExam']) && $paymentDetails['isFaExam'] == 1 ? ' ( FA )' : '' ?></td>
                                                        </tr>
                                                        <?php if($paymentDetails['module'] == \common\models\StudentFee::MODULE_SHORT_FEE) : ?>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Comments</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= isset($paymentDetails['other_details']) ? $paymentDetails['other_details'] : "-" ?></td>
                                                        </tr>
                                                        <?php endif; ?>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Transaction Date</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= date('d-m-Y H:i:s', $paymentDetails['created_on']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Pay Status</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $paymentDetails['status']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Amout Paid (Rs.)</td>
                                                            <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $studentModel->currencySign($studentModel->admission_type).$paymentDetails['amount']; ?></td>
                                                        </tr>
                                                        
                                                        <?php if(!empty($paymentDetails['previous_details']) && !in_array($paymentDetails['eservice_id'], array(common\models\Eservice::CHANGE_PERMANENT_ADDRESS, common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS))): ?>
                                                            <tr>
                                                              <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Previous Details</td>
                                                              <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                 <?php if( in_array($paymentDetails['eservice_id'], array(
                                                                        \common\models\Eservice::RELIGION_CHANGE , common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                                                     common\models\Eservice::DISABILITY_CHANGE, common\models\Eservice::SOCIAL_CATEGORY_CHANGE))) : 
                                                                            echo \common\models\ListType::getListTypeName($paymentDetails['previous_details']);
                                                                        elseif($paymentDetails['eservice_id'] == common\models\Eservice::STUDY_MEDIUM_CHANGE) :
                                                                            echo \common\models\Medium::getName($paymentDetails['previous_details']);
                                                                        elseif($paymentDetails['eservice_id'] == common\models\Eservice::STUDY_CENTER_CHANGE) :
                                                                            echo \common\models\StudyCenter::getCode($paymentDetails['previous_details']);
                                                                        else:
                                                                            echo  $paymentDetails['previous_details']; 
                                                                        endif;
                                                                ?>
                                                              </td>
                                                            </tr>
                                                            <?php endif; ?>
                                                            <?php if(!empty($paymentDetails['updated_details']) && !in_array($paymentDetails['eservice_id'], array(common\models\Eservice::CHANGE_PERMANENT_ADDRESS, common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS))): ?>
                                                            <tr>
                                                              <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Updated Details</td>
                                                              <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;">
                                                                <?php if( in_array($paymentDetails['eservice_id'], array(
                                                                        \common\models\Eservice::RELIGION_CHANGE,  common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                                                    common\models\Eservice::DISABILITY_CHANGE, common\models\Eservice::SOCIAL_CATEGORY_CHANGE))) : echo \common\models\ListType::getListTypeName($paymentDetails['updated_details']);
                                                                        elseif($paymentDetails['eservice_id'] == common\models\Eservice::STUDY_MEDIUM_CHANGE) :
                                                                            echo \common\models\Medium::getName($paymentDetails['updated_details']);
                                                                        elseif($paymentDetails['eservice_id'] == common\models\Eservice::STUDY_CENTER_CHANGE) :
                                                                            echo \common\models\StudyCenter::getCode($paymentDetails['updated_details']);
                                                                        else:
                                                                            echo  $paymentDetails['updated_details']; 
                                                                        endif;
                                                                ?>
                                                              </td>
                                                            </tr>
                                                            <?php endif; ?>
                                                            <?php if(!empty($paymentDetails['delivery_mode'])): ?>
                                                             <tr>
                                                              <td align="left" style="width:60%;   font-size:10pt;  font-weight:bold;  color:#333; padding:2mm; border-top: solid 0.264583333mm #000000;">Delivery Mode</td>
                                                              <td align="left" style=" width:40%;  font-size:10pt;  color:#333; padding:2mm; border-left: solid 0.264583333mm #000000; border-top: solid 0.264583333mm #000000;"><?= $deliveryModes[$paymentDetails['delivery_mode']]; ?></td>
                                                            </tr>
                                                            <?php endif; ?>
                                                    </tbody>
                                                </table></td>
                                            <td valign="top" align="left" style="width:10%;"></td>
                                        </tr>
                                    </table></td>
                            </tr>

                            <tr>
                                <td width="100%" style="height:12mm;"></td>
                            </tr>

                            <tr>
                                <td align="left" style="width:100%; font-size:11pt; color:#333; line-height:140%; ">Best Regards.<br/>
                                    <strong>National Institute of Open Schooing (NIOS)</strong>
                                </td>
                            </tr>


                            <tr>
                                <td width="100%" style="height:3mm;"></td>
                            </tr>

                            <tr>
                                <td align="left" style="width:100%; font-size:11pt; color:#333; line-height:140%; ">For futher assistance. call 1800-180-9393 for general queries.
                                </td>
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
