<?php

use common\models\ExamOnDemand;
use common\models\caching\ModelCache;

$studentExams = ExamOnDemand::findByStudentId($studentId, [
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'orderBy' => ['proposed_date' => SORT_ASC]
        ]);
?>
<?php if (!empty($studentExams)): ?>
    <div class="col-12">
        <div class="is__review-section--title has-margin-top-10"><span class="text">Selected Exam dates</span></div> 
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
                                    <td><?= $exam->subjectCode->name. '-'. $exam->subject_code ?></td>
                                    <td><?= !empty($exam->proposed_date) ? date('d-m-Y', strtotime($exam->proposed_date)) : ''; ?></td>
                                    <td>
                                        <a class="btn btn-danger btn-sm selected__subject"  title="Delete" data-id="<?= Yii::$app->security->hashData($exam->id, Yii::$app->params['hashKey']); ?>" href="#">
                                            <span class="badge badge-danger">
                                                <span class="title">Delete</span>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
