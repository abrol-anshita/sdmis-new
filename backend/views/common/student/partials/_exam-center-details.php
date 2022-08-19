<?php
$params = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['proposed_date' => SORT_ASC]
];
$examOnDemandModel = \common\models\ExamOnDemand::findByStudentId($model->id, $params);
?>

<div class="u-generic__box design2 cmt-15">
    <div class="adm-c-readOnly__screen design1">
        <div class="adm-c-sectionHeader design4">
            <div class="adm-c-sectionHeader__container">
                <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Exam Details</div>
                </div>
            </div>
        </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                    <div class="adm-c-tableGrid__wrapper">
                        <div class="adm-c-tableGrid__container">
                            <div class="adm-c-tableGrid__box table-responsive withScroll">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Exam Center</th>
                                            <th>Subject</th>
                                            <th>Academic Year</th>
                                            <th>Block</th>
                                            <th>Proposed Date</th>
                                            <th>Confirm Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                <?php if (!empty($examOnDemandModel)): ?>
                    <?php
                    $i = 1;
                    $rebook = [];
                    foreach ($examOnDemandModel as $exam):
                        
                        $rebookText = (in_array($exam->subject_code, $rebook)) ? ' (Re-appear)' : '';
                        if((!empty($exam->confirm_date))) {
                            $rebook[$exam->subject_code] = $exam->subject_code;
                        }
                        ?> 
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $exam->examCenterCode->name ?></td>
                            <td><?= $exam->subjectCode->name ?>-<?= $exam->subject_code ?></td>
                            <td><?= $exam->academic_year_code ?></td>
                            <td><?= $exam->blockCode->name; ?></td>
                            <td><?= (!empty($exam->proposed_date)) ? date('d-M-Y', strtotime($exam->proposed_date)) : '' ?></td>
                            <td><?= (!empty($exam->confirm_date)) ?  date('d-M-Y', strtotime($exam->confirm_date)).$rebookText : 'Not-Confirmed' ?></td>
                        </tr>
                        <?php
                        $i++;
                    endforeach;
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No exam(s) found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
    </div>
</div>

