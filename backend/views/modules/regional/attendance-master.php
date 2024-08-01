<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>::Public Exam Attendance::</title>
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
        width: 80%;
        height: auto;
        overflow: hidden;
        object-fit: cover;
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
<script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>

</style>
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
                                    <span style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 10pt;">April-May 2019 Examination</span>
                                    <span style="display: block; font-weight: normal; font-size: 9pt;">Attendence Roll Theory</span>
                                </td>

                            </tr>
                        </table> 
                        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%; padding-bottom: 5mm;">
                            <tr>
                                <td style="width:74%; padding:3mm; background:#bbbbbb;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td valign="top" style="width:15%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:8pt; font-weight:bold;">Exam Centre</td>
                                            <td valign="top"  align="left" style="width:1%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:8pt; font-weight:bold;"> :</td>
                                            <td valign="top"  style="width:54%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:8pt; line-height:140%;"><span class="center-code"><?= $model->code.'-'.$model->name.', '?></span><span class="center-name"><?= $model->address1.', '.$model->address2.', '.$model->address3.', '.$model->address4.', '.$model->pincode ?></span></td>
                                            <td valign="top" align="right" style="width:25%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:8pt; line-height:140%;"><span class="loading" style="background:#FFFF00;"></span><?= date('d F, Y') ?> :<span><?= date('h:i A') ?></span></td>
                                        </tr>
                                    </table></td>
                                <td style="width:1%; background:#fff;" valign="top" align="left"></td>
                                <td style="width:25%; text-align:center; color:#fff; font-size:8pt; font-weight:bold; background:#3e3e3e;" valign="middle">
                                    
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
        <tbody class="data" data-sub_exam_center="<?= $subExamCenterCode ?>" data-public_exam_center="<?= $model->code ?>">           
            
            
        </tbody>
    </table> 

</page>
<div class="buttonSection" style="width:100%; text-align:center;">
  <a href="javascript:;" class="print">Print</a>
</div>
<script type="text/javascript">
$(document).ready(function(){

    var publicExamCenter = parseInt($('tbody.data').data('public_exam_center'));
    var subExamCenter = parseInt($('tbody.data').data('sub_exam_center'));
  
    $('.print').on('click', function() {
        window.print();
    });

  loading(0, publicExamCenter, subExamCenter);  

  function loading(count = 0, publicExamCenter = 0, subExamCenter = 0) {
    $.ajax({
        url: '/modules/regional/attendance-get-data?page='+count+'&publicExamCenter='+publicExamCenter+'&subExamCenter='+subExamCenter,
        type: 'GET',
        dataType: 'html',
        success: function (data) {
          var obj = $.parseJSON(data);
          if(obj.success == '1') {
            $('tbody.data').append(obj.template);
            //loading(count+1, subExamCenter);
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
            $('.loading').html('');
        }
    });
  }
});
</script>