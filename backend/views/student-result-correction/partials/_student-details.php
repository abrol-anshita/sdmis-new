<?php
use common\models\AuthItem;
?>
<div class="clearfix"></div>
<div class="adm-c-readOnly__screen design1">
   <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">Student Details </div>
         </div>
         <?php  if (Yii::$app->user->can(AuthItem::UN_MASK_DETAILS)): ?>
         <div class="icon">
            <button class="icon text-primary " id ="unMaskDataModal" data-toggle="modal" data-studentguid= <?= $model->student->guid ?> data-mobile = <?= $model->student->mobile_no ?> data-email = <?= $model->student->email ?> data-action = <?= Yii::$app->controller->id.'/'.Yii::$app->controller->action->id?>>Un-Mask Details</button>
         </div>
         <?php endif; ?>
      </div>
   </div>
   <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Enrollment No</div>
            <div class="field-value"><?= $model->student->enrollment_no ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Reference No</div>
            <div class="field-value"><?= $model->student->reference_no ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Name Of Candidate</div>
            <div class="field-value"><?= $model->student->name ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Academic year</div>
            <div class="field-value"><?= $model->student->academic_year_code ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Course</div>
            <div class="field-value"><?= $model->student->courseCode->name ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Block</div>
            <div class="field-value"><?= $model->student->blockCode->name ?></div>
         </li>
         
         <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Email</div>
            <div class="field-value">  <?= \components\Helper::emailMasking($model->student->email); ?></div>
         </li>
         <?php else: ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Email</div>
            <div class="field-value">   
               <?php
                  if (!empty($model->student->email)) {
                      $emailArr = explode('@', $model->student->email);
                      $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                      echo $maskData . '@' . $emailArr[1];
                  }
                  ?>
            </div>
         </li>
         <?php endif; ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Mobile</div>
            <div class="field-value">   
               <?= \components\Helper::mask($model->student->mobile_no, 0, 7) ?>
            </div>
         </li>
          <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Subject Code</div>
            <div class="field-value"><?= $model->subject_code ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Theory Centre Code</div>
            <div class="field-value"><?= $model->student->theory_centre_code ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Practical Centre Code</div>
            <div class="field-value"><?= $model->student->practical_centre_code ?></div>
         </li>
         <?php if($model->resultCorrection->assessment_type == common\models\ResultCorrection::ASSESSMENT_TYPE_TMA): ?>           
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">TMA Marks</div>
            <div class="field-value">
            <div class="field-value"><?= $model->studentSubject->tma_marks ?></div>
            </div>
         </li>
          <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">TMA Upload Date</div>
            <div class="field-value">
            <div class="field-value"><?= $model->studentSubject->tma_upload_date ?></div>
            </div>
         </li>
      </ul>
      <?php endif;?>
        
   </div>
</div>
<?= $this->render('@common/views/mask/_student-unmask-modal.php') ?>