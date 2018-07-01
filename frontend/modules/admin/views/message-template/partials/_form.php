<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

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
        $form->field($model, 'code')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Code'
        ])->label('Code')
        ?>
    </div>
    <div class="col-md-6 col-xs-12">
        <?=
        $form->field($model, 'title')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Title'
        ])->label('Title')
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(['EMAIL' => 'EMAIL', 'SMS' => 'SMS', 'DOC' => 'DOC'], ['class' => 'chzn-select']
                )->label('Select Template Type')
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

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <span>Tags : <?= implode(' || ',array_values(\Yii::$app->params['template']['keywords'])); ?></span>   
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">

        <?=
        $form->field($model, 'template')->textarea([
            'id' => 'editor'
        ])->label(false);
        ?> 
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['message-template/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>