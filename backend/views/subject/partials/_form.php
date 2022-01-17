<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'subjectForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Subject Code'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label('Course');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_practical', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Practical');
        ?>
    </div>
</div>
<div class="row">

    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'on_demand', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('On Demand');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_science', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Science');
        ?>
    </div>
</div>
<div class="row">
  <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'tma_max_marks')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'TMA Maximum Marks'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'tma_min_marks')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'TMA Passing Marks'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_pilot', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Pilot');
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
                $form->field($model, 'is_toc', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is TOC');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_iti_toc', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is ITI TOC');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'is_vocational', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['0' => 'No', '1' => 'Yes'], ['class' => 'chzn-select']
                )->label('Is Vocational');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!$model->isNewRecord) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['subject/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>