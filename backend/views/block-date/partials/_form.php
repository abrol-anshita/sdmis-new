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


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col3">
    <?=
        $form->field($model, 'stream_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\Stream::getStreamDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Stream']
           
        )->label('Stream');
    ?> 
      <?=
        $form->field($model, 'block_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\Block::getBlockDropdown(),['class' => 'chzn-select', 'prompt' => 'Select Block']
           
        )->label('Block');
    ?> 
      <?=
        $form->field($model, 'academic_year_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]),['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
           
        )->label('Academic Year');
    ?> 
     <?=
        $form->field($model, 'start_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Start Date'
        ])->label('Start Date');
    ?>
    <?=
        $form->field($model, 'end_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'End Date'
        ])->label('End Date');
    ?>
      <?=
        $form->field($model, 'extension_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker extension__date',
            'autocomplete' => 'off',
            'placeholder' => 'Extended Date'
        ])->label('Extended Date');
    ?>

<?=
        $form->field($model, 'last_confirm_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Last Confirm Date'
        ])->label('Last Confirm Date');
    ?>
       <?=
        $form->field($model, 'last_payment_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker extension__date',
            'autocomplete' => 'off',
            'placeholder' => 'Last Payment Date'
        ])->label('Last Payment Date');
    ?>
       <?=
        $form->field($model, 'last_verification_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'Extended Date'
        ])->label('Last Verification Date');
    ?>
      <?=
        $form->field($model, 'exam_fee_start_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker exam_to__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Fee Start Date'
        ])->label('Exam Fee Start Date');
    ?>
     <?=
        $form->field($model, 'exam_fee_end_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker exam_to__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Fee End Date'
        ])->label('Exam Fee End Date');
    ?>
     <?=
        $form->field($model, 'exam_fee_extended_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker extension__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Fee Extended Date'
        ])->label('Exam Fee Extended Date');
    ?>
      <?=
        $form->field($model, 'exam_data_download_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker exam_extension__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Data Download Date'
        ])->label('Exam Data Download Date');
    ?>
     <?=
        $form->field($model, 'exam_month', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList($month, ['class' => 'chzn-select', 'prompt' => 'Select Month']
           
        )->label('Exam Month');
    ?> 
       <?=
        $form->field($model, 'exam_year', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList($year, ['class' => 'chzn-select', 'prompt' => 'Select Year']
        )->label('Exam Year');
    ?> 
     <?=
        $form->field($model, 'exam_valid_from', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Valid From'
        ])->label('Exam Valid From');
    ?>
     <?=
        $form->field($model, 'exam_valid_upto', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'Exam Valid Upto'
        ])->label('Exam Valid Upto');
    ?>
    <?=
        $form->field($model, 'tma_fee_start_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker from__date',
            'autocomplete' => 'off',
            'placeholder' => 'TMA Start Date'
        ])->label('TMA Free Start Date');
    ?>
      <?=
        $form->field($model, 'tma_fee_end_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'TMA End Date'
        ])->label('TMA Free End Date');
    ?>
     <?=
        $form->field($model, 'tma_fee_extended_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'TMA Extension Date'
        ])->label('Tma Fee Extended Date');
    ?>
     <?=
        $form->field($model, 'tma_fee_extended_date', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'number',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 js-datePicker to__date',
            'autocomplete' => 'off',
            'placeholder' => 'TMA Extension Date'
        ])->label('Tma Fee Extended Date');
    ?>
</div>




   
   

     
    
   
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
