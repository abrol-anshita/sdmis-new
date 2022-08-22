<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\StudyCenter;


$this->registerJs('DashboardNotificationController.summary()');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'DashboardNotificationForm',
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
                'template' => "{label}\n<div class='custom-upload'><input  type='text' class='showFile' placeholder='Upload Image/Pdf file...' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i>Browse… 
            {input}</span></label></div>\n{error}",
            ])->fileInput(['class' => 'hide filepicker'])->label('Select File')
        ?>
    </div>
    
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'external_link')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'External Link'
        ]); 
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
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'category_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\ListType::getListTypeDropdown(\common\models\ListType::DASH_NOTIFICATION), ['class' => 'chzn-select']
                )->label('Category');
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        \common\models\DashboardNotification::getNotificationTypeDropDown(), ['class' => 'chzn-select']
                )->label('Notification Type');
        ?>
    </div>
    <?php if (Yii::$app->user->hasAdminRole()): ?>
    <div class="col-md-4 col-sm-12" id="regionalBox" style="display: none;">
        <?=
                $form->field($model, 'regional', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],\common\models\Regional::getRegionalCenterDropdown()), ['class' => 'chzn-select', 'multiple' => true]
                )->label('Regional');
        ?>
    </div>
    <?php endif; ?>
    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasRegionalCenterRole()): ?>
    <div class="col-md-4 col-sm-12" id="aiBox" style="display: none;">
        <?=
                $form->field($model, 'ai', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_ACADEMIC])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AI');
        ?>
    </div>
    <div class="col-md-4 col-sm-12" id="aviBox" style="display: none;">
        <?=
                $form->field($model, 'avi', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        array_merge(['0' => 'All'], StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_VOCATIONAL])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AVI');
        ?>
    </div>
    <div class="col-md-4 col-sm-12" id="aaBox" style="display: none;">
        <?=
                $form->field($model, 'aa', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_OBE])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AA');
        ?>
    </div>
    <?php endif; ?>
    <div id="studentBox" style="display: none;">
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'academicYearCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select']
                    )->label('Academic Year Code');
            ?>
        </div>
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'streamCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select']
                    )->label('Stream Code');
            ?>
        </div>
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'blockCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Block::getBlockDropdown(), ['class' => 'chzn-select']
                    )->label('Block Code');
            ?>
        </div>
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'courseCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select']
                    )->label('Course Code');
            ?>
        </div>
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'applicationStatus', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Student::getStatusDropdown(), ['class' => 'chzn-select']
                    )->label('Application Status');
            ?>
        </div>
        <div class="col-md-4 col-sm-12">
            <?=
                    $form->field($model, 'payStatus', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        [
                            \common\models\Student::PAY_STATUS_PAID => 'Paid',
                            \common\models\Student::PAY_STATUS_UNPAID => 'Payment Pending'
                        ], ['class' => 'chzn-select']
                    )->label('Pay Status');
            ?>
        </div>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'start_date')->textInput([
            'autofocus' => false,
            'class'=>'selectdatePicker',
            'placeholder' => 'Start Date'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'end_date')->textInput([
            'autofocus' => false,
            'class'=>'selectdatePicker',
            'placeholder' => 'End Date'
        ]); 
        ?>
    </div>
    <div class="col-md-4 col-sm-12">
        <?=
        $form->field($model, 'title')->textarea([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Title'
        ])->label('Title'); 
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['dashboard-notification/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>