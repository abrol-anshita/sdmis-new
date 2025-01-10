<?php
$queryParams = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParams as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'DynamicReportSearchForm',
    'action' => \yii\helpers\Url::toRoute(['auth/dynamic-report']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper adm-u-pad7_10"  style='display:block;'>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                
                    <select class="chzn-select" name="repcat" >
                        <option> Select Report Category</option>
                    <?php 
                    $category = \common\models\DynamicReports::getCategoryDropdown();
                    foreach( $category as $id => $repcat):
                    ?>
                        <option value="<?=$id?>" <?= (isset($queryParams['repcat']) && $queryParams['repcat'] == $id) ? 'selected' : '' ?>><?=$repcat?></option>
                    <?php endforeach;?>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                
                    <select class="chzn-select" name="repsubcat" >
                        <option> Select Report Sub-Category</option>
                    <?php 
                    $subCat = \common\models\DynamicReports::getSubCategoryDropdown();
                    foreach( $subCat as $id => $name):
                    ?>
                        <option value="<?=$id?>"<?= (isset($queryParams['repsubcat']) && $queryParams['repsubcat'] == $id) ? 'selected' : '' ?>><?=$name?></option>
                    <?php endforeach;?>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                
                    <select class="chzn-select" name="repid" >
                        <option> Select Report Id</option>
                    <?php 
                    $reportId = \common\models\DynamicReports::getReportIdDropdown();
                    foreach( $reportId as $id => $name):
                    ?>
                        <option value="<?=$id?>"<?= (isset($queryParams['repid']) && $queryParams['repid'] == $id) ? 'selected' : '' ?>><?=$name?></option>
                    <?php endforeach;?>
                    </select>
                </div>
            </div>
        </div>
            <div class="filters-wrapper__action">
                <div class="adm-c-button cml-10">
                    <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                    
                </div>
            </div>
    </div>        
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>