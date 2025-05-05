<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;
use \common\models\StudyCenter;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'List Of Learners Registered for OBE Exam';

$studyCenterDropdownParams = [];
if(!empty($params['regionalCode'])){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $params['regionalCode'],
        'studyCenterCategory' => StudyCenter::CATEGORY_OBE
    ];
}

$academicList = ['2024'=>2024,'2023'=>2023];
$rcList = \common\models\Regional::getRegionalCenterDropdown();
$courseCodeList = \common\models\Course::getObeCourseDropdown();
$studyCenterList = StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
array_unshift($queryParams,'/auth/export-learners-report-for-obe-exam');

$this->registerJs('CommonStudentController.listing();');

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="adm-c-alert__customized">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
            </div>
            <div class="body-content__wrapper">
                    
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/learners-report-for-obe-exam']) ?>" method="get" id="student-and-subject-expert-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                        <div class="form-grider design1">
                                            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                                <div class="form-group">
                                                    <select name="regionalCode" class="chzn-select js-regionalCenter">
                                                        <option value="" >Select Regional Centre</option>
                                                        <?php foreach ($rcList as $code => $rcName): ?>
                                                            <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                        <?php endforeach; ?>
                                                    </select>                
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole() || Yii::$app->user->hasDevRole()) { ?>
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                            <div class="form-group">
                                                <select name="studyCenterId" class="form-control chzn-select js-dropdownStudyCenterObe">
                                                    <option value="">Study Centre</option>
                                                    <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                        <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterId']) && $queryParams['studyCenterId'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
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
                                                        <option value="<?= $year ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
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
                                                    <?php foreach ($courseCodeList as $key => $val): ?>
                                                        <option value="<?= $key ?>" <?= (isset($queryParams['courseCode']) && $queryParams['courseCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                    <?php endforeach; ?>
                                                </select>                
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-grider design1">
                                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                                   
                                            <div class="form-group">
                                            <input type="text" value="<?=!empty($queryParams['enrolmentNo']) ? $queryParams['enrolmentNo']:''?>" name="enrolmentNo" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Enrollment No">
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        $route = ['/auth/learners-report-for-obe-exam'];
                                    ?> 
                                    <div class="filters-wrapper__action">
                                        <div class="adm-c-button cml-10">    
                                            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                            <a href="<?= \yii\helpers\Url::to($queryParams) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Export CSV</a></li>
                                        </div>
                                    </div>
                                    
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>REGIONAL CENTRE</th>
                                        <th>AI CODE-NAME</th>
                                        <th>ACADEMIC YEAR</th>
                                        <th>COURSE</th>
                                        <th>ENROLLMENT NO</th>                                       
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    if (!empty($records)):
                                        $count = $srNo;
                                        
                                        foreach ($records as $key => $record):
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['rcCode']. "-" . $record['regionalName']; ?></td>
                                        <td><?= $record['aiCode']. "-" . $record['aiName']; ?></td>
                                        <td><?= $record['academic_year_code']; ?></td>
                                        <td><?= $record['courseName']; ?></td>
                                        <td><?= $record['enrollNo']; ?></td>
                                    </tr>
                                    
                                    <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="10" align="center" class="total-highlight"><strong>No Record Found! / Please Select Academic Year</strong></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                        </div>
                        <?php if(!empty($records)): ?>
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                                <div class="summary-actions">
                                    <?= LinkPager::widget(['pagination' => $pages, 'linkContainerOptions' => ['class' => 'page-item'], 'linkOptions' => ['class' => 'page-link'], 'prevPageLabel' => 'Previous', 'nextPageLabel' => 'Next']) ?>
                                </div>
                            </div> 
                        <?php endif; ?>
                    </div>
            </div>
        </div> 
    </div>
</div>
<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>