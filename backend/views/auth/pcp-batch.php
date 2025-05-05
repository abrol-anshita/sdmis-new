<?php
/* @var $this \yii\web\View */
/* @var $content string */

use common\models\Block;
$queryParams = Yii::$app->request->queryParams;
$rcList = \common\models\PcpBatch::getRegionalCenterDropdown();
$academicList = [2024 => '2024-25', 2023 => '2023-24', 2022 => '2022-23', 2021 => '2021-22', 2020 => '2020-21',2019 => '2019-20', 2018 => '2018-19'];

$scList = [];
if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
    $scParams['regionalCenterCode'] = $queryParams['regionalCenterCode'];
    $scParams['joinWithPcpBatch'] = 'innerJoin';
    $scParams['pcpBlockCode'] = $queryParams['blockCode'];
    $scParams['pcpAcademicYearCode'] = $queryParams['academicYearCode'];
    $scList = common\models\StudyCenter::getStudyCenterDropdown($scParams);
}

$this->title = 'PCP Batch';
?>
<style type="text/css">
    .table tr:not(.header) {
        display: none;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title has-margin-bottom-15">PCP DETAILS (<?= date('d-M-Y H:i:s') ?>)</h1>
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
                                    <select name="blockCode" class="form-control">
                                        <option value="<?= Block::STREAM_1BLOCK_2_CODE ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == Block::STREAM_1BLOCK_2_CODE) ? 'selected' : '' ?>>Stream 1 Block 2</option>
                                        <option value="<?= Block::STREAM_1BLOCK_1_CODE ?>" <?= (isset($queryParams['blockCode']) && $queryParams['blockCode'] == Block::STREAM_1BLOCK_1_CODE) ? 'selected' : '' ?>>Stream 1 Block 1</option>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="regionalCenterCode" class="form-control regional-center">
                                        <option value="">All Regional Centres</option>
                                        <?php foreach ($rcList as $code => $rcName): 
                                            if($code != 100):
                                        ?>
                                            <option value="<?= $code ?>" <?= (isset($queryParams['regionalCenterCode']) && $queryParams['regionalCenterCode'] == $code) ? 'selected' : '' ?>><?= $code . '-' . $rcName ?></option>
                                        <?php 
                                            endif;
                                        endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="studyCenterId" class="form-control">
                                        <option value="">All Study Centres</option>
                                        <?php foreach ($scList as $id => $scName): ?>
                                            <option value="<?= $id ?>" <?= (isset($queryParams['studyCenterId']) && $queryParams['studyCenterId'] == $id) ? 'selected' : '' ?>><?= $scName ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            
                            <li class="action-btn">
                                <input type="submit" value="Search" class="btn button" />
                            </li>
                            <li class="action-btn">
                                <a href="<?= \yii\helpers\Url::toRoute(['auth/pcp-batch']) ?>" class="btn button">Reset</a>
                            </li>
                        </ul>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr class="header">
                                <th>SR NO.</th>
                                <th>COURSE</th>
                                <th>SUBJECT</th>
                                <th>BATCH ID</th>
                                <th>LAST UPDATE</th>
                                <th>TOTAL STUDENT</th>
                                <th>CALENDAR</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($pcpBatchModel)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($pcpBatchModel as $key => $record): 
                                    $grandTotal['totalstudents'] = (isset($grandTotal['totalstudents'])) ? $grandTotal['totalstudents'] + $record->totalstudents : $record->totalstudents;
                                    ?>
                                    <tr class="header" title="CLICK FOR CALENDAR">
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record->courseCode->name; ?></td>
                                        <td><?= $record->subject_code . '-' . $record->subjectCode->name; ?></td>
                                        <td><?= $record->name; ?></td>
                                        <td><?= date('d-m-Y h:i', $record->modified_on); ?></td>
                                        <td align="right"><?= $record->totalstudents; ?></td>
                                        <td><span class="fa fa-plus"></span></td>
                                    </tr>
                                    <tr class="child-table">
                                        <th>DATE</th>
                                        <th>TIME</th>
                                        <th>TUTOR NAME</th>
                                        <th>LAST UPDATE</th>
                                    </tr>
                                    <?php if(!empty($record->pcpCalendars)): ?>
                                        <?php foreach ($record->pcpCalendars as $calendar): ?>
                                            <tr class="child-table">
                                                <td><?= $calendar->date ?></td>
                                                <td><?= $calendar->start_time.'-'.$calendar->end_time ?></td>
                                                <td><?= $calendar->tutor_name ?></td>
                                                <td><?= date('d-m-Y h:i', $calendar->modified_on) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                            <tr class="child-table">
                                                <td colspan="4">No calendar found!</td>
                                            </tr>
                                    <?php endif; ?>
                                    <?php
                                endforeach;
                                ?>
                                <tr class="header">
                                    <td colspan="5" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td align="right" class="total-highlight"><?= (isset($grandTotal['totalstudents'])) ? $grandTotal['totalstudents'] : 0 ?></td>
                                </tr>
                            <?php else: ?>
                                <tr class="header">
                                    <td colspan="6" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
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