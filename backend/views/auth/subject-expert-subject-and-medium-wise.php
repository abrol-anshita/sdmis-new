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
                                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']) ?>" method="get" id="subject-wise-report">
                                            
                                            <ul>
                                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <!-- <li>
                                                    <div class="form-group">
                                                    <input type="text" value="</?=!empty($queryParam['RCName']) ? $queryParam['RCName']:''?>" name="RCName" placeholder="RC Name">
                                                    </div>
                                                </li> -->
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
                                                        <select name="mediumCode" class="form-control chzn-select">
                                                            <option value="">Medium Name</option>
                                                            <?php foreach ($medium as $code => $mediumName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['mediumCode']) && $queryParams['mediumCode'] == $code) ? 'selected' : '' ?>><?= $mediumName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>

                                            <div class="col-md-3 col-sm-3 col-xs-3">
                                                <li>
                                                    <div class="form-group">
                                                        <select name="isActive" class="form-control chzn-select">
                                                            <option value="">AI Status</option>
                                                            <?php foreach ($status as $code => $statusName): ?>
                                                                <option value="<?= $code ?>" <?= (isset($queryParams['isActive']) && $queryParams['isActive'] == $code) ? 'selected' : '' ?>><?= $statusName ?></option>
                                                            <?php endforeach; ?>
                                                        </select>                
                                                    </div>
                                                </li>
                                            </div>
                                            
                                            <div class="col-md-2 col-sm-2 col-xs-2">
                                                <?php
                                                    $route = ['/auth/subject-expert-subject-and-medium-wise'];
                                                    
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
                                                    <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                        <th>REGIONAL CENTRE</th>
                                                    <?php } ?>

                                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                        <th>AI NAME</th>
                                                    <?php } ?>
                                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { ?>
                                                    <th>DISTRICT NAME</th>
                                                    <th>STATE NAME</th>
                                                    <?php } ?>
                                                    
                                                    <th>TOTAL SUBJECT EXPERTS</th>
                                                    <th>SUBJECTS NAME</th>
                                                    <th>SUBJECTS MEDIUM NAME</th>
                                                    <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { ?>
                                                    <th>AI STATUS</th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($records)):
                                                    $count = 1;
                                                    $grandTotal = [];
                                                    foreach ($records as $key => $record):
                                                        $grandTotal['TotSubExpert'] = (isset($grandTotal['TotSubExpert'])) ? $grandTotal['TotSubExpert'] + $record['TotSubExpert'] : $record['TotSubExpert'];
                                                        
                                                        ?>
                                                        <tr>
                                                            <td align="right"><?= $count++; ?></td>
                                                            <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                            <td><?= $record['RCName']; ?></td>
                                                            <?php } ?>
                                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                            <td><a target="_blank" style="color:#0000FF" href="/auth/subject-expert-name-report?<?= empty($queryString) ? '' : $queryString.'&' ?>studyCenterCode=<?= $record['AICode'] ?>"><?= $record['AIName']; ?></a></td>
                                                            <?php } ?>
                                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { ?>
                                                            <td><?= $record['DistName']; ?></td>
                                                            <td><?= $record['StateName']; ?></td>
                                                            <?php } ?>
                                                            <td align="right"><?= $record['TotSubExpert']; ?></td>
                                                            <td><?= $record['Subjects']; ?></td>
                                                            <td><?= $record['SubMedium']; ?></td>
                                                            <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { ?>
                                                            <td><?= $record['AIStatus']; ?></td>
                                                            <?php } ?>
                                                        </tr>
                                                        <?php endforeach;
                                                    ?>
                                                    
                                                    <tr>
                                                        
                                                        <td align="right" class="total-highlight"></td>
                                                        <?php if (Yii::$app->user->hasAdminRole()) { ?>
                                                        <td align="right" class="total-highlight"></td>
                                                        <?php } ?>
                                                        <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) { ?>
                                                        <td align="center" class="total-highlight">TOTAL</td>
                                                        <?php } ?>
                                                        <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) { ?>
                                                        <td colspan="2" align="center" class="total-highlight"></td>
                                                        <?php } ?>
                                                        <td align="right" class="total-highlight"><?= $grandTotal['TotSubExpert'] ?></td>
                                                        <td colspan="2" align="center" class="total-highlight"></td>
                                                    </tr>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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