<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Merged/Mapped PCP Centre Report';

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

$course = \common\models\Course::getCourseDropdown();

$this->registerJs('CommonStudentController.listing();');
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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/merged-pcp-centre-report']) ?>" method="get" id="subject-wise-report">
                                            
                                            <ul>
                                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="regionalCode" class="form-control chzn-select regionalCenter">
                                                            <option value="">All Regional</option>
                                                            <?php foreach ($rcList as $code => $rcName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            <?php } ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="studyCenterCode" class="form-control chzn-select dropdownStudyCenter">
                                                            <option value="">Study Centre</option>
                                                            <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="courseCode" class="form-control chzn-select">
                                                            <option value="">Course</option>
                                                            <?php foreach ($course as $code => $courseName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['courseCode']) && $queryParams['courseCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$courseName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            
                                            <div class="col-md-2 col-sm-2 col-xs-2">
                                                <?php
                                                    $route = ['/auth/merged-pcp-centre-report'];
                                                    
                                                ?> 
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
                                                    <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                    <th>REGIONAL CENTRE</th>
                                                    <?php } ?>
                                                    <th>AI NAME</th>
                                                    <th>COURSE NAME</th>
                                                    <th>TOTAL MERGED/MAPPED CENTER</th>
                                                    
                                                    
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($records)):
                                                    $count = 1;
                                                    $grandTotal = [];
                                                    foreach ($records as $key => $record):
                                                        $grandTotal['MergedMappedCenter'] = (isset($grandTotal['MergedMappedCenter'])) ? $grandTotal['MergedMappedCenter'] + $record['MergedMappedCenter'] : $record['MergedMappedCenter'];
                                                        
                                                        ?>
                                                        <tr>
                                                            <td align="right"><?= $count++; ?></td>
                                                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                            <td><?=  $record['RCName']; ?></td>
                                                            <?php } ?>
                                                            <td><a target="_blank" style="color:#0000FF" href="/auth/merged-pcp-centre-name-report?<?= empty($queryString) ? '' : $queryString.'&' ?>studyCenterCode=<?= $record['AICode'] ?>&courseCode=<?= $record['CCode'] ?>&aiName=<?= $record['AIName'] ?>"><?=  $record['AIName']; ?></a></td>
                                                            <td><?= $record['CourseName']; ?></td>
                                                            <td align="right"><?= $record['MergedMappedCenter']; ?></td>
                                                        
                                                            
                                                            
                                                        </tr>
                                                        <?php
                                                    endforeach;
                                                    ?>
                                                    
                                                    <tr>
                                                        <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                                        <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                        <td align="right" class="total-highlight"></td>
                                                        <?php } ?>
                                                        <td align="right" class="total-highlight"></td>
                                                        
                                                        <td align="right" class="total-highlight"><?= $grandTotal['MergedMappedCenter'] ?></td>
                                                        
                                                        
                                                        
                                                    </tr>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="5" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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