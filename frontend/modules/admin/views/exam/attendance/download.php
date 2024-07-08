<head>
    <meta charset="utf-8">
    <title>Examination Attendance Sheet</title>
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
    <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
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

</head>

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
                                            <td valign="top"  style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;"><?= $subExamCenterCode ?></td>
                                            <td valign="top" align="right" style="width:35%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;"><span class="loading" style="background:#FFFF00;"></span><?= date('d F, Y') ?></td>
                                        </tr>
                                    </table></td>
                                <td style="width:1%; background:#fff;" valign="top" align="left"></td>
                                <td style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;" valign="middle">
                                    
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
                                <td style="text-align: left; width: 2%; height: 50px;"></td>
                                <td style="text-align: left; font-size: 8pt; width: 49%; height: 50px; border: 1px solid #bbbbbb; padding: 15px;  text-align: left;">
                                    Sign &amp; Seal of Center Supdt
                                </td>
                            </tr>
                        </table>
                    </div> 
                </td>
            </tr>
        </tfoot>
        <tbody class="data" data-sub_exam_center="<?= $subExamCenterCode ?>">           
              
             
        </tbody>
    </table> 

</page>

<div class="buttonSection" style="width:100%; text-align:center;">
  <a href="javascript:;" class="print">Print</a>
</div>

<?php if (isset(\Yii::$app->params['applicationEnv']) && \Yii::$app->params['applicationEnv'] === 'PROD'): ?>
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<?php else: ?>
    <!-- Begin Core Plugins -->
    <script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/jquery.min.js"></script>
<?php endif; ?>
    
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>/admin';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>
<script type="text/javascript">
$(document).ready(function(){

  var subExamCenter = parseInt($('tbody.data').data('sub_exam_center'));
  
    $('.print').on('click', function() {
        window.print();
    });

  loading(0, subExamCenter);  

  function loading(count = 0, subExamCenter = 0) {
    $.ajax({
        url: '/admin/exam/attendance/attendance-get-data?page='+count+'&subExamCenter='+subExamCenter,
        type: "GET",
        dataType: 'html',
        success: function (data) {
          var obj = $.parseJSON(data);
          if(obj.success == '1') {
            $("tbody.data").append(obj.template);
            loading(count+1, subExamCenter);
          }
          else {
            $('.loading').html('');
          }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('.loading').html('Getting ERROR...');
        },
        beforeSend: function (jqXHR, settings) {
            $('.loading').html('PLEASE WAIT LOADING...');
        },
        complete: function (jqXHR, textStatus) {
        }
    });
  }
})  
</script>