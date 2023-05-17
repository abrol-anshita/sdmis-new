<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Course;
use common\models\Student;

$queryParam = Yii::$app->request->queryParams;
$queryString = "";

foreach ($queryParam as $key => $value) {
    $queryString .= $key . "=" . $value . "&";
}
$queryString =  substr($queryString, 0, -1);

$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$specialCategory = \common\models\Student::getSpecialCategoryDropDown();
$this->title = "Regional centre wise admission data status";

// $this->registerJs("$(document).ready(function () {
//     $('select').on('change', '', function (e) {
//         $('#rc-wise-report').submit();
//     });
// })");
?>
<div class="adm-c-mainContainer">
    <div class="row">
        <div class="col-12">
            <div class="body-content__wrapper">
                <h1 class="main-title"><?= $this->title ?> (<?= date('d-M-Y H:i:s') ?>)</h1>
                <div class="filters-wrapper  adm-u-pad7_10">
                    <form action="<?= \yii\helpers\Url::toRoute(['auth/rc-wise-report']) ?>" method="get" id="rc-wise-report">
                        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="academicYearCode">
                                        <option value="">Select Academic Year</option>
                                        <?php foreach ($academicList as $year => $text): ?>
                                            <option value="<?= $year ?>" <?= (isset($queryParam['academicYearCode']) && $queryParam['academicYearCode'] == $year) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="stream">
                                            <option value="">All Stream</option>
                                            <option value="11" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 11) ? 'selected' : '' ?>>Stream 1 - Block 1</option>
                                            <option value="12" <?= (isset($queryParam['stream']) && $queryParam['stream'] == 12) ? 'selected' : '' ?>>Stream 1 - Block 2</option>
                                            <option value="<?= Stream::STREAM_2CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_2CODE) ? 'selected' : '' ?>>Stream 2</option>
                                            <option value="<?= Stream::STREAM_3CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_3CODE) ? 'selected' : '' ?>>On-Demand</option>
                                            <option value="<?= Stream::STREAM_5CODE ?>" <?= (isset($queryParam['stream']) && $queryParam['stream'] == Stream::STREAM_5CODE) ? 'selected' : '' ?>>OBE</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="course">
                                            <option value="">Select Course</option>
                                            <option value="<?= Course::SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SECONDARY) ? 'selected' : '' ?>>Secondary</option>
                                            <option value="<?= Course::SENIOR_SECONDARY ?>" <?= (isset($queryParam['course']) && $queryParam['course'] == Course::SENIOR_SECONDARY) ? 'selected' : '' ?>>Senior Secondary</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="column">
                                            <option value="">Select Column</option>
                                            <option value="<?= 'regional' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'regional') ? 'selected' : '' ?>>REGIONAL CENTRE</option>
                                            <option value="<?= 'total' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'total') ? 'selected' : '' ?>>TOTAL</option>
                                            <option value="<?= 'paid' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'paid') ? 'selected' : '' ?>>PAID</option>
                                            <option value="<?= 'unpaid' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'unpaid') ? 'selected' : '' ?>>UNPAID</option>
                                            <option value="<?= 'approved' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'approved') ? 'selected' : '' ?>>APPROVED</option>
                                            <option value="<?= 'verified' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'verified') ? 'selected' : '' ?>>VERIFIED</option>                  
                                            <option value="<?= 'doc_required' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'doc_required') ? 'selected' : '' ?>>DOCUMENT REQUIRED</option>
                                            <option value="<?= 'provisional_approved' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'provisional_approved') ? 'selected' : '' ?>>PROVISIONAL APPROVED</option>
                                            <option value="<?= 'approved_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'approved_percentage') ? 'selected' : '' ?>>APPROVED(%)</option>
                                            <option value="<?= 'verified_percentage' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'verified_percentage') ? 'selected' : '' ?>>VERIFIED(%)</option>
                                            <option value="<?= 'pending' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'pending') ? 'selected' : '' ?>>PENDING</option>
                                            <option value="<?= 'rejected' ?>" <?= (isset($queryParam['column']) && $queryParam['column'] == 'rejected') ? 'selected' : '' ?>>REJECTED</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="existingLearner">
                                            <option value="">All Registration</option>
                                            <option value="<?= Student::IS_EXISTING_LEARNER_YES ?>" <?= (isset($queryParam['existingLearner']) && $queryParam['existingLearner'] == Student::IS_EXISTING_LEARNER_YES) ? 'selected' : '' ?>>Old Registration</option>
                                            <option value="2" <?= (isset($queryParam['existingLearner']) && $queryParam['existingLearner'] == 2) ? 'selected' : '' ?>>New Registration</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="isSpecialCategory">
                                        <option value="">Select Category</option>
                                        <?php foreach ($specialCategory as $type => $text): ?>
                                            <option value="<?= $type ?>" <?= (isset($queryParam['isSpecialCategory']) && $queryParam['isSpecialCategory'] == $type) ? 'selected' : '' ?>><?= $text ?></option>
                                        <?php endforeach; ?>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            <div class="form-grider design1">
                                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                    <div class="form-group ">

                                        <select class="chzn-select" name="order">
                                            <option value="<?= 'SORT_ASC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_ASC') ? 'selected' : '' ?>>SORT_ASC</option>
                                            <option value="<?= 'SORT_DESC' ?>" <?= (isset($queryParam['order']) && $queryParam['order'] == 'SORT_DESC') ? 'selected' : '' ?>>SORT_DESC</option>
                                        </select>
                                        
                                    </div>            
                                </div>
                            </div>
                            
                            <div class="filters-wrapper__action">
                                <div class="adm-c-button cml-10">
                                    <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
                                    <a href="<?= \yii\helpers\Url::toRoute(['auth/rc-wise-report']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1" style="color: #fff;">Reset</a>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table-customized table-bordered table table-striped">
                        <thead>
                            <tr>
                                <th>SR NO.</th>
                                <th>REGIONAL CENTRE</th>
                                <th>TOTAL</th>
                                <th>PAID</th>
                                <th>UNPAID</th>
                                <th>APPROVED</th>
                                <th>VERIFIED</th>
                                <th>DOCUMENT REQUIRED</th>
                                <th>PROVISIONAL APPROVED</th>
                                <th>GENERAL</th>
                                <th>Jail</th>
                                <th>NEPIA</th>
                                <th>SPQEM</th>
                                <th>ITI</th>
                                <th>OBE</th>
                                <th>ORMAS</th>
                                <th>UN Women</th>
                                <th>Delhi Govt</th>
                                <th>SSSLSG</th>
                                <th>OOSC</th>
                                <th>TEJASVINI</th>
                                <th>JAMAAT-E-ULEMA</th>
                                <th>INDIA</th>
                                <th>CCI</th>
                                <th>APPROVED(%)</th>                                        
                                <th>VERIFIED(%)</th>                                        
                                <th>PENDING</th>                                        
                                <th>REJECTED</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($records)):
                                $count = 1;
                                $grandTotal = [];
                                foreach ($records as $key => $record):
                                    $grandTotal['total'] = (isset($grandTotal['total'])) ? $grandTotal['total'] + $record['total'] : $record['total'];
                                    $grandTotal['paid'] = (isset($grandTotal['paid'])) ? $grandTotal['paid'] + $record['paid'] : $record['paid'];
                                    $grandTotal['approved'] = (isset($grandTotal['approved'])) ? $grandTotal['approved'] + $record['approved'] : $record['approved'];
                                    $grandTotal['verified'] = (isset($grandTotal['verified'])) ? $grandTotal['verified'] + $record['verified'] : $record['verified'];
                                    $grandTotal['unpaid'] = (isset($grandTotal['unpaid'])) ? $grandTotal['unpaid'] + $record['unpaid'] : $record['unpaid'];
                                    $grandTotal['rejected'] = (isset($grandTotal['rejected'])) ? $grandTotal['rejected'] + $record['rejected'] : $record['rejected'];
                                    $grandTotal['doc_required'] = (isset($grandTotal['doc_required'])) ? $grandTotal['doc_required'] + $record['doc_required'] : $record['doc_required'];
                                    $grandTotal['pending'] = (isset($grandTotal['pending'])) ? $grandTotal['pending'] + $record['pending'] : $record['pending'];
                                    $grandTotal['provisional_approved'] = (isset($grandTotal['provisional_approved'])) ? $grandTotal['provisional_approved'] + $record['provisional_approved'] : $record['provisional_approved'];
                                    $grandTotal['General'] = (isset($grandTotal['General'])) ? $grandTotal['General'] + $record['General'] : $record['General'];
                                    $grandTotal['Jail'] = (isset($grandTotal['Jail'])) ? $grandTotal['Jail'] + $record['Jail'] : $record['Jail'];
                                    $grandTotal['Nepia'] = (isset($grandTotal['Nepia'])) ? $grandTotal['Nepia'] + $record['Nepia'] : $record['Nepia'];
                                    $grandTotal['Spqem'] = (isset($grandTotal['Spqem'])) ? $grandTotal['Spqem'] + $record['Spqem'] : $record['Spqem'];
                                    $grandTotal['iti'] = (isset($grandTotal['iti'])) ? $grandTotal['iti'] + $record['iti'] : $record['iti'];
                                    $grandTotal['obe'] = (isset($grandTotal['obe'])) ? $grandTotal['obe'] + $record['obe'] : $record['obe'];
                                    $grandTotal['ormas'] = (isset($grandTotal['ormas'])) ? $grandTotal['ormas'] + $record['ormas'] : $record['ormas'];
                                    $grandTotal['unWomen'] = (isset($grandTotal['unWomen'])) ? $grandTotal['unWomen'] + $record['unWomen'] : $record['unWomen'];
                                    $grandTotal['delhiGovt'] = (isset($grandTotal['delhiGovt'])) ? $grandTotal['delhiGovt'] + $record['delhiGovt'] : $record['delhiGovt'];
                                    $grandTotal['SSSLSG'] = (isset($grandTotal['SSSLSG'])) ? $grandTotal['SSSLSG'] + $record['SSSLSG'] : $record['SSSLSG'];
                                    $grandTotal['OOSC'] = (isset($grandTotal['OOSC'])) ? $grandTotal['OOSC'] + $record['OOSC'] : $record['OOSC'];
                                    $grandTotal['TEJASVINI'] = (isset($grandTotal['TEJASVINI'])) ? $grandTotal['TEJASVINI'] + $record['TEJASVINI'] : $record['TEJASVINI'];
                                    $grandTotal['JAMAATEULEMA'] = (isset($grandTotal['JAMAATEULEMA'])) ? $grandTotal['JAMAATEULEMA'] + $record['JAMAATEULEMA'] : $record['JAMAATEULEMA'];
                                    $grandTotal['PLANINDIA'] = (isset($grandTotal['PLANINDIA'])) ? $grandTotal['PLANINDIA'] + $record['PLANINDIA'] : $record['PLANINDIA'];
                                    $grandTotal['CCI'] = (isset($grandTotal['CCI'])) ? $grandTotal['CCI'] + $record['CCI'] : $record['CCI'];
                                    ?>
                                    <tr>
                                        <td align="right"><?= $count++; ?></td>
                                        <td><a target="_blank" style="color:#0000FF" href="/auth/sc-wise-dril-down-report?<?= empty($queryString) ? '' : $queryString.'&' ?>regionalCode=<?= $record['regionalCode'] ?>"><?= $record['regional']; ?></a></td>
                                        <td align="right"><?= $record['total']; ?></td>
                                        <td align="right"><?= $record['paid']; ?></td>
                                        <td align="right"><?= $record['unpaid']; ?></td>
                                        <td align="right"><?= $record['approved']; ?></td>
                                        <td align="right"><?= $record['verified']; ?></td>
                                        <td align="right"><?= $record['doc_required']; ?></td>
                                        <td align="right"><?= $record['provisional_approved']; ?></td>
                                        <td align="right"><?= $record['General']; ?></td>
                                        <td align="right"><?= $record['Jail']; ?></td>
                                        <td align="right"><?= $record['Nepia']; ?></td>
                                        <td align="right"><?= $record['Spqem']; ?></td>
                                        <td align="right"><?= $record['iti']; ?></td>
                                        <td align="right"><?= $record['obe']; ?></td>
                                        <td align="right"><?= $record['ormas']; ?></td>
                                        <td align="right"><?= $record['unWomen']; ?></td>
                                        <td align="right"><?= $record['delhiGovt']; ?></td>
                                        <td align="right"><?= $record['SSSLSG']; ?></td>
                                        <td align="right"><?= $record['OOSC']; ?></td>
                                        <td align="right"><?= $record['TEJASVINI']; ?></td>
                                        <td align="right"><?= $record['JAMAATEULEMA']; ?></td>
                                        <td align="right"><?= $record['PLANINDIA']; ?></td>
                                        <td align="right"><?= $record['CCI']; ?></td>
                                        <td align="right" bgcolor="#e6fff3"><?= $record['approved_percentage'] . '%'; ?></td>
                                        <td align="right" bgcolor="#e6fff3"><?= $record['verified_percentage'] . '%'; ?></td>
                                        <td align="right"><?= $record['pending']; ?></td>
                                        <td align="right"><?= $record['rejected']; ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                                <?php if (isset($nonAllocated['total']) && !empty($nonAllocated['total'])): ?>
                                    <tr>
                                        <td colspan="2" align="center"><strong>Non-Allocated Region</strong></td>
                                        <td align="right"><?= $nonAllocated['total'] ?></td>
                                        <td align="right">0</td>
                                        <td align="right"><?= $nonAllocated['total'] ?></td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                        <td align="right" bgcolor="#e6fff3">0%</td>
                                        <td align="right" bgcolor="#e6fff3">0%</td>
                                        <td align="right">0</td>
                                        <td align="right">0</td>
                                    </tr>
                                    <?php
                                    $grandTotal['total'] = ($grandTotal['total'] + $nonAllocated['total']);
                                    $grandTotal['unpaid'] = ($grandTotal['unpaid'] + $nonAllocated['total']);
                                endif;
                                ?>
                                <tr>
                                    <td colspan="2" align="center" class="total-highlight"><strong>TOTAL</strong></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['total'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['paid'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['unpaid'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['approved'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['verified'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['doc_required'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['provisional_approved'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['General'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['Jail'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['Nepia'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['Spqem'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['iti'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['obe'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['ormas'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['unWomen'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['delhiGovt'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['SSSLSG'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['OOSC'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['TEJASVINI'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['JAMAATEULEMA'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['PLANINDIA'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['CCI'] ?></td>
                                    <td align="right" class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['approved'] / $grandTotal['paid']) * 100))) . '%' : 0 . '%'; ?></td>
                                    <td align="right" class="total-highlight"><?= (!empty($grandTotal['paid'])) ? round(sprintf('%0.2f', (($grandTotal['verified'] / $grandTotal['paid']) * 100))) . '%' : 0 . '%'; ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['pending'] ?></td>
                                    <td align="right" class="total-highlight"><?= $grandTotal['rejected'] ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="13" align="center" class="total-highlight"><strong>No Record Found!</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var baseHttpPath = '<?= \yii\helpers\Url::base(TRUE) ?>';
    var staticPath = '<?= \Yii::$app->params['staticHttpPath'] ?>';
</script>