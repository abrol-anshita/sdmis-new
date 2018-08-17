<?php
$params = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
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
                    <th>Proposed Date</th>
                    <th>Confirm Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($examOnDemandModel)): ?>
                    <?php
                    $i = 1;
                    foreach ($examOnDemandModel as $exam):
                        ?> 
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $exam->examCenterCode->name ?></td>
                            <td><?= $exam->subjectCode->name ?></td>
                            <td><?= date('d-m-Y', strtotime($exam->proposed_date)) ?></td>
                            <td><?= date('d-m-Y', strtotime($exam->confirm_date)) ?></td>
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