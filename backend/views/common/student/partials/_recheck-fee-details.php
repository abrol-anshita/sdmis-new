<?php
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\Transaction;
use common\models\caching\ModelCache;
use common\models\ExamBlockDate;

$recheckSubjects = \common\models\StudentRecheckSubject::findByStudentId($model->id, [
    'selectCols' => ['student_recheck_subject.*', 'subject.name as subjectName'],
    'resultCount' => ModelCache::RETURN_ALL,
    'joinWithSubject' => 'innerJoin',
    'orderBy' => ['subject.name' => SORT_ASC],
    'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
    'blockCode' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
    'examType' => \common\models\StudentRecheckSubject::TYPE_PUBLIC_EXAM
]);
$subjectList = [];
foreach($recheckSubjects as $key => $subject){
    $subjectList[$subject['type']][] = $subject['subjectName'].'('. $subject['subject_code'].')';
}
?>

<div class="clearfix"></div>
<?php if (!empty($recheckSubjects)): ?>
<div class="is__review-section--title"><span class="text">Recheck Subjects</span></div> 
<ul class="is__review-section__list">
    <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK])): ?>
        <?php foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK] as $subject): ?>
            <li class="fourth vertical">
                <span class="is__review-section__list--field"><?= $subject ?></span>
            </li>
        <?php endforeach; ?>
    <?php else: ?> 
        <li class="fourth vertical">
            <span class="is__review-section__list--field">No Recheck subject(s) Found.</span>
        </li>
    <?php endif; ?>
</ul>

<div class="is__review-section--title"><span class="text">Re-evaluation Subjects</span></div> 
<ul class="is__review-section__list">
    <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE])): ?>
        <?php foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE] as $subject): ?>
            <li class="fourth vertical">
                <span class="is__review-section__list--field"><?= $subject?></span>
            </li>
        <?php endforeach; ?>
    <?php else: ?> 
        <li class="fourth vertical">
            <span class="is__review-section__list--field">No Recheck subject(s) Found.</span>
        </li>
    <?php endif; ?>
</ul>
<?php endif; ?>