<?php 
use common\models\caching\ModelCache;
use common\models\MstUniversity;
use common\models\MstQualification;
use common\models\SubjectExpertQualification;

$memberQualifications = [];
if(!empty($model)){
    $memberQualifications = SubjectExpertQualification::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
}
$subjectExpertQualification = \common\models\SubjectExpertQualification::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<?php if(!empty($subjectExpertQualification)): ?>
    <div class="clearfix"></div>



<div class="u-generic__box design2">
   <div class="adm-c-readOnly__screen design1">
      <div class="adm-c-sectionHeader design4">
         <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
               <div class="adm-c-sectionHeader__label__title fs16__medium">Qualification Details 
               <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
               </div>
            </div>
         </div>
      </div>
      <?php foreach($subjectExpertQualification as $qualification): ?> 
      <div class="adm-c-readOnly__screen__container">
         <ul class="adm-c-readOnly__screen__container__grid col2">
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Board/University</div>
               <div class="field-value"><?=$qualification['board_university'] ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Qualification Degree</div>
               <div class="field-value"><?= $qualification['qualification_degree'] ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Division</div>
               <div class="field-value"><?= $qualification['division'] ? SubjectExpertQualification::getDivisionDropdown()[$qualification['division']] : 'Nil' ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Subjects</div>
               <div class="field-value"> <?= $qualification['subject'] ? $qualification['subject'] : 'Nil' ?></div>
            </li>
          
         </ul>
      </div>
      <?php endforeach; ?>
   </div>
</div>
 
<?php endif; ?>