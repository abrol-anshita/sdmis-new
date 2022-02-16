<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'Subject Expert Report';

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

$subject = \common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]);

$medium = \common\models\Medium::getStudyMediumDropdown();

$status = \common\models\StudyCenter::getStatusDropDown();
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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/subject-expert-name-report']) ?>" method="get" id="subject-wise-report">
                                            
                                            <!-- <ul>
                                            
                                            
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                        <select name="subjectCode" class="form-control">
                                                            <option value="">Subject Name</option>
                                                            </?php foreach ($subject as $code => $subjectName): ?>
                                                                <option value="</?= $code ?>" </?= (isset($queryParams['subjectCode']) && $queryParams['subjectCode'] == $code) ? 'selected' : '' ?>></?= $subjectName ?></option>
                                                            </?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                        <select name="mediumCode" class="form-control">
                                                            <option value="">Medium Name</option>
                                                            </?php foreach ($medium as $code => $mediumName): ?>
                                                                <option value="</?= $code ?>" </?= (isset($queryParams['mediumCode']) && $queryParams['mediumCode'] == $code) ? 'selected' : '' ?>></?= $mediumName ?></option>
                                                            </?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>

                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                        <select name="isActive" class="form-control">
                                                            <option value="">AI Status</option>
                                                            </?php foreach ($status as $code => $statusName): ?>
                                                                <option value="</?= $code ?>" </?= (isset($queryParams['isActive']) && $queryParams['isActive'] == $code) ? 'selected' : '' ?>></?= $statusName ?></option>
                                                            </?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            
                                            <div class="col-md-2 col-sm-2 col-xs-2">
                                                </?php
                                                    $route = ['/auth/subject-expert-name-report'];
                                                    
                                                ?> 
                                                <li class="action-btn" style="float: right;"><input type="submit" value="Search" class="btn button" /></li>
                                            </div>
                                            <div class="col-md-1 col-sm-1 col-xs-1">
                                                <li class="action-btn"><a href="</?= \yii\helpers\Url::toRoute($route) ?>" class="btn button blue">Reset</a></li>
                                            </div>
                                            </ul> -->
                                        </form>
                                    </div>
                                    <div class="table-responsive scrolling" style="width: 99%;">
                                        <table class="table-customized table-bordered table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SR NO.</th>
                                                    <th>AI NAME</th>
                                                    <th>DISTRICT NAME</th>
                                                    <th>STATE NAME</th>
                                                    <th>SUBJECT EXPERT NAME</th>
                                                    <th>SUBJECTS NAME</th>
                                                    <th>SUBJECTS MEDIUM NAME</th>
                                                    <th>AI STATUS</th>
                                                    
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
                                                            <td><?= $record['AIName']; ?></td>
                                                            <td><?= $record['DistName']; ?></td>
                                                            <td><?= $record['StateName']; ?></td>
                                                            <td><?= $record['SubjectExpertName']; ?></td>
                                                            <td><?= $record['Subjects']; ?></td>
                                                            <td><?= $record['SubjectMediumName']; ?></td>
                                                            <td><?= $record['AIStatus']; ?></td>
                                                            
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