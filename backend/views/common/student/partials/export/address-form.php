<?php
use yii\helpers\Url;
use common\models\search\AddressExportSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AddressExportForm',
    'action' => Url::toRoute(['address-export/export']),
    'method' => 'GET',
    'options' => [
        'class' => '',
        'autocomplete' => 'off'
    ],
]);

$this->registerJS('CommonStudentController.addressExport();');
?>


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(AddressExportSearch::getTypeArr(),['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Type
        ']
           
        )->label('<span class="is__form__label--title">Type</span>');
     ?>

  <?=
        $form->field($model, 'academic_year_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]),['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Academic Year
        ']
           
        )->label('<span class="is__form__label--title">Academic Year</span>');
     ?>

    
    <?=
        $form->field($model, 'block_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(),['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Block'
        ]
           
        )->label('<span class="is__form__label--title">Block</span>');
     ?>
    </div>


<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>