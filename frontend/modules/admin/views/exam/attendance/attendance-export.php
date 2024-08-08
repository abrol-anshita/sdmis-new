
<meta charset="utf-8">
<title>Print Attendance</title>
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
.buttonSection {
    margin-top: 20px;
    position: fixed;
    bottom: 0;
    left: auto;
    width: 100%;
    text-align: center;
    padding: 30px;
    background: #ffffff none repeat scroll 0 0;
    -webkit-box-shadow: 5px -10px 38px -1px rgba(0,0,0,0.05);
    -moz-box-shadow: 5px -10px 38px -1px rgba(0,0,0,0.05);
    box-shadow: 5px -10px 38px -1px rgba(0,0,0,0.05);
    border-top: 1px solid #efefef;
}
.buttonSection a {
    display: inline-block;
    padding: 8px 30px;
    color: #fff;
    background: #666;
    text-decoration: none;
    
}
.buttonSection a.print {
    background: #19abbe;
    color: #ffffff;
}
.buttonSection a + a {
    margin-left: 15px;
}
@media print {
@page {
margin:2mm 0 0 0;
}
.pagefooter { display:none;}
.buttonSection {
    display: none;
}
}
</style>
<script type="text/javascript" src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/deploy/app.min.js?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"></script>
<page size="A4">
    <div style="width: 740px; margin:0 auto; padding: 0;">
    <page_header>
        <table style="width: 100%; margin-bottom: 5px;">
            <tr>

                <td style="text-align: center;    width: 100%"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/nios-logo-main-2024-new.png" alt="NIOS"></td>

            </tr>
        </table>


        <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
            <tbody>
                <tr>
                    <td width="100%"  style="background:#3e3e3e; border:1px solid #3e3e3e;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr> 
                                <td style="width:50%; padding: 10px; text-align:left; color:#fff; font-size:12pt; font-weight:bold;" valign="middle">
                                    Exam Center Code
                                    <span><?= $code; ?></span>
                                </td>
                                <td style="width:50%; padding: 10px; text-align:right; color:#fff; font-size:11pt; font-weight:bold;" valign="middle">
                                    Date
                                    <span style="font-weight:bold; font-size:13pt;">
                                        <?= date('d-m-Y'); ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table> 
    </page_header>  
    
    <table  cellspacing="0" cellpadding="0" style="width: 100%; margin-top: 10px;">
        <thead>
            <tr>
                <th width="10%" height="40" align="left" style="background: #f1f1f1; padding: 10px; color: #000000; font-size: 10pt;">S.No</th>
                <th width="40%" align="left" style="background: #f1f1f1; padding: 10px; color: #000000; font-size: 10pt;">Name</th>
                <th width="30%" align="left" style="background: #f1f1f1; padding: 10px; color: #000000; font-size: 10pt;">Enrollment No</th>
                <th width="20%" align="left" style="background: #f1f1f1; padding: 10px; color: #000000; font-size: 10pt;">Attendance Status</th> 
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($students)):?>
                <?php foreach ($students as $key => $student): ?>
                    <tr>
                        <td align="left" style="font-size:9pt; padding: 10px; border-top: 1px solid #f1f1f1; border-left: 1px solid #f1f1f1;"><?= ++$key; ?></td>
                        <td align="left" style="font-size:9pt; padding: 10px; border-top: 1px solid #f1f1f1; border-left: 1px solid #f1f1f1;"><?= $student->student_name ?></td>
                        <td align="left" style="font-size:9pt; padding: 10px; border-top: 1px solid #f1f1f1; border-left: 1px solid #f1f1f1;"><?= $student->enrollment_no ?></td>
                        <td align="left" style="font-size:9pt; padding: 10px; border-top: 1px solid #f1f1f1; border-left: 1px solid #f1f1f1; border-right: 1px solid #f1f1f1;"><?= (empty($student->attendance)) ? "N/A" : strtoupper($student->attendance) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div class="buttonSection">
        <a href="javascript:;" class="print button blue small">Print</a>
        <a href="<?= \Yii::$app->request->referrer; ?>" class="Back button grey small">Back</a>
    </div>
</page>
<script type="text/javascript">
$(document).ready(function(){
    $('.print').on('click', function() {
        window.print();
    });
});
</script>
 