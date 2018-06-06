<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
$days = [
    'monday' => 'Monday',
    'Tuesday' => 'Tuesday',
    'Thrusday' => 'Thrusday'
];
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
<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'start_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt start__date',
            'placeholder' => 'Start Date'
        ])->label('Start Date');
        ?>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt end__date',
            'placeholder' => 'End Date'
        ])->label('End Date');
        ?>
    </div>
</div>
<div class="row">
     <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
                $form->field($model, 'days', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                       $days, ['class' => 'chzn-select country', 'prompt' => 'Select Days']
                )->label('Days');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Create', ['class' => 'button blue small', 'name' => 'button']) ?>         
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>