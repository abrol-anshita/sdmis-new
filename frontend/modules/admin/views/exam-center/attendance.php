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
<script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/js/jquery.min.js"></script>
<page backtop="45mm" backbottom="10mm">
    <page_header>
        <table style="width: 100%;">
            <tr>
                
                <td style="text-align: center;    width: 100%"><img src="/static/pdf/images/nios-logo-hall-ticket.png"  /></td>
                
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
            <td style="width:28%; text-align:center; color:#fff; font-size:11pt; font-weight:bold; background:#3e3e3e;" valign="middle">Attendance Sheet
              <span style="font-weight:bold; font-size:13pt;"><?= date('d-F-Y'); ?></span></td>
          </tr>
        </table></td>
    </tr>
    </tbody>
    </table>
        
    </page_header>
    <page_footer>
        <table class="pagefooter" style="width: 100%; border: solid 1px black;">
            <tr>
                <td style="text-align: left;    width: 40%">NIOS Examination</td>
                <td style="text-align: left;    width: 20%"><span class="loading" style="background:#FFFF00;"></span></td>
                <td style="text-align: right;    width: 40%"></td>
            </tr>
        </table>
    </page_footer>
    
    
      
    
    <table  cellspacing="0" cellpadding="0" style="width: 100%; border: solid 0.264583333mm #000000;" align="center" class="data">
        
        <tbody>

    <tr>
            <td valign="middle" align="center"  style="width:5%; font-size:11pt; font-weight:bold; padding:2mm; text-align:center;">S No</td>
            <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold;">Enrollment No</td>
            <td valign="middle" align="center" style="width:20%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Name</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Medium</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Subject Code <br/> & Name</td>
             <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold;  font-weight:bold; text-align:center;">Photograph</td>
             <td valign="middle" align="center" style="width:10%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">AB No.</td>
             <td valign="middle" align="center" style="width:15%; border-left: solid 0.264583333mm #000000; font-size:10.5pt;  font-weight:bold; font-weight:bold; text-align:center;">Signature</td>
          </tr>

        </tbody>
        
    </table>
 

    
</page>

<script type="text/javascript">
$(document).ready(function(){

  loading(0);

  function loading(count = 0) {
    $.ajax({
        url: '/admin/exam-center/attendance-get-data?page='+count,
        type: "GET",
        dataType: 'html',
        success: function (data) {
          var obj = $.parseJSON(data);
          if(obj.success == '1') {
            $("table.data").append(obj.template);
            loading(1);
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