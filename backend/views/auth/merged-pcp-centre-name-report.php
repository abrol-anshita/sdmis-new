<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Merged/Mapped PCP Center Name Report'." - [".$aiName ."] - [Course - ".$records[0]['CourseName']."]";


$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/merged-pcp-centre-name-report']) ?>" method="get" id="subject-wise-report">
                                            
                                            <ul>
                                            
                                            
                                            <!-- <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="studyCenterCode" class="form-control">
                                                            <option value="">Study Center</option>
                                                            </?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                                <option value="</?= $code ?>" </?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>></?= $studyCenterName ?></option>
                                                            </?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div> -->
                                            
                                            
                                            
                                            <!-- <div class="col-md-2 col-sm-2 col-xs-2">
                                                </?php
                                                    $route = ['/auth/merged-pcp-centre-name-report'];
                                                    
                                                ?> 
                                                <li class="action-btn" style="float: right;"><input type="submit" value="Search" class="btn button" /></li>
                                            </div>
                                            <div class="col-md-1 col-sm-1 col-xs-1">
                                                <li class="action-btn"><a href="</?= \yii\helpers\Url::toRoute($route) ?>" class="btn button blue">Reset</a></li>
                                            </div> -->
                                            </ul>
                                        </form>
                                    </div>
                                    <div class="table-responsive scrolling" style="width: 99%;">
                                        <table class="table-customized table-bordered table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SR NO.</th>
                                                    <th>REGIONAL CENTRE</th>
                                                    <th>AI NAME</th>
                                                    <th>ADDRESS</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($records)):
                                                    $count = 1;
                                                    $grandTotal = [];
                                                    foreach ($records as $key => $record):
                                                        ?>
                                                        <tr>
                                                            <td align="right"><?= $count++; ?></td>
                                                            <td><?=  $record['RCName']; ?></td>
                                                            <td><?=  $record['AIName']; ?></td>
                                                            <td><?=  $record['Address']; ?></td>
                                                            
                                                        </tr>
                                                        <?php
                                                    endforeach;
                                                    ?>
                                                    
                                                    
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="4" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                        <div class="grid__results-pagination">
                                            <div class="c-pagination">
                                                <?= LinkPager::widget(['pagination' => $pages, 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                                            </div>
                                        </div>  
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