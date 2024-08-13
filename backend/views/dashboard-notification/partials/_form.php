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
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        
        
        <?=
        $form->field($model, 'external_link',[
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'External Link',
            'maxlength' => true,
        ]); 
        ?>
    
        <?=
                $form->field($model, 'is_active', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                        ['1' => 'Active', '0' => 'Inactive'], ['class' => 'chzn-select']
                )->label('Status');
        ?>
    
        <?=
                $form->field($model, 'category_id', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                        \common\models\ListType::getListTypeDropdown(\common\models\ListType::DASH_NOTIFICATION), ['class' => 'chzn-select']
                )->label('Category');
        ?>
    
        <?=
                $form->field($model, 'type', [
                    'options' => ['class' => 'form-grider cop-form design1'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                        \common\models\DashboardNotification::getNotificationTypeDropDown(), ['class' => 'chzn-select']
                )->label('Notification Type');
        ?>
   
    <?php if (Yii::$app->user->hasAdminRole()): ?>
   
        <?=
                $form->field($model, 'regional', [
                    'options' => ['class' => 'form-grider cop-form design1','id'=>'regionalBox','display'=>'none'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],\common\models\Regional::getRegionalCenterDropdown()), ['class' => 'chzn-select', 'multiple' => true]
                )->label('Regional');
        ?>
    
    <?php endif; ?>
    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasRegionalCenterRole()): ?>
        <?=
                $form->field($model, 'ai', [
                    'options' => ['class' => 'form-grider cop-form design1','id'=>'aiBox','display'=>'none'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_ACADEMIC])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AI');
        ?>
        <?=
                $form->field($model, 'avi', [
                    'options' => ['class' => 'form-grider cop-form design1','id'=>'aviBox','display'=>'none'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                        array_merge(['0' => 'All'], StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_VOCATIONAL])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AVI');
        ?>
    
        <?=
                $form->field($model, 'aa', [
                    'options' => ['class' => 'form-grider cop-form design1','id'=>'aaBox','style'=>'display:none'],
                    'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                    'errorOptions' => ['class' => ' cop-form--help-block'],
                    'template' => "<div class='head-wrapper id='aaBox' style='display:none'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                ])
                ->dropDownList(
                    array_merge(['0' => 'All'],StudyCenter::getStudyCenterDropdown(['studyCenterCategory' => StudyCenter::CATEGORY_OBE])), ['class' => 'chzn-select', 'multiple' => true]
                )->label('AA');
        ?>   
    <?php endif; ?>       
            <?=
                    $form->field($model, 'academicYearCode', [
                        'options' => ['class' => 'form-grider cop-form design1','id'=>'studentBox','display'=>'none'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(
                            \common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select']
                    )->label('Academic Year Code');
            ?>
            <?=
                    $form->field($model, 'streamCode', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(
                            \common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'onchange' => '
                            $.post( "' . Yii::$app->urlManager->createUrl('block-date/get-block?streamCode=') . '"+$(this).val(), function( data ) {
                                var oldVal = $("select#dashboardnotification-blockcode").val();
                                $( "select#dashboardnotification-blockcode" ).html( data );
                                $( "select#dashboardnotification-blockcode" ).val(oldVal);
                                $("#dashboardnotification-blockcode").trigger("chosen:updated");
                            });']
                    )->label('Stream Code');
            ?>        
            <?=
                    $form->field($model, 'blockCode', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(
                            \common\models\Block::getBlockDropdown(), ['class' => 'chzn-select']
                    )->label('Block Code');
            ?>
        
            <?=
                    $form->field($model, 'courseCode', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                    ])
                    ->dropDownList(
                            \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select']
                    )->label('Course Code');
            ?>
        
            <?=
                    $form->field($model, 'applicationStatus', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                    ])
                    ->dropDownList(
                            \common\models\Student::getStatusDropdown(), ['class' => 'chzn-select']
                    )->label('Application Status');
            ?>
        
            <?=
                    $form->field($model, 'payStatus', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                    ])
                    ->dropDownList(
                        [
                            \common\models\Student::PAY_STATUS_PAID => 'Paid',
                            \common\models\Student::PAY_STATUS_UNPAID => 'Payment Pending'
                        ], ['class' => 'chzn-select']
                    )->label('Pay Status');
            ?>
        
        <?=
        $form->field($model, 'start_date',[
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class'=>'cop-form--container-field fs14__regular adm-u-fieldHeight48 selectdatePicker',
            'placeholder' => 'Start Date'
        ]); 
        ?>
    
        <?=
        $form->field($model, 'end_date',[
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => false,
            'class'=>'cop-form--container-field fs14__regular adm-u-fieldHeight48 selectdatePicker',
            'placeholder' => 'End Date'
        ]); 
        ?>
    
        <?=
        $form->field($model, 'title',[
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->textarea([
            'autofocus' => false,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'placeholder' => 'Title',
            'maxlength' => true,
        ])->label('Title'); 
        ?>
        
        <?=
            $form->field($model, 'file', [
                'template' => "{label}\n <div class='form-group'>
                                <div class='cop-form--container'><div class='cop-form__uploader design2 design2--auto'id='supportDocument'><span class='cop-form__uploader--btn'><i class='fa fa-arrow-up' ></i></span><p class='cop-form__uploader--text'><span>Upload images, pdf &amp; doc extra</span></p> {input} \n{error}</div></div> </div> \n{hint}",
                'options' => ['class' => 'form-grider cop-form design1'],
                'labelOptions' => ['class' => 'head-wrapper']])
            ->fileInput(['class' => 'd-none upload',])
            ->label('Select File (Click here to upload)');
        ?>
    
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['dashboard-notification/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<?php $this->registerJs("
    $(document).ready(function(){
        $('#dashboardnotification-streamcode').trigger('change');
    })
"); ?>
