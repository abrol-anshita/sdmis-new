<?php
/* @var $this \yii\web\View */
/* @var $content string */

?>
<link rel="stylesheet" type="text/css"  href="<?= Yii::$app->params['staticHttpPath']?>/dist/pdf/print.css"  />
<style type="text/css">
* {
  margin: 0px;
  padding: 0px;
  font-family: Arial, Helvetica, sans-serif;
}
body {
  background: #fff !important;
}
img.icone {
 width: 60px;
 height:77px;
 overflow:hidden;
}
img.sign {
 width: 42px;
 height: 23px;
 overflow:hidden;
}

img.code {
  width:100px;
  height: auto;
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
size:landscape;
}
}

</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">PCP DETAILS</h1>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr class="header">
                                <th>SR NO.</th>
                                <th>YEAR</th>
                                <th>BLOCK</th>
                                <th>COURSE</th>
                                <th>MEDIUM</th>
                                <th>SUBJECT</th>
                                <th>BATCH</th>
                                <th>TUTOR</th>
                                <th>DATE</th>
                                <th>TIME</th>
                                <th>STDUENT COUNT</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                foreach ($records as $key => $record): 
                                    ?>
                                    <tr>
                                        <td align="right"><?= ($key+1); ?></td>
                                        <td><?= $record['year']; ?></td>
                                        <td><?= $record['block']; ?></td>
                                        <td><?= $record['course']; ?></td>
                                        <td><?= $record['medium']; ?></td>
                                        <td><?= $record['subject']; ?></td>
                                        <td><?= $record['name']; ?></td>
                                        <td><?= $record['tutor']; ?></td>
                                        <td><?= $record['date']; ?></td>
                                        <td><?= $record['time']; ?></td>
                                        <td align="right"><?= $record['count']; ?></td>                                        
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="header">
                                    <td colspan="11" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="buttonSection" style="width:100%; text-align:center;">
                    <a href="javascript:;" class="button blue small print">Print</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$this->registerJs('$(document).ready(function () {
    $(".print").on("click", function() {
        window.print();
    });
});');
?>