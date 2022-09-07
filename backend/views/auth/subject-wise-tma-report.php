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

$this->title = 'Subject Wise TMA Uploaded Status';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

$subject = \common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]);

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
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/tma-report-subject-wise']) ?>" method="get" id="subject-wise-report">  
                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                <!-- <li>
                                    <div class="form-group">
                                    <input type="text" value="</?=!empty($queryParam['RCName']) ? $queryParam['RCName']:''?>" name="RCName" placeholder="RC Name">
                                    </div>
                                </li> -->
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="regionalCode" class="chzn-select regionalCenter">
                                            <option value="">All Regional</option>
                                            <?php foreach ($rcList as $code => $rcName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                           
                                <!-- <li>
                                    <div class="form-group">
                                    <input type="text" value="</?=!empty($queryParam['studyCenterName']) ? $queryParam['studyCenterName']:''?>" name="studyCenterName" placeholder="AI Name">
                                    </div>
                                </li> -->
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
                            <?php } ?>
                            
                                <!-- <li>
                                    <div class="form-group">
                                    <input type="text" value="</?=!empty($queryParam['subjectCode']) ? $queryParam['subjectCode']:''?>" name="subjectCode" placeholder="Subject Code">
                                    </div>
                                </li> -->
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                    <div class="form-group">
                                        <select name="subjectCode" class="form-control chzn-select">
                                            <option value="">Subjects</option>
                                            <?php foreach ($subject as $code => $subjectName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$subjectName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-3 col-sm-3 col-xs-3">
                                <li>
                                    <div class="form-group">
                                    <input type="text" value="</?=!empty($queryParam['SubName']) ? $queryParam['SubName']:''?>" name="SubName" placeholder="Subject Name">
                                    </div>
                                </li>
                            </div> -->
                            
                                <?php
                                    $route = ['/auth/tma-report-subject-wise'];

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
                                    <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                        <th>REGIONAL CENTRE</th>
                                    <?php } ?>

                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                        <th>AI NAME</th>
                                    <?php } ?>

                                    <th>SUBJECT NAME</th>
                                    <th>TOTAL STUDENTS</th>



                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                if (!empty($records)):
                                    $count = 1;
                                    $grandTotal = [];
                                    foreach ($records as $key => $record):
                                        $grandTotal['TotStudents'] = (isset($grandTotal['TotStudents'])) ? $grandTotal['TotStudents'] + $record['TotStudents'] : $record['TotStudents'];

                                        ?>
                                        <tr>
                                            <td align="right"><?= $count++; ?></td>
                                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                            <td><?= $record['RCCode']. "-" . $record['RCName']; ?></td>
                                            <?php } ?>
                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                            <td><?= $record['AICode']. "-" . $record['AIName']; ?></td>
                                            <?php } ?>
                                            <td><a target="_blank" style="color:#0000FF" href="/auth/student-tma-subject-wise?<?= empty($queryString) ? '' : $queryString.'&' ?>subjectCode=<?= $record['subject_code'] ?>&regionalCode=<?= $record['RCCode'] ?>&studyCenterCode=<?= $record['AICode'] ?>"><?= $record['subject_code'] . "-" . $record['SubName']; ?></a></td>
                                            <td align="right"><?= $record['TotStudents']; ?></td>



                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>

                                    <tr>
                                        <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                        <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                        <td align="right" class="total-highlight"></td>
                                        <?php } ?>
                                        <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                        <td align="right" class="total-highlight"></td>
                                        <?php } ?>
                                        <td align="right" class="total-highlight"><?= $grandTotal['TotStudents'] ?></td>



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
            </div> 
        </div>
    </div>
</div>

<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>