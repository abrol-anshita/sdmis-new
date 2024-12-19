<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentTocForm',
            'options' => [
                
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

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <div class="form-grider design1">
            <div class="head-wrapper">
                <div class="head-wrapper__title label-required">
                    <div class="head-wrapper__title-label fs14__medium">Academic Year</div>
                    <span class="is__form__label--title"> </span>
                </div>
            </div>
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    yii\bootstrap\Html::dropDownList('academic_year_code', NULL, \common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), [
                        'prompt' => 'Select Academic Year',
                        'class' => 'chzn-select',
                    ]);
                    
                 ?>

                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="head-wrapper">
                <div class="head-wrapper__title label-required">
                    <div class="head-wrapper__title-label fs14__medium">Stream</div>
                    <span class="is__form__label--title"> </span>
                </div>
            </div>
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                yii\bootstrap\Html::dropDownList('stream_code', NULL, [common\models\Stream::STREAM_2CODE => 'Stream 2'], [
                    'prompt' => 'Select Stream',
                    'class' => 'chzn-select',
                ]);
                ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="head-wrapper">
                <div class="head-wrapper__title label-required">
                    <div class="head-wrapper__title-label fs14__medium">Start Date</div>
                    <span class="is__form__label--title"> </span>
                </div>
            </div>
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                yii\bootstrap\Html::textInput('from_date', $minDate, [
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  start__date',
                    'placeholder' => 'From Date',
                    'required' => TRUE
                ]);
                ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="head-wrapper">
                <div class="head-wrapper__title label-required">
                    <div class="head-wrapper__title-label fs14__medium">End Date</div>
                    <span class="is__form__label--title"> </span>
                </div>
            </div>
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                yii\bootstrap\Html::textInput('to_date', $maxDate, [
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  end__date',
                    'placeholder' => 'To Date',
                    'required' => TRUE
                ]);
                ?>
                </div>
            </div>
        </div>


       </div>



<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="adm-u-flexed adm-u-justify-start cmt-20">
                <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>