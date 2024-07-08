<?php
use common\models\search\AttendanceSheetSearch;
?>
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
    .page-break	{ display: none; }
    @media print {
        @page {
            margin:10mm 5mm;
        }
        .pagefooter { display:none;}
        .page-break	{ display: block; page-break-before: always; }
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
<script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>"></script>
<page backtop="45mm" backbottom="10mm">
    <table style="width:100%;" cellspacing="0" cellpadding="0">
        <tr>
            <td align="right" style="padding-bottom:2mm;padding-top: 2mm;"> 
                <a href="<?= Yii::$app->request->referrer;?>"class="c-button c-button-info c-button-print">Back</a>
                <button class="c-button c-button-info c-button-print" onclick="myFunction()">Print</button>
            </td>
        </tr>
    </table>
    <table style="width: 100%;">
        <tr>
            <td style="text-align: center;    width: 100%"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket-2024-new.png"  /></td>
        </tr>
    </table>
    <?php  foreach ($records as $examCenterCode => $record): ?>
        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
            <tbody>
                <tr>
                    <td width="100%"  valign="top" align="left" style="padding-top:22px; padding-bottom:22px;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:71%; padding:3mm; background:#bbbbbb;" valign="top" align="left">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:21%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;">Exam Center</td>
                                            <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;"> :</td>
                                            <?php $studyCenterModel = common\models\StudyCenter::findByCode($examCenterCode); ?>
                                            <?php if(!empty($studyCenterModel)): ?>
                                                <td valign="top"  style="width:75%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;"> <?= $studyCenterModel['code']." - ". $studyCenterModel['name'] ?></td>
                                            <?php endif; ?>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php foreach($record as  $date => $value): ?>
            <table style="width: 100%; border: solid 1px black;">
                <tr>
                    <td style="text-align: left;    width: 40%"><strong>NIOS Examination</strong></td>
                    <td style="text-align: left;    width: 20%"><strong><?= $date; ?></strong></td>
                    <td style="text-align: right;    width: 40%"></td>
                </tr>
            </table>
            <table  cellspacing="0" cellpadding="0" style="width: 100%; border: solid 0.264583333mm #000000;" align="center" class="data" data-practical="<?= isset($isPractical) ? $isPractical : '' ?>" data-start="<?= isset($startDate) ? $startDate : '' ?>" data-to="<?= isset($toDate) ? $toDate : '' ?>">
                <tbody>
                    <tr>
                        <td valign="middle" align="center"  style="width:5%; font-size:11pt; font-weight:bold; padding:2mm; text-align:center;">S No</td>
                        <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold;">Enrollment No</td>
                        <td valign="middle" align="center" style="width:20%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Name</td>
                        <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Medium</td>
                        <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Subject Code <br/> & Name</td>
                        <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Photograph</td>
                        <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Signature</td>
                    </tr>
                    <?php
                        uasort($value, function ($a, $b){
                            return $a['enrollmentNo'] > $b['enrollmentNo'];
                        });
                        $i = 1; foreach($value as $val): ?>
                        <tr>
                            <td align="center" style="width:5%;   font-size:10pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $i++; ?></td>
                            <td align="left" style=" width:15%; border-top: solid 0.264583333mm #000000; font-size:10pt; font-weight:bold; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $val['enrollmentNo']; ?></td>
                            <td align="center" style=" width:20%; border-top: solid 0.264583333mm #000000; font-size:10pt;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= $val['name']; ?></td>
                            <td align="center" style="width:10%; border-top: solid 0.264583333mm #000000; font-size:10pt; text-transform:uppercase;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= AttendanceSheetSearch::getMedium($val['medium']); ?></td>
                            <td align="center" style="width:10%; border-top: solid 0.264583333mm #000000; font-size:10pt; text-transform:uppercase;  text-align:center; padding:2mm; border-left: solid 0.264583333mm #000000; "><?= $val['subjectName']; ?></td>
                            <td align="center" style="width:15%;  border-top: solid 0.264583333mm #000000;  border-left: solid 0.264583333mm #000000; padding:2mm;  "><img src="<?= $val['photo']; ?>" class="photograph"></td>
                            <td align="center" style=" width:15%; border-top: solid 0.264583333mm #000000; border-left: solid 0.264583333mm #000000; padding:2mm;  "></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="page-break"></div>
        <?php endforeach;?>
<?php  endforeach; ?>


</page>