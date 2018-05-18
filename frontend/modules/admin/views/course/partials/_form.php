<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'courseForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Course Code'
        ]);
        ?>
    </div>
      <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'is_active', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
            )->label('Status');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'maximum_subjects')->textInput([
                'type' => 'number',
                'autofocus' => true,
                'class' => 'c9n-ippt',
                'placeholder' => 'Maximum Subjects'
            ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'part_admission_maximum_subjects')->textInput([
                'type' => 'number',
                'autofocus' => true,
                'class' => 'c9n-ippt',
                'placeholder' => 'Part Admission Maximum Subjects'
            ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['course/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>