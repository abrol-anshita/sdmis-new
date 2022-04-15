<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'courseForm',
    'options' => [
        
        'autocomplete' => 'off'
    ],
]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <div class="form-grider cop-form design1 col-fullwidth field-userform-username required">
    <div class="head-wrapper">
        <div class="head-wrapper__title  label-required">
            <label class="head-wrapper__title-label fs14__medium" for="userform-username">Code</label>
        </div>
    </div>
    <div class="cop-form--container">
        <input type="text" id="userform-username" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="UserForm[username]" autofocus="" autocomplete="off" placeholder="course code" aria-required="true" aria-invalid="false">
    </div>
    <p class=" cop-form--help-block"></p>
</div>

    <div class="form-grider cop-form design1 field-userform-firstname required">
        <div class="head-wrapper">
            <div class="head-wrapper__title  label-required">
                <label class="head-wrapper__title-label fs14__medium" for="userform-firstname"> Name</label>
            </div>
        </div>
        <div class="cop-form--container">
            <input type="text" id="userform-firstname" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="UserForm[firstname]" autocomplete="off" placeholder="Name" aria-required="true">
        </div>
         <p class=" cop-form--help-block"></p>
</div>

    <div class="form-grider cop-form design1 field-userform-lastname">
    <div class="head-wrapper">
        <div class="head-wrapper__title">
            <label class="head-wrapper__title-label fs14__medium" for="userform-lastname">Maximum Subjects</label>
            </div>
        </div>
        <div class="cop-form--container">
            <input type="text" id="userform-lastname" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="UserForm[lastname]" autocomplete="off" placeholder="Maximum Subjects">
         </div>
    <p class="cop-form--help-block"></p>
    </div>


    <div class="form-grider cop-form design1 field-userform-lastname">
    <div class="head-wrapper">
        <div class="head-wrapper__title">
            <label class="head-wrapper__title-label fs14__medium" for="userform-lastname">Part Admission Maximum Subjects</label>
            </div>
        </div>
        <div class="cop-form--container">
            <input type="text" id="userform-lastname" class="cop-form--container-field fs14__regular adm-u-fieldHeight48" name="UserForm[lastname]" autocomplete="off" placeholder="Part Admission Maximum Subjects">
         </div>
    <p class="cop-form--help-block"></p>
    </div>
    <div class="form-grider cop-form design1 field-userform-status required">
        <div class="head-wrapper"><div class="head-wrapper__title">
            <label class="head-wrapper__title-label fs14__medium" for="userform-status">Status</label>
        </div>
    </div>

    <div class="cop-form--container"><div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48"><select id="userform-status" class="chzn-select" name="UserForm[status]" aria-required="true" style="display: none;" aria-invalid="false">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select></div></div></div>
</div>

<div class="adm-u-flexed adm-u-justify-start cmt-20">
        <button type="submit" class="btn btn-primary adm-u-pad10_30 theme-button mb-3" name="user-button">Create</button>        <a href="/admin/user/index" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>
    </div>


        <!-- <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Course Code'
        ]);
        ?> -->
    </div>
</div>
<!-- <div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'maximum_subjects')->textInput([
                'type' => 'number',
                'autofocus' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Maximum Subjects'
            ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'part_admission_maximum_subjects')->textInput([
                'type' => 'number',
                'autofocus' => true,
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Part Admission Maximum Subjects'
            ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'is_active', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(
                ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
            )->label('Status');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['course/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div> -->
<?php ActiveForm::end(); ?>