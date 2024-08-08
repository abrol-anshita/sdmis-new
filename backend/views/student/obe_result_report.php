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
        overflow: hidden;
    }

    img.signature {
        width: 60px;
        height: 34px;
        overflow: hidden;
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

    .buttonSection a {
        display: block;
        position: fixed;
        bottom: 30px;
        right: 30px;
        border-radius: 100%;  
        width: 90px;
        height: 90px;
        border: none;
        outline: none;
        background-color: #0088ff;
        text-align: center;
        line-height: 90px;
        font-size: 13px;
        font-weight: bold;
        color: #fff;
        letter-spacing: 1px;
        text-decoration: none;
    }

    @media print {
        .page--break {
            page-break-before: always;
        }

        @page {
            margin: 10mm 5mm;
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
        .buttonSection {
            display: none;
        }
    }
</style>
<?php 
$grades = \common\models\StudentResult::getGradeDropDown();
$subjects = \common\models\Subject::getSubjectDropdown();
$talents = common\models\StudentResult::getTalentDropDown();
$virtues = common\models\StudentResult::getVirtueDropDown();
$results = common\models\StudentResult::getResultDropDown();
?>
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
                                    <span style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;">OBE Result</span>
                                </td>

                            </tr>
                        </table>

                    </div>
                </td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <table cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                        <tr>
                            <td align="center" style="font-size:10pt; font-weight:bold; padding:2mm; text-align:center;">S.No</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">AI Code</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">AI Name</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">AI Address</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Enrollment No</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Student Name</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Reference No</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 1</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 2</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 3</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 4</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 5</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 6</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject 7</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Grade</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Talent 1</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Talent 2</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Virtue 1</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Virtue 2</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Virtue 3</td>
<!--                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Result</td>-->
                        </tr>
                        <?php $i = 0; foreach($data as $record): $i++;  
                            $other_talent1 = '';$other_talent2 = '';
                            if(!empty($record['talent1_other'])){
                                $other_talent1 = " - ". $record['talent1_other'];
                            }
                            //unset($record['talent1_other']);

                            if(!empty($record['talent2_other'])){
                                $other_talent2 = " - ". $record['talent2_other'];
                            }
                          //  unset($record['talent2_other']); ?>
                        <tr>
                            <td align="center" style="  font-size:10pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $i; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['code']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['ai_name']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['address1']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['enrollment_no']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['name']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['reference_no']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject1'])? $subjects[$record['subject1']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade1'])?$grades[$record['grade1']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject2'])? $subjects[$record['subject2']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade2'])?$grades[$record['grade2']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject3'])? $subjects[$record['subject3']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade3'])?$grades[$record['grade3']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject4'])?$subjects[$record['subject4']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade4'])? $grades[$record['grade4']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject5'])? $subjects[$record['subject5']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade5'])?$grades[$record['grade5']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject6'])? $subjects[$record['subject6']] :''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade6'])?$grades[$record['grade6']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['subject7'])?$subjects[$record['subject7']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['grade7'])? $grades[$record['grade7']]:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['talent1'])? $talents[$record['talent1']] . $other_talent1:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['talent2'])? $talents[$record['talent2']] .$other_talent2:''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['virtue1']) ? $virtues[$record['virtue1']]: ''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['virtue2']) ? $virtues[$record['virtue2']] : ''; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['virtue3']) ? $virtues[$record['virtue3']] : '';?></td>
<!--                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= !empty($record['is_result']) ? $results[$record['is_result']] : '';?></td>-->
                        </tr>
                        <?php endforeach; ?>
                        

                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="buttonSection" style="width:100%; text-align:center;">
        <a href="javascript:;" class="print">Print</a>
    </div>

    <?= $this->render('../layouts/partials/_javascript.php') ?>
    <script type="text/javascript">
        $('.print').on('click', function() {
            window.print();
        });
    </script>
</page>