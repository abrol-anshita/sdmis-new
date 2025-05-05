<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\widgets\LinkPager;
$queryParams = $params;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);
$stream = \common\models\Stream::getStreamDropdown();
$applicationType = \common\models\StudentActivity::getApplicationTypeDropDown();

$this->registerJs('AcademicYearController.createUpdate();');
?>

<!doctype html>
<html lang="<?= Yii::$app->language ?>">
    
    <div class="adm-c-mainContainer">
        <div class="row">
            <div class="col-12">
                <div class="body-content__wrapper">
                    <h1 class="main-title">User Activity Report (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['auth/user-activity-report']) ?>" method="get" id="user-activity-report">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
                                
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                        <div class="form-group">
                                            <select name="academicYearCode" class="chzn-select">
                                                <option value="">Select Academic Year</option>
                                                <?php foreach ($academicList as $year => $text): ?>
                                                    <option value="<?= $year ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group ">

                                            <select name="streamCode" class="chzn-select">
                                                <option value="">Select Stream</option>
                                                <?php foreach ($stream as $code => $text): ?>
                                                    <option value="<?= $code ?>" <?= (isset($queryParams['streamCode']) && $queryParams['streamCode'] == $code) ? 'selected' : '' ?>><?= $text ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            
                                        </div>            
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                        <div class="form-group">
                                            <select name="blockCode" class="form-control chzn-select">
                                                <option value="">Select Block</option>
                                                <?php foreach ($blockCodeList as $key => $val): ?>
                                                    <option value="<?= $key ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group ">

                                            <select class="chzn-select" name="regionalCode">
                                            <option value="">Select Regional</option>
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
                                            <input type="text" value="<?=!empty($queryParams['username']) ? $queryParams['username']:''?>" name="username" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Username">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group">
                                            <input type="text" value="<?=!empty($queryParams['studentActivityCreatedOnFromDate']) ? $queryParams['studentActivityCreatedOnFromDate']:''?>" name="studentActivityCreatedOnFromDate" class="cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date" placeholder="From Date">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                        <div class="form-group">
                                            <input type="text" value="<?=!empty($queryParams['studentActivityCreatedOnToDate']) ? $queryParams['studentActivityCreatedOnToDate']:''?>" name="studentActivityCreatedOnToDate" class="cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date" placeholder="To Date">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-grider design1">
                                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                        <div class="form-group">
                                            <select name="applicationType" class="form-control chzn-select">
                                                <option value="">Select Application Type</option>
                                                <?php foreach ($applicationType as $key => $val): ?>
                                                    <option value="<?= $key ?>" <?= (isset($queryParams['applicationType']) && $queryParams['applicationType'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                                <?php endforeach; ?>
                                            </select>                
                                        </div>
                                    </div>
                                </div>
                                <div class="filters-wrapper__action">
                                    <div class="adm-c-button cml-10">
                                        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                        <a href="<?= \yii\helpers\Url::toRoute(['auth/user-activity-report']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table-customized table-bordered table table-striped">
                            <thead>
                                <tr>
                                    <th>SR NO.</th>
                                    <th>USERNAME</th>
                                    <th>ACADEMIC YEAR</th>
                                    <th>STREAM</th>
                                    <th>BLOCK</th>
                                    <th>APPLICATION TYPE</th>
                                    <th>DATE OF ACTIVITY</th>
                                    <th>IP ADDRESS</th>
                                    <th>TOTAL REFERANCE NO. PROCESSED</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php 
                                    if(!empty($records)):
                                    $count = $srNo;
                                    foreach ($records as $key => $record):
                                ?>
                                <tr>
                                    <td align="right"><?= $count++; ?></td>
                                    <td><a target="_blank" style="color:#0000FF" href="/auth/drill-down-user-activity-report?<?= empty($queryString) ? '' : $queryString.'&' ?>dateofActivity=<?= $record['DateofActivity'] ?>&userName=<?= $record['username'] ?>&applicationType=<?= $record['application_type'] ?>"><?= $record['username']; ?></a></td>
                                    <td><?= $record['academic_year_code']; ?></td>
                                    <td><?= $record['streamName']; ?></td>
                                    <td><?= $record['blockName']; ?></td>
                                    <td><?= $record['application_type']; ?></td>
                                    <td><?= $record['DateofActivity']; ?></td>
                                    <td><?= $record['ip_address']; ?></td>
                                    <td align="right"><?= $record['TotRecProcessed']; ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="10" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <?php if(!empty($records)): ?>
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                                <div class="grid__results-summary"></div>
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
</html>
