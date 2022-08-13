<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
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

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams, true);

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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report-ai-wise']) ?>" method="get" id="student-and-subject-expert-report">
                                            
                                            <ul>
                                                <input type="hidden" value="<?=!empty($queryParams['regionalCode']) ? $queryParams['regionalCode']:''?>" name="regionalCode">
                                                
                                                <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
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
                                                            <select name="academicYearCode" class="form-control chzn-select">
                                                                <option value="">Academic Year</option>
                                                                <?php foreach ($academicList as $year => $text): ?>
                                                                    <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                                                <?php endforeach; ?>
                                                            </select>                
                                                        </div>
                                                    </li>
                                                </div>
                                                <div class="col-md-3 col-sm-3 col-xs-3">
                                                    <li>
                                                        <div class="form-group">
                                                            <select name="blockCode" class="form-control chzn-select">
                                                                <option value="">Block</option>
                                                                <?php foreach ($blockCodeList as $key => $val): ?>
                                                                    <option value="<?= $key ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                                <?php endforeach; ?>
                                                            </select>                
                                                        </div>
                                                    </li>
                                                </div>
                                                
                                                
                                                
                                                <div class="col-md-2 col-sm-2 col-xs-2">
                                                    <?php
                                                        $route = ['/auth/tma-allocation-and-evaluation-status-report-ai-wise', 'regionalCode' => $regionalCenterCode];
                                                    ?> 
                                                    <li class="action-btn" style="float: right;"><input type="submit" value="Search" class="btn button" /></li>
                                                </div>
                                                <div class="col-md-1 col-sm-1 col-xs-1">
                                                    <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn button blue">Reset</a></li>
                                                </div>
                                                <?php } ?>
                                            </ul>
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