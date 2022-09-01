<?php 
use common\models\caching\ModelCache;

$subjectExpertEmployment = \common\models\SubjectExpertEmployment::findBySubjectExpertId($model->id, ['resultCount' => ModelCache::RETURN_ALL]);
?>
<?php if(!empty($subjectExpertEmployment)): ?>
    <div class="clearfix"></div>
    
<div class="u-generic__box design2">
   <div class="adm-c-readOnly__screen design1">
      <div class="adm-c-sectionHeader design4">
         <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
               <div class="adm-c-sectionHeader__label__title fs16__medium">Employment Details
               <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
               </div>
            </div>
         </div>
      </div>
      <?php foreach($subjectExpertEmployment as $employment): ?>
      <div class="adm-c-readOnly__screen__container">
         <ul class="adm-c-readOnly__screen__container__grid col2">
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Office Name</div>
               <div class="field-value"><?=$employment['office_name'] ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Designatione</div>
               <div class="field-value"><?= $employment['designation'] ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">Start Date</div>
               <div class="field-value"><?= date('d-m-Y', strtotime($employment['start_date'])) ?></div>
            </li>
            <li class="adm-c-readOnly__screen__container__list">
               <div class="field-label">End Date</div>
               <div class="field-value"><?= date('d-m-Y', strtotime($employment['end_date'])) ?></div>
            </li>
          
         </ul>
      </div>
      <?php endforeach; ?>
   </div>
</div>
 
 
  
<?php endif; ?>