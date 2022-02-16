<?php

$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Subject Wise TMA Uploaded Status';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?= $this->render('/layouts/partials/_breadcrumb.php') ?>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <?= $this->render('/layouts/partials/flash-message.php') ?>
                            <section class="widget__wrapper">
                                <div class="table__structure table__structure-scrollable">
                                    <div class="table__structure__head">
                                        <div class="section-head">
                                            <div class="section-head--title">
                                                <br/>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="filters">
                                        <?php
                                            $route = ['/auth/student-tma-subject-wise'];
                                            if(!empty($queryParam['regionalCode'])) {
                                                $route['regionalCode'] = $queryParam['regionalCode'];
                                            }
                                            if(!empty($queryParam['studyCenterCode'])) {
                                                $route['studyCenterCode'] = $queryParam['studyCenterCode'];
                                            }
                                            if(!empty($queryParam['subjectCode'])) {
                                                $route['subjectCode'] = $queryParam['subjectCode'];
                                            }
                                        ?> 
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/student-tma-subject-wise']) ?>" method="get" id="subject-wise-report">
                                            <input type="hidden" name="regionalCode" value="<?= !empty($queryParam['regionalCode']) ? $queryParam['regionalCode'] : "" ?>" >
                                            <input type="hidden" name="studyCenterCode" value="<?= !empty($queryParam['studyCenterCode']) ? $queryParam['studyCenterCode'] : "" ?>" >
                                            <input type="hidden" name="subjectCode" value="<?= !empty($queryParam['subjectCode']) ? $queryParam['subjectCode'] : "" ?>" >
                                            <ul>
                                            
                                            
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                    <input type="text" value="<?=!empty($queryParam['EnrolNo']) ? $queryParam['EnrolNo']:''?>" name="EnrolNo" placeholder="Enrollment No">
                                                    </div>
                                                </li>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                    <input type="text" value="<?=!empty($queryParam['StuName']) ? $queryParam['StuName']:''?>" name="StuName" placeholder="Student Name">
                                                    </div>
                                                </li>
                                            </div>
                                            <div class="col-md-2 col-sm-2 col-xs-2">
                                                <li class="action-btn" style="float: right;"><input type="submit" value="Search" class="btn button" /></li>
                                            </div>
                                            <div class="col-md-1 col-sm-1 col-xs-1">
                                                <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn button blue">Reset</a></li>
                                            </div>
                                            </ul>
                                        </form>
                                    </div>
                                    <div class="table-responsive scrolling" style="width: 99%;">
                                        <table class="table-customized table-bordered table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SR NO.</th>
                                                    <th>ENROLLMENT NO.</th>
                                                    <th>NAME</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($records)):
                                                    $count = 1;
                                                    $grandTotal = [];
                                                    foreach ($records as $key => $record):
                                                        // $grandTotal['TotStudents'] = (isset($grandTotal['TotStudents'])) ? $grandTotal['TotStudents'] + $record['TotStudents'] : $record['TotStudents'];
                                                        
                                                        ?>
                                                        <tr>
                                                            <td align="right"><?= $count++; ?></td>
                                                            <td><?= $record['EnrolNo']; ?></td>
                                                            <td><?= $record['StuName']; ?></td>
                                                        </tr>
                                                        <?php
                                                    endforeach;
                                                    ?>
                                                    
                                                    <!-- <tr>
                                                        <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                                        <td class="total-highlight"></?= $grandTotal['TotStudents'] ?></td>
                                                    </tr> -->
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="3" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>