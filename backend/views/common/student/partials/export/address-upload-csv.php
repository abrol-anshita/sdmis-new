<?php
use yii\helpers\Url;
use common\models\search\AddressExportSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AddressExportForm',
    'action' => Url::toRoute(['address-export/export-from-csv']),
    'method' => 'POST',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);

$this->registerJS('CommonStudentController.addressExport();');
?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">          
            <?=
                $form->field($model, 'address_type', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(AddressExportSearch::getAddressTypeArr(), ['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Address Type'])
                ->label('<span class="is__form__label--title">Address Type</span>');
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
                $form->field($model, 'identity_type', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(AddressExportSearch::getIdentityTypeArr(), ['class' => 'chzn-select chznSearchSingle type', 'prompt' => 'Select Identity Type'])
                ->label('<span class="is__form__label--title">Identity Type</span>');
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <label>Upload CSV</label>
            <?= $form->field($model, 'csv_file')->fileInput()->label(false) ?>            
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Download CSV Format', ['class' => 'button blue small pull-left', 'name' => 'submit', 'value' => 'csvFormat', 'onclick' => 'this.form.submitted=this.value']) ?>
            </div>
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'submit', 'value' => 'export', 'onclick' => 'this.form.submitted=this.value']) ?>
            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>