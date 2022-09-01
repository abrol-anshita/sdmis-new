<?php 
$subjectExpertAddress = \common\models\SubjectExpertAddress::getSubjectExpertAddress($model->id);
?>
<?php if(!empty($subjectExpertAddress) && !empty($subjectExpertAddress['correspondenceAddress'])): ?>
    <div class="clearfix"></div>

<div class="u-generic__box design2">
   <div class="adm-c-readOnly__screen design1">
      <div class="adm-c-sectionHeader design4">
         <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
               <div class="adm-c-sectionHeader__label__title fs16__medium">Correspondence Address Details
               <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
               </div>
            </div>
         </div>
      </div>
      <div class="adm-c-readOnly__screen__container">
         <ul class="adm-c-readOnly__screen__container__grid col2">
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">House / Flat No</div>
               <div class="field-value"><?= $subjectExpertAddress['permanentAddress']['address1']; ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Street / Village</div>
               <div class="field-value"><?= $subjectExpertAddress['permanentAddress']['address2']?> <?=(!empty($studentAddress['permanentAddress']['address2'])) ? ','.$studentAddress['permanentAddress']['address2'] : '' ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Village/Ward No/Landmark</div>
               <div class="field-value"> <?= $subjectExpertAddress['permanentAddress']['address3']?> <?=(!empty($studentAddress['permanentAddress']['address3'])) ? ','.$studentAddress['permanentAddress']['address3'] : '' ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Country</div>
               <div class="field-value"> <?= \common\models\location\State::getName($subjectExpertAddress['permanentAddress']['country_code']) ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">State</div>
               <div class="field-value"> <?= \common\models\location\State::getName($subjectExpertAddress['permanentAddress']['state_code']) ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">District</div>
               <div class="field-value"> <?= \common\models\location\District::getName($subjectExpertAddress['permanentAddress']['district_code']) ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Pincode</div>
               <div class="field-value"> <?= $subjectExpertAddress['permanentAddress']['pincode']; ?></div>
            </li>
         </ul>
      </div>
   </div>
</div>

<?php endif; ?>