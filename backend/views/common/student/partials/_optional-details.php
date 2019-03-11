<?php

$listTypeModel = common\models\ListType::find()->asArray()->all();
$list = yii\helpers\ArrayHelper::map($listTypeModel, 'id', 'name');

?>

<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Optional Details </span></div> 
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">Social Category</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->social_class_id]) ? $list[$model->social_class_id] : $model->social_class_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Disability</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->disability_id]) ? $list[$model->disability_id] : $model->disability_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Disadvantaged Group</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->disadvantage_group_id]) ? $list[$model->disadvantage_group_id] : $model->disadvantage_group_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Mother Tongue</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->mother_tongue_id]) ? $list[$model->mother_tongue_id] : $model->mother_tongue_id  ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Nationality</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->nationality_id]) ? $list[$model->nationality_id] : $model->nationality_id  ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Religion</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->religion_id]) ? $list[$model->religion_id] : $model->religion_id  ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Father's Qualification</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->father_educational_qualification_id]) ? $list[$model->father_educational_qualification_id] : $model->father_educational_qualification_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Mother's Qualification</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->mother_educational_qualification_id]) ? $list[$model->mother_educational_qualification_id] : $model->mother_educational_qualification_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Place of Residence</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->residence_place_id]) ? $list[$model->residence_place_id] : $model->residence_place_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Your Geographical Area</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->geographical_area_id]) ? $list[$model->geographical_area_id] : $model->geographical_area_id ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Employment</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->employment_id]) ? $list[$model->employment_id] : $model->employment_id ?></span>
    </li>
     <li>
        <span class="is__review-section__list--field">Extra Curricular</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->extra_curricular_id]) ? $list[$model->extra_curricular_id] : $model->extra_curricular_id ?></span>
    </li>

     <li>
        <span class="is__review-section__list--field">Annual Family Income</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->annual_family_income_id]) ? $list[$model->annual_family_income_id] : $model->annual_family_income_id?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Economically Backward Class</span>
        <span class="is__review-section__list--detail"><?= isset($list[$model->economically_backward_class_id]) ? $list[$model->economically_backward_class_id] : $model->economically_backward_class_id ?></span>
    </li>
     <li>
        <span class="is__review-section__list--field">Previous Qualification</span>
        <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($model->previous_qualification_id) ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Previous Qualification Status</span>
        <span class="is__review-section__list--detail"><?= !empty($model->previous_qualification_status) ? 'Passed' : 'Failed/Compartment' ?></span>
    </li>

</ul>