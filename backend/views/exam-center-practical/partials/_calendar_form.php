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
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<?php if (Yii::$app->user->hasAdminRole()): ?>
    <?=
            $form->field($model, 'exam_center_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                    common\models\ExamCentrePractical::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Center']
            )->label('Exam Center Name');
    ?>
<?php else: ?> 
    <?= Html::activeHiddenInput($model, 'exam_center_code') ?>
<?php endif; ?>
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
                $form->field($model, 'start_month', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $monthPickerList, ['class' => 'chzn-select', 'prompt' => 'Select Month']
                )->label('Start Month');
        ?>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
                $form->field($model, 'end_month', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $monthPickerList, ['class' => 'chzn-select', 'prompt' => 'Select Month']
                )->label('End Month');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12 custom-multiSelect">
        <?=
                $form->field($model, 'days', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        $days, ['class' => 'multiSelect', 'multiple' => 'multiple']
                )->label('Days');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Create', ['class' => 'button blue small', 'name' => 'button']) ?> 
                <a href="<?= yii\helpers\Url::toRoute(['exam-center-practical/calendar',  'guid' => $examCenterModel['guid']]) ?>" class="button small grey">Back</a>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>