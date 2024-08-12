<?php

$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
$tmaEvaluationStatusList = common\models\StudentSubject::getTmaEvaluationStatus();
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);

$academicYearList = \common\models\AcademicYear::getAllAcademicYears([
    'forceCache' => TRUE,
    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
    'startCode' => date('Y') - 5,
    'streamCode' => \common\models\Stream::STREAM_1CODE
]);
$showSearchCls = (isset($searchParams['TmaSearch']) && array_filter($searchParams['TmaSearch'])) ? "" : "hide";

?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
        <?php if($type != \common\models\Student::TMA_CURRENT_SESSION): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($academicYearList, ['class' => 'chzn-select', 'prompt' => 'Select Academic Year','disabled']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), 
                            ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if($type != \common\models\Student::TMA_CURRENT_SESSION): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'block_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Block::getBlockStreamDropdown([
                            'showBlock' => TRUE,
                            'forceCache' => TRUE,
                            'streamCode' => common\models\Stream::STREAM_1CODE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), 
                        ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>   
        <?php endif; ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Course::getCourseDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), 
                        ['class' => 'chzn-select', 'prompt' => 'Select Course']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>   
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Enrollment Number',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'reference_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Reference Number',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'name')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Student Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'father_name')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Father Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'mother_name')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Mother Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), 
                        ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Center']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>   
        <?php endif; ?>

        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Subject::getSubjectDropdown(
                        null,[
                            'isSubjectExpertSubjectOnly'=>'innerJoin',
                            'subjectExpertId'=> $model->subject_expert_id,
                        ]), 
                        ['class' => 'chzn-select dropdownSubject', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'is_pcp_student', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([ 0 => 'Self', 1 => 'Mapped'], 
                        ['class' => 'chzn-select js-mappedStudentSearch', 'prompt' => 'Select Student Type']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'tma_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($tmaStatusList, 
                        ['class' => 'chzn-select', 'prompt' => 'Select TMA Status']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'tma_evaluation_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($tmaEvaluationStatusList, 
                        ['class' => 'chzn-select', 'prompt' => 'Select TMA Evaluation Status']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>

            <?php 
                if($type == \common\models\Student::TMA_CURRENT_SESSION){
                $export_class =  'tma_export';
                $print_class = 'tma_report';
                }elseif($type == common\models\Student::TMA_PREVIOUS_YEAR){
                    $export_class =  'tma_previous_export';
                    $print_class = 'tma_previous_report';
                }else{
                    $export_class ='tma_late_export';
                    $print_class = 'tma_late_report';
                }
            ?>
            <?php if($export && !Yii::$app->user->hasSubjectExpertRole()){ ?>
            <li class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Export', ["class" => "btn theme-button adm-u-pad15_22 text-light mb-1 $export_class"]) ?>
            </li>
            <li class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Print', ["class" => "btn theme-button adm-u-pad15_22 text-light mb-1 $print_class"]) ?>
            </li>
            <?php }?>  
            
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>
