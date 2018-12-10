<?php
$this->title = 'Exam Fee Receipt';
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\Transaction;
use common\models\caching\ModelCache;
use common\models\ExamBlockDate;

$studentExamFee = StudentFee::getStudentExamFee($model->id);
$activeExamBlock = ExamBlockDate::getActiveExamBlock();
$examSubjects = StudentExamSubject::findByStudentId($model->id, [
            'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
            'resultCount' => ModelCache::RETURN_ALL,
            'joinWithSubject' => 'innerJoin',
            'orderBy' => ['subject.code' => SORT_ASC],
            'academicYearCode' => $activeExamBlock['academic_year_code'],
            'blockCode' => $activeExamBlock['block_code']
        ]);
?>
<div class="clearfix"></div>
<div class="is__review-section--title"><span class="text">Exam Subjects</span></div> 
<ul class="is__review-section__list">
    <?php if (!empty($examSubjects)): ?>
        <?php foreach ($examSubjects as $subject): ?>
            <li class="fourth vertical">
                <span class="is__review-section__list--field"><?= $subject['subjectName'] ?>-<?= $subject['subject_code'] ?></span>
            </li>
        <?php endforeach; ?>
    <?php else: ?> 
        <li class="fourth vertical">
            <span class="is__review-section__list--field">No Exam subject(s) Found.</span>
        </li>
    <?php endif; ?>
</ul>