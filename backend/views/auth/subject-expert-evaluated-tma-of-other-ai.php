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

$this->title = 'Subject Expert Evaluated TMA of Other AI';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);
$subject = \common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]);
$academicList = ['2021' => 2021, '2022' => 2022];
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);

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
                        <form action="/auth/subject-expert-evaluated-tma-of-other-ai" method="get" id="subject-wise-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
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
                                            <select name="blockCode" class="form-control chzn-select">
                                                <option value="">Block</option>
                                                <?php foreach ($blockCodeList as $key => $val): ?>
                                                    <option value="<?= $key ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                        <div class="form-group">
                                            <select name="subjectCode" class="form-control chzn-select">
                                                <option value="">Subjects</option>
                                                <?php foreach ($subject as $code => $subjectName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>><?= $subjectName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                
                                <?php
                                    $route = ['/auth/subject-expert-evaluated-tma-of-other-ai'];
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
                                    <th>ACADEMIC YEAR</th>
                                    <th>BLOCK CODE</th>
                                    <th>STUDENT NAME - ENROLLMENT NO</th>
                                    <th>STUDENT RC</th>
                                    <th>STUDENT AI</th>
                                    <th>STUDENT TMA SUBJECT</th>
                                    <th>EVALUATED BY WHICH SUBJECT EXPERT</th>
                                    <th>SUBJECT EXPERT RC</th>
                                    <th>SUBJECT EXPERT AI</th>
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
                                        <td><?= $record['academicYear']; ?></td>
                                        <td><?= $record['blockCode']; ?></td>
                                        <td><?= $record['student_name'].' - '.$record['Enrolment']; ?></td>
                                        <td><?= $record['StudentRCName']; ?></td>
                                        <td><?= $record['StudentAIName']; ?></td>
                                        <td><?= $record['subjectName']; ?></td>
                                        <td><?= $record['subject_expert_name']; ?></td>
                                        <td><?= $record['subject_expert_regional_code']; ?></td>
                                        <td><?= $record['subject_expert_ai_code'].'-'.$record['subject_expert_ai_name']; ?></td>
                                    </tr>
                                    <?php endforeach;
                                ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                            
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