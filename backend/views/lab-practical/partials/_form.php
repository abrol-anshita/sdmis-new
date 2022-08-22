<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Course;
use common\models\Medium;
use common\models\Subject;
use common\models\LabPractical;

$this->registerJs('ExaminerController.upload()');
$this->registerJs('CommonStudentController.getlabSubject()');
$subject = Subject::getSubjectDropdown(null, [
            'tradeIsNull' => true,
            'isSecSrSecOnly'=>TRUE,
            'isPractical'=> 1
        ]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'LabPracticalForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    <div class="col-md-4 col-sm-12">
        <?=
            $form->field($model, 'file', [
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload only Image file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select Video Image')
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'title')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'url')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Enter Url Links or Video Links'
        ]); 
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [Course::SECONDARY => 'Secondary', Course::SENIOR_SECONDARY => 'Sr. Secondary'], ['class' => 'chzn-select course_code', 'prompt' => 'Select']
                )->label('Course');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'medium_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select']
                )->label('Medium');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'subject_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                $subject, ['class' => 'chzn-select subject_code', 'prompt' => 'Select']
                )->label('Subject');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        LabPractical::getType(), ['class' => 'chzn-select']
                )->label('Content Type');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'is_chapter')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Chapter No'
        ])->label('Chapter No'); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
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
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['lab-practical/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
