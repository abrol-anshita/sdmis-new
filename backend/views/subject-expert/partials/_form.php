<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpert;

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
    
</div>
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'type', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(SubjectExpert::getTypeDrodown(), ['class' => 'chzn-select', 'multiple' => true]
            )->label('Type');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name',
            'disabled' => $disbled
        ])->label("Name");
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