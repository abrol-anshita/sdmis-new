<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('ExaminerController.upload()');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'DashboardNotificationForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-4 col-sm-12">
        <?=
            $form->field($model, 'file', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload Image/Pdf file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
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
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\ListType::getListTypeDropdown(\common\models\ListType::DASH_NOTIFICATION), ['class' => 'chzn-select']
                )->label('Notification Type');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'start_date')->textInput([
            'autofocus' => false,
            'class'=>'selectdatePicker',
            'placeholder' => 'Start Date'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'end_date')->textInput([
            'autofocus' => false,
            'class'=>'selectdatePicker',
            'placeholder' => 'End Date'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'title')->textarea([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Title'
        ])->label('Title'); 
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['dashboardNotification/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>