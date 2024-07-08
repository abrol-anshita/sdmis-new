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
                                    <span style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;">TMA Report</span>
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
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Course Code</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Enrollment No</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Student Name</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Subject</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Max Marks</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Awarded Marks</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">Revised Marks</td>
                            <td align="center" style="text-align: left; border-left: solid 0.264583333mm #000000; font-size:10pt;  font-weight:bold; padding:2mm; font-weight:bold;">TMA Status</td>
                        </tr>
                        <?php $i = 0; foreach($data as $record): $i++; ?>
                        <tr>
                            <td align="center" style="  font-size:10pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:center;"><?= $i; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['course_name']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['enrollment_no']; ?></td>
                            <td align="left" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['name']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['subject_name']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['tma_max_marks']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['tma_marks']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['tma_revised_marks']; ?></td>
                            <td align="center" style="border-top: solid 0.264583333mm #000000; text-align: left; font-size:10pt; padding:2mm; border-left: solid 0.264583333mm #000000;"><?= $record['status']; ?></td>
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