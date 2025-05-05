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

$this->title = 'Merged/Mapped PCP Centre Report';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

$course = \common\models\Course::getCourseDropdown();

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
                            <form action="<?= \yii\helpers\Url::toRoute(['/auth/merged-pcp-centre-report']) ?>" method="get" id="subject-wise-report">
                                <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">   
                                    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                            <div class="form-group">
                                                <select name="studyCenterCode" class="form-control chzn-select dropdownStudyCenter">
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
                                                <select name="courseCode" class="form-control chzn-select">
                                                    <option value="">Course</option>
                                                    <?php foreach ($course as $code => $courseName): ?>
                                                        <option value="<?= $code ?>" <?= (isset($queryParams['courseCode']) && $queryParams['courseCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$courseName ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        $route = ['/auth/merged-pcp-centre-report'];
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
                        <div class="table-responsive scrolling" style="width: 99%;">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
                                                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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
                                            <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) { ?>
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