<?php
use yii\bootstrap\ActiveForm;
use common\models\Regional;

$regionalArr = common\models\Regional::getRegionalCenterDropdown();

if(!empty($regionalCode)){
    if($regionalCode == Regional::REGION_CODE_RANCHI){
        unset($regionalArr[$regionalCode]);
    }elseif ($regionalCode == Regional::REGION_CODE_GANDHINAGAR) {
       $regionalArr = [
           Regional::REGION_CODE_RANCHI => $regionalArr[Regional::REGION_CODE_RANCHI]
       ];
    }
}
?>

<?php
$form = ActiveForm::begin([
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
                    ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select academic-year', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>               
        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Block::getOdeBlock(), ['class' => 'chzn-select block', 'prompt' => 'Select Block ']
                    )->label(FALSE);
            ?>
        </li>
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
            <li>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($regionalArr, ['class' => 'chzn-select regional_code', 'prompt' => 'Select Regional code']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-select course_code', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Subject::getSubjectDropdown(NULL, [
                        'onDemand' => \common\models\Subject::IS_ON_DEMAND_YES,
                        'tradeIsNull' => true
                    ]), ['class' => 'chzn-select subject_code', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'sheet_serial_no', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([], [
                        'class' => 'chzn-select sheet_serial_no', 
                        'prompt' => 'Select Serial No', 
                        'autocomplete' => 'off',
                        'data-value' => $model->sheet_serial_no
                    ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'marks_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\OndemandAward::getMarksTypeDropdown(), ['class' => 'chzn-select']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'ifMarks', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\OndemandAward::getIfMarksDropdown(), ['class' => 'chzn-select']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'fictitious_rollno')->textInput([
                'placeholder' => 'Fictitious Roll No.'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'exam_date')->textInput([
                'placeholder' => 'Exam Date',
                'class'=>'selectdatePicker', 
                'autocomplete' => 'off'
            ])->label(FALSE)
            ?>
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/award-entry/index']) ?>" class="button grey small">Reset</a>
        </li>
        <?php 
            $exportLink = '/award-entry/get-award-entry-export'; 
            $printLink = '/award-entry/award-entry-print';
        ?>
        <li class="action-button">
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= $exportLink; ?>">
        </li>
        <li class="action-button">
            <input type="submit" class="button blue small printReord" value="Print" formaction="<?= $printLink; ?>">
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>