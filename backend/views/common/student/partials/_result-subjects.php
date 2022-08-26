<?php
   use common\models\StudentResult;
   use common\models\Student;
   
   $url = 'student';
   if (Yii::$app->user->hasMakerRole()) {
       $url = 'modules/maker';
   }
   if (Yii::$app->user->hasVerifierRole()) {
       $url = 'modules/verifier';
   }
   
   $subjectParams = [
       'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
       'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
   //    'orderBy' => ['student_result.subject_code' => SORT_ASC],
      
   ];
   $studentSubjects = StudentResult::findByStudentId($model->id, $subjectParams);
   ?>
<div class="adm-c-readOnly__screen design1">
   <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">Subject Details</div>
         </div>
      </div>
   </div>
   <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
         <div class="adm-c-tableGrid__container">
            <div class="adm-c-tableGrid__box table-responsive withScroll">
               <table class="table">
                  <thead>
                     <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Result Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php if(!empty($studentSubjects)): ?>
                     <?php foreach($studentSubjects as $key => $subject): $other = '';?>
                     <tr>
                        <td><?= ++$key; ?></td>
                        <td><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></td>
                        <td><?php  
                           if(in_array($subject->subject_code, StudentResult::getTalentSubjectCodes())){
                               if(isset($subject->other_name) && !empty($subject->other_name)){
                                   $other = ' -' .$subject->other_name;
                               }
                              echo StudentResult::getTalentDropDown()[$subject->grade].$other;
                           }
                           elseif(in_array($subject->subject_code, StudentResult::getVirtueSubjectCodes())){
                              echo StudentResult::getVirtueDropDown()[$subject->grade] ;
                           }
                           else{
                               echo StudentResult::getGradeDropDown()[$subject->grade]; 
                           }?></td>
                     </tr>
                     <?php endforeach; ?>
                     <!--                                <tr>
                        <td><?= ++$key; ?></td>
                        <td>Overall Result</td>
                        <td><?php// echo StudentResult::getResultDropDown()[$subject->student->is_result];
                           ?></td>
                        
                        </tr>-->
                     <?php else: ?> 
                     <tr>No subject(s) Found.</tr>
                     <?php endif; ?>
                  </tbody>
                  <td>
               </table>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- <div class="is__review-section">
   <div class="is__review-section--title"><span class="text">Overall Result</span></div>
   <div class="table__structure">
       <div class="table-responsive">
           <table class="table">
               <thead>
                   <tr>
                     
                       <th>Overall</th>
                       <th><?php //echo StudentResult::getResultDropDown()[$subject->student->is_result];?></th>
                     
                   </tr>
               </thead>
              
       </table>
   </div>
   </div>   
   </div>-->