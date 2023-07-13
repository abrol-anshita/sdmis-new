<?php
/* @var $this \yii\web\View */
/* @var $content string */

use common\models\OtherFee;
use yii\widgets\LinkPager;
$queryParams = Yii::$app->request->queryParams;
$this->title ="List of AIs with Renewal Fees due";

$queryParams = Yii::$app->request->queryParams;

$rcList = \common\models\Regional::getRegionalCenterDropdown();
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown([],true);

$stateList = common\models\location\State::getStateDropdown();
$districtList = common\models\location\District::getDistrictDropdown();

$this->registerJs('CommonStudentController.listing();');
$this->registerJs("RegionalController.summary();");
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?></h1>
                <div class="filters-wrapper  adm-u-pad7_10">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/non-functional']) ?>" method="get" id="pcp-batch-report">
                    <input type="hidden" value="1" name="type" />
                        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="regionalCenterCode" class="chzn-select regionalCenter">
                                            <option value="" >Select Regional Centre</option>
                                            <?php foreach ($rcList as $code => $rcName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['regionalCenterCode']) && $queryParams['regionalCenterCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="code" class="chzn-select dropdownStudyCenter">
                                            <option value="">Study Centre</option>
                                            <?php foreach ($studyCenterList as $code => $studyCenterName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['code']) && $queryParams['code'] == $code) ? 'selected' : '' ?>><?= $studyCenterName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>

                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="stateCode" class="chzn-select state">
                                            <option value="">State</option>
                                            <?php foreach ($stateList as $code => $stateName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['code']) && $queryParams['code'] == $code) ? 'selected' : '' ?>><?= $stateName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group">
                                        <select name="districtCode" class="chzn-select district">
                                            <option value="">District</option>
                                            <?php foreach ($districtList as $code => $districtName): ?>
                                                <option value="<?= $code ?>" <?= (isset($queryParams['code']) && $queryParams['code'] == $code) ? 'selected' : '' ?>><?= $districtName ?></option>
                                            <?php endforeach; ?>
                                        </select>                
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">    
                                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="table-responsive withFixHeight">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>AI Code</th>
                                <th>AI Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($nonFunctionalList)):
                                $count = 1;
                                foreach ($nonFunctionalList as $key => $record): 
                                    ?>
                                    <tr >
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['code'] ?></td>
                                        <td><?= $record['name']; ?></td>
                                        <td>
                                            <a data-code = <?= $record['code'] ?> href="<?= yii\helpers\Url::toRoute('/auth/non-functional-renewal') . "?code=" . $record['code'] ?>" class="button  button--small blue">Pay Now</a>
                                            
                                        </td>
                                    </tr>
                                    <?php  endforeach; endif;?>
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
<?php
$this->registerJs('$(document).ready(function () {
    $("select.regional-center").on("change", "", function (e) {
        $("#pcp-batch-report").submit();
    });
    
    //Fixing jQuery Click Events for the iPad
    var ua = navigator.userAgent,
    event = (ua.match(/iPad/i)) ? "touchstart" : "click";
    if ($(".table").length > 0) {
        $(".table .header").on(event, function() {
            $(this).find("span.fa").toggleClass("fa-minus", "fa-plus");
            $(this).toggleClass("active", "").nextUntil(".header").css("display", function(i, v) {
                return this.style.display === "table-row" ? "none" : "table-row";
            });
        });
    }
});');
?>