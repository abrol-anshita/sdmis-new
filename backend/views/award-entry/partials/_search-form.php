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

$searchParams = Yii::$app->request->queryParams;

$showSearchCls = (isset($searchParams['OndemandSearch']) && array_filter($searchParams['OndemandSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>" >
    <?php
    
        $form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'OndemandSearchForm',
            'action' => \yii\helpers\Url::toRoute(['award-entry/index']),
            'method' => 'GET',
        ]);
    ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select academic-year' , 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        common\models\Block::getOdeBlock(), ['class' => 'chzn-select block' , 'prompt' => 'Select Block']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        $regionalArr, ['class' => 'chzn-select regional_code' , 'prompt' => 'Select Regional code']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <?php endif;?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select course_code' , 'prompt' => 'Select Course']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        \common\models\Subject::getSubjectDropdown(NULL, [
                            'onDemand' => \common\models\Subject::IS_ON_DEMAND_YES,
                            'tradeIsNull' => true
                        ]), ['class' => 'chzn-select subject_code' , 'prompt' => 'Select Subject']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'sheet_serial_no', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([], ['class' => 'chzn-select sheet_serial_no', 
                        'autocomplete' => 'off',
                        'data-value' => $model->sheet_serial_no , 
                        'prompt' => 'Select Serial No'
                    ]
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'marks_type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\OndemandAward::getMarksTypeDropdown(), ['class' => 'chzn-select ']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                <?=
                    $form->field($model, 'ifMarks', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\OndemandAward::getIfMarksDropdown(), ['class' => 'chzn-select ']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'fictitious_rollno')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Fictitious Roll No.'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 selectdatePicker',
                            'placeholder' => 'Exam Date'
                            
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <?php 
            $exportLink = '/award-entry/get-award-entry-export'; 
            $printLink = '/award-entry/award-entry-print';
        ?>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <a href="/award-entry/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
                <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1 exportStudent" value="Export" formaction="<?= $exportLink; ?>">
                <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1 printReord" value="Print" formaction="<?= $printLink; ?>">
            </div>
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>
