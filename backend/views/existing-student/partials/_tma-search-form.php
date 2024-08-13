<?php
use common\models\ExistingStudent;
use yii\helpers\Url;

$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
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
                        ]);

$showSearchCls = (isset($searchParams['TmaSearch']) && !empty($searchParams['TmaSearch'])) ? "style='display:block;'" : "";
?>
<div class="filters-wrapper adm-u-pad7_10" <?= $showSearchCls ?>>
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
                                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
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
                        ->dropDownList([ExistingStudent::SECONDARY => 'Secondary', ExistingStudent::SENIOR_SECONDARY => 'Sr. Secondary'], 
                                ['class' => 'chzn-select course-code', 'prompt' => 'Select Course']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'class' => 'c9n-ippt',
                            'placeholder' => 'Enrollment Number',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'reference_no')->textInput([
                            'class' => 'c9n-ippt',
                            'placeholder' => 'Reference Number',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'name')->textInput([
                            'class' => 'c9n-ippt',
                            'placeholder' => 'Student Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'father_name')->textInput([
                            'class' => 'c9n-ippt',
                            'placeholder' => 'Father Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'mother_name')->textInput([
                            'class' => 'c9n-ippt',
                            'placeholder' => 'Mother Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">            
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Subject::getSubjectDropdown([
                                ]), ['class' => 'chzn-select dropdownSubject', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">    
                    <?=
                        $form->field($model, 'tma_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($tmaStatusList, ['class' => 'chzn-select', 'prompt' => 'Select TMA Status']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <?php endif; ?>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">       
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <?= \yii\helpers\Html::a('Reset', ['/existing-student/tma-list'], ["class" => "btn btn-dark  adm-u-pad15_22 mb-1"]) ?>
                <?= \yii\helpers\Html::submitButton('Export', ["class" => "btn theme-button adm-u-pad15_22 text-light mb-1 tma_export"]) ?>
                <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="<?= 'Print'; ?>" formaction="<?= Url::to(['/existing-student/print-tma']); ?>">
            </div>
        </div>
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
