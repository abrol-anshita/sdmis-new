<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('TmaController.createUpdate()');
?>
<?php
$form = ActiveForm::begin([
    'id' => 'tmaDetailForm',
    'options' => [
        'autocomplete' => 'off'
    ],
]);
$questionCount = 6; // to constant  
// if(!empty($model->question) && !empty($model->question[0])){
//     $questionCount = count($model->question);
// }

?>
<?= Html::activeHiddenInput($model, 'id') ?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

    <?=
    $form->field($model, 'academic_year_code', [
        'options' => ['class' => 'form-grider cop-form design1'],
        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
        'errorOptions' => ['class' => ' cop-form--help-block'],
        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
    ])->dropDownList(
        common\models\AcademicYear::getAcademicYearsForFilter(),
        ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
    )->label('Academic Year');
    ?>

    <?=
    $form->field($model, 'subject_code', [
        'options' => ['class' => 'form-grider cop-form design1'],
        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
        'errorOptions' => ['class' => ' cop-form--help-block'],
        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
    ])->dropDownList(
        common\models\Subject::getSubjectDropdown(),
        ['class' => 'chzn-select', 'prompt' => 'Select Subject']
    )->label('Subject');
    ?>
    <?=
    $form->field($model, 'status', [
        'options' => ['class' => 'form-grider cop-form design1'],
        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
        'errorOptions' => ['class' => ' cop-form--help-block'],
        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
    ])->dropDownList(
        ['1' => 'Active', '0' => 'Inactive'],
        ['class' => 'chzn-select']
    )->label('Status');
    ?>
</div>
<div class="head-wrapper">
    <div class="head-wrapper__title">
        <div class="head-wrapper__title-label fs14__medium" style="font-size: 18px;padding-bottom: 18px;">Questions And Marks</div>
    </div>
</div>

<div class="question-data adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col3 row">
    <?php
    for ($i = 1; $i <= $questionCount; $i++) :
        $questionString = 'question[' . $i . '][question_no]';
        $maxMarksString = 'question[' . $i . '][max_marks]';
    ?>
        
        <?=''
        // $form->field($model, 'question[0][question_no]', [
        //     'options' => ['class' => 'form-grider cop-form design1'],
        //     'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
        //     'errorOptions' => ['class' => ' cop-form--help-block'],
        //     'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        // ])->textInput([
        //     'autofocus' => true,
        //     'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
        //     'autocomplete' => 'off',
        //     'placeholder' => 'Question Number-1',
        //     'id' => 'question_no-input'
        // ])->label('Question Number-1');
        ?>

        <!-- question_no -->
        <?= Html::activeHiddenInput($model, $questionString, ['value' => $i]) ?>
        <?=
        $form->field($model, $maxMarksString, [
            'options' => ['class' => 'form-grider cop-form design1 js-question-max-marks js-question-max-marks-' . $i],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Max Marks',
            'maxlength' => true,
        ])->label('Question No. ' . $i . ' Max Marks');
        ?>

    <?php endfor; ?>
</div>
<!-- <div class="form-grider cop-form design1">
    <span class=" btn theme-button adm-u-pad15_10 text-light mb-2 add-question">ADD</span>
</div> -->

<div class="adm-u-flexed adm-u-justify-start cmt-20">
    <?= Html::submitButton('Create', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'user-button']) ?>
    <a href="<?= Url::toRoute(['tma-detail/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
</div>

<?php ActiveForm::end(); ?>