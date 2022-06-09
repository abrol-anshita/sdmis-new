<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\Student;

$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

// $academicList = common\models\AcademicYear::getAcademicYears();
$academicList = ['2021' => 2021];
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => Stream::STREAM_1CODE]);
$regionalCentre = \common\models\Regional::getRegionalCenterDropdown();
$this->title = "Study Centre Wise Tma Data Status";

$this->registerJs("$(document).ready(function () {
    // $('select').on('change', '', function (e) {
    //     $('#rc-wise-report').submit();
    // });
})");
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                <div class="filters">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/sc-wise-tma-report']) ?>" method="get" id="rc-wise-report">
                        <input type="hidden" value="<?=!empty($queryParam['regionalCode']) ? $queryParam['regionalCode']:''?>" name="regionalCode">
                        
                        <ul>
                            <!-- <li>
                                <div class="form-group">
                                    <select name="regionalCode" class="form-control" required="required">
                                        <option value="">Please Select</option>
                                        </?php foreach ($regionalCentre as $key => $value): ?>
                                            <option value="</?= $key ?>" </?= (isset($queryParam['regionalCode']) && $queryParam['regionalCode'] == $key) ? 'selected' : '' ?>></?= $key.'-'.$value ?></option>
                                        </?php endforeach; ?>
                                    </select>                
                                </div>
                            </li> -->
                            <li>
                                <div class="form-group">
                                    <select name="academicYearCode" class="form-control">
                                        <option value="">Academic Year</option>
                                        <?php foreach ($academicList as $year => $text): ?>
                                            <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="blockCode" class="form-control">
                                        <option value="">Block</option>
                                        <?php foreach ($blockCodeList as $key => $val): ?>
                                            <option value="<?= $key ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['studyCenterCode']) ? $queryParam['studyCenterCode']:''?>" name="studyCenterCode" placeholder="Study Centre Code">
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['studyCenterName']) ? $queryParam['studyCenterName']:''?>" name="studyCenterName" placeholder="Study Centre Name">
                                </div>
                            </li>
                            
                            
                            
                            
                            
                        </ul>
                        <ul>
                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['districtName']) ? $queryParam['districtName']:''?>" name="districtName" placeholder="District">
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['stateName']) ? $queryParam['stateName']:''?>" name="stateName" placeholder="State">
                                </div>
                            </li>
                            <?php
                                $route = ['auth/sc-wise-tma-report'];
                                if(!empty($queryParam['regionalCode'])) {
                                    $route['regionalCode'] = $queryParam['regionalCode'];
                                }
                                
                            ?> 
                            <li class="action-btn"><input type="submit" value="Search" class="btn button" /></li>
                            <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn button blue">Reset</a></li>
                        </ul>
                    </form>  
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>STUDY CENTRE</th>
                                <th>DISTRICT</th>
                                <th>STATE</th>
                                <th>TOTAL STUDENTS</th>
                                <th>TOTAL SUBJECTS</th>
                                
                                
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($records as $key => $record):
                                    $grandTotal['TotStudents'] = (isset($grandTotal['TotStudents'])) ? $grandTotal['TotStudents'] + $record['TotStudents'] : $record['TotStudents'];
                                    $grandTotal['TotSubjects'] = (isset($grandTotal['TotSubjects'])) ? $grandTotal['TotSubjects'] + $record['TotSubjects'] : $record['TotSubjects'];
                                    
                                   
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><a target="_blank" style="color:#0000FF" href="/auth/student-wise-tma-report?<?= empty($queryString) ? '' : $queryString.'&' ?>studyCenterCode=<?= $record['AICode'] ?>"><?= $record['AICode']. "-" . $record['AIName']; ?></a></td>
                                        <td align="right"><?= $record['DistName']; ?></td>
                                        <td align="right"><?= $record['StateName']; ?></td>
                                        <td align="right"><?= $record['TotStudents']; ?></td>
                                        <td align="right"><?= $record['TotSubjects']; ?></td>
                                        
                                        
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                
                                <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td align="right" class="total-highlight"></td>
                                    <td align="right" class="total-highlight"></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['TotStudents'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['TotSubjects'] ?></td>
                                    
                                    
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>