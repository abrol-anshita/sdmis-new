<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'streamForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
                $form->field($model, 'code', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                ])->textInput([
                    'type' => 'text',
                    'autofocus' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'autocomplete' => 'off',
                    'placeholder' => 'Code',
                    'maxlength' => true,
                ])->label('Code');
            ?>

            <?=
                $form->field($model, 'name', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                ])->textInput([
                    'type' => 'text',
                    'autofocus' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'autocomplete' => 'off',
                    'placeholder' => 'Name',
                    'maxlength' => true,
                ])->label('Name');
            ?>

        <?=
                $form->field($model, 'enrolment_code', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                ])->textInput([
                    'type' => 'text',
                    'autofocus' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'autocomplete' => 'off',
                    'placeholder' => 'Enrollment Code',
                    'maxlength' => true,
                ])->label('Enrollment Code');
            ?>
                


                <?=
                    $form->field($model, 'is_active', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                        ]) ->dropDownList(
                            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                        )->label('Status');
                ?>
                <?=
                $form->field($model, 'description', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                ])->textInput([
                    'type' => 'text',
                    'autofocus' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'autocomplete' => 'off',
                    'placeholder' => 'Description',
                    'maxlength' => true,
                ])->label('Description');
            ?>
       
</div>
<div class="filters-wrapper__action">
           <div class="adm-c-button cml-10">
           <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['stream/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1 ">Cancel</a>   
      </div>
   </div>
<?php ActiveForm::end(); ?>