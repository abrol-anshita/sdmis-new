<div class="clearfix"></div>
<div class="adm-c-readOnly__screen design1">
   <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">Other Details </div>
         </div>
      </div>
   </div>
   <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
         <?php if(!empty($logs[\common\models\StudentResultCorrection::STATUS_VERIFIED])) : ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Verification Date</div>
            <div class="field-value"><?= \components\Helper::convertNetworkTimeZone($logs[\common\models\StudentResultCorrection::STATUS_VERIFIED]['created_on'], 'd-m-Y', Yii::$app->timeZone, 'UTC');  ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Comments by RC Verifier</div>
            <div class="field-value"><?= $logs[\common\models\StudentResultCorrection::STATUS_VERIFIED]['comments'] ?></div>
         </li>
         <?php endif ; ?>
         <?php if(!empty($logs[\common\models\StudentResultCorrection::STATUS_VERIFIED_BY_SE])) : ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Spot Verification Date</div>
            <div class="field-value"><?= \components\Helper::convertNetworkTimeZone($logs[\common\models\StudentResultCorrection::STATUS_VERIFIED_BY_SE]['created_on'], 'd-m-Y', Yii::$app->timeZone, 'UTC');  ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Comments by Spot </div>
            <div class="field-value"><?= $logs[\common\models\StudentResultCorrection::STATUS_VERIFIED_BY_SE]['comments'] ?></div>
         </li>
         <?php endif ; ?>
         <?php if(!empty($logs[\common\models\StudentResultCorrection::STATUS_CLOSED])) : ?>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">RC Cell Staff Process Date</div>
            <div class="field-value"><?= \components\Helper::convertNetworkTimeZone($logs[\common\models\StudentResultCorrection::STATUS_CLOSED]['created_on'], 'd-m-Y', Yii::$app->timeZone, 'UTC');  ?></div>
         </li>
         <li class="adm-c-readOnly__screen__container__list">
            <div class="field-label">Comments by RC Cell Staff</div>
            <div class="field-value"><?= $logs[\common\models\StudentResultCorrection::STATUS_CLOSED]['comments'] ?></div>
         </li>
         <?php endif ; ?>
        
      </ul>
   </div>
</div>