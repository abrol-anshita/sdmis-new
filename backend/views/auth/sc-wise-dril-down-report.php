<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\Student;

$queryParam = Yii::$app->request->queryParams;
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();

$this->title = "Study Center Dril Down Report";

$this->registerJs("$(document).ready(function () {
    $('select').on('change', '', function (e) {
        $('#sc-wise-report').submit();
    });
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
                                    <select name="academicYearCode" class="form-control">
                                        <option value="">Academic Year</option>
                                        <?php foreach ($academicList as $year => $text): ?>
                                            <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="stream" class="form-control">
                                        <option value="">All Stream</option>
                                        <option value="11" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 11) ? 'selected' : '' ?>>Stream 1 - Block 1</option>
                                        <option value="12" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 12) ? 'selected' : '' ?>>Stream 1 - Block 2</option>
                                        <option value="<?= Stream::STREAM_2CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_2CODE) ? 'selected' : '' ?>>Stream 2</option>
                                        <option value="<?= Stream::STREAM_3CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_3CODE) ? 'selected' : '' ?>>On-Demand</option>
                                        <option value="<?= Stream::STREAM_5CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_5CODE) ? 'selected' : '' ?>>OBE</option>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="course" class="form-control">
                                        <option value="">Select Course</option>
                                        <option value="<?= Course::SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                        <option value="<?= Course::SENIOR_SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                    </select>                
                                </div>
                            </li>
                            <li>
                                <div class="form-group">
                                    <select name="column" class="form-control">
                                        <option value="">Select Column</option>
                                        <option value="<?= 'study_centre' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'study_centre') ? 'selected' : '' ?>>STUDY CENTRE</option>
                                        <option value="<?= 'study_centre_pincode' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'study_centre_pincode') ? 'selected' : '' ?>>STUDY CENTRE PINCODE</option>
                                        <option value="<?= 'stream_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'stream_code') ? 'selected' : '' ?>>STREAM CODE</option>
                                        <option value="<?= 'block_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'block_code') ? 'selected' : '' ?>>BLOCK CODE</option>                  
                                        <option value="<?= 'course_code' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'course_code') ? 'selected' : '' ?>>COURSE</option>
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
                            <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute(['auth/sc-wise-dril-down-report']) ?>" class="btn button blue">Reset</a></li>
                        </ul>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>ACADEMIC YEAR CODE</th>
                                <th>REGIONAL CENTRE</th>
                                <th>STUDY CENTRE</th>
                                <th>STUDY CENTRE PINCODE</th>
                                <th>STREAM</th>
                                <th>BLOCK</th>
                                <th>COURSE</th>
                                <th>TOTAL STUDENT</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = 0;
                                foreach ($records as $key => $record):
                                    $grandTotal += $record['total'];
                            ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><?= $record['academicYearCode']; ?></td>
                                        <td><?= $record['regional']; ?></td>
                                        <td><?= $record['study_centre']; ?></td>
                                        <td align="right"><?= (empty($record['study_centre_pincode']) || $record['study_centre_pincode'] == 'NULL') ? '-' : $record['study_centre_pincode']; ?></td>
                                        <td><?= Stream::getStreamName($record['stream_code']); ?></td>
                                        <td><?= \common\models\Block::getNameByCode($record['block_code']); ?></td>
                                        <td><?= Course::getNameByCode($record['course_code']); ?></td>
                                        <td align="right"><?= $record['total']; ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                    <tr>
                                        <td bgcolor="#e6fff3" align="center" colspan="8">GRAND TOTAL</td>
                                        <td bgcolor="#e6fff3" align="right"><?= $grandTotal; ?></td>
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