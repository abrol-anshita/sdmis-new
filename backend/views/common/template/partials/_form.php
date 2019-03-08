<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'MessageTemplateForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'title')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => ($source == 'email' ? 'Subject' : 'Title')
        ])->label(($source == 'email' ? 'Subject' : 'Title'))
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'is_active', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status')
        ?>
    </div>
</div>
<?php if($source == 'email'):?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <?=
        $form->field($model, 'bcc_email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Bcc Email'
        ])->label('Bcc Email')
        ?>
    </div>
</div>
<?php endif;?>
<?php if($model->type == \common\models\MessageTemplate::TEMPLATE_DOC_REASON):?>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'service', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                \common\models\MessageTemplate::getServiceName(), ['class' => 'chzn-select', 'prompt' => 'Select Service Type']
                )->label('Service Type')
        ?>
    </div>
</div>
<?php endif;?>
<div class="row hide">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <span>Tags : <?= implode(' || ',array_values(\Yii::$app->params['template']['keywords'])); ?></span>   
    </div>
</div>

<div class="row has-margin-top-20">
    <div class="col-md-12 col-sm-12 col-xs-12">

        <?=
        $form->field($model, 'template')->textarea([
            'id' => 'editor',
            'class' => 'form-control',
            'rows' => 10,
            'style' => 'height:auto !important;' 
        ])->label(false);
        ?> 
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>