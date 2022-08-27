<?php 
   use common\models\caching\ModelCache;
   $subjectExpertDetail = \common\models\SubjectExpertDetail::findBySubjectExpertId($model->id, [
       'selectCols' => ['subject.name as subject_name', 'course.name as course_name', 'medium.name as medium_name'],
       'joinSubject' => true,
       'joinCourse' => true,
       'joinMedium' => true,
       'isActive' => true,
       'resultCount' => ModelCache::RETURN_ALL
   ]);
   
   $subjectArr = [];
   foreach($subjectExpertDetail as $subject) {
       // $subjectName = \common\models\Medium::getName($subject['medium_code']);
       $subjectName = trim($subject['subject_name']);
       if (!isset($subjectArr[$subjectName])) {
           $subjectArr[$subjectName] = ['course' => [$subject['course_name']], 'medium' => [$subject['medium_name']]];
       } else {
           $subjectArr[$subjectName]['course'][] = $subject['course_name'];
           if (!in_array($subject['medium_name'], $subjectArr[$subjectName]['medium'])) {
               $subjectArr[$subjectName]['medium'][] = $subject['medium_name'];
           }
       }
   }
   ?>
<?php if(!empty($subjectExpertDetail)): ?>
<div class="clearfix"></div>
<div class="adm-c-readOnly__screen design1">
   <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">Subject Details 
            <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
            </div>
         </div>
      </div>
   </div>
   <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
         <div class="adm-c-tableGrid__container">
            <div class="adm-c-tableGrid__box table-responsive withScroll" tabindex="2" style="overflow: hidden; outline: none;">
               <table class="table">
                  <thead>
                     <tr>
                     <th>Sr No</th>
                     <th>Sr No</th>
                     <th>Subject</th>
                     <th>Course</th>
                       <th>Medium</th>
                     </tr>
                  </thead>
                  <tbody>
                  <?php $srNo=1; foreach($subjectArr as $subjectName => $subjectData): ?>
                    <tr>
                    <td><?=($srNo++)?></td>
                    <td><?=($subjectName)?></td>
                    <td><?=(implode(', ', $subjectData['course']))?></td>
                    <td><?=(implode(', ', $subjectData['medium']))?></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </section>
</div>

<?php endif; ?>
<style>
   table {
   width: 100%;
   }
   td, th {
   width: 25%;
   position: relative;
   padding: 12px;        
   border: 1px solid #f2f2f2;
   }
   td {
   color: #3c9cc9;
   }
</style>