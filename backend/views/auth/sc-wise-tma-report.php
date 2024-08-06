<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\Student;
use yii\helpers\Url;

$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

// $academicList = common\models\AcademicYear::getAcademicYears();
$academicList = ['2021' => 2021, '2022' => 2022, '2023' => 2023];
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => Stream::STREAM_1CODE]);
$regionalCentre = \common\models\Regional::getRegionalCenterDropdown();
$this->title = "Study Centre Wise Tma Data Status";
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$this->registerJs("$(document).ready(function () {
    // $('select').on('change', '', function (e) {
    //     $('#rc-wise-report').submit();
    // });
})");
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
            
                    
                <div class="filters-wrapper  adm-u-pad7_10">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/sc-wise-tma-report']) ?>" method="get" id="rc-wise-report">
                        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">  
                            <input type="hidden" value="<?=!empty($queryParam['regionalCode']) ? $queryParam['regionalCode']:''?>" name="regionalCode">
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
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <select name="academicYearCode" class="chzn-select">
                                            <option value="">Academic Year</option>
                                            <?php foreach ($academicList as $year => $text): ?>
                                                <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="blockCode" class="chzn-select">
                                            <option value="">Block</option>
                                            <?php foreach ($blockCodeList as $key => $val): ?>
                                                <option value="<?= $key ?>" <?= (isset($queryParam['blockCode']) && $queryParam['blockCode'] == $key) ? 'selected' : '' ?>><?= $val ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['studyCenterCode']) ? $queryParam['studyCenterCode']:''?>" name="studyCenterCode" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Study Centre Code">
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">     
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['studyCenterName']) ? $queryParam['studyCenterName']:''?>" name="studyCenterName" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="Study Centre Name">
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">       
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['districtName']) ? $queryParam['districtName']:''?>" name="districtName" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="District">
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <input type="text" value="<?=!empty($queryParam['stateName']) ? $queryParam['stateName']:''?>" name="stateName" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" placeholder="State">
                                    </div>
                                </div>
                            </div>    
                            <?php
                                $route = ['auth/sc-wise-tma-report'];
                                if(!empty($queryParam['regionalCode'])) {
                                    $route['regionalCode'] = $queryParam['regionalCode'];
                                }
                            ?>
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">        
                                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>                                    
                                    <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>  
                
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
                                            <td><a target="_blank" rel="noopener noreferrer" style="color:#0000FF" href="/auth/student-wise-tma-report?<?= empty($queryString) ? '' : $queryString.'&' ?>studyCenterCode=<?= $record['AICode'] ?>"><?= $record['AICode']. "-" . $record['AIName']; ?></a></td>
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
</div>

<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>