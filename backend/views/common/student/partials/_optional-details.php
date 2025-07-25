<?php
use common\models\Student;
use common\models\caching\ModelCache;

$listTypeModel = common\models\ListType::find()->asArray()->all();
$list = yii\helpers\ArrayHelper::map($listTypeModel, 'id', 'name');

$studentProfile = \common\models\StudentProfile::findByStudentId($model->id, [
  'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
]);

// if($model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY){
//   $studentProfile = \common\models\StudentProfile::findByStudentId($model->id, [
//       'isNotNullAgniveerBatchId' => true,
//       'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
//   ]);
// }
?>

<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Optional Details</div>
        </div>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
      <ul class="adm-c-readOnly__screen__container__grid col2">
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Social Category</div>
          <div class="field-value">
            <?= isset($list[$model->social_class_id]) ? $list[$model->social_class_id] : $model->social_class_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Disability</div>
          <div class="field-value">
            <?= isset($list[$model->disability_id]) ? $list[$model->disability_id] : $model->disability_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Disadvantaged Group</div>
          <div class="field-value">
            <?= isset($list[$model->disadvantage_group_id]) ? $list[$model->disadvantage_group_id] : $model->disadvantage_group_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Mother Tongue</div>
          <div class="field-value">
            <?= isset($list[$model->mother_tongue_id]) ? $list[$model->mother_tongue_id] : $model->mother_tongue_id  ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Nationality</div>
          <div class="field-value">
            <?= isset($list[$model->nationality_id]) ? $list[$model->nationality_id] : $model->nationality_id  ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Religion</div>
          <div class="field-value">
            <?= isset($list[$model->religion_id]) ? $list[$model->religion_id] : $model->religion_id  ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Father's Qualification</div>
          <div class="field-value">
            <?= isset($list[$studentProfile->father_edu_qualification_id]) ? $list[$studentProfile->father_edu_qualification_id] : $studentProfile->father_edu_qualification_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Mother's Qualification</div>
          <div class="field-value">
            <?= isset($list[$studentProfile->mother_edu_qualification_id]) ? $list[$studentProfile->mother_edu_qualification_id] : $studentProfile->mother_edu_qualification_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Place of Residence</div>
          <div class="field-value">
            <?= isset($list[$model->residence_place_id]) ? $list[$model->residence_place_id] : $model->residence_place_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Your Geographical Area</div>
          <div class="field-value">
            <?= isset($list[$model->geographical_area_id]) ? $list[$model->geographical_area_id] : $model->geographical_area_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Employment</div>
          <div class="field-value">
            <?= isset($list[$model->employment_id]) ? $list[$model->employment_id] : $model->employment_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Extra Curricular</div>
          <div class="field-value">
            <?= isset($list[$model->extra_curricular_id]) ? $list[$model->extra_curricular_id] : $model->extra_curricular_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Annual Family Income</div>
          <div class="field-value">
            <?= isset($list[$model->annual_family_income_id]) ? $list[$model->annual_family_income_id] : $model->annual_family_income_id?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Economically Backward <br/>Class</div>
          <div class="field-value">
            <?= isset($list[$model->economically_backward_class_id]) ? $list[$model->economically_backward_class_id] : $model->economically_backward_class_id ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Previous Qualification</div>
          <div class="field-value">
            <?= \common\models\ListType::getListTypeName($model->previous_qualification_id) ?>
          </div>
        </li>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Previous Qualification <br> Status</div>
          <div class="field-value">
            <?= !empty($model->previous_qualification_status) ? 'Passed' : 'Failed/Compartment' ?>
          </div>
        </li>
        <?php if($model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY && is_object($studentProfile)):?>
        <li class="adm-c-readOnly__screen__container__list">
          <div class="field-label">Batch Number</div>
          <div class="field-value">
            <?= isset($list[$studentProfile->agniveer_batch_id]) ? $list[$studentProfile->agniveer_batch_id] : '' ?>
          </div>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>
