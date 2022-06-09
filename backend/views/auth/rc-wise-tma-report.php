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

//$academicList = common\models\AcademicYear::getAcademicYears();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => Stream::STREAM_1CODE]);
$academicList = ['2021' => 2021];
$this->title = "Regional Centre Wise Tma Status";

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
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/rc-wise-tma-report']) ?>" method="get" id="rc-wise-report">
                        
                        <ul>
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
<!--                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['regionalDistrictName']) ? $queryParam['regionalDistrictName']:''?>" name="regionalDistrictName" placeholder="District">
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                <input type="text" value="<?=!empty($queryParam['regionalStateName']) ? $queryParam['regionalStateName']:''?>" name="regionalStateName" placeholder="State">
                                </div>
                            </li>-->
                            
                            <?php
                                $route = ['auth/rc-wise-tma-report'];
                                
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
                                <th>REGIONAL CENTRE</th>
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
                                        <td><a target="_blank" style="color:#0000FF" href="/auth/sc-wise-tma-report?<?= empty($queryString) ? '' : $queryString.'&' ?>regionalCode=<?= $record['regional_code'] ?>"><?= $record['regional_code']. "-" . $record['RCName']; ?></a></td>
                                        <td align="right"><?= $record['TotStudents']; ?></td>
                                        <td align="right"><?= $record['TotSubjects']; ?></td>
                                        
                                        
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                
                                <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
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