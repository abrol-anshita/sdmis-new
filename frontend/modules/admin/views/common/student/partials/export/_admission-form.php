<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentTocForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);

$params = [
    'selectCols' => [
        new yii\db\Expression('MIN(student.created_on) AS minTimestamp')
    ],
    'inApplicationStatus' => [
        \common\models\Student::APPLICATION_STATUS_APPROVED,
        \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED
    ],
    'payStatus' => \common\models\Student::PAY_STATUS_PAID,
    'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
    'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
];

$minDate = '';
$minimumTimestamp = \common\models\Student::findByStreamCode(common\models\Stream::STREAM_2CODE, $params);
if(!empty($minimumTimestamp)) {
  $minDate = \components\Helper::convertNetworkTimeZone($minimumTimestamp['minTimestamp'], 'd-m-Y', Yii::$app->timeZone, 'UTC');
}

$params['selectCols'] = [
    new yii\db\Expression('MAX(student.created_on) AS maxTimestamp')
];

$maxDate = '';
$maximumTimestamp = \common\models\Student::findByStreamCode(common\models\Stream::STREAM_2CODE, $params);
if(!empty($maximumTimestamp)) {
  $maxDate = \components\Helper::convertNetworkTimeZone($maximumTimestamp['maxTimestamp'], 'd-m-Y', Yii::$app->timeZone, 'UTC');
}






?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), [
                'prompt' => 'Select Academic Year',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group cog-select">
            <?=
            yii\bootstrap\Html::dropDownList('stream_code', NULL, [common\models\Stream::STREAM_2CODE => 'Stream 2'], [
                'prompt' => 'Select Stream',
                'class' => 'chzn-select',
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?=
            yii\bootstrap\Html::textInput('from_date', $minDate, [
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
            yii\bootstrap\Html::textInput('to_date', $maxDate, [
                'autofocus' => false,
                'class' => 'c9n-ippt end__date',
                'placeholder' => 'To Date',
                'required' => TRUE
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