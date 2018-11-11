<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'courseForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'code')->textInput([
                'autofocus' => false,
                'readonly' => !$model->isNewRecord,
                'class' => 'c9n-ippt',
                'placeholder' => 'Code'
            ]);
        ?>
    </div>

</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-xs-6">
        <?=
        $form->field($model, 'toc_min_year_limit')->textInput([
            'type' => 'number',
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Toc min year limit'
        ]);
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'toc_max_year_limit')->textInput([
            'type' => 'number',
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Toc max year limit'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
        $form->field($model, 'toc_subjects_limit')->textInput([
            'type' => 'number',
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Toc subjects limit'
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
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['board/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>