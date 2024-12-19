<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Fee;

/* @var $this yii\web\View */
/* @var $model common\models\Fees */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$form = ActiveForm::begin([
            'id' => 'FeesForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
            $form->field($model, 'admission_type', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
            ->dropDownList(common\models\Fee::getAdmissionType(), ['class' => 'chzn-select', 'prompt' => 'Select Admission Type']
            )->label('Type');
        ?>
    
        <?=
            $form->field($model, 'academic_year_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

            ])
            ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
            )->label('Academic Year');
        ?>
    
        <?=
            $form->field($model, 'stream_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

            ])
            ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
            )->label('Stream');
        ?>
    
        <?=
                $form->field($model, 'course_code', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label('Course');
        ?>
    
        <?=
                $form->field($model, 'is_active', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
            </div>
            <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['fees/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
            </div>
<?php ActiveForm::end(); ?>
