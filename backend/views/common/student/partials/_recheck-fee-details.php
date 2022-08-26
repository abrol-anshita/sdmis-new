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
<div class="u-generic__box design2 cmt-15">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Recheck Subjects</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive withScroll">
            <table class="table">
              <tbody>
                <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK])): ?>
                <?php foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_RECHECK] as $subject): ?>
                <tr>
                  <td><?= $subject ?></td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                  <td>No Recheck subject(s) Found.</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<div class="u-generic__box design2 cmt-15">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Re-evaluation Subjects</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive withScroll">
            <table class="table">
              <tbody>
                <?php if (!empty($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE])): ?>
                <?php foreach ($subjectList[\common\models\StudentRecheckSubject::TYPE_REVALUATE] as $subject): ?>
                <tr>
                  <td><?= $subject?></td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                  <td>No Recheck subject(s) Found.</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php endif; ?>
