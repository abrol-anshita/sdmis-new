<?php
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\Transaction;
use common\models\caching\ModelCache;
use common\models\ExamBlockDate;

$studentExamFee = StudentFee::getStudentExamFee($model->id);
//$activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);

// if ($activeExamBlock) {
    $publicExamSubjects = StudentExamSubject::findByStudentId($model->id, [
        'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
        'resultCount' => ModelCache::RETURN_ALL,
        'joinWithSubject' => 'innerJoin',
        'orderBy' => ['subject.code' => SORT_ASC],
        'isFa' => StudentExamSubject::IS_FA_NO,
        'academicYearCode' => 2025,
        'blockCode' => 11
    ]);
    $faExamSubjects = StudentExamSubject::findByStudentId($model->id, [
      'selectCols' => ['student_exam_subject.*', 'subject.name as subjectName'],
      'resultCount' => ModelCache::RETURN_ALL,
      'joinWithSubject' => 'innerJoin',
      'orderBy' => ['subject.code' => SORT_ASC],
      'isFa' => StudentExamSubject::IS_FA_YES,
      'academicYearCode' => 2025,
      'blockCode' => 11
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
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Public Exam Subjects</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive">
            <?php if (!empty($publicExamSubjects)): ?>
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Subject Name</th>
                  <th>Exam Year </th>
                  <th>Exam block </th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($publicExamSubjects as $key => $subject): ?>
                <tr>
                  <td><?= ++$key; ?></td>
                  <td><?= $subject['subjectName']."-".$subject['subject_code']; ?></td>
                  <td><?= $subject['academic_year_code']; ?></td>
                  <td><?= $subject['block_code']; ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php else: ?>
       
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php if (!empty($faExamSubjects)): ?>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">FA Exam Subjects</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive">
            
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Subject Name</th>
                  <th>Exam Year </th>
                  <th>Exam block </th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($faExamSubjects as $key => $subject): ?>
                <tr>
                  <td><?= ++$key; ?></td>
                  <td><?= $subject['subjectName']."-".$subject['subject_code']; ?></td>
                  <td><?= $subject['academic_year_code']; ?></td>
                  <td><?= $subject['block_code']; ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php endif; ?>
<?php if(!empty($examSubjectsArchive)): ?>
<div class="clearfix"></div>
<div class="u-generic__box design2 cmt-15">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Archived Public Exam Subjects</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
    <div class="adm-c-tableGrid__wrapper">
      <div class="adm-c-tableGrid__container">
        <div class="adm-c-tableGrid__box table-responsive withScroll">
          <table class="table">
            <tbody>
              <?php if (!empty($examSubjectsArchive)): ?>
              <?php foreach ($examSubjectsArchive as $subject): ?>
              <tr>
                <td><?= $subject['subjectName'] ?>
                  -
                  <?= $subject['subject_code'] ?></td>
              </tr>
              <?php endforeach; ?>
              <?php else: ?>
              <tr>
                <td>No Exam subject(s) Found.</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
          </section>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
