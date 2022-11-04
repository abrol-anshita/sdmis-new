<?php
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Permission;
use yii\widgets\LinkPager;
use common\models\Course;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";
foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

//print_r($queryString);exit;
$academicList = ['2020'=>2020,'2021' => 2021,'2022'=>2022];

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);

$studyCenterDropdownParams = [];
if(!empty($regionalCode)){
    $studyCenterDropdownParams = [
        'regionalCode' => $regionalCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams, true);

$this->title = "AI Wise Seats Allocated and Utilized";

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                    <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/aiwise-seats-allocated-and-utilized-report']) ?>" method="get">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                <div class="form-grider design1">
                                            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                                <div class="form-group">
                                                    <select name="regionalCode" class="chzn-select">
                                                        <option value="" >Select Regional Centre</option>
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
                                            <select name="studyCenterCode" class="form-control chzn-select">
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
                                    <div class="form-group ">

                                        <select class="chzn-select" name="course">
                                            <option value="">Select Course</option>
                                            <option value="<?= Course::SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                            <option value="<?= Course::SENIOR_SECONDARY ?>" <?= (isset($queryParams['course']) && $queryParams['course'] == Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                        
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <select name="regionalStateName" class="chzn-select ">
                                            <option value="">Select State</option>
                                            <?php foreach (\common\models\location\State::getStateDropdown() as $code => $name): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regionalStateName']) && $queryParams['regionalStateName'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                            <?php endforeach; ?>

                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <select name="regionalDistrictName" class="chzn-select " >
                                            <option value="">Select District</option>
                                            <?php foreach (\common\models\location\District::getDistrictDropdown() as $code => $name): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regionalDistrictName']) && $queryParams['regionalDistrictName'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                            <?php endforeach; ?>

                                        </select>                
                                    </div>
                                </div>
                            </div>
                                    <?php
                                        $route = ['/auth/aiwise-seats-allocated-and-utilized-report'];
                                    ?> 
                                    <div class="filters-wrapper__action">
                                        <div class="adm-c-button cml-10">    
                                            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                        </div>
                                    </div>
                                    
                            </div>
                        </form>
                
                <div class="table-responsive scrolling" style="width: 100%;">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                                <tr>
                                    
                                    <th>SR NO.</th>
                                     <th>STUDY CENTRE</th>
                                    <th>REGIONAL CENTRE</th>
                                    <th>ACADEMIC YEAR </th>
                                    
                                    <th>STREAM </th>
                                     <th>COURSE</th>
                                   
                                    <th>DISTRICT</th>
                                    <th>STATE</th>
                                    <th>PINCODE</th>
                                    <th>SEATS AVAILABLE</th>
                                    <th>TOTAL STUDENTS</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                if (!empty($records)):
                                     $i=$start;
                                    foreach ($records as $key => $record):
                                        
                                        ?>
                                        <tr>
                                            <td align="right"><?= ++$i; ?></td>
                                            <td><?= $record['code'].'-'.$record['AIName'] ; ?></td>
                                            <td><?= $record['regional_code']; ?></td>
                                            <td><?= $record['academic_year_code']; ?></td>
                                            <?php
                                              $block = \common\models\Block::getNameByCode($record['block_code']);
                                              
                                            ?>
                                             <td><?php echo "Stream" . $record['stream_code']  .$block;  ?></td>
                                           <td><?= $record['course']; ?></td>
                                            
                                            <td><?= $record['DistName']; ?></td>
                                            <td><?= $record['StateName']; ?></td>
                                            <td><?= $record['pincode']; ?></td>           
                                            <td><?= $record['seats_available']; ?></td>
                                            <td><?= $record['Totalstudents']; ?></td>
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>


                                <?php else: ?>
                                    <tr>
                                            <td colspan="11" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                        </tr>
                                    <?php endif; ?>
                                        
                                </tbody>
                                
                            </table>
                             <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15 cmt-15">
                            <div class="grid__results-summary">
                                
                            </div>
                            <div class="summary-actions">
                                 <?php 
//                                echo "<pre>";
//                                print_r($pages);exit;
                                ?>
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