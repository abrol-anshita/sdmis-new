<?php

use common\models\Block;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\ExamCentrePracticalSubject;
$subjectList = [];
$this->registerJs("ExamCenterController.getAllExamCenterSubject();");
$this->registerJs('BlockDateController.createUpdate();');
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
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
<?= Html::activeHiddenInput($model, 'exam_center_code', ['class' => 'examCentreCode']) ?>

        <?=
            $form->field($model, 'block_code', [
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
            $form->field($model, 'from_date', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
           ])->textInput([
                'autofocus' => true,
                'class' => 'from__date cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'From Date'
            ])->label(False)
        ?>
    
        <?=
            $form->field($model, 'to_date', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
           ])->textInput([
                'autofocus' => true,
                'class' => 'to__date cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'To Date'
            ])->label(False)
        ?>
        <div class="adm-u-flexed adm-u-justify-start cmt-20">
            <?= Html::submitButton('Create List' , ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
            <a href="<?= Url::toRoute(['modules/exam-center/ode-practical-list/index']) ?>" class="btn adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
        </div>
    </div>
<?php ActiveForm::end(); ?>