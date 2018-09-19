<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentTocForm',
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
            yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown(), [
                'class' => 'chzn-select',
                'prompt' => 'Select Academic Year',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('stream_code', NULL, \common\models\Stream::getStreamDropdown(), [
                'class' => 'chzn-select toc-stream',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('block_code', NULL, \common\models\Block::getBlockDropdown(), [
                'class' => 'chzn-select',
                'prompt' => 'Select Block',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?=
            yii\bootstrap\Html::textInput('from_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt start__date',
                'placeholder' => 'From Date',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
     
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?=
            yii\bootstrap\Html::textInput('to_date', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt end__date',
                'placeholder' => 'To Date',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
    <?php if(Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('regional_code', NULL, common\models\Regional::getRegionalCenterDropdown(), [
                'prompt' => 'Select Regional Center',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
     <?php endif; ?>
   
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