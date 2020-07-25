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

<div class="filters-wrapper" style='display:block;'>
    <ul>
        
        <li>
            <?=
                    $form->field($model, 'selection_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\report\StudentReports::getReportsByDropdown(), ['prompt'=>'Select Type', 'class' => 'chzn-select report-of' ]
                            )->label("Select Type");
            ?>
        </li>
        
            <li class=' subject-filters'>
                <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        \common\models\report\StudentReports::getCourseWiseDropdown(), ['class' => 'chzn-select course-type', 'prompt' => 'Select Course']
                        )->label("Course Code");
                ?>
            </li>

            <li class=' subject-filters'>
                <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        $subjectsList, ['prompt'=>'Select Subjects', 'class' => 'chzn-select subject',  'multiple' => 'multiple']
                        )->label("Subject Code");
                ?>
            </li>
        <li class='selection-type'>
            <?=
                    $form->field($model, 'selection_wise', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\report\StudentReports::getReportWiseDropdown(), ['prompt'=>'Select Sub Type', 'class' => 'chzn-select ']
                            )->label("Sub Type");
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\AcademicYear::getAcademicYearsForFilter(), ['prompt'=>'Select Academic Year', 'class' => 'chzn-select',  'multiple' => 'multiple']
                    )->label("Academic Year");
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['prompt'=>'Select Regional Code', 'class' => 'chzn-multi chzn-search',  'multiple' => true]
                            )->label("Regional Code");
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'stream_arr', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    \common\models\Stream::getStreamDropdown(), ['prompt'=>'Select Stream Code','class' => 'chzn-select', 'multiple' => 'multiple']
                            )->label("Stream Code");
            ?>
        </li>
        <li style="float:right;">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">           
            <input type="submit" class="button blue small exportStudent" value="Print" formaction="<?= Url::to([$print]); ?>">            
        </li>
    </ul>
    
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
