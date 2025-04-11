<?php
use common\models\StudentSubject;
use common\models\Student;
use common\models\Stream;
use yii\helpers\Html;

$url = 'student';
if (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
}
if (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
}


?>

<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Formative Subject Details </div>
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
                    <th>Subject Code-Name</th>
                    <th>Status</th>
                  </tr>
              </thead>
              <tbody>
                <?php if(!empty($formativeSubjectData)): ?>
                    <?php foreach($formativeSubjectData as $subject => $hasMarks): ?>
                        <tr>
                          <td><?= $subject ?></td>
                          <td><?= $hasMarks == 1 ? 'Marks Awarded' : 'Marks Not Awarded'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?> 
                        <tr>No records(s) Found.</tr>   
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
