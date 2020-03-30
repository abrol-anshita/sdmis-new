<?php
use yii\helpers\Url;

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
            yii\bootstrap\Html::dropDownList('type', NULL, ['0' => 'By Registeration'], [
                'prompt' => 'Select Type',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown(), [
                'prompt' => 'Select Academic Year',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('stream_code', NULL, \common\models\Stream::getStreamDropdown(), [
                'prompt' => 'Select Stream',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('block_code', NULL, \common\models\Block::getBlockDropdown(), [
                'prompt' => 'Select Block',
                'class' => 'chzn-select',
            ]);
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