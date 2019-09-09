<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TransactionSearchForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);

$userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
$studyCenters = \common\models\StudyCenter::getStudyCenterDropdown([
    'regionalCenterCode' => $userConnectionModel['regional_code']
]);
?>
<div class="row">
    <div class="col-md-4 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'study_center_id', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList($studyCenters, ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
            )->label('Study Center');
        ?>
    </div>
    <div class="col-md-4 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'new_password')->passwordInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'New Password'
        ])
        ?>
    </div>
    <div class="col-md-4 col-sm-12 col-xs-12">
        <?=
            $form->field($model, 'confirm_new_password')->passwordInput([
                'autofocus' => true,
                'class' => 'c9n-ippt',
                'placeholder' => 'Confirm New Password'
            ])
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>