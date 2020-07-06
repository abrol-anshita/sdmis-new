<?php 
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use common\models\report\StudentReports;

$this->registerJs('ReportController.showSubjectReportData();');
$this->registerJs('ReportController.getSubject();');
$searchParams = Yii::$app->request->post();
$subjectsList = \common\models\Subject::getSubjectDropdown();
if(!empty($model->course_code)){
    $subjectsList = \common\models\Subject::getSubjectDropdown($model->course_code);
}

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'studentReport',
            'method' => 'POST',
        ]);

if($model->selection_type != \common\models\report\StudentReports::SUBJECT_WISE ){
?>
<style>
    .subject-filters {
        display: none;
    }
</style>
<?php
}else{
    ?>
<style>
    .selection-type {
        display: none;
    }
</style>  
    <?php
}
?>

<div class="filters-wrapper" <?= (isset($searchParams['AccountSearchForm']) && !empty($searchParams['AccountSearchForm'])) ? "style='display:block;'" : "" ?>>
    <ul>
        
        <li>
            <?=
                    $form->field($model, 'selection_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\report\StudentReports::getReportsByDropdown(), ['class' => 'chzn-select report-of' ]
                            )->label(FALSE);
            ?>
        </li>
        
            <li class=' subject-filters'>
                <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        \common\models\report\StudentReports::getCourseWiseDropdown(), ['class' => 'chzn-select course-type', 'prompt' => 'Select Course']
                        )->label(FALSE);
                ?>
            </li>

            <li class=' subject-filters'>
                <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        $subjectsList, ['class' => 'chzn-select subject',  'multiple' => 'multiple']
                        )->label(FALSE);
                ?>
            </li>
        <li class='selection-type'>
            <?=
                    $form->field($model, 'selection_wise', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\report\StudentReports::getReportWiseDropdown(), ['class' => 'chzn-select ']
                            )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\AcademicYear::getAcademicYearsForFilter(), ['class' => 'chzn-select',  'multiple' => 'multiple']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-multi chzn-search',  'multiple' => 'multiple']
                            )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'stream_arr', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    \common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'multiple' => 'multiple']
                            )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li>
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">           
            <input type="submit" class="button blue small exportStudent" value="Print" formaction="<?= Url::to([$print]); ?>">            
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
