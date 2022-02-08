<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$disbled = $profile && !empty($model->guid) ? true : false;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <?=
        $form->field($model, 'username')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Username',
            'disabled' => $disbled
        ])
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'firstname')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Firstname',
            'disabled' => $disbled
        ])->label("First Name");
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'lastname')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Firstname',
            'disabled' => $disbled
        ])->label("Last Name");
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Email',
            'disabled' => $disbled
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'mobile')->textInput([
            'autofocus' => true,
            'maxlength' => 10,
            'class' => 'c9n-ippt',
            'placeholder' => 'Mobile',
            'disabled' => $disbled
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'password')->passwordInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Password'
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'verifypassword')->passwordInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Verify Password'
        ])->label('Verify Password')
        ?>
    </div>
</div>
<?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
    <div class="row">
        <?php if (!$profile): ?>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <?=
                        $form->field($model, 'status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([10 => 'Active', 0 => 'Inactive'], ['class' => 'chzn-select']
                        )->label('Status');
                ?>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div>
                    <?=
                            $form->field($model, 'role_id', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Role::rolesArr(), ['class' => 'chzn-select', 'prompt' => 'Select Role']
                            )->label('Role');
                    ?>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 capacity <?=
            (!empty($model->role_id) && in_array($model->role_id, [
                \common\models\Role::ROLE_ADMISSION_VERIFIER, \common\models\Role::ROLE_ADMISSION_APPROVER])) ? '' : 'hide'
            ?>">
                     <?=
                     $form->field($model, 'student_capacity')->textInput([
                         'autofocus' => true,
                         'class' => 'c9n-ippt',
                         'placeholder' => 'Student Capacity'
                     ])->label('Student Capacity')
                     ?>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12 stream <?=
            (!empty($model->role_id) && in_array($model->role_id, [
                \common\models\Role::ROLE_ADMISSION_VERIFIER, \common\models\Role::ROLE_ADMISSION_APPROVER])) ? '' : 'hide'
            ?>">
                <div>
                    <?=
                            $form->field($model, 'stream', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'multiple' => 'multiple']
                            )->label('Stream');
                    ?>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12 stream <?=
            (!empty($model->role_id) && in_array($model->role_id, [
                \common\models\Role::ROLE_ADMISSION_VERIFIER, \common\models\Role::ROLE_ADMISSION_APPROVER])) ? '' : 'hide'
            ?>">
                <div>
                    <?=
                            $form->field($model, 'is_overflow', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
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
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label('Regional Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 examCenter <?= (isset($model->exam_center_code) && !empty($model->exam_center_code)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'exam_center_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\ExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Exam Center']
                        )->label('Exam Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 publicExamCenter <?= (isset($model->public_exam_center_code) && !empty($model->public_exam_center_code)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'public_exam_center_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\PublicExamCenter::getExamCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Public Exam Center']
                        )->label('Public Exam Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 studyCenter <?= (isset($model->study_center_id) && !empty($model->study_center_id)) ? '' : 'hide' ?>">
            <div>
                <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
                        )->label('Study Center');
                ?>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12 co-ordinator <?= (isset($model->co_ordinator_rc) && !empty($model->co_ordinator_rc)) ? '' : 'hide' ?>"">
            <?=
                    $form->field($model, 'co_ordinator_rc', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'labelOptions' => ['class' => 'is__form__label ']])
                    ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-multi chzn-search', 'multiple' => 'multiple'])
                    ->label('Regional Center');
            ?>
        </div>
    </div>
<?php endif; ?>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <?php if (!$profile): ?>
                    <a href="<?= Url::toRoute(['user/index']) ?>" class="button grey small">Cancel</a> 
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>