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

$this->title = 'Tma Uploaded and Subject Expert Report';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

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
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/student-and-subject-expert-report']) ?>" method="get" id="student-and-subject-expert-report">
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
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
                            <input type="hidden" name="regionalCode" value="<?= !empty($queryParams['regionalCode']) ? $queryParams['regionalCode'] : '' ?>" />
                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="studyCenterCode" class="chzn-select dropdownStudyCenter">
                                            <option value="" >Select Study Centre</option>
                                            <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterCode']) && $queryParams['studyCenterCode'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="subjectCode" class="chzn-select">
                                            <option value="">Subjects</option>
                                            <?php foreach ($subject as $code => $subjectName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>><?= $subjectName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="tmaMediumCode" class="chzn-select">
                                            <option value="">Medium</option>
                                            <?php foreach ($medium as $code => $mediumName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['tmaMediumCode']) && $queryParams['tmaMediumCode'] == $code) ? 'selected' : '' ?>><?= $mediumName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="tmaAllocationStatus" class="chzn-select">
                                            <option value="">Select Allocated List</option>
                                            <?php foreach ($tmaAllocatedList as $code => $tmaAllocatedListName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['tmaAllocationStatus']) && $queryParams['tmaAllocationStatus'] == $code) ? 'selected' : '' ?>><?= $tmaAllocatedListName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            
                                <?php
                                    $route = ['/auth/student-and-subject-expert-report'];

                                ?>
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">
                                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                    <!--    <input type="submit" value="Search" class="btn button" />-->
                                    <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                </div>
                            </div>
                            </div>    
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

                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
                                        <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
            </div>
        </div> 
    </div>
</div>

<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>