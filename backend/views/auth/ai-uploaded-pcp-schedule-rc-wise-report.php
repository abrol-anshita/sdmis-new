<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;
use common\models\Course;
use common\models\Stream;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'List For Study Centres Uploaded PCP Schedule Region Wise Report';

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => Stream::STREAM_1CODE]);

?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                    <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/ai-uploaded-pcp-schedule-rc-wise-report']) ?>" method="get" id="">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                            <div class="form-group">
                                                <select name="regionalCenterCode" class="chzn-select regionalCenter1">
                                                    <option value="" >Select Regional Centre</option>
                                                    <?php foreach ($rcList as $code => $rcName): ?>
                                                        <option value="<?= $code ?>" <?= (isset($queryParams['regionalCenterCode']) && $queryParams['regionalCenterCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                            <div class="form-group ">

                                                <select class="chzn-select" name="academicYearCode">
                                                <option value="">Academic Year</option>
                                                <?php foreach ($academicList as $year => $text): ?>
                                                    <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                                <?php endforeach; ?>
                                                </select>
                                                
                                            </div>            
                                        </div>
                                    </div>
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                            <div class="form-group">
                                                <select name="blockCode" class="chzn-select">
                                                    <option value="">Block</option>
                                                    <?php foreach ($blockCodeList as $key => $val): ?>
                                                        <option value="<?= $key ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php
                                        $route = ['/auth/ai-uploaded-pcp-schedule-rc-wise-report'];
                                    ?> 
                                    <div class="filters-wrapper__action">
                                        <div class="adm-c-button cml-10">    
                                            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                        </div>
                                    </div>
                                    
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>Regional Code/Name</th>
                                        <th>Course</th>
                                        <th>Total Study Centre's</th>
                                        <th>Total Student's</th>
                                    </tr>
                                </thead>
                                <tbody>

                                  <?php
                                if (!empty($records)):
                                     $i=1;
                                    $count = 1;
                                    $grandTotal = [];
                                    foreach ($records as $key => $record):
                                        $grandTotal['TotalAI'] = (isset($grandTotal['TotalAI'])) ? $grandTotal['TotalAI'] + $record['TotalAI'] : $record['TotalAI'];
                                        $grandTotal['Totalstudents'] = (isset($grandTotal['Totalstudents'])) ? $grandTotal['Totalstudents'] + $record['Totalstudents'] : $record['Totalstudents'];
                                        
                                        ?>
                                        <tr>
                                            <td align="right"><?= $i++; ?></td>
                                            <td><a target="_blank" style="color:#0000FF" href="/auth/ai-uploaded-pcp-schedule-report?<?= empty($queryString) ? '' : $queryString.'&' ?>regionalCenterCode=<?= $record['RCCode'] ?>"><?= $record['RCCode']. "-" .$record['RCName']; ?></a></td>
                                            <td><?= $record['Course']; ?></td>
                                            <td><?= $record['TotalAI']; ?></td>
                                            <td><?= $record['Totalstudents']; ?></td>
                                            
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>
                                    <tr>
                                        <td colspan="3" align="center" class="total-highlight"><strong>TOTAL</strong></td>

                                        <td align="left" class="total-highlight"><?= $grandTotal['TotalAI'] ?></td>
                                        <td align="left" class="total-highlight"><?= $grandTotal['Totalstudents'] ?></td>
                                    </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                        </div>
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
<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>