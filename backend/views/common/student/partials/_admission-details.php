<?php

$blockDate = common\models\BlockDate::findByAcademicYearCode($model->academic_year_code, [
    'streamCode' => $model->stream_code,
    'blockCode' => $model->block_code
]);
?>

<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Personal Information</div>
         
        </div>
        <?php if ( \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasStudyCenterRole() 
            || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasAdmissionVerifierRole()
            || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasAdmissionApproverRole()
            || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()
            || \Yii::$app->user->hasNepiaMakerRole() || \Yii::$app->user->hasNepiaCheckerRole() || Yii::$app->user->hasAdminViewRole()): ?>
          <a class="icon text-success" href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank"><span class="fa fa-list"></span> Admin Comments</a>
          <?php endif; ?>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Last Registration Date</div>
                  <div class="field-value">
                      <?php
                      if(isset($blockDate['extension_date']) && !empty($blockDate['extension_date'])){
                        $extension_date = date('d-m-Y', strtotime($blockDate['extension_date']));
                        $end_date = date('d-m-Y', strtotime($blockDate['end_date']));
                        if(isset($extension_date)){
                          echo $extension_date;
                        }else if(isset($end_date)){
                          echo $end_date;
                        }
                        else{
                          echo '';
                        }

                      }
                      ?>
                    <?php 
                  //!empty($blockDate['extension_date']) ? date('d-m-Y', strtotime($blockDate['extension_date'])) : date('d-m-Y', strtotime($blockDate['end_date']));  ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Last Payment Date</div>
                  <div class="field-value"> <?= !empty($blockDate['last_payment_date']) ? date('d-m-Y', strtotime($blockDate['last_payment_date'])) : '' ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Last Verification Date</div>
                  <div class="field-value"> <?= !empty($blockDate['last_verification_date']) ? date('d-m-Y', strtotime($blockDate['last_verification_date'])) : '' ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Last Confirmation Date</div>
                  <div class="field-value"> <?= !empty($blockDate['last_confirm_date']) ? date('d-m-Y', strtotime($blockDate['last_confirm_date'])) : '' ?></div>
                </li>
               
              </ul>
            </div>
  </div>
</div>




