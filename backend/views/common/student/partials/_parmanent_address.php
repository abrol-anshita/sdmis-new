<?php 
$studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
?>
<?php if(!empty($studentAddress) && !empty($studentAddress['permanentAddress'])): ?>

<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Permanent Address Details </div>
        </div>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">House/Door/Flat No.</div>
          <div class="field-value">
            <?= $studentAddress['permanentAddress']['house_number']; ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Street/Village/Ward No</div>
          <div class="field-value">
            <?= $studentAddress['permanentAddress']['street']?>
            <?=(!empty($studentAddress['permanentAddress']['village'])) ? ','.$studentAddress['permanentAddress']['village'] : '' ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">State</div>
          <div class="field-value">
            <?= \common\models\location\State::getName($studentAddress['permanentAddress']['state_code']) ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">District </div>
          <div class="field-value">
            <?= \common\models\location\District::getName($studentAddress['permanentAddress']['district_code']) ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Pincode </div>
          <div class="field-value">
            <?= $studentAddress['permanentAddress']['pincode']; ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Telephone</div>
          <div class="field-value">
            <?= $studentAddress['permanentAddress']['std_code'].' '.$studentAddress['permanentAddress']['telephone'] ?>
          </div>
        </li>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>
