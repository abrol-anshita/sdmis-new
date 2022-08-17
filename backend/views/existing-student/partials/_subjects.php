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
<div class="adm-c-readOnly__screen design1">
<div class="adm-c-sectionHeader design4">
  <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
        <div class="adm-c-sectionHeader__label__title fs16__medium">Subject Details</div>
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
                        <th>Subject</th>
                        <th>TMA Marks</th>
                        <th>TMA Revised Marks</th>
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
                                            <tr>
                                                <td colspan="5">No subject(s) Found.</td></tr>   
                                <?php endif; ?>
                
                    </tbody>
                </table>
            <div> 
        </div>
</div>
</div>
</div>
</section>
  </div>
