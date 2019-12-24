<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\Student;

$queryParam = Yii::$app->request->queryParams;
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$regionalCentre = \common\models\Regional::getRegionalCenterDropdown();

$this->title = "Study Centre wise approved data";
$this->registerJs("$(document).ready(function () {
    /*$('select').on('change', '', function (e) {
        $('#sc-wise-report').submit();
    });*/
})");
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                <div class="filters">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/sc-wise-dril-down-report']) ?>" method="get" id="sc-wise-report">
                        <input type="hidden" value="<?= isset($queryParam['regionalCode']) ? $queryParam['regionalCode'] : '' ?>" name="regionalCode" />
                        <ul>
                            <li>
                                <div class="form-group">
                                    <select name="academicYearCode" class="form-control" required="required">
                                        <option value="">Academic Year</option>
                                        <?php foreach ($academicList as $year => $text): ?>
                                            <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="stream" class="form-control" required="required">
                                        <option value="">All Stream</option>
                                        <option value="11" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 11) ? 'selected' : '' ?>>Stream 1 - Block 1</option>
                                        <option value="12" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 12) ? 'selected' : '' ?>>Stream 1 - Block 2</option>
                                        <option value="<?= Stream::STREAM_5CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_5CODE) ? 'selected' : '' ?>>OBE</option>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="regionalCode" class="form-control" required="required">
                                        <option value="">Please Select</option>
                                        <?php foreach ($regionalCentre as $key => $value): ?>
                                            <option value="<?= $key ?>" <?= (isset($queryParam['regionalCode']) && $queryParam['regionalCode'] == $key) ? 'selected' : '' ?>><?= $key.'-'.$value ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="column" class="form-control">
                                        <option value="">Select Column</option>
                                        <option value="<?= 'ai_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'ai_code') ? 'selected' : '' ?>>AI CODE</option>
                                        <option value="<?= 'ai_name' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'ai_name') ? 'selected' : '' ?>>AI NAME</option>
                                        <option value="<?= 'district_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'district_code') ? 'selected' : '' ?>>DISTRICT</option>
                                        <option value="<?= 'state_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'state_code') ? 'selected' : '' ?>>STATE</option>
                                        <option value="<?= 'secondary' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'secondary') ? 'selected' : '' ?>>SECONDARY</option>
                                        <option value="<?= 'sec_secondary' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'sec_secondary') ? 'selected' : '' ?>>SENIOR SECONDARY</option>
                                        <option value="<?= 'total' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'total') ? 'selected' : '' ?>>TOTAL</option>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="order" class="form-control">
                                        <option value="<?= 'SORT_ASC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_ASC') ? 'selected' : '' ?>>SORT_ASC</option>
                                        <option value="<?= 'SORT_DESC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_DESC') ? 'selected' : '' ?>>SORT_DESC</option>
                                    </select>                
                                </div>
                            </li>
                            <li class="action-btn"><input type="submit" value="Search" class="btn button" /></li>
                            <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/sc-wise-dril-down-report']) ?>" class="btn button blue">Reset</a></li>
                        </ul>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>AI CODE</th>
                                <th>AI NAME</th>
                                <th>DISTRICT</th>
                                <th>STATE</th>                                
                                <th>SECONDARY</th>
                                <th>SENIOR SECONDARY</th>
                                <th>TOTAL STUDENT</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = $sec = $sr = 0 ;
                                foreach ($records as $key => $record):
                                    $grandTotal += $record['total'];
                                    $sec += $record['secondary'];
                                    $sr += $record['sec_secondary'];
                            ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['ai_code']; ?></td>
                                        <td><?= $record['ai_name']; ?></td>
                                        <td><?= \common\models\location\District::getName($record['district_code']); ?></td>
                                        <td><?= \common\models\location\State::getName($record['state_code']); ?></td>
                                        <td><?= $record['secondary']; ?></td>
                                        <td><?= $record['sec_secondary']; ?></td>
                                        <td align="right"><?= $record['total']; ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                    <tr>
                                        <td bgcolor="#e6fff3" align="center" colspan="5">GRAND TOTAL</td>
                                        <td bgcolor="#e6fff3" align="right"><?= $sec; ?></td>
                                        <td bgcolor="#e6fff3" align="right"><?= $sr; ?></td>
                                        <td bgcolor="#e6fff3" align="right"><?= $grandTotal; ?></td>
                                    </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>