<?php
use common\models\StudentSubject;

$this->registerJs('CommonStudentController.createUpdate();');
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaStatusReportForm',
    'action' => \yii\helpers\Url::toRoute(['auth/tma-status-report']),
    'method' => 'GET',
]);
$rcList = \common\models\Regional::getRegionalCenterDropdown();
$tmaReceivedList = StudentSubject::getTmaReceivedStatus();
$tmaEvaluationList = StudentSubject::getIsTmaEvaluated();
$tmaAllocatedList = StudentSubject::getTmaAllocatedStatus();
$academicYear = common\models\AcademicYear::getAcademicYearsForFilter();
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">    
    <div class="form-grider design1">
        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <div class="form-group">
                <select name="academicYearCode" class="chzn-select">
                    <option value="">Academic Year</option>
                    <?php foreach ($academicYear as $code => $academicYearName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $code) ? 'selected' : '' ?>><?= $academicYearName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </div>
    </div>
    <div class="form-grider design1">
        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <div class="form-group">
                <select name="regionalCode" class="chzn-select">
                    <option value="">All Regional</option>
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
                <select name="inTmaReceived" class="chzn-select">
                    <option value="">Tma Received List</option>
                    <?php foreach ($tmaReceivedList as $code => $tmaReceivedListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['inTmaReceived']) && $queryParams['inTmaReceived'] == $code) ? 'selected' : '' ?>><?= $tmaReceivedListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </div>
    </div>
    <div class="form-grider design1">
        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
            <div class="form-group">
                <select name="isTmaEvaluated" class="chzn-select">
                    <option value="">Tma Evaluation List</option>
                    <?php foreach ($tmaEvaluationList as $code => $tmaEvaluationListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['isTmaEvaluated']) && $queryParams['isTmaEvaluated'] == $code) ? 'selected' : '' ?>><?= $tmaEvaluationListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </div>
    </div>
    <div class="form-grider design1">
        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
            <div class="form-group">
                <select name="isTmaAllocated" class="chzn-select">
                    <option value="">Tma Allocated List</option>
                    <?php foreach ($tmaAllocatedList as $code => $tmaAllocatedListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['isTmaAllocated']) && $queryParams['isTmaAllocated'] == $code) ? 'selected' : '' ?>><?= $tmaAllocatedListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </div>
    </div>
    <div class="filters-wrapper__action">
        <div class="adm-c-button cml-10">   
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', ['auth/tma-status-report'], ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 resetForm', 'style'=>'color: #fff', 'type' => 'reset']) ?>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>