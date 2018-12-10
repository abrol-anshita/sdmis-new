<?php
$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['student_subject.subject_code' => SORT_ASC],
];
$studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, $subjectParams);
?>
<div class="is__review-section--title"><span class="text">Registration Subjects</span></div> 
<ul class="is__review-section__list">
    <?php if (!empty($studentSubjects)): ?>
        <?php foreach ($studentSubjects as $subject): ?>
            <li class="fourth vertical">
                <span class="is__review-section__list--field"><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></span>
            </li>
        <?php endforeach; ?>
    <?php else: ?> 
        <li class="fourth vertical">
            <span class="is__review-section__list--field">No subject(s) Found.</span>
        </li>
    <?php endif; ?>
</ul>