<?php
use yii\helpers\Url;
use common\models\search\AddressExportSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AddressExportForm',
    'action' => Url::toRoute(['address-export/export-from-csv']),
    'method' => 'POST',
    'options' => [
        'class' => '',
        'autocomplete' => 'off'
    ],
]);

$this->registerJS('CommonStudentController.addressExport();');
?>



<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'address_type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper cog-select'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(AddressExportSearch::getAddressTypeArr(),['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Address Type
        ']
           
        )->label('<span class="is__form__label--title">Address Type</span>');
     ?>
       <?=
        $form->field($model, 'identity_type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper cog-select'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList(AddressExportSearch::getIdentityTypeArr(),['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Identity Type
        ']
           
        )->label('<span class="is__form__label--title">Identity Type</span>');
     ?>
    
       <?=
            $form->field($model, 'csv_file', [
                'template' => "{label}\n <div class='form-group cog-select'>
                                <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                'options' => ['class' => 'adm-c-sectionHeader__label__title fs16__medium'],
                'labelOptions' => ['class' => 'head-wrapper ']])
            ->fileInput(['class' => 'd-none upload',])
            
            ->label('Upload CSV(Click Here To Upload)');
      ?>
    </div>
    <div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Download CSV Format', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3 pull-left', 'name' => 'submit', 'value' => 'csvFormat', 'onclick' => 'this.form.submitted=this.value']) ?>
                

            </div>
            <div class="grouping equal-button grouping__leftAligned">
                
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3 pull-right', 'name' => 'submit', 'value' => 'export', 'onclick' => 'this.form.submitted=this.value']) ?>
            </div>
        </div>
    </div>
</div>
      
      
<?php \yii\bootstrap\ActiveForm::end(); ?>