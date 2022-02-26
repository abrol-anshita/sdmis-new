<?php
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\Transaction;
use common\models\caching\ModelCache;
use common\models\ExamBlockDate;

$studentExamFee = StudentFee::getStudentExamFee($model->id);
$activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
// if ($activeExamBlock) {
    $examSubjects = StudentExamSubject::findByStudentId($model->id, [
        'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
        'resultCount' => ModelCache::RETURN_ALL,
        'joinWithSubject' => 'innerJoin',
        'orderBy' => ['subject.code' => SORT_ASC],
        'academicYearCode' => $activeExamBlock['academicYearCode'],
        'blockCode' => $activeExamBlock['blockCode']
    ]);
// }

$examSubjectsArchive = common\models\StudentExamSubjectArchieve::findByStudentId($model->id, [
            'selectCols' => ['student_exam_subject_archieve.*', 'subject.name as subjectName'],
            'resultCount' => ModelCache::RETURN_ALL,
            'joinWithSubject' => 'innerJoin',
            'orderBy' => ['subject.code' => SORT_ASC]
        ]);
?>
<div class="clearfix"></div>
<div class="is__review-section--title"><span class="text">Public Exam Subjects</span></div> 
<ul class="is__review-section__list">
    <?php if (!empty($examSubjects)): ?>
        
        <li class="fourth vertical">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach($examSubjects as $key => $subject): ?>
                    <tr>
                        <td><?= ++$key; ?></td>
                        <td><?= $subject['subjectName']."-".$subject['subject_code']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
            <!-- <span class="is__review-section__list--field"></?= $subject['subjectName'] ?>-</?= $subject['subject_code'] ?></span> -->
        </li>
        
    <?php else: ?> 
        <li class="fourth vertical">
            <span class="is__review-section__list--field">No Exam subject(s) Found.</span>
        </li>
    <?php endif; ?>
</ul>

<?php if(!empty($examSubjectsArchive)): ?>
    <div class="clearfix"></div>
    <div class="is__review-section--title"><span class="text">Archived Public Exam Subjects</span></div> 
    <ul class="is__review-section__list">
        <?php if (!empty($examSubjectsArchive)): ?>
            <?php foreach ($examSubjectsArchive as $subject): ?>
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
<?php endif; ?>
