<?php

use common\models\ExamOnDemand;
use common\models\caching\ModelCache;

$studentExams = ExamOnDemand::findByStudentId($studentId, [
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
?>
<?php if (!empty($studentExams)): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title has-margin-top-10"><span class="text">Not Confirmed Exam dates</span></div> 
    <div class="table__structure">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Exam Center</th>
                        <th class="text-center">Subject</th>
                        <th class="text-center">Propose Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                        foreach ($studentExams as $exam): ?>
                        <?php if (empty($exam->confirm_date)): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $exam->examCenterCode->code.'-'.$exam->examCenterCode->name; ?></td>
                                <td><?= $exam->subjectCode->name ?></td>
                                <td><?= !empty($exam->proposed_date) ? date('d-m-Y', strtotime($exam->proposed_date)) : ''; ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
