<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

?>
<?php
$form = ActiveForm::begin([
            'id' => 'ExamOnDemandForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-6 col-sm-12">
         <?=
            $form->field($model, 'exam_center_code', [
                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                'labelOptions' => ['class' => 'is__form__label is__form__label__required']
            ])
            ->dropDownList(common\models\ExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Exam Center']
            )->label('Exam Center');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'enrollment_no', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'data-course' => $model->enrollment_no])
                ->label('<span class="is__form__label--title">Enrollment No</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
         <?=
            $form->field($model, 'subject_code', [
                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                'labelOptions' => ['class' => 'is__form__label is__form__label__required']
            ])
            ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Subject']
            )->label('Subject');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'proposed_date', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'datePicker form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $model->proposed_date])
                ->label('<span class="is__form__label--title">Proposed Date</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'confirm_date', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info datePicker']])
                ->textInput(['maxlength' => true, 'class' => 'datePicker form-control is__form__field', 'placeholder' => 'dd-mm-yyyy', 'data-course' => $model->confirm_date])
                ->label('<span class="is__form__label--title">Confirm Date</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                    <a class="button grey small" href="<?= \Yii::$app->session->get('backUrl') ?>">Cancel</a>
                <?php endif; ?>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
