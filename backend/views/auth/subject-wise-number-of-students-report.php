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

$this->title = 'Subject Wise Number Of Student Report';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$isVocDropdown = \common\models\Subject::getIsVocationalDropdown();
$isPracticalDropdown = \common\models\Subject::getIsPracticalDropdown();
$blockDropdown = common\models\Block::getBlockStreamDropdown(['streamName' => TRUE]);
$stream = \common\models\Stream::getStreamDropdown();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$subject = \common\models\Subject::getSubjectDropdown();
$course = \common\models\Course::getCourseDropdown();

if(!empty($regionalCenterCode)){
    $regionalCenterDropdown = [
        'regionalCode' => $regionalCenterCode
    ];
}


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
                        <?php
                            $route = ['/auth/subject-wise-number-of-students-report'];
                        ?> 
                        <form action="<?= \yii\helpers\Url::toRoute($route) ?>" method="get" id="student-and-subject-expert-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                                   
                                <?php if (Yii::$app->user->hasAdminRole()) { ?>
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

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="academicYearCode" class="form-control chzn-select regionalCenter">
                                                <option value="">Academic Year</option>
                                                <?php foreach ($academicList as $year => $text): ?>
                                                    <option value="<?= $year ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="streamCode" class="form-control chzn-select regionalCenter">
                                                <option value="">Stream</option>
                                                </?php foreach ($stream as $code => $streamName): ?>
                                                    <option value="</?= $code ?>" </?= (isset($queryParams['streamCode']) && $queryParams['streamCode'] == $code) ? 'selected' : '' ?>></?= $streamName ?></option>
                                                </?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div> -->

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="blockCode" class="form-control chzn-select regionalCenter">
                                                <option value="">Block</option>
                                                <?php foreach ($blockDropdown as $code => $blockName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == $code) ? 'selected' : '' ?>><?= $blockName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="isVocational" class="form-control chzn-select regionalCenter">
                                                <option value="">Is Vocational</option>
                                                <?php foreach ($isVocDropdown as $code => $voc): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['isVocational']) && $queryParams['isVocational'] === ((string)$code)) ? 'selected' : '' ?>><?= $voc ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="isPractical" class="form-control chzn-select regionalCenter">
                                                <option value="">Is Practical</option>
                                                <?php foreach ($isPracticalDropdown as $code => $practical): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['isPractical']) && $queryParams['isPractical'] === ((string)$code)) ? 'selected' : '' ?>><?= $practical ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="courseCode" class="form-control chzn-select regionalCenter">
                                                <option value="">Course</option>
                                                <?php foreach ($course as $code => $courseName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['courseCode']) && $queryParams['courseCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$courseName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                                        <div class="form-group">
                                            <select name="subjectCode" class="form-control chzn-select regionalCenter">
                                                <option value="">Subject</option>
                                                <?php foreach ($subject as $code => $subjectName): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>><?= $subjectName ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>

                                <div class="filters-wrapper__action">
                                    <div class="adm-c-button cml-10">
                                        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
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
                                    <th>ACADEMIC YEAR CODE</th>
                                    <th>STREAM</th>
                                    <th>BLOCK</th>
                                    <th>SUBJECT CODE/NAME</th>
                                    <th>IS PRACTICAL</th>
                                    <th>IS VOCATIONAL</th>
                                    <th>TOTAL STUDENTS</th>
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
                                            <td><?= $record['academicYearCode']; ?></td>
                                            <td><?= $record['streamName']; ?></td>
                                            <td><?= $record['blockName']; ?></td>
                                            <td><?= $record['SubCode'].'-'.$record['SubName']; ?></td>
                                            <td><?= $record['IsPractical']; ?></td>
                                            <td><?= $record['IsVocational']; ?></td>
                                            <td><?= $record['totstu']; ?></td>
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>


                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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