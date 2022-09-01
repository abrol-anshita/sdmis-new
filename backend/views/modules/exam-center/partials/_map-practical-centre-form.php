<?php

use common\models\Block;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\ExamCentrePracticalSubject;
$subjectList = [];
$this->registerJs("ExamCenterController.getAllExamCenterSubject();");
$this->registerJs("ExamCenterController.getPracticalCenterNStudents();");
?>

<?php
$form = ActiveForm::begin([
            'id' => 'regionalCenterForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="col-md-12 col-sm-12 col-xs12 cmt-20">
    <div class="adm-basicBlock white adm-u-pad20_25">
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
<?= Html::activeHiddenInput($model, 'examCentreCode', ['class' => 'examCentreCode']) ?>

        <?=
            $form->field($model, 'course', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
            ->dropDownList([3 => 'Secondary' , 4 => 'Sr Secondary'], ['class' => 'chzn-select course', 'prompt' => 'Select Course']
            )->label('Course');
        ?>
    
  
        <?=
            $form->field($model, 'subject_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
            ->dropDownList($subjectList, ['class' => 'chzn-select subject', 'prompt' => 'Select Subject']
            )->label('Subjects');
        ?>
 
        <?=
            $form->field($model, 'examPracticalCenterCode', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
            ->dropDownList([], ['class' => 'chzn-select practicalCentre', 'prompt' => 'Select Prcatical Centre']
            )->label('Practical Centre');
        ?>
 
            <?=
                $form->field($model, 'date', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
           ])->textInput([
                    'autofocus' => false,
                    'class' => 'start__date cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Date'
                ])->label("Practical Date");
            ?>    
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="form-group field-mappracticalcentreform-student">
            <label class="control-label" for="mappracticalcentreform-student">Students</label>
            <div class="student">

            </div>
        </div>        
    </div>
</div>
        <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton('Create' , ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
        <a href="<?= Url::toRoute(['modules/exam-center/map-practical-centre/index']) ?>" class="btn adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
    </div>
    </div>
</div>
    
        
<?php ActiveForm::end(); ?>