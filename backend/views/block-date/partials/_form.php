<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use common\models\AcademicYear;

/* @var $this yii\web\View */
/* @var $model common\models\BlockDate */
/* @var $form yii\widgets\ActiveForm */
$this->registerJs('BlockDateController.createUpdate();');

$month = $year = [];
for ($i=1; $i<=12; $i++){
    $month[$i] = str_pad($i,2,"0",STR_PAD_LEFT);
}

for ($i=2010; $i<=2026; $i++){
    $year[$i] = $i;
}
$isEditable = true;
/*if($model->isNewRecord){
    $isEditable = true;
}elseif(!empty ($model->academic_year_code)){
    $activeAcademicYear = !empty($model->stream_code) ? AcademicYear::getActiveAcademicYearCode($model->stream_code) : NULL;
    if(($model->academic_year_code == $activeAcademicYear) || ($model->academic_year_code == ($activeAcademicYear - 1))){
        $isEditable = true;
    }
}*/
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
                        $.post( "' . Yii::$app->urlManager->createUrl('block-date/get-block?streamCode=') . '"+$(this).val(), function( data ) {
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
            ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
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
            'placeholder' => 'Start Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'End Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'extension_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt extension__date',
            'placeholder' => 'Extended Date'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'last_confirm_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'Last Confirm Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'last_payment_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'Last Payment Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'last_verification_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'Last Verification Date'
        ]);
        ?>
    </div>
    
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_fee_start_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt exam_from__date',
            'placeholder' => 'Exam Fee Start Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_fee_end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt exam_to__date',
            'placeholder' => 'Exam Fee End Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_fee_extended_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt extension__date',
            'placeholder' => 'Exam Fee Extended Date'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_data_download_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt exam_extension__date',
            'placeholder' => 'Exam Data Download Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'exam_month', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($month, ['class' => 'chzn-select', 'prompt' => 'Select Month']
            )->label('Exam Month');
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'exam_year', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($year, ['class' => 'chzn-select', 'prompt' => 'Select Year']
            )->label('Exam Year');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_valid_from')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'Exam Valid From'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'exam_valid_upto')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'Exam Valid Upto'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_fee_start_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'TMA Start Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_fee_end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'TMA End Date'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_fee_extended_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'TMA Extension Date'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_start_date_ai')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'TMA Start Date Ai'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_end_date_ai')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'TMA End Date Ai'
        ]);
        ?>
    </div>
    
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_start_date_rc')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'TMA Start Date Rc'
        ]);
        ?>
    </div>
    
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'tma_end_date_rc')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'TMA Extension Date Rc'
        ]);
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'ondemand_start_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt from__date',
            'placeholder' => 'On Demand Start Date'
        ]);
        ?>
    </div>
    
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
        $form->field($model, 'ondemand_end_date')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt to__date',
            'placeholder' => 'On End Start Date'
        ]);
        ?>
    </div>
</div>
<?php if($isEditable): ?>
<div class="row">
    
    <div class="col-md-12 col-sm-12 col-xs-12">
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
<?php endif; ?>
<?php ActiveForm::end(); ?>
