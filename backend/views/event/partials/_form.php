<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('ExaminerController.upload()');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'EventForm',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
  
  
       
       <?=
        $form->field($model, 'external_link', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'External Link'
        ])->label('External Link');
    ?>
       
       <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'],
            ['class' => 'chzn-select']
        )->label('Status');
    ?>
    
    <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(  \common\models\MstEvent::getNotificationType(),['class' => 'chzn-select', 'prompt' => 'Select Type']
           
        )->label('Notification Type');
    ?>

    <?=
        $form->field($model, 'start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'selectdatePicker cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Start Date'
        ])->label('Start Date');
    ?>
       <?=
        $form->field($model, 'end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'selectdatePicker cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'End Date'
        ])->label('End Date');
    ?>
       
      
       <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textarea([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Title'
        ])->label('Title');
    ?>
       
       <?=
        $form->field($model, 'file', [
            'options' => ['class' => ''],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'><div class='head-wrapper__title-icon'></div>{label}</div></div><div class='cop-form--container'><a href='javascript:;' class='cop-form__uploader design2 design2--auto design2--widthAuto uploadMedia'>
            <span class='cop-form__uploader--btn'><em class='fa fa-arrow-up'></em></span>
            <p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p>
        </a></div>{hint}\n{error}"
        
        ])->label('Select File');
    ?>

       <!-- <?=
            $form->field($model, 'file', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload Image/Pdf file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
        ?> -->
    </div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1 js-formSearchBtn', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['event/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>