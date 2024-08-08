<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ODE Attendance Sheet</title>

<link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>admin//dist/images/favicon/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/favicon-16x16.png">      
<link rel="stylesheet" type="text/css" href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/print.css" />
<style type="text/css">
    * {
        margin: auto;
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

    table.report-container {
        page-break-after: always;
    }

    thead.report-header {
        display: table-header-group;
        page-break-before: avoid;
    }

    tfoot.report-footer {
        display: table-footer-group;
        page-break-before: avoid;
    }

    .avoid--pagebreak {
        page-break-inside: avoid;
    }

    div {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    .loading__spinner {
        position: fixed;
        top: 50%;
        left: 50%;
        -webkit-transform: translate(-50%, -50%);
        -moz-transform: translate(-50%, -50%);
        -o-transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        z-index: 9999;
        text-align: center
    }

    .loading__spinner-overlay {
        position: fixed;
        width: 100%;
        height: 100%;
        background: rgba(44, 44, 58, .5) none repeat scroll 0 0;
        z-index: 99;
        left: 0;
        top: 0
    }

    .loading__spinner .loader span {
        display: block
    }

    .loading__spinner .loader .text {
        color: #fff;
        font-size: 14px;
        display: block;
    }

    .loading__wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%
    }

    .loading__wrapper .loading__spinner,
    .loading__wrapper .loading__spinner-overlay {
        position: absolute
    }

    

    .buttonSectionV2 a {
        width: 100px;
        height: 100px;
        border-radius: 100%;
        text-align: center;
        font-size: 18px;
        line-height: 100px;
        text-decoration: none;
        color: #ffffff;
        background: #0088ff;
        box-shadow: 2px 2px 34px rgba(0, 0, 0, 0.2);
        display: block;
        position: fixed;
        right: 40px;
        bottom: 40px;
    }

    @page {
        margin: 0;
        size: A4 portrait
    }

    @media print {
        @page {
            margin: 0mm !important;
            size: A4 portrait;
        }

        table {
            page-break-inside: auto;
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

        .avoid--pagebreak {
            page-break-inside: avoid;
        }

        div {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .buttonSectionV2, .loading__spinner, .loading__spinner-overlay {
            display: none;
        }
    }
</style>

<body class="A4">
    <page orientation="portrait" format="A4" backtop="0mm" backbottom="0mm">
        <table class="report-container">
            <thead class="report-header">
                <tr>
                    <th class="report-header-cell">
                        <div class="header-info avoid--pagebreak">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="text-align: center;  width: 100%"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket-2024-new.png" /></td>
                                </tr>
                            </table>
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="">
                                <tbody>
                                    <tr>
                                        <td width="100%" valign="top" align="left" style="padding-top:10px; padding-bottom:10px;">
                                            <table style="width:100%;" cellspacing="0" cellpadding="0" class="">
                                                <tr>
                                                    <td style="width:60%; padding:3mm; background:#bbbbbb;" valign="top" align="left">
                                                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                            <tr>
                                                                <td valign="top" style="width:21%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:9pt; font-weight:bold;">Exam Center</td>
                                                                <td valign="top" align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:9pt; font-weight:bold;"> :</td>
                                                                <td valign="top" style="width:75%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:9pt; line-height:140%;"> <?= $examCenterName; ?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td style="width:1%; background:#fff;" valign="top" align="left"></td>
                                                    <td style="width:39%; text-align:center; color:#fff; font-size:9pt; font-weight:bold; background:#3e3e3e;" valign="middle">
                                                        <?= (isset($isPractical) && !empty($isPractical)) ? 'Practical' : ''; ?> Attendance Sheet <?= (isset($isPractical) && !empty($isPractical)) ? '(' . $startDate . ' - ' . $toDate . ')' : date('d-F-Y'); ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%" class="" style="border: 1px solid #000;">
                                <tr>
                                    <td style="text-align: center; font-size:9pt; width: 100%">NIOS Examination</td>
                                    <!-- <td style="text-align: left; font-size:9pt; width: 20%"><span class="loading" style="background:#FFFF00;"></span></td>
                              <td style="text-align: right; font-size:9pt; width: 40%">Date: <?= date('d-M-Y h:i:s') ?></td> -->
                                </tr>
                            </table>
                        </div>
                    </th>
                </tr>
            </thead>
            <tfoot class="report-footer">
                <tr>
                    <td class="report-footer-cell">
                        <div class="footer-info avoid--pagebreak">
                            <table style="width: 100%; border: solid 1px black;" class="">
                                <tr>
                                    <td valign="bottom" style="text-align: left; font-size:9pt; width: 33%; height: 80px; font-weight: bold;">Signature of Invigilator</td>
                                    <td valign="bottom" style="text-align: center; font-size:9pt; width: 33%; height: 80px; font-weight: bold;">Signature of ODE In-Charge</td>
                                    <td valign="bottom" style="text-align: right; font-size:9pt; width: 33%; height: 80px; font-weight: bold;">Signature of Regional Director</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </tfoot>
            <tbody class="report-content">
                <tr>
                    <td class="report-content-cell">
                        <div class="main avoid--pagebreak">
                            <table cellspacing="0" cellpadding="0" style="width: 100%; border: solid 0.264583333mm #000000;" align="center" class="data" data-practical="<?= isset($isPractical) ? $isPractical : '' ?>" data-start="<?= isset($startDate) ? $startDate : '' ?>" data-to="<?= isset($toDate) ? $toDate : '' ?>" data-course="<?= isset($course) ? $course : '' ?>">
                                <tbody>
                                    <tr>
                                        <td valign="middle" align="center" style="width:5%; font-size:9.2pt; font-weight:bold; padding:2mm; text-align:center;">S No</td>
                                        <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold; font-weight:bold;">Enrollment No</td>
                                        <td valign="middle" align="center" style="width:20%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold; font-weight:bold; text-align:center;">Name</td>
                                        <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold;  font-weight:bold; text-align:center;">Medium</td>
                                        <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold;  font-weight:bold; text-align:center;">
                                            <table cellspacing="0" cellpadding="0" style="width: 100%;">
                                                <tr>
                                                    <td style="width:100%; font-size:9.2pt; padding:2mm 0; font-weight:bold;  font-weight:bold; text-align:center;">Subject Code </td>
                                                </tr>
                                                <tr></tr>
                                                <td style="width:100%; font-size:9.2pt; padding:2mm 0; font-weight:bold;  font-weight:bold; text-align:center; border-top: 1px solid #000;">& Name</td>
                                    </tr>
                            </table>
                    </td>
                    <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold;  font-weight:bold; text-align:center;">Photograph</td>
                    <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold; font-weight:bold; text-align:center;">
                        <?= (isset($isPractical) && !empty($isPractical)) ? 'Marks' : 'AB No.'; ?>
                    </td>
                    <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:9.2pt;  font-weight:bold; font-weight:bold; text-align:center;">Signature</td>
                </tr>
            </tbody>
        </table>
        </div>
        </td>
        </tr>
        </tbody>
        </table>
        <div class="buttonSectionV2" style="width:100%; text-align:center;">
            <a href="javascript:;" class="print">Print</a>
        </div>

    </page>
    <div id="globalLoader" style="display:none">
        <div class="loading__spinner">
            <div class="loader">
                <span><img width="24" height="24" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/loading.svg"></span>
                <span class="text">Please wait ...</span>
            </div>
        </div>
        <div class="loading__spinner-overlay" style="z-index:999 !important;"></div>
    </div>

    <?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD') : ?>
        <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp'] ?>"></script>
    <?php else : ?>
        <!-- Begin Core Plugins -->
        <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/js/jquery.min.js"></script>
    <?php endif; ?>

    <script type="text/javascript">
        var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
        var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            var practical = parseInt($('table.data').data('practical'));
            var startDate = $('table.data').data('start');
            var toDate = $('table.data').data('to');
            var course = $('table.data').data('course');
            var unsorted = '<?php echo $unsorted; ?>';

            $('.print').on('click', function() {
                window.print();
            });

            loading(0, practical, startDate, toDate, unsorted);

            function loading(count = 0, practical = 0, startDate = 0, toDate = 0, unsorted = 0) {
                $.ajax({
                    url: '/modules/exam-center/attendance-get-data?page=' + count + '&practical=' + practical + '&startDate=' + startDate + '&toDate=' + toDate + '&course=' + course + '&unsorted=' + unsorted,
                    dataType: 'html',
                    success: function(data) {
                        var obj = $.parseJSON(data);
                        if (obj.success == '1') {
                            $("table.data").append(obj.template);
                            loading(count + 1, practical, startDate, toDate);
                        } else {
                            $.fn.hideScreenLoader();
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: jqXHR.responseText
                        });
                    },
                    beforeSend: function(jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function(jqXHR, textStatus) {}
                });
            }
        })
    </script>
    </body>
</html>