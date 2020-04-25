<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Fee;

/* @var $this yii\web\View */
/* @var $model common\models\Fees */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$form = ActiveForm::begin([
            'id' => 'FeesForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'admission_type', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\Fee::getAdmissionType(), ['class' => 'chzn-select', 'prompt' => 'Select Admission Type']
            )->label('Type');
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'academic_year_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
            )->label('Academic Year');
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <?=
            $form->field($model, 'stream_code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
            )->label('Stream');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label('Course');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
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
                <a href="<?= Url::toRoute(['fees/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
