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
<div class="row">
<?= Html::activeHiddenInput($model, 'examCentreCode', ['class' => 'examCentreCode']) ?>
<div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'course', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList([3 => 'Secondary' , 4 => 'Sr Secondary'], ['class' => 'chzn-select course', 'prompt' => 'Select Course']
            )->label('Course');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'subject_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($subjectList, ['class' => 'chzn-select subject', 'prompt' => 'Select Subject']
            )->label('Subjects');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'examPracticalCenterCode', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList([], ['class' => 'chzn-select practicalCentre', 'prompt' => 'Select Prcatical Centre']
            )->label('Practical Centre');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'student', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList([], ['class' => 'chzn-select student', 'prompt' => 'Select Students', 'multiple' => 'multiple']
            )->label('Students');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
            <?=
                $form->field($model, 'date')->textInput([
                    'autofocus' => false,
                    'class' => 'start__date',
                    'placeholder' => 'Date'
                ])->label("Practical Date");
            ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Create' , ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['modules/exam-center/map-practical-centre/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>