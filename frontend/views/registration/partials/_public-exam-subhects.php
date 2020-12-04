<?php

use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\Transaction;
use common\models\caching\ModelCache;
use common\models\ExamBlockDate;

$studentExamFee = StudentFee::getStudentExamFee($studentModel['id']);
$activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
$examSubjects = StudentExamSubject::findByStudentId($studentModel['id'], [
            'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
            'resultCount' => ModelCache::RETURN_ALL,
            'joinWithSubject' => 'innerJoin',
            'orderBy' => ['subject.code' => SORT_ASC],
            'academicYearCode' => $activeExamBlock['academicYearCode'],
            'blockCode' => $activeExamBlock['blockCode']
        ]);

$examSubjectsArchive = common\models\StudentExamSubjectArchieve::findByStudentId($studentModel['id'], [
            'selectCols' => ['student_exam_subject_archieve.*', 'subject.name as subjectName'],
            'resultCount' => ModelCache::RETURN_ALL,
            'joinWithSubject' => 'innerJoin',
            'orderBy' => ['subject.code' => SORT_ASC]
        ]);
?>
<?php if (!empty($examSubjects)): ?>
<div class="is__review-section">
    <div class="is__review-section--title"><span class="text">Public Exam Subjects</span></div>
    <ul class="is__review-section__list">
        <?php $i = 0 ?>
        <?php foreach ($examSubjects as $subject): ?>
            <li>
                <span class="is__review-section__list--field">Subject <?= ++$i ?></span>
                <span class="is__review-section__list--detail"><?= $subject['subjectName'] ?>-<?= $subject['subject_code'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if (!empty($examSubjectsArchive)): ?>
<div class="is__review-section">
    <div class="is__review-section--title"><span class="text">Archived Public Exam Subjects</span></div>
    <ul class="is__review-section__list">
        <?php $i = 0 ?>
        <?php foreach ($examSubjectsArchive as $subject): ?>
            <li>
                <span class="is__review-section__list--field">Subject <?= ++$i ?></span>
                <span class="is__review-section__list--detail"><?= $subject['subjectName'] ?>-<?= $subject['subject_code'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>