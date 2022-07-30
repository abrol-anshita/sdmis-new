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


<div class="filters-wrapper hide adm-u-pad7_10">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'selection_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\report\StudentReports::getReportsByDropdown(), ['prompt'=>'Select Type', 'class' => 'chzn-select report-of' ]
                            )->label(false);
                 ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'selection_wise', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\report\StudentReports::getReportWiseDropdown(), ['prompt'=>'Select Sub Type', 'class' => 'chzn-select ']
                            )->label(false);
                 ?>
                </div>
            </div>
        </div>


     

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\AcademicYear::getAcademicYearsForFilter(), ['prompt'=>'Select Academic Year', 'class' => 'chzn-select' ]
                    )->label(false);
                  ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['prompt'=>'Select Regional Code', 'class' => 'chzn-multi chzn-search']
                            )->label(false);
                     ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'stream_arr', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    \common\models\Stream::getStreamDropdown(), ['prompt'=>'Select Stream Code','class' => 'chzn-select']
                            )->label(false);
                   ?>
                </div>
            </div>
        </div>

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
             

                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>

                <input type="submit" class="btn btn-dark  adm-u-pad15_22 mb-1 exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">           
                <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1 exportStudent" value="Print" formaction="<?= Url::to([$print]); ?>">           
             </div>
        </div>

</div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>
