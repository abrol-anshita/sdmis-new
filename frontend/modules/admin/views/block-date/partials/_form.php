<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\BlockDate */
/* @var $form yii\widgets\ActiveForm */
$this->registerJs('BlockDateController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'blockDateForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'stream_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream',
                'onchange' => '
                        $.post( "' . Yii::$app->urlManager->createUrl('admin/block-date/get-block?streamCode=') . '"+$(this).val(), function( data ) {
                        $( "select#blockdate-block_code" ).html( data );                              
                        $("#blockdate-block_code").trigger("chosen:updated");
                        });
                ']
            )->label('Stream');
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'block_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\Block::getBlockDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Block']
            )->label('Block');
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'academic_year_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
            )->label('Academic Year');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'start_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'From Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'From Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'extension_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt extension__date',
            'placeholder' => 'From Date'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'last_confirm_date')->textInput([
                'autofocus' => false,
                'class' => 'c9n-ippt extension__date',
                'placeholder' => 'From Date'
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
                <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['block-date/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
