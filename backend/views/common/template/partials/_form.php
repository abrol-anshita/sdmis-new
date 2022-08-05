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


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'title')->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => ($source == 'email' ? 'Subject' : 'Title')
        ])->label(($source == 'email' ? 'Subject' : 'Title'))
        ?>

    <?=
        $form->field($model, 'course_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ]) ->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
    )->label('Status')
    ?>
      


</div>






<div class="row">
    <div class="col-md-6 col-xs-12">
       
    </div>
    <div class="col-md-6 col-xs-12">
      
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