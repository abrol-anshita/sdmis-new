<?php
   use \yii\helpers\Url;
   use yii\bootstrap\ActiveForm;
   
   $this->title = 'Download Sheet';
   $this->params['breadcrumbs'][] = ['label' => 'Download Sheet'];
   $roleId = Yii::$app->user->identity->role_id;
   $this->registerJs("AttendanceController.getSubExamCenter()");
   $this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   
   ?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
   <div class="adm-c-alert__customized">   <?= $this->render('/layouts/partials/flash-message.php') ?></div>
   <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
      <div class="adm-basicBlock white adm-u-pad20_25">
         <?php
            $form = ActiveForm::begin([
            'id' => 'download-attendance-form',
            'options' => [
            'autocomplete' => 'off'
            ]]);
            ?>
         <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <div class="form-grider cop-form design1 field-addressexportsearch-type required">
               <div class="cop-form--container">
                  <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?php if ($roleId == common\models\Role::ROLE_SUPERADMIN): ?>    
                        <select class="chzn-select regional-center" name="regionalCenter" required="required">
                            <option value="">Select Regional Center</option>
                            <?php foreach (\common\models\Regional::getRegionalCenterDropdown() as $key => $value): ?>
                            <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?> 
                        </select>
                  </div>
               </div>
            </div>
      
        
            <div class="form-grider cop-form design1 field-addressexportsearch-type required">
               <div class="cop-form--container">
                  <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <select class="chzn-select sub-exam-center" name="subExamCenterCode" required="required">
                        <option value="">Select Sub Exam Center</option>
                     </select>
                 </div>
              </div>
            </div>
      </div>
      <?php else: ?>
      <div class="col-md-4 col-sm-6 ">
         <select class="chzn-select" name="subExamCenterCode" required="required">
            <option value="">Select Sub Exam Center</option>
            <?php foreach ($subExamCenterList as $key => $value): ?>
            <option value="<?= $key ?>"><?= $value ?></option>
            <?php endforeach; ?>
         </select>
      </div>
      <?php endif; ?>
      <?php if(isset($publicExamCenterModel['public_exam_center_type']) && !empty($publicExamCenterModel['public_exam_center_type'])): ?>
      <div class="col-md-4 col-sm-6 ">
         <select class="chzn-select gender" name="gender" required="required">
            <option value="<?= common\models\Student::GENDER_MALE ?>">Male</option>
            <option value="<?= common\models\Student::GENDER_FEMALE ?>">Female</option>
         </select>
      </div>
      <?php endif; ?>
     
         <button type="submit" class="btn btn-primary adm-u-pad10_30 theme-button mb-3">Download</button>
     
      <?php ActiveForm::end(); ?>
   </div>
</div>
</div>
</div>

