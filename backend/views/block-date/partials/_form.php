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

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    
     <?=
        $form->field($model, 'stream_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream',
        'onchange' => '
                $.post( "' . Yii::$app->urlManager->createUrl('block-date/get-block?streamCode=') . '"+$(this).val(), function( data ) {
                $( "select#blockdate-block_code" ).html( data );                              
                $("#blockdate-block_code").trigger("chosen:updated");
                });
        ']
        )->label('Stream');
    ?>
    <?=
        $form->field($model, 'block_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(common\models\Block::getBlockDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Block']
        )->label('Block');
    ?>

    <?=
        $form->field($model, 'academic_year_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
        )->label('Academic Year');
    ?>
    <?=
        $form->field($model, 'start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 Start Date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Start Date'
        ])->label('Start Date');
    ?>
     <?=
        $form->field($model, 'end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 End Date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'End Date'
        ])->label('End Date');
    ?>
     <?=
        $form->field($model, 'extension_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 extension__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'End Date'
        ])->label('Extended Date');
    ?>
         <?=
        $form->field($model, 'last_confirm_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'End Date'
        ])->label('Last Confirm Date');
    ?>

  <?=
        $form->field($model, 'last_payment_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Last Payment Date'
        ])->label('Last Payment Date');
    ?>
      <?=
        $form->field($model, 'last_verification_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Last Verification Date'
        ])->label('Last Verification Date');
    ?>

    <?=
        $form->field($model, 'exam_fee_start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Fee Start Date'
        ])->label('Exam Fee Start Date');
    ?>
        <?=
        $form->field($model, 'exam_fee_end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 _to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Fee End Date'
        ])->label('Exam Fee End Date');
    ?>
      <?=
        $form->field($model, 'exam_fee_extended_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 extension__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Fee Extended Date'
        ])->label('Exam Fee Extended Date');
    ?>
    <?=
        $form->field($model, 'exam_data_download_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 exam_extension__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Data Download Date'
        ])->label('Exam Data Download Date');
    ?>

<?=
        $form->field($model, 'last_document_upload_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 exam_extension__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Last Document Upload Date'
        ])->label('Last Document Upload Date');
    ?>

   <?=
        $form->field($model, 'exam_month', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])     ->dropDownList($month, ['class' => 'chzn-select', 'prompt' => 'Select Month']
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
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Valid From'
        ])->label('Exam Valid From');
    ?>
         <?=
        $form->field($model, 'exam_valid_upto', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Exam Valid Upto'
        ])->label('Exam Valid Upto');
    ?>
         <?=
        $form->field($model, 'tma_fee_start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Start Date'
        ])->label('TMA Start Date');
    ?>
    <?=
        $form->field($model, 'tma_fee_end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA End Date'
        ])->label('TMA End Date');
    ?>
    <?=
        $form->field($model, 'tma_fee_extended_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Extension Date'
        ])->label('TMA Extension Date');
    ?>
    <?=
        $form->field($model, 'tma_start_date_ai', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Start Date AI'
        ])->label('TMA Start Date AI');
    ?>
    <?=
        $form->field($model, 'tma_end_date_ai', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA End Date AI'
        ])->label('TMA End Date AI');
    ?>
    <?=
        $form->field($model, 'tma_start_date_rc', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Start Date RC'
        ])->label('TMA Start Date RC');
    ?>
    <?=
        $form->field($model, 'tma_end_date_rc', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA End Date RC'
        ])->label('TMA End Date RC');
    ?>
    <?=
        $form->field($model, 'tma_receiving_start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Receiving Start Date'
        ])->label('TMA Receiving Start Date');
    ?>
    <?=
        $form->field($model, 'tma_receiving_end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Receiving End Date'
        ])->label('TMA Receiving End Date');
    ?>
    <?=
        $form->field($model, 'tma_receiving_start_date_rc', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Receiving Start Date RC'
        ])->label('TMA Receiving Start Date RC');
    ?>
    <?=
        $form->field($model, 'tma_receiving_end_date_rc', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'TMA Receiving End Date RC'
        ])->label('TMA Receiving End Date RC');
    ?>
    <?=
        $form->field($model, 'ondemand_start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'On Demand Start Date'
        ])->label('On Demand Start Date');
      ?>
      <?=
        $form->field($model, 'ondemand_end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'On End Start Date'
        ])->label('On End Start Date');
      ?>
      <?=
        $form->field($model, 'datesheet_upload_start_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Datesheet Upload Start Date'
        ])->label('Datesheet Upload Start Date');
      ?>
      <?=
        $form->field($model, 'datesheet_upload_end_date', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
            'autocomplete' => 'off',
            'readonly' => !$model->isNewRecord,
            'placeholder' => 'Datesheet Upload End Date'
        ])->label('Datesheet Upload End Date');
      ?>
      <?=
        $form->field($model, 'is_pcp_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
            )->label('Is PCP Active');
        ?>
      <?php if($isEditable): ?>
        <?=
        $form->field($model, 'is_active', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(
            ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
            )->label('Status');
    ?>
      
</div>
<div class="adm-u-flexed adm-u-justify-start cmt-20">
<?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
<a href="<?= Url::toRoute(['block-date/index']) ?>" class="btn adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Cancel</a>            
</div>

<?php endif; ?>
<?php ActiveForm::end(); ?>
