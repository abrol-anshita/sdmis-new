<?php

use common\models\report\PublicExamSearch;
use common\models\StudentRecheckSubject;
use common\models\StudentExamSubject;
use yii\helpers\Url;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$searchParams['PublicExamSearch']['recheck_type'] = $isRecheckReval;
$searchParams['PublicExamSearch']['exam_type'] = $examType;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
$showSearchCls = (isset($searchParams['PublicExamSearch']) && array_filter($searchParams['PublicExamSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_year', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' => true,
                            'startCode' => '2018',
                            'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Exam Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_month', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($examMonths, ['class' => 'chzn-select', 'prompt' => 'Exam Month']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasDevRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                        <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                        )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
    </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'placeholder' => 'Enrollment Number',
                            'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
 
<!--        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Exam From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Exam To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>-->
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'application_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Applied From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'application_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Applied To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1','style'=>'background-color: #2e3281' , 'type' => 'submit']) ?>
                <?php
                $link = "/report/recheck-reval/recheck-fee-export/";
                $url =  Url::toRoute([$link, $searchParams]) ;
                ?>
                
                 <?= \yii\helpers\Html::a('Export', $url, ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 exportStudent', 'style'=>'background-color: #2e3281', 'type' => 'reset']) ?>
            
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 resetForm', 'style'=>'color: #fff', 'type' => 'reset']) ?>
       </div>
    </div>
    
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
