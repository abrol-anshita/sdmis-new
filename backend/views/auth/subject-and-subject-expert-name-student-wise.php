<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);

$subject = \common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]);

$this->title = 'Subject And Subject Expert Name Report Student Wise';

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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']) ?>" method="get" id="subject-wise-report">
                                            
                                            <ul>
                                                <div class="col-md-3 col-sm-3 col-xs-3">
                                                    <li>
                                                        <div class="form-group">
                                                        <input type="text" value="<?=!empty($queryParam['enrollmentNumber']) ? $queryParam['enrollmentNumber']:''?>" name="enrollmentNumber" placeholder="Enrollment Number">
                                                        </div>
                                                    </li>
                                                    
                                                </div>
                                                <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                    <li>
                                                        <div class="form-group">
                                                            <select name="regionalCode" class="form-control chzn-select regionalCenter">
                                                                <option value="">All Regional</option>
                                                                <?php foreach ($rcList as $code => $rcName): ?>
                                                                    <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                                <?php endforeach; ?>
                                                            </select>                
                                                        </div>
                                                    </li>
                                                </div>
                                                <?php } ?>
                                                <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                <div class="col-md-3 col-sm-3 col-xs-3">
                                                
                                                    <li>
                                                        <div class="form-group">
                                                            <select name="studyCenterCode" class="form-control chzn-select dropdownStudyCenter">
                                                                <option value="">Study Center</option>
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
                                                                <option value="">Subject Name</option>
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
                                                        <input type="text" value="<?=!empty($queryParam['SubjectExpertName']) ? $queryParam['SubjectExpertName']:''?>" name="SubjectExpertName" placeholder="Subject Expert Name">
                                                        </div>
                                                    </li>
                                                    
                                                </div>
                                                
                                                <div class="col-md-2 col-sm-2 col-xs-2">
                                                    <?php
                                                        $route = ['/auth/subject-and-subject-expert-name-report-student-wise'];
                                                        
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
                                                    <th>ENROLLMENT NUMBER</th>
                                                    <th>SUBJECT CODE/NAME</th>
                                                    <th>AI CODE/NAME</th>
                                                    <th>SUBJECT EXPERT NAME</th>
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
                                                            <td><?= $record['EnrollNo']; ?></td>
                                                            <td><?= $record['SubjectCode']. "-" . $record['SubjectName']; ?></td>
                                                            <td><?= $record['AICode']. "-" . $record['AIName']; ?></td>
                                                            <td><?= $record['SubExpertName']; ?></td>
                                                            
                                                            
                                                        </tr>
                                                        <?php endforeach;
                                                    ?>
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