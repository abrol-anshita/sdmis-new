<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;
use common\models\Course;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'List For Study Centres Uploaded PCP Schedule Region Wise Report';

$rcList = \common\models\Regional::getRegionalCenterDropdown();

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
                                    foreach ($records as $key => $record):
                                        
                                        ?>
                                        <tr>
                                            <td align="right"><?= $i++; ?></td>
                                            <td><a target="_blank" rel="noopener noreferrer" style="color:#0000FF" href="/auth/ai-uploaded-pcp-schedule-report?<?= empty($queryString) ? '' : $queryString.'&' ?>regionalCenterCode=<?= $record['RCCode'] ?>&courseCode=<?= $record['CourseCode'] ?>"><?= $record['RCCode']. "-" .$record['RCName']; ?></a></td>
                                            <td><?= $record['Course']; ?></td>
                                            <td><?= $record['TotalAI']; ?></td>
                                            <td><?= $record['Totalstudents']; ?></td>
                                            
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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