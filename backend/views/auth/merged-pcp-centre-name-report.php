<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParam = Yii::$app->request->queryParams;
$queryString = "";
use yii\helpers\Url;

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Merged/Mapped PCP Centre Name Report'." - [".$aiName ."] - [Course - ".$records[0]['CourseName']."]";
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="adm-c-alert__customized">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/merged-pcp-centre-name-report']) ?>" method="get" id="subject-wise-report">
                            <!-- <div class="col-md-3 col-sm-3 col-xs-3">

                                <li>
                                    <div class="form-group">
                                        <select name="studyCenterCode" class="form-control">
                                            <option value="">Study Centre</option>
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
                        <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                            <div class="grid__results-summary">
                                
                            </div>
                            <div class="summary-actions">
                                
                                <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                            </div>
                        </div>     
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>

<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>