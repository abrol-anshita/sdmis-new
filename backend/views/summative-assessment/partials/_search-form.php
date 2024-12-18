<?php

use common\models\Block;
use common\models\ExamOnDemand;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use \common\models\StudyCentre;
use \common\models\ExamStudyCentrePractical;
use common\models\Stream;

$activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_3CODE);
// echo "<pre>"; print_r($activeBlockDate); die;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'summativeSearchForm',
            'method' => 'GET',
            'action' => Url::toRoute(['summative-assessment/index']),
            'options' => [
                'autocomplete' => 'off'
            ],
]);

$showSearchCls = (isset($searchParams['SummativeAssessmentSearch']) && array_filter($searchParams['SummativeAssessmentSearch'])) ? "" : "hide";

?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
    <?php if(\Yii::$app->user->getExamCenter() == NULL): ?>
        <?php if(\Yii::$app->user->getRegionalCentres() == NULL): ?>
            <?php if(\Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
                <div class="form-grider cop-form design1">
                    <div class="cop-form--container">
                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <?=
                                $form->field($model, 'regional_code', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select','id' => 'regionalCode', 'prompt' => 'Select Regional Centre']
                                )->label(FALSE)
                            ?>         
                       </div>
                    </div>
                </div>       
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'study_centre_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([], ['class' => 'chzn-select','id' => 'studyCentreId', 'prompt' => 'Select Study Centre','data-study-centre-id' => $model->study_centre_id]
                        )->label(FALSE)
                    ?>         
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?php 
                        // $form->field($model, 'study_centre_id', [
                        //     'template' => "{label}\n{input}\n{hint}\n{error}",
                        // ])
                        // ->dropDownList(ExamOnDemand::getExamCentreDropdown(\Yii::$app->user->getRegionalCentres()),['assessmentType' => $model->assessment_type])), ['class' => 'chzn-select','id' => 'studyCentreId','prompt' => 'Select Study Centre']
                        // )->label(FALSE)
                    ?>
                  </div>
            </div>
        </div>      
            <?php endif; ?>        
        <?php else: ?>
        <?= $form->field($model, 'study_centre_id')->hiddenInput(['id' => 'studyCentreId','value' => \Yii::$app->user->getExamCenter()])->label(FALSE) ?>           
        <?php endif; ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_year', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                \common\models\AcademicYear::getAcademicYearDropdown([
                                    'code' => $activeBlockDate['academic_year_code'],
                                    'disallowStatus' =>true]),
                                [
                                    'class' => 'chzn-select',
                                    'prompt' => 'Select Academic Year',
                                    'value' => key(\common\models\AcademicYear::getAcademicYearDropdown([
                                       'code' => $activeBlockDate['academic_year_code'],
                                        'disallowStatus' => true,                     
                                    ])) // Set the default selected value to the first element (most recent)
                                ]
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                    <?=
                        $form->field($model, 'stream_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        \common\models\Stream::getOdeStream(), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                    <?=
                        $form->field($model, 'exam_block', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        \common\models\Block::getOdeBlock(), ['class' => 'chzn-select']
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'attendance_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        ['Absent' => 'Absent','Present'=>'Present'], ['class' => 'chzn-select', 'prompt' => 'Attendance Type']
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                        \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select','id' => 'courseCode','prompt' => 'Select Course']
                        )->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([], ['class' => 'chzn-select','id' => 'subjectCode', 'prompt' => 'Select Subject','data-subject-code' => $model->subject_code]
                        )->label(FALSE)
                    ?>         
                </div>
            </div>
        </div>
            <?= $form->field($model, 'assessmentType')->hiddenInput(['id' => 'assessmentType','value' => 2])->label(FALSE) ?>
            <?= $form->field($model, 'is_download_format')->hiddenInput(['id' => 'isDownloadFormat','value' => 0])->label(FALSE) ?>       
            <?= $form->field($model, 'is_freeze')->hiddenInput(['id' => 'isFreeze','value' => 0])->label(FALSE) ?>
            <?= $form->field($model, 'is_download_data')->hiddenInput(['id' => 'isDownloadData','value' => 0])->label(FALSE) ?>

            <!-- <li class="action-button">
                <?= Html::submitButton("Search", ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1']) ?>
                </li>
         <li class="action-button">
                <?= Html::submitButton("Download Blank Award Sheet", ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1','id' => 'downloadFormat']) ?> 
                </li>
         <li class="action-button">
                <a class="button grey small ">Reset</a>
                </li>
         <li class="action-button">
                <?= Html::submitButton("Download Filled Award Sheet", ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1','id' => 'downloadData']) ?>
            </li> -->
       <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="/summative-assessment/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>            
        </div>        
    </div>
    	
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>