<?php
$params = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['proposed_date' => SORT_ASC]
];
$examOnDemandModel = \common\models\ExamOnDemand::findByStudentId($model->id, $params);
?>

<div class="is__review-section--title"><span class="text">Exam Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">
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