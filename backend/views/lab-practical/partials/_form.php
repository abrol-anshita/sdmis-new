<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Course;
use common\models\Medium;
use common\models\Subject;
use common\models\LabPractical;

$this->registerJs('ExaminerController.upload()');
$this->registerJs('CommonStudentController.getlabSubject()');
$subject = Subject::getSubjectDropdown(null, [
            'tradeIsNull' => true,
            'isSecSrSecOnly'=>TRUE,
            'isPractical'=> 1
        ]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'LabPracticalForm',
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);
?>



<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">


        <?=
        $form->field($model, 'title', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Title',
            'maxlength' => true,
        ])->label('Title'); 
        ?>

     <?=
        $form->field($model, 'url',[
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'YouTube Video Url',
            'autocomplete' => 'off',
        ])->label('YouTube Video Url');  

        ?>
 
 

      <?=
        $form->field($model, 'course_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(
            [Course::SECONDARY => 'Secondary', Course::SENIOR_SECONDARY => 'Sr. Secondary'], ['class' => 'chzn-select course_code', 'prompt' => 'Select']
    )->label('Course');
        ?>
      <?=
        $form->field($model, 'medium_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(
            Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select']
        )->label('Medium');
        ?>


   <?=
        $form->field($model, 'subject_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(
             $subject, ['class' => 'chzn-select subject_code', 'prompt' => 'Select']
            )->label('Subject');

        ?>
      <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(
            LabPractical::getType(), ['class' => 'chzn-select']
         )->label('Content Type');
        ?>
        
    <?php
//        $form->field($model, 'is_chapter', [
//            'options' => ['class' => 'form-grider cop-form design1'],
//            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
//            'errorOptions' => ['class' => ' cop-form--help-block'],
//            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
//        ])->textInput([
//            'autofocus' => true,
//            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
//            'autocomplete' => 'off',
//            'placeholder' => 'Chapter No'
//        ])->label('Chapter No');
    ?>
       <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
         )->label('Status');
        ?>
        
        <?=
                $form->field($model, 'file', [
                    'template' => "{label}\n <div class='form-group'>
                                    <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                    'options' => ['class' => 'adm-c-sectionHeader__label__title fs16__medium'],
                    'labelOptions' => ['class' => 'head-wrapper ']])
                ->fileInput(['class' => 'hide filepicker',])
                
                ->label('Select File (Select Video Image)');
                ?>
 </div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'user-button']) ?>
        <a href="<?= Url::toRoute(['lab-practical/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
    </div>


<?php ActiveForm::end(); ?>