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
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="is__review-section--title has-margin-top-10"><span class="text">Not Confirmed Exam dates</span></div> 
                <div class="table__structure">
                    <div class="table-responsive stream__data">
                        <table class="table" style="background: #ffffff none repeat scroll 0 0; text-align: left;">
                            <thead>
                                <tr>
                                    <th class="">#</th>
                                    <th class="">Exam Center</th>
                                    <th class="">Subject</th>
                                    <th class="">Propose Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($studentExams as $exam):
                                    ?>
                                    <?php if (empty($exam->confirm_date)): ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $exam->examCenterCode->code . '-' . $exam->examCenterCode->name; ?></td>
                                            <td><?= $exam->subjectCode->name ?></td>
                                            <td><?= !empty($exam->proposed_date) ? date('d-m-Y', strtotime($exam->proposed_date)) : ''; ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> 
<?php endif; ?>
