<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('CommonStudentController.createUpdate();');
$showSearchCls = (isset($searchParams['StudentSubjectTmaLogSearch']) && array_filter($searchParams['StudentSubjectTmaLogSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10  <?= $showSearchCls ?>">
<?php
$form = ActiveForm::begin([
            'id' => 'searchForm',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'block_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                            common\models\Stream::getStreamDropdown([
                                'showBlock' => TRUE,
                            ]), ['class' => 'chzn-select', 'prompt' => 'Select Block']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'name')->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Student Name',
                            'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'maxlength' => true,
                        ])->label(False);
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
                            ->dropDownList(common\models\Subject::getSubjectDropdown([
                                    ]), ['class' => 'chzn-select dropdownSubject', 'prompt' => 'Select Subject']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'from_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                        $form->field($model, 'to_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">        
            <?= Html::submitButton( 'Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'search-button']) ?>
            <a href="<?= yii\helpers\Url::toRoute(['student-subject-tma-log/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
        </div>
            
        </div>
        
    </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
	
</div>
