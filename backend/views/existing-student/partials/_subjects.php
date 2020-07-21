<?php
use common\models\ExistingStudentSubject;
use common\models\StudentSubject;
use common\models\Student;

$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['existing_student_subject.subject_code' => SORT_ASC],
];
$studentSubjects = ExistingStudentSubject::findByExistingStudentId($student['id'], $subjectParams);

$tmaStatus = StudentSubject::getTmaStatusList();
?>
<div class="is__review-section">
        <div class="is__review-section--title"><span class="text">Subject Details</span></div>
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th class="text-right">TMA Marks</th>
                            <th class="text-right">TMA Revised Marks</th>
                            <th>TMA Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($studentSubjects)): ?>
                            <?php foreach($studentSubjects as $key => $subject): ?>
                                <tr>
                                    <td><?= ++$key; ?></td>
                                    <td><?= $subject->subject_code ?>-<?= $subject->subjectCode->name ?></td>
                                    <td class="text-right"><?= $subject->tma_marks ?></td>
                                    <td class="text-right"><?= $subject->tma_revised_marks ?></td>
                                    <td><?= !empty($tmaStatus[$subject->tma_status]) ? $tmaStatus[$subject->tma_status] : '';?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?> 
                                <tr>No subject(s) Found.</tr>   
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>   
</div>