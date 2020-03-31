<?php
use yii\helpers\Url;
use common\models\search\AddressExportSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'AddressExportForm',
    'action' => Url::toRoute(['address-export/export']),
    'method' => 'GET',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">          
            <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(AddressExportSearch::getTypeArr(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Type'])
                ->label('<span class="is__form__label--title">Type</span>');
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Academic Year'])
                ->label('<span class="is__form__label--title">Academic Year</span>');
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
                $form->field($model, 'stream_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Stream'])
                ->label('<span class="is__form__label--title">Stream</span>');
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(\common\models\Block::getBlockDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Block'])
                ->label('<span class="is__form__label--title">Block</span>');
            ?>
        </div>
    </div>
    
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>