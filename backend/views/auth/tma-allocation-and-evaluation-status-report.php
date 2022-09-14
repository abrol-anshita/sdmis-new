<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'TMA Allocation and Evaluation Status';

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);

$this->registerJs('CommonStudentController.listing();');
?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']) ?>" method="get" id="student-and-subject-expert-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                    <?php if (!Yii::$app->user->id || Yii::$app->user->hasAdminRole()) { ?>
                                        <div class="form-grider design1">
                                            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                                <div class="form-group">
                                                    <select name="regionalCode" class="chzn-select regionalCenter1">
                                                        <option value="" >Select Regional Centre</option>
                                                        <?php foreach ($rcList as $code => $rcName): ?>
                                                            <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                        <?php endforeach; ?>
                                                    </select>                
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                            <div class="form-group">
                                                <select name="academicYearCode" class="chzn-select">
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
                                                <select name="blockCode" class="form-control chzn-select">
                                                    <option value="">Block</option>
                                                    <?php foreach ($blockCodeList as $key => $val): ?>
                                                        <option value="<?= $key ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        $route = ['/auth/tma-allocation-and-evaluation-status-report'];
                                    ?> 
                                    <div class="filters-wrapper__action">
                                        <div class="adm-c-button cml-10">    
                                            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                        </div>
                                    </div>
                                    
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>REGIONAL CENTRE</th>
                                        <th>TOTAL STUDENTS UPLOADED TMA</th>
                                        <th>TOTAL TMA UPLOADED</th>
                                        <th>TOTAL ALLOCATED SUBJECTS</th>
                                        <th>TOTAL UN-ALLOCATED SUBJECTS</th>
                                        <th>TOTAL EVALUATED SUBJECTS</th>
                                        <th>TOTAL ALLOCATED UN-EVALUATED SUBJECTS</th>
                                        <th>PER-ALLOCATED</th>
                                        <th>PER-EVALUATED</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    if (!empty($records)):
                                        $count = 1;
                                        $totalPreAllocated = $totalTmaSubjectCount = $totalPreEvaluated = 0;
                                        $grandTotal = [];
                                        foreach ($records as $key => $record):
                                                $grandTotal['TotStudents_UploadedTMA'] = (isset($grandTotal['TotStudents_UploadedTMA'])) ? $grandTotal['TotStudents_UploadedTMA'] + $record['TotStudents_UploadedTMA'] : $record['TotStudents_UploadedTMA'];
                                                $grandTotal['TotTMA_Uploaded'] = (isset($grandTotal['TotTMA_Uploaded'])) ? $grandTotal['TotTMA_Uploaded'] + $record['TotTMA_Uploaded'] : $record['TotTMA_Uploaded'];
                                                $grandTotal['TotAllocatedSubjects'] = (isset($grandTotal['TotAllocatedSubjects'])) ? $grandTotal['TotAllocatedSubjects'] + $record['TotAllocatedSubjects'] : $record['TotAllocatedSubjects'];
                                                $grandTotal['TotUnAllocatedSubjects'] = (isset($grandTotal['TotUnAllocatedSubjects'])) ? $grandTotal['TotUnAllocatedSubjects'] + $record['TotUnAllocatedSubjects'] : $record['TotUnAllocatedSubjects'];
                                                $grandTotal['TotEvaluatedSubjects'] = (isset($grandTotal['TotEvaluatedSubjects'])) ? $grandTotal['TotEvaluatedSubjects'] + $record['TotEvaluatedSubjects'] : $record['TotEvaluatedSubjects'];
                                                $grandTotal['TotAllocated_UnEvaluatedSubjects'] = (isset($grandTotal['TotAllocated_UnEvaluatedSubjects'])) ? $grandTotal['TotAllocated_UnEvaluatedSubjects'] + $record['TotAllocated_UnEvaluatedSubjects'] : $record['TotAllocated_UnEvaluatedSubjects'];
                                                // $grandTotal['PerAllocated'] = (isset($grandTotal['PerAllocated'])) ? $grandTotal['PerAllocated'] + $record['PerAllocated'] : $record['PerAllocated'];
                                                //$totalPreAllocated += (int)$record['tmaPreAllocatedCount'];
                                                $totalTmaSubjectCount += (int)$record['tmaSubjectCount'];
                                               // $totalPreEvaluated += (int)$record['tmaPreEvaluatedCount'];
                                                //$grandTotal['PerEvaluated'] = (isset($grandTotal['PerEvaluated'])) ? $grandTotal['PerEvaluated'] + $record['PerEvaluated'] : $record['PerEvaluated'];
                                            ?>
                                            <tr>
                                                <td align="right"><?= $count++; ?></td>
                                                <td><a target="_blank" style="color:#0000FF" href="/auth/tma-allocation-and-evaluation-status-report-ai-wise?<?= empty($queryString) ? '' : $queryString.'&' ?>regionalCode=<?= $record['RCCode'] ?>"><?= $record['RCCode']. "-" . $record['RCName']; ?></a></td>
                                                <td align="right"><?= $record['TotStudents_UploadedTMA']; ?></td>
                                                <td align="right"><?= $record['TotTMA_Uploaded']; ?></td>
                                                <td align="right"><?= $record['TotAllocatedSubjects']; ?></td>
                                                <td align="right"><?= $record['TotUnAllocatedSubjects']; ?></td>
                                                <td align="right"><?= $record['TotEvaluatedSubjects']; ?></td>
                                                <td align="right"><?= $record['TotAllocated_UnEvaluatedSubjects']; ?></td>
                                                <td align="right"><?= (float)$record['PerAllocated']; ?></td>
                                                <td align="right"><?= (float)$record['PerEvaluated']; ?></td>
                                            </tr>
                                            <?php
                                        endforeach;
                                        $grandTotal['PerAllocated'] = round(($totalPreAllocated/$totalTmaSubjectCount)*100,2);
                                        $grandTotal['PerEvaluated'] = round(($totalPreEvaluated/$totalTmaSubjectCount)*100,2);
                                        ?>
                                        <!-- <tr>
                                            <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>


                                            <td align="right" class="total-highlight"></?= $grandTotal['TotStudents_UploadedTMA'] ?></td>
                                            <td align="right" class="total-highlight"></?= $grandTotal['TotTMA_Uploaded'] ?></td>
                                            <td align="right" class="total-highlight"></?= $grandTotal['TotAllocatedSubjects'] ?></td>
                                            <td align="right" class="total-highlight"></?= $grandTotal['TotUnAllocatedSubjects'] ?></td>
                                            <td align="right" class="total-highlight"></?= $grandTotal['TotEvaluatedSubjects'] ?></td>
                                            <td align="right" class="total-highlight"></?= $grandTotal['TotAllocated_UnEvaluatedSubjects'] ?></td>
                                            <td align="right" class="total-highlight"></?= (float)$grandTotal['PerAllocated'] ?></td>
                                            <td align="right" class="total-highlight"></?= (float)$grandTotal['PerEvaluated'] ?></td>
                                        </tr> -->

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
<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>