<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('ExaminerController.upload()');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BannerForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'file', [
            'options' => ['class' => 'form-grider cop-form design1' , 'cop-form--container-field fs14__regular adm-u-fieldHeight48'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' =>  "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only Image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}"
        ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
        
        
        
        // textInput([
        //     'type' => 'number',
        //     'autofocus' => false,
        //     'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
        //     'autocomplete' => 'off',
        //     'placeholder' => 'Code',
        //     'readonly' => !$model->isNewRecord,
        // ])->label('Code');
    ?>

</div>





    <div class="col-md-4 col-sm-12">
        <?=
            $form->field($model, 'file', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only Image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'external_link')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'External Link'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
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
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['banner/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>