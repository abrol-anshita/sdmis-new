<?php
/* @var $this \yii\web\View */
/* @var $content string */

use common\models\Block;
$queryParams = Yii::$app->request->queryParams;
$rcList = \common\models\Regional::getRegionalCenterDropdown();
$academicList = common\models\AcademicYear::getAcademicYearDropdown();

$scList = [];
if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
    $scList = common\models\StudyCenter::getStudyCenterDropdown(['regionalCenterCode' => $queryParams['regionalCenterCode'], 'joinWithPcpBatch' => 'innerJoin', 'joinWithPcpBatchStudent' => 'innerJoin', 'joinWithPcpCalender' => 'innerJoin']);
}
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title">PCP DETAILS 2018-19(STREM-1,BLOCK-1)</h1>
                <div class="filters">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/pcp-batch']) ?>" method="get" id="pcp-batch-report">
                        <ul>
                            <li>
                                <div class="form-group">
                                    <select name="academicYearCode" class="form-control">
                                        <?php foreach ($academicList as $year => $text): ?>
                                            <option value="<?= $year ?>" <?= (isset($queryParams['academicYearCode']) && $queryParams['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="regionalCenterCode" class="form-control">
                                        <option value="">All Regional</option>
                                        <?php foreach ($rcList as $code => $rcName): ?>
                                            <option value="<?= $code ?>" <?= (isset($queryParams['regionalCenterCode']) && $queryParams['regionalCenterCode'] == $code) ? 'selected' : '' ?>><?= $code . '-' . $rcName ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="studyCenterId" class="form-control">
                                        <option value="">All Study Center</option>
                                        <?php foreach ($scList as $id => $scName): ?>
                                            <option value="<?= $id ?>" <?= (isset($queryParams['studyCenterId']) && $queryParams['studyCenterId'] == $id) ? 'selected' : '' ?>><?= $scName ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="blockCode" class="form-control">
                                        <option value="">All Stream</option>
                                        <option value="<?= Block::STREAM_1BLOCK_1_CODE ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == Block::STREAM_1BLOCK_1_CODE) ? 'selected' : '' ?>>Stream 1 Block 1</option>
                                        <option value="<?= Block::STREAM_1BLOCK_2_CODE ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == Block::STREAM_1BLOCK_2_CODE) ? 'selected' : '' ?>>Stream 1 Block 2</option>
                                    </select>                
                                </div>
                            </li>
                            <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/study-center-wise-report']) ?>" class="btn button blue">Reset</a></li>
                            <li><p><?= date('d-M-Y H:i:s') ?></p></li>
                        </ul>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>COURSE</th>
                                <th>SUBJECT</th>
                                <th>BATCH ID</th>
                                <th>DATE</th>
                                <th>TIME</th>
                                <th>LAST UPDATE</th>
                                <th>TUTOR NAME</th>
                                <th>TOTAL STUDENT</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($records as $key => $record):
                                    $grandTotal['Totalstudents'] = (isset($grandTotal['Totalstudents'])) ? $grandTotal['Totalstudents'] + $record['Totalstudents'] : $record['Totalstudents'];
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['course']; ?></td>
                                        <td><?= $record['subject_code'] . '-' . $record['subject']; ?></td>
                                        <td><?= $record['batch_name']; ?></td>
                                        <td><?= date('d-m-Y', strtotime($record['date'])); ?></td>
                                        <td><?= $record['start_time'] . '-' . $record['end_time']; ?></td>
                                        <td><?= date('d-m-Y h:i', $record['modified_on']); ?></td>
                                        <td><?= $record['tutor_name']; ?></td>
                                        <td align="right"><?= $record['Totalstudents']; ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                <tr>
                                    <td colspan="8" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['Totalstudents'] ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$this->registerJs('$(document).ready(function () {
    $("select").on("change", "", function (e) {
        $("#pcp-batch-report").submit();
    });
});');
?>