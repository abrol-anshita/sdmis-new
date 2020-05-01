<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'OndemandSearchForm',
            'action' => \yii\helpers\Url::toRoute(['award-entry/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
         <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>               
        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Block::getOdeBlock(), ['class' => 'chzn-select', 'prompt' => 'Select Block ']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional code']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'sheet_serial_no')->textInput([
                'placeholder' => 'Sheet serial no'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'fictitious_rollno')->textInput([
                'placeholder' => 'Roll no.'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'exam_date')->textInput([
                'placeholder' => 'Exam Date',
                'class'=>'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>