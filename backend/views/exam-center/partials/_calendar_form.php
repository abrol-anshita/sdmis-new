<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$days = [
    'monday' => 'Monday',
    'tuesday' => 'Tuesday',
    'wednesday' => 'Wednesday',
    'thursday' => 'Thursday',
    'friday' => 'Friday',
    'saturday' => 'Saturday',
    'sunday' => 'Sunday'
];

$monthPickerList = [];
for ($i = 0; $i <= 4; ++$i) {
    $time = strtotime(sprintf('+%d months', $i));
    $value = date('Y-m', $time);
    $label = date('F Y', $time);
    $monthPickerList[$value] = $label;
}

$model->exam_center_code = $examCenterModel['code'];
?>
<?php
$form = ActiveForm::begin([
            'id' => 'examCenterCalForm',
            'options' => [
                
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?php if (Yii::$app->user->hasAdminRole()): ?> 
        <?=
            $form->field($model, 'exam_center_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])  ->dropDownList(
                \common\models\ExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Center']
        )->label('Exam Center Name');
        ?>

    <?php else: ?> 
        <?= Html::activeHiddenInput($model, 'exam_center_code') ?>
    <?php endif; ?>
    <?=
        $form->field($model, 'start_month', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            $monthPickerList, ['class' => 'chzn-select', 'prompt' => 'Select Month']
    )->label('Start Month');
    ?>

    <?=
        $form->field($model, 'end_month', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            $monthPickerList, ['class' => 'chzn-select', 'prompt' => 'Select Month']
    )->label('End Month');
    ?>
 
    <?=
        $form->field($model, 'days', [
            'options' => ['class' => 'form-grider cop-form design1 sumoselectbox'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(
            $days, ['class' => 'sumo-select', 'multiple' => 'multiple']
    )->label('Days');
    ?>


    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="form-group">
                <div class="grouping equal-button grouping__leftAligned">
                    <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'btn theme-button adm-u-pad15_22 text-light', 'name' => 'button']) ?>
                    <a href="<?= yii\helpers\Url::toRoute(['exam-center/calendar',  'guid' => $examCenterModel['guid']]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Back</a>         
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>