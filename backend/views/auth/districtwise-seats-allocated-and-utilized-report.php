<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;

$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$this->title = 'District Wise Seats Allocated And Utilized Report';

$academicList = ['2022'=>2022,'2021' => 2021,'2020'=>2020];

$rcList = \common\models\Regional::getRegionalCenterDropdown();

$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);

$this->registerJs("RegionalController.summary();");
?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                    <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                    <div class="filters-wrapper  adm-u-pad7_10">
                        <form action="<?= \yii\helpers\Url::toRoute(['/auth/districtwise-seats-allocated-and-utilized-report']) ?>" method="get" id="">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                                    <?php if (!Yii::$app->user->id || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) { ?>
                                        <div class="form-grider design1">
                                            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                                                <div class="form-group">
                                                    <select name="regionalCenterCode" class="chzn-select regionalCenter1">
                                                        <option value="" >Select Regional Centre</option>
                                                        <?php foreach ($rcList as $code => $rcName): ?>
                                                            <option value="<?= $code ?>" <?= (isset($queryParams['regionalCenterCode']) && $queryParams['regionalCenterCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                                        <?php endforeach; ?>
                                                    </select>                
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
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
                                                <select name="blockCode" class="form-control chzn-select">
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
                                        <select name="studyCenterState" class="chzn-select state">
                                            <option value="">Select State</option>
                                            <?php foreach (\common\models\location\State::getStateDropdown() as $code => $name): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterState']) && $queryParams['studyCenterState'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                            <?php endforeach; ?>

                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                                    <div class="form-group">
                                        <select name="studyCenterDistrict" class="chzn-select district" >
                                            <option value="">Select District</option>
                                            <?php foreach (\common\models\location\District::getDistrictDropdown() as $code => $name): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['studyCenterDistrict']) && $queryParams['studyCenterDistrict'] == $code) ? 'selected' : '' ?>><?= $name ?></option>
                                            <?php endforeach; ?>

                                        </select>                
                                    </div>
                                </div>
                            </div>
                                    <?php
                                        $route = ['/auth/districtwise-seats-allocated-and-utilized-report'];
                                    ?> 
                                    <div class="filters-wrapper__action">
                                        <div class="adm-c-button cml-10">    
                                            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a></li>
                                        </div>
                                    </div>
                                    
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table-customized table-bordered table table-striped">
                                <thead>
                                    <tr>
                                        <th>SR NO.</th>
                                        <th>REGIONAL CENTRE</th>
                                        <th>ACADEMIC YEAR</th>
                                        <th>STREAM CODE</th> 
                                        <th>BLOCK CODE</th>
                                        <th>STATE NAME</th>
                                        <th>DISTRICT NAME</th>
                                        <th>TOTAL AI</th>
                                        <th>SEATS AVAILABLE</th>
                                        <th>SECONDARY STUDENTS</th>
                                        <th>SENIOR SECONDARY STUDENTS</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>

                                  <?php
                                if (!empty($records)):
                                     $i=1;
                                echo "<pre>";        
                                //print_r($records);exit;
                                    foreach ($records as $key => $record):
                                        
                                        ?>
                                        <tr>
                                            <td align="right"><?= $i++; ?></td>
                                             <td><a target="_blank" style="color:#0000FF" href="/auth/aiwise-seats-allocated-and-utilized-report?<?= empty($queryString) ? '' : $queryString ?>"><?= $record['region']; ?></a></td>
                                             <td><?= $record['academic_year_code']; ?></td>
                                             <?php
                                              //$block = \common\models\Block::getNameByCode($record['block_code']);
                                              
                                            ?>
                                            <?php //echo "Stream" . $record['stream_code']  .$block;  ?>
                                             <td><?= $record['stream_code']; ?></td>
                                              
                                            <td><?= $record['block_code']; ?></td>  
                                            <td><?= $record['StateName']; ?></td>   
                                             <td><?= $record['DistName']; ?></td>
                                             <td><?= $record['TotAI']; ?></td>
                                            <td><?= $record['seats_available']; ?></td>
                                            <td><?= $record['sec_students']; ?></td>
                                            <td><?= $record['sr_sec_students']; ?></td>
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                        </div>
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
<script type="text/javascript">
var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>