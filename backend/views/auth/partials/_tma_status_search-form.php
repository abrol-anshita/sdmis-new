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
    <ul>
        <li>
            <div class="form-group">
                <select name="academicYearCode" class="form-control">
                    <option value="">Academic Year</option>
                    <?php foreach ($academicYear as $code => $academicYearName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $code) ? 'selected' : '' ?>><?= $academicYearName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </li>
        <li>
            <div class="form-group">
                <select name="regionalCode" class="form-control">
                    <option value="">All Regional</option>
                    <?php foreach ($rcList as $code => $rcName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['regionalCode']) && $queryParams['regionalCode'] == $code) ? 'selected' : '' ?>><?= $code.'-'.$rcName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </li>
        <li>
            <div class="form-group">
                <select name="inTmaReceived" class="form-control">
                    <option value="">Tma Received List</option>
                    <?php foreach ($tmaReceivedList as $code => $tmaReceivedListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['inTmaReceived']) && $queryParams['inTmaReceived'] == $code) ? 'selected' : '' ?>><?= $tmaReceivedListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </li>
        
        <li>
            <div class="form-group">
                <select name="isTmaEvaluated" class="form-control">
                    <option value="">Tma Evaluation List</option>
                    <?php foreach ($tmaEvaluationList as $code => $tmaEvaluationListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['isTmaEvaluated']) && $queryParams['isTmaEvaluated'] == $code) ? 'selected' : '' ?>><?= $tmaEvaluationListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </li>

        <li>
            <div class="form-group">
                <select name="isTmaAllocated" class="form-control">
                    <option value="">Tma Allocated List</option>
                    <?php foreach ($tmaAllocatedList as $code => $tmaAllocatedListName): ?>
                        <option value="<?= $code ?>" <?= (isset($queryParams['isTmaAllocated']) && $queryParams['isTmaAllocated'] == $code) ? 'selected' : '' ?>><?= $tmaAllocatedListName ?></option>
                    <?php endforeach; ?>
                </select>                
            </div>
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', ['auth/tma-status-report'], ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
        </li>
        <li class="action-button">
            
        </li>
    </ul>
<?php \yii\bootstrap\ActiveForm::end(); ?>