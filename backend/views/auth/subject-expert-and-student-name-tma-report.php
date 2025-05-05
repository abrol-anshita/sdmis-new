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

$this->title = 'Subject Expert And Student Name Tma Report';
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
$status = \common\models\StudentSubject::getTmaEvaluationStatus();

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
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']) ?>" method="get" id="subject-wise-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                            <div class="form-group">
                                                <select name="regionalCode" class="form-control chzn-select regionalCenter">
                                                    <option value="">All Regional</option>
                                                    <?php foreach ($rcList as $code => $rcName): ?>
                                                        <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group">
                                            <select name="studyCenterCode" class="form-control chzn-select dropdownStudyCenter">
                                                <option value="">Study Center</option>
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
                                            <select name="subjectCode" class="form-control chzn-select">
                                                <option value="">Subject Name</option>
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
                                            <select name="tmaMediumCode" class="form-control chzn-select">
                                                <option value="">Medium Name</option>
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
                                            <select name="tmaEvaluationStatus" class="form-control chzn-select">
                                                <option value="">Evaluation Status</option>
                                                <?php foreach ($status as $code => $statusName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['tmaEvaluationStatus']) && in_array($queryParams['tmaEvaluationStatus'], ['0','1']) && $queryParams['tmaEvaluationStatus'] == $code) ? 'selected' : '' ?>><?= $statusName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                <?php
                                    $route = ['/auth/subject-expert-and-student-name-tma-report'];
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
                                    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                        <th>REGIONAL CENTRE</th>
                                    <?php } ?>

                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                        <th>AI NAME</th>
                                    <?php } ?>

                                    <th>SUBJECT EXPERT ID/NAME</th>
                                    <th>STUDENT NAME</th>
                                    <th>SUBJECTS NAME</th>
                                    <th>SUBJECTS MEDIUM NAME</th>
                                    <th>EVALUATION STATUS</th>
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
                                            <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                            <td><?= $record['RCName']; ?></td>
                                            <?php } ?>
                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                            <td><?= $record['AIName']; ?></td>
                                            <?php } ?>
                                            <td><?= $record['SubjectExpertName']; ?></td>
                                            <td><?= $record['StudentName']; ?></td>
                                            <td><?= $record['SubName']; ?></td>
                                            <td><?= $record['MedName']; ?></td>
                                            <td><?= $record['EvaluationStatus']; ?></td>
                                        </tr>
                                        <?php endforeach;
                                    ?>


                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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