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

@media print {
@page {
margin:10mm 5mm;
}
.pagefooter { display:none;}
}
</style>
<page backtop="45mm" backbottom="10mm">
    <page_header>
        <table style="width: 100%;">
            <tr>
                
                <td style="text-align: center;    width: 100%"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket-2024-new.png"  /></td>
                
            </tr>
        </table>
        
        
        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
        <tbody>
    <tr>
      <td width="100%"  valign="top" align="left" style="padding-top:22px; padding-bottom:22px;"><table style="width:100%;" cellspacing="0" cellpadding="0">
          <tr>
            <td style="width:71%; padding:3mm; background:#bbbbbb;" valign="top" align="left"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td valign="top" style="width:21%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;">Exam Center</td>
                  <td valign="top"  align="left" style="width:4%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; font-weight:bold;"> :</td>
                  <td valign="top"  style="width:75%; padding-left:0mm; padding-right:0mm; padding-top:0mm; padding-bottom:0mm; font-size:11pt; line-height:140%;"> <?= $examCenterName; ?></td>
                </tr>
              </table></td>
            <td style="width:1%; background:#fff;" valign="top" align="left"></td>
            <td style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;" valign="middle">
              <?= (isset($isPractical) && !empty($isPractical)) ? 'Practical' : ''; ?> Attendance Sheet
              <span style="font-weight:bold; font-size:13pt;">
              <?= (isset($isPractical) && !empty($isPractical)) ? '('.$startDate .' - '.$toDate.')' : date('d-F-Y'); ?>
              </span></td>
          </tr>
        </table></td>
    </tr>
    </tbody>
    </table>
        
    </page_header>
    <page_footer>
        <table style="width: 100%; border: solid 1px black;">
            <tr>
                <td style="text-align: left;    width: 40%">NIOS Examination</td>
                <td style="text-align: left;    width: 20%"><span class="loading" style="background:#FFFF00;"></span></td>
                <td style="text-align: right;    width: 40%">Date: <?= date('d-M-Y h:i:s') ?></td>
            </tr>
        </table>
    </page_footer>
    
    
      
    
    <table  cellspacing="0" cellpadding="0" style="width: 100%; border: solid 0.264583333mm #000000;" align="center" class="data" data-practical="<?= isset($isPractical) ? $isPractical : '' ?>" data-start="<?= isset($startDate) ? $startDate : '' ?>" data-to="<?= isset($toDate) ? $toDate : '' ?>">
        
        <tbody>

    <tr>
            <td valign="middle" align="center"  style="width:5%; font-size:11pt; font-weight:bold; padding:2mm; text-align:center;">S No</td>
            <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold;">Enrollment No</td>
            <td valign="middle" align="center" style="width:20%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Name</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Medium</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Subject Code <br/> & Name</td>
             <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Photograph</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">
              <?= (isset($isPractical) && !empty($isPractical)) ? 'Marks' : 'AB No.'; ?>
             </td>
             <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Signature</td>
          </tr>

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

  var practical = parseInt($('table.data').data('practical'));
  var startDate = $('table.data').data('start');
  var toDate = $('table.data').data('to');
  
    $('.print').on('click', function() {
        window.print();
    });

  loading(0, practical, startDate, toDate);  

  function loading(count = 0, practical = 0, startDate = 0, toDate = 0) {
    $.ajax({
        url: '/admin/modules/exam-center/attendance-get-data?page='+count+'&practical='+practical+'&startDate='+startDate+'&toDate='+toDate,
        type: "GET",
        dataType: 'html',
        success: function (data) {
          var obj = $.parseJSON(data);
          if(obj.success == '1') {
            $("table.data").append(obj.template);
            loading(count+1, practical, startDate, toDate);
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