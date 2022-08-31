<?php
use common\models\caching\ModelCache;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$cancelUrl = Url::toRoute(['/subject/index']);

?>
<div class="adm-basicBlock white adm-u-pad20_25">
    <?php
    $form = ActiveForm::begin([
        'id' => 'SubjectForm',
        'options' => [
            'autocomplete' => 'off'
        ],
    ]);
    ?>
    <?= Html::activeHiddenInput($model, 'guid') ?>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

        <?=
            $form->field($model, 'code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'Subject Code'
            ])->label('Code');
        ?>
        <?=
            $form->field($model, 'course_code', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->dropDownList(common\models\Course::getCourseDropdown(),
                    ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label('Course')
        ?>
        <?=
            $form->field($model, 'name', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'Name'
            ])->label('Name');
        ?>

        <?=
            $form->field($model, 'is_practical', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])->dropDownList(
                ['1' => 'Yes', '0' => 'No'],
                ['class' => 'chzn-select']
            )->label('Is Practical')
        ?>
        <?=
            $form->field($model, 'on_demand', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('On Demand')
        ?>
        <?=
            $form->field($model, 'is_science', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('Is Science')
        ?>
        <?=
            $form->field($model, 'tma_max_marks', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'TMA Maximum Marks'
            ])->label('TMA Maximum Marks');
        ?>
        <?=
            $form->field($model, 'tma_min_marks', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
            ])->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'autocomplete' => 'off',
                'placeholder' => 'TMA Passing Marks'
            ])->label('TMA Passing Marks');
        ?>
        <?=
            $form->field($model, 'is_pilot', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('Is Pilot')
        ?>
        <?=
            $form->field($model, 'is_active', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Active', '0' => 'Inactive'],
                    ['class' => 'chzn-select']
                )->label('Status')
        ?>
        <?=
            $form->field($model, 'is_toc', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('Is TOC')
        ?>
        <?=
            $form->field($model, 'is_vocational', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('Is Vocational')
        ?>
        <?=
            $form->field($model, 'is_iti_toc', [
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                'errorOptions' => ['class' => ' cop-form--help-block'],
                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
            ])
                ->dropDownList(
                    ['1' => 'Yes', '0' => 'No'],
                    ['class' => 'chzn-select']
                )->label('Is ITI TOC')
        ?>
    </div>

    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <?= Html::submitButton((isset($model->guid) && !empty($model->guid))  ? 'Update' : 'Create', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'list-type-button']) ?>
        <a href="<?= $cancelUrl ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
    </div>
    <?php ActiveForm::end(); ?>
</div>