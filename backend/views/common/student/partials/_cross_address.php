<?php 
$studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
?>
<?php if(!empty($studentAddress) && !empty($studentAddress['correspondenceAddress'])): ?>

<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Correspondence Address Details </div>
        </div>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">House/Door/Flat No.</div>
          <div class="field-value">
            <?= $studentAddress['correspondenceAddress']['house_number']; ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Street/Village/Ward No</div>
          <div class="field-value">
            <?= $studentAddress['correspondenceAddress']['street']; ?>
            <?= (!empty($studentAddress['correspondenceAddress']['village'])) ? ','.$studentAddress['correspondenceAddress']['village'] : '' ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">State</div>
          <div class="field-value">
            <?= \common\models\location\State::getName($studentAddress['correspondenceAddress']['state_code']) ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">District</div>
          <div class="field-value">
            <?= \common\models\location\District::getName($studentAddress['correspondenceAddress']['district_code']) ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Pincode</div>
          <div class="field-value">
            <?= $studentAddress['correspondenceAddress']['pincode']; ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Telephone</div>
          <div class="field-value">
            <?= $studentAddress['correspondenceAddress']['std_code'].' '.$studentAddress['correspondenceAddress']['telephone'] ?>
          </div>
        </li>
        <?php if (!empty($model->nearest_post_office)) :
            $postOfficeDetail = json_decode($model->nearest_post_office, true);
            if (is_array($postOfficeDetail) && isset($postOfficeDetail['Name'])):
        ?>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Nearest Post Office</div>
          <div class="field-value">
            <?=$postOfficeDetail['Name']?>
            ,
            <?=$postOfficeDetail['BranchType']?>
          </div>
        </li>
        <?php endif; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<?php else : ?>
    <div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Correspondence Address Details </div>
        </div>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">House/Door/Flat No.</div>
          <div class="field-value">
            
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Street/Village/Ward No</div>
          <div class="field-value">
                      </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">State</div>
          <div class="field-value">
                      </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">District</div>
          <div class="field-value">
                      </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Pincode</div>
          <div class="field-value">
            
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Telephone</div>
          <div class="field-value">
                      </div>
        </li>
        
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Nearest Post Office</div>
          <div class="field-value">
            
          </div>
        </li>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>
