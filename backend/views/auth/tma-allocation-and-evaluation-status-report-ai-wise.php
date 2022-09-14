<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParams = Yii::$app->request->queryParams;
$queryString = "";
use yii\helpers\Url;

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'TMA Allocation and Evaluation Status';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams, true);

$this->registerJs('CommonStudentController.listing();');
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
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report-ai-wise']) ?>" method="get" id="student-and-subject-expert-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                <input type="hidden" value="<?=!empty($queryParams['regionalCode']) ? $queryParams['regionalCode']:''?>" name="regionalCode">
                                <?php if (!Yii::$app->user->id || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group">
                                            <select name="studyCenterCode" class="chzn-select dropdownStudyCenter">
                                                <option value="">Study Centre</option>
                                                <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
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
                                    $route = ['/auth/tma-allocation-and-evaluation-status-report-ai-wise', 'regionalCode' => $regionalCenterCode];
                                ?> 
                                <div class="filters-wrapper__action">
                                    <div class="adm-c-button cml-10">
                                        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                    <!--    <input type="submit" value="Search" class="btn button" />-->
                                        <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive scrolling" style="width: 99%;">
                        <table class="table-customized table-bordered table table-striped">
                            <thead>
                                <tr>
                                    <th>SR NO.</th>
                                    <th>REGIONAL CENTRE</th>
                                    <th>AI CODE/NAME</th>
                                    <th>TOTAL STUDENTS UPLOADED TMA</th>
                                    <th>TOTAL TMA UPLOADED</th>
                                    <th>TOTAL ALLOCATED SUBJECTS</th>
                                    <th>TOTAL UN-ALLOCATED SUBJECTS</th>
                                    <th>TOTAL EVALUATED SUBJECTS</th>
                                    <th>TOTAL ALLOCATED UN-EVALUATED SUBJECTS</th>
                                    <th>PRE-ALLOCATED</th>
                                    <th>PRE-EVALUATED</th>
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
                                            // $grandTotal['PerEvaluated'] = (isset($grandTotal['PerEvaluated'])) ? $grandTotal['PerEvaluated'] + $record['PerEvaluated'] : $record['PerEvaluated'];
                                            $totalPreAllocated += (int)$record['tmaPreAllocatedCount'];
                                            $totalTmaSubjectCount += (int)$record['tmaSubjectCount'];
                                            $totalPreEvaluated += (int)$record['tmaPreEvaluatedCount'];
                                        ?>
                                        <tr>
                                            <td align="right"><?= $count++; ?></td>
                                            <td><?= $record['RCCode']. "-" . $record['RCName']; ?></td>
                                            <td><?= $record['AICode']. "-" . $record['AIName']; ?></td>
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
                                        <td colspan="3" align="center" class="total-highlight"><strong>TOTAL</strong></td>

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
                                        <td colspan="11" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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