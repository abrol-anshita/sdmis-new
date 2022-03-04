<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Tma Uploaded and Subject Expert Report';

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);

$subject = \common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]);

$medium = \common\models\Medium::getStudyMediumDropdown();
$tmaAllocatedList = \common\models\StudentSubject::getTmaAllocatedUnAllocated();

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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/student-and-subject-expert-report']) ?>" method="get" id="student-and-subject-expert-report">
                                            
                                            <ul>
                                            <!-- </?php if (Yii::$app->user->hasAdminRole()) { ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="regionalCode" class="form-control chzn-select regionalCenter">
                                                            <option value="" >Select Regional Centre</option>
                                                            </?php foreach ($rcList as $code => $rcName): ?>
                                                                <option value="</?= $code ?>" </?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>></?= $code.'-'.$rcName ?></option>
                                                            </?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            </?php } ?> -->
                                            <input type="hidden" name="regionalCode" value="<?= !empty($queryParams['regionalCode']) ? $queryParams['regionalCode'] : '' ?>" />
                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="studyCenterCode" class="form-control chzn-select dropdownStudyCenter">
                                                            <option value="" >Select Study Centre</option>
                                                            <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            <?php } ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="subjectCode" class="form-control chzn-select">
                                                            <option value="">Subjects</option>
                                                            <?php foreach ($subject as $code => $subjectName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>><?= $subjectName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                <li>
                                                    <div class="form-group">
                                                        <select name="tmaMediumCode" class="form-control chzn-select">
                                                            <option value="">Medium</option>
                                                            <?php foreach ($medium as $code => $mediumName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['tmaMediumCode']) && $queryParams['tmaMediumCode'] == $code) ? 'selected' : '' ?>><?= $mediumName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                        <select name="tmaAllocationStatus" class="form-control chzn-select">
                                                            <option value="">Select Allocated List</option>
                                                            <?php foreach ($tmaAllocatedList as $code => $tmaAllocatedListName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['tmaAllocationStatus']) && $queryParams['tmaAllocationStatus'] == $code) ? 'selected' : '' ?>><?= $tmaAllocatedListName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            
                                            <div class="col-md-2 col-sm-2 col-xs-2">
                                                <?php
                                                    $route = ['/auth/student-and-subject-expert-report'];
                                                    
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
                                                    <!-- </?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                        <th>REGIONAL CENTRE</th>
                                                    </?php } ?> -->

                                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                        <th>AI CODE/NAME</th>
                                                    <?php } ?>
                                                    
                                                    <th>SUBJECT </th>
                                                    <th>MEDIUM </th>
                                                    <th>TOTAL TMA UPLOADED</th>
                                                    <th>UNALLOCATED TMA</th>
                                                    <th>ALLOCATED TMA</th>
                                                    <th>TOTAL SUBJECT EXPERTS</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($records)):
                                                    $count = 1;
                                                    $grandTotal = [];
                                                    foreach ($records as $key => $record):
                                                        $grandTotal['TotStudents'] = (isset($grandTotal['TotStudents'])) ? $grandTotal['TotStudents'] + $record['TotStudents'] : $record['TotStudents'];
                                                        $grandTotal['unallocated_students'] = (isset($grandTotal['unallocated_students'])) ? $grandTotal['unallocated_students'] + $record['unallocated_students'] : $record['unallocated_students'];
                                                        $grandTotal['allocated_students'] = (isset($grandTotal['allocated_students'])) ? $grandTotal['allocated_students'] + $record['allocated_students'] : $record['allocated_students'];
                                                        $grandTotal['total_teachers'] = (isset($grandTotal['total_teachers'])) ? $grandTotal['total_teachers'] + $record['total_teachers'] : $record['total_teachers'];
                                                        ?>
                                                        <tr>
                                                            <td align="right"><?= $count++; ?></td>
                                                            <!-- </?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                            <td></?= $record['RCCode']. "-" . $record['RCName']; ?></td>
                                                            </?php } ?> -->
                                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                            <td><?= $record['AICode']. "-" . $record['AIName']; ?></td>
                                                            <?php } ?>
                                                            <td><?= $record['SubCode']. "-" .$record['SubName']; ?></td>
                                                            <td><?= $record['MedName']; ?></td>
                                                            <td align="right"><?= $record['TotStudents']; ?></td>
                                                            <td align="right"><?= $record['unallocated_students']; ?></td>
                                                            <td align="right"><?= $record['allocated_students']; ?></td>
                                                            <td align="right"><?= (int)$record['total_teachers']; ?></td>
                                                            
                                                            
                                                        </tr>
                                                        <?php
                                                    endforeach;
                                                    ?>
                                                    
                                                    <tr>
                                                        <td colspan="3" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                                        <!-- </?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                        <td align="right" class="total-highlight"></td>
                                                        </?php } ?> -->
                                                        <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                        <td align="right" class="total-highlight"></td>
                                                        <?php } ?>
                                                        <td align="right" class="total-highlight"><?= $grandTotal['TotStudents'] ?></td>
                                                        <td align="right" class="total-highlight"><?= $grandTotal['unallocated_students'] ?></td>
                                                        <td align="right" class="total-highlight"><?= $grandTotal['allocated_students'] ?></td>
                                                        <td align="right" class="total-highlight"><?= (int)$grandTotal['total_teachers'] ?></td>
                                                        
                                                        
                                                    </tr>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                        <!-- <div class="grid__results-pagination">
                                            <div class="c-pagination">
                                                </?= LinkPager::widget(['pagination' => $pages, 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                                            </div>
                                        </div>   -->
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