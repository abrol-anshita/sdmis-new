<?php 
use common\models\caching\ModelCache;
use yii\helpers\ArrayHelper;
$oldStudyCenter = \common\models\StudyCenter::findById($model->previous_details, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]); 
$oldMediums = \common\models\StudyCenterMedium::findByStudyCenterId($model->previous_details,['resultCount' => ModelCache::RETURN_ALL]);
$old_mediums = '';
foreach($oldMediums as $medium){
   $medium =  common\models\Medium::findByCode($medium['study_medium_code']);
   $old_mediums = $old_mediums . ", ". $medium['name'];
}

$newMediums = \common\models\StudyCenterMedium::findByStudyCenterId($model->updated_details,['resultCount' => ModelCache::RETURN_ALL]);
$new_mediums = '';
foreach($newMediums as $medium){
   $medium =  common\models\Medium::findByCode($medium['study_medium_code']);
   $new_mediums = $new_mediums . ", ". $medium['name'];
}

$oldCourses = \common\models\StudyCenterCourse::findByStudyCenterId($model->previous_details,['resultCount' => ModelCache::RETURN_ALL]);
$old_courses = '';
foreach($oldCourses as $course){
   $course =  common\models\Course::findByCode($course['course_code']);
   $old_courses = $old_courses . ", ". $course['name'];
}

$newCourses = \common\models\StudyCenterCourse::findByStudyCenterId($model->updated_details,['resultCount' => ModelCache::RETURN_ALL]);
$new_courses = '';
foreach($newCourses as $course){
   $course =  common\models\Course::findByCode($course['course_code']);
   $new_courses = $new_courses . ", ". $course['name'];
}

//print_r($oldStudyCenter);exit;
$newStudyCenter = \common\models\StudyCenter::findById($model->updated_details, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
$studyCenterTypes = common\models\StudyCenter::getStudyCenterType();
?>
<ul class="is__review-section__list">
    <li><span class="is__review-section__list--field">State </span>
        <span class="is__review-section__list--detail"><?= isset($oldStudyCenter->stateCode->name) ? $oldStudyCenter->stateCode->name : ''; ?></span>
    </li>
    <li><span class="is__review-section__list--field">State </span>
        <span class="is__review-section__list--detail"><?= isset($newStudyCenter->stateCode->name) ? $newStudyCenter->stateCode->name : ''; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">District</span>
        <span class="is__review-section__list--detail"><?= isset($oldStudyCenter->districtCode->name) ? $oldStudyCenter->districtCode->name : ''; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">District</span>
        <span class="is__review-section__list--detail"><?= isset($newStudyCenter->districtCode->name) ? $newStudyCenter->districtCode->name : ''; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Regional Center</span>
        <span class="is__review-section__list--detail"> <?= isset($oldStudyCenter->regional_center_code) ? $oldStudyCenter->regional_center_code : ''; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Regional Center</span>
        <span class="is__review-section__list--detail"> <?= isset($newStudyCenter->regional_center_code) ? $newStudyCenter->regional_center_code : ''; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Category</span>
        <span class="is__review-section__list--detail"> <?= isset($studyCenterTypes[$oldStudyCenter->study_center_type]) ? $studyCenterTypes[$oldStudyCenter->study_center_type] :'-' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Category</span>
        <span class="is__review-section__list--detail"> <?= isset($studyCenterTypes[$newStudyCenter->study_center_type]) ? $studyCenterTypes[$newStudyCenter->study_center_type] :'-' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Medium </span>
        <span class="is__review-section__list--detail"><?= trim($old_mediums, ','); ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Medium </span>
        <span class="is__review-section__list--detail"><?= trim($new_mediums, ','); ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Course</span>
        <span class="is__review-section__list--detail"> <?= trim($old_courses, ','); ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Course</span>
        <span class="is__review-section__list--detail"> <?= trim($new_courses, ',') ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Science</span>
        <span class="is__review-section__list--detail">   <?= $oldStudyCenter->is_science == 1 ? 'Yes' : 'No'; ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Science</span>
        <span class="is__review-section__list--detail">   <?= $newStudyCenter->is_science == 1 ? 'Yes' : 'No';; ?></span>
    </li>
</ul>
