<?php 
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
?>


<div class="filters-wrapper hide adm-u-pad7_10">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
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
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'study_center_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                    )->label(FALSE);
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
                            ['a'=>'Stream 1 Block 1','b'=>'Stream 1 Block 2', 'c'=>'Stream 2'], ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'district_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select District']
                    )->label(FALSE);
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

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'religion_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\ListType::getListTypeDropdown(common\models\ListType::RELIGION), ['class' => 'chzn-select', 'prompt' => 'Select Religion']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'social_class_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\ListType::getListTypeDropdown(common\models\ListType::CATEGORY), ['class' => 'chzn-select', 'prompt' => 'Select Social Category']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'disability_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\ListType::getListTypeDropdown(common\models\ListType::DISABILITY), ['class' => 'chzn-select', 'prompt' => 'Select Disability Type']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'is_special_category', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Student::getSpecialCategoryDropDown(), ['class' => 'chzn-select', 'prompt' => 'Select Admission Type']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <input type="submit" class="btn btn-dark  adm-u-pad15_22 mb-1  exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 resetForm', 'type' => 'reset']) ?>          
        </div>
         </div>                
    </div>
 </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>

