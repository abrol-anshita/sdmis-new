 <?php
//echo "<pre>";
//print_r($dataProvider);exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>OBE(Open Basic Education)</title>
        
        <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
          
        <link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/print.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>"/>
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
                height: 140px;
                overflow:hidden;
                -webkit-object-fit: cover;
                -moz-object-fit: cover;
                -o-object-fit: cover;
                -ms-object-fit: cover;
                object-fit: cover;              
            }
            img.sign {
                width: 50px;
                height: 43px;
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
                    background:#CCC;
                    size:portrait;
                }
            }

        </style>
    </head>
    <body>
        <!-- page [[page_cu]]/[[page_nb]]-->
        <div style="width:710px; padding:10px;  margin:auto; margin-top:5mm; border:1px #000 solid; ">
            <table width="100%" cellspacing="0" cellpadding="0" style="width:100%">
                <tr>
                    <td width="100%"  valign="top" align="left">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr> 
                                <td style="width:100%; text-align: center;" valign="middle" >
                                    <img align="center" src="https://dq4kzxd7fbbni.cloudfront.net/static/backend/dist/images/nios-logo-main.png" style="margin-left:10mm;"/>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                
                <tr>
                    <td width="100%"  valign="top" align="left" style="padding-top:15px; padding-bottom:22px;">
                        <table style="width:100%;" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="width:33.3%; padding:12px; text-align:left; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--type">Date of Print - <?= $date = date(' M d Y'); ?></span></td>
                                <td style="width:33.3%; padding:12px; text-align:right; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info">OBE (Open Basic Education)</span></td>
                                <td style="width:33.3%; padding:12px; text-align:right; color:#fff; font-size:11pt; font-weight:bold; border-top: 1px solid #3e3e3e; border-bottom: 1px solid #3e3e3e; border-left: 1px solid #3e3e3e; background:#3e3e3e none repeat scroll 0 0 !important;" valign="middle"><span class="exam--info">Exam Year - <?= $year = date('M Y'); ?></span></td>
                                 
                            </tr>
                        </table>
                    </td>
                </tr> 
                
                <tr>
                    <td>
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tbody>
                              <tr>
                                <td width="50%" style="
                                    background: #e3e4e4;
                                    padding: 7px;
                                    text-align: left;
                                    font-size: 14px;
                                    font-family: Arial, Helvetica, sans-serif;
                                    font-weight: bold;
                                  ">
                                  Regional Centre - <?php echo $dataProvider[0]['rcName'] ?> - <?php echo $dataProvider[0]['regional_code'] ?>
                                </td>
                                <td width="50%" style="
                                    background: #e3e4e4;
                                    padding: 7px;
                                    text-align: right;
                                    font-size: 14px;
                                    font-family: Arial, Helvetica, sans-serif;
                                    font-weight: bold;
                                  ">
                                  AA Code - <?php echo $dataProvider[0]['ai_code'] ?>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:5mm; padding-bottom:4mm"><table  cellspacing="0" style="width:100%;  border: solid 0.264583333mm #000000;">
                            <tr> 
                                <td  style="width: 3%; background: #efefef; font-size:8pt; font-weight:bold; padding:2mm; text-align:left;">
                                    S.No
                                </td>
                                <td  style="width: 17%; background: #efefef; font-size:8pt; font-weight:bold; padding:2mm; text-align:left;">
                                    Course Code/Name
                                </td>
                                <td  style="width: 18%; background: #efefef; font-size:8pt; font-weight:bold; padding:2mm; text-align:left;">
                                    Enrollment No
                                </td>
                                <td  style=" width: 18%; background: #efefef; font-size:8pt; font-weight:bold; padding:2mm; text-align:left;">
                                    Student Name
                                </td>
                                
                                <td  style="width: 44%; background: #efefef; font-size:8pt; font-weight:bold; padding:2mm; text-align:left;">
                                    Subject Grades
                                </td>
                                
                            </tr> 
                            
                           <?php 
                           $i=1;
                           if (!empty($dataProvider)) {
                            foreach ($dataProvider as $data) { ?>
                            <tr>
                                <td valign="top" style="  font-size:8pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:left;"><?=  $i++;?>                                        
                                </td>
                                <td valign="top" style="  font-size:8pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:left;"><?= $data['course_code']."-".$data['course'] ?>                                       
                                </td>
                                <td valign="top" style="  font-size:8pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:left;"><?= $data['enrollment_no']?>                                        
                                </td>
                                <td valign="top" style="  font-size:8pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:left;"><?= $data['stuName']?>                                   </td>
                                <td valign="top" style="  font-size:8pt; border-top: solid 0.264583333mm #000000; padding:2mm; text-align:left;"><?= $data['subjects_grade']?>                                 
                                </td>
                                </tr>
                           <?php }
                           }
                           ?>    
                        </table>
                    </td>
                </tr>
                 
                 
                
                 
            </table>
        </div>
        <div class="buttonSection" style="width:100%; text-align:center;">
            <a href="javascript:;" class="print button blue button--small button--radius d-print-none">Print</a>
            <a href="<?= yii\helpers\Url::toRoute(['search/hall-ticket']) ?>" style="background: #db524b none repeat scroll 0 0;">Back</a>
        </div>

       <?= $this->render('/layouts/partials/_javascript.php') ?>
        <script type="text/javascript">
            $('.print').on('click', function () {
                window.print();
            });
        </script>

    </body>
</html>