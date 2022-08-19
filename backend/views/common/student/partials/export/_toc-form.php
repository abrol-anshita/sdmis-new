<?php
   $form = \yii\bootstrap\ActiveForm::begin([
               'id' => 'StudentTocForm',
               'options' => [
                   'class' => '',
                   'autocomplete' => 'off'
               ],
           ]);
   ?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
   <div class="form-grider design1">
      <div class="head-wrapper">
         <div class="head-wrapper__title label-required">
            <div class="head-wrapper__title-label fs14__medium">Academic Year</div>
            <span class="is__form__label--title"> </span>
         </div>
      </div>
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown([
                               'disallowStatus' => true,
                                       'isAllowFilter' => 1
                                   ]), [
                               'class' => 'chzn-select',
                               'required' => TRUE,
                               'prompt' => 'Select Academic Year'
                           ]);
               ?>
         </div>
      </div>
   </div>
   <div class="form-grider design1">
      <div class="head-wrapper">
         <div class="head-wrapper__title label-required">
            <div class="head-wrapper__title-label fs14__medium">Stream</div>
            <span class="is__form__label--title"> </span>
         </div>
      </div>
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?php
               $params = [];
               if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                   $params['inStreamCode'] = [\common\models\Stream::STREAM_1CODE, \common\models\Stream::STREAM_2CODE];
               }
               
               if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
                   $params['inStreamCode'] = [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE];
               }
               ?>
            <?=
               yii\bootstrap\Html::dropDownList('block_code', NULL, common\models\Block::getBlockStreamDropdown($params), [
                   'class' => 'chzn-select',
                   'required' => TRUE
               ]);
               ?>
         </div>
      </div>
   </div>
   <div class="form-grider design1">
      <div class="head-wrapper">
         <div class="head-wrapper__title label-required">
            <div class="head-wrapper__title-label fs14__medium">Start Date</div>
            <span class="is__form__label--title"> </span>
         </div>
      </div>
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               yii\bootstrap\Html::textInput('from_date', '', [
                   'autofocus' => false,
                   'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 start__date',
                   'placeholder' => 'From Date',
               ]);
               ?>
         </div>
      </div>
   </div>
   <div class="form-grider design1">
      <div class="head-wrapper">
         <div class="head-wrapper__title label-required">
            <div class="head-wrapper__title-label fs14__medium">End Date</div>
            <span class="is__form__label--title"> </span>
         </div>
      </div>
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               yii\bootstrap\Html::textInput('to_date', '', [
               'autofocus' => false,
               'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 end__date',
               'placeholder' => 'To Date',
               ]);
               ?>
         </div>
      </div>
   </div>
   <div class="form-grider design1">
      <div class="head-wrapper">
         <div class="head-wrapper__title label-required">
            <div class="head-wrapper__title-label fs14__medium">Regional Center</div>
            <span class="is__form__label--title"> </span>
         </div>
      </div>
      <div class="cop-form--container">
         <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
               yii\bootstrap\Html::dropDownList('regional_code', NULL, common\models\Regional::getRegionalCenterDropdown(), [
                   'prompt' => 'Select Regional Center',
                   'class' => 'chzn-select',
               ]);
               ?>
         </div>
      </div>
   </div>
</div>
<div class="row">
   <div class="col-md-12 col-xs-12">
      <div class="form-group">
         <div class="grouping equal-button grouping__leftAligned">
            <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3 pull-right', 'name' => 'button']) ?>
         </div>
      </div>
   </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>