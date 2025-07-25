<?php

use common\models\AuthItem;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$disbled = $profile && !empty($model->guid) ? true : false;
$regionalCentreDropdown = common\models\Regional::getRegionalCenterDropdown();
?>
<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>


<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
   <?=
        $form->field($model, 'username', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Username',
            'disabled' => $disbled
        ])->label('Username');
    ?>
    
<?=
        $form->field($model, 'firstname', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'disabled' => $disbled,
            'placeholder' => 'Firstname'
        ])->label('Firstname');
    ?>
    <?=
        $form->field($model, 'lastname', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'disabled' => $disbled,
            'placeholder' => 'Last Name'
        ])->label('Last Name');
    ?>
    <?=
        $form->field($model, 'email', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'disabled' => $disbled,
            'placeholder' => 'Email'
        ])->label('Email');
    ?>
     <?=
        $form->field($model, 'mobile', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => False,
            'maxlength' => 10,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'disabled' => $disbled,
            'placeholder' => 'Mobile'
        ])->label('Mobile');
    ?>
    <?=
        $form->field($model, 'password', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->passwordInput([
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Password'
        ])->label('Password');
    ?>
    <?=
        $form->field($model, 'verifypassword', [
            'options' => ['class' => 'form-grider cop-form design1 '],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
        ])->passwordInput([
            'autofocus' => False,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
            'autocomplete' => 'off',
            'placeholder' => 'Verify Password'
        ])->label('Verify Password');
    ?>
    

<?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
    <?php if (!$profile): ?>
        <?=
        $form->field($model, 'status', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ]) ->dropDownList([10 => 'Active', 0 => 'Inactive'], ['class' => 'chzn-select']
        )->label('Status');
    ?> 
    <?=
        $form->field($model, 'role_id', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(\common\models\AuthItem::getRoles(), ['class' => 'chzn-select', 'prompt' => 'Select Role', 'multiple' => true]
        )->label('Role');
    ?>
 <div class=" capacity <?=
            (!empty($model->role_id) && (in_array($model->role_id,[AuthItem::ROLE_ADMISSION_VERIFIER, AuthItem::ROLE_ADMISSION_APPROVER]))) ? '' : 'hide'
            ?>">

                <?=
                        $form->field($model, 'student_capacity', [
                            'options' => ['class' => 'form-grider cop-form design1 '],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium '],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container '>{input}</div>{hint}\n{error}"
                        ])->textInput([
                            'type' => 'text',
                            'autofocus' => False,
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off',
                            'placeholder' => 'Student Capacity'
                        ])->label('Student Capacity');
                    ?>
</div>


            <div class="stream <?=
            (!empty($model->role_id) && (in_array($model->role_id,[AuthItem::ROLE_ADMISSION_VERIFIER, AuthItem::ROLE_ADMISSION_APPROVER]))) ? '' : 'hide'
            ?>">
                <div>
                    <?=
                            $form->field($model, 'stream', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList(\common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'multiple' => 'multiple']
                            )->label('Stream');
                    ?>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12 stream <?=
            (!empty($model->role_id) && (in_array($model->role_id,[AuthItem::ROLE_ADMISSION_VERIFIER, AuthItem::ROLE_ADMISSION_APPROVER]))) ? '' : 'hide'
            ?>">
                <div>
                    <?=
                            $form->field($model, 'is_overflow', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Overflow Allowed']
                            )->label('Is Overflow Allowed');
                    ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="col-md-6 col-sm-6 col-xs-12 regional <?= (isset($model->regional_code) && !empty($model->regional_code)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'regional_code', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                        ])
                        ->dropDownList($regionalCentreDropdown, ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label('Regional Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 examCenter <?= (isset($model->exam_center_code) && !empty($model->exam_center_code)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'exam_center_code', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                        ])
                        ->dropDownList(common\models\ExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Center']
                        )->label('Exam Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 js-projectManager <?= (isset($model->project_id) && !empty($model->project_id)) ? '' : 'hide' ?>">
            <div>
                <?=
                    $form->field($model, 'project_id', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(common\models\Student::getSpecialCategoryDropDown(), ['class' => 'chzn-select', 'prompt' => 'Select Special Category']
                    )->label('Special Category');
                ?>
            </div>
        </div>
        <!-- <div class="col-md-6 col-sm-6 col-xs-12 publicExamCenter </?= (isset($model->public_exam_center_code) && !empty($model->public_exam_center_code)) ? '' : 'hide' ?>">
            <div>
                </?=
                        $form->field($model, 'public_exam_center_code', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                        ])
                        ->dropDownList(common\models\PublicExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Public Exam Center']
                        )->label('Public Exam Center');
                ?>
            </div>
        </div> -->
        <div class="col-md-6 col-sm-6 col-xs-12 studyCenter <?= (isset($model->study_center_id) && !empty($model->study_center_id)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'study_center_id', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
                        )->label('Study Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 co-ordinator <?= (isset($model->co_ordinator_rc) && !empty($model->co_ordinator_rc)) ? '' : 'hide' ?>">
            <?=
                    $form->field($model, 'co_ordinator_rc', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'is__form__label head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"                                                
                    ])
                            ->dropDownList($regionalCentreDropdown, ['class' => 'chzn-multi chzn-search', 'multiple' => 'multiple'])
                    ->label('Regional Center');
            ?>
        </div>
    </div>
<?php endif; ?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                <?php if (!$profile): ?>
                    <a href="<?= Url::toRoute(['user/index']) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Cancel</a> 
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>