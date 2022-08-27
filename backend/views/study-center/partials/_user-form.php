<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterUserForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
   <?=
        $form->field($model, 'regional_center_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList( \common\models\Regional::getRegionalCenterDropdown(),['class' => 'chzn-select country', 'prompt' => 'All']
        )->label('Regional');
    ?>

    <?=
        $form->field($model, 'category', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])->dropDownList( \common\models\StudyCenter::getStudyCenterCategories(),['class' => 'chzn-select country', 'prompt' => 'Academic']
        )->label('Category');
    ?>
         <?=
        $form->field($model, 'user_prefix', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'User Prefix'
        ])->label('User Prefix');
    ?>
      <?=
        $form->field($model, 'password_postfix', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'type' => 'text',
            'autofocus' => false,
            'maxlength' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Password_postfix'
        ])->label('Password_postfix');
    ?>



</div>


<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['study-center/index']) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>
                <?php if (Yii::$app->session->has('generatedUserList')): ?>
                    <a href="<?= Url::toRoute(['study-center/generated-user-export']) ?>" class="button blue small">Export</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php if (isset($results) && !empty($results)): ?>
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="alert <?= (count($results['errors']) > 0) ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade in" role="alert">
                <button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>
                <?php if (count($results['errors']) > 0): ?> 
                    <?php foreach ($results['errors'] as $key => $error): ?>
                        <p><?= ++$key . ' ' . $error ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>User created successfully.</p>
                <?php endif; ?>
            </div>
            <div style="width:100%">
                <div style="width:25%;float: left;"><b style="font-weight:bold">Total Record : <?= $results['failedRecords'] + $results['successRecords'] ?></b></div>
                <div  style="width:25%;float: left;"><b style="color:green;">Total Inserted Record : <?= $results['successRecords'] ?> </b></div>
                <div  style="width:25%;float: left;"><b style="color:red;">Total Failed Record : <?= $results['failedRecords'] ?></b></div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php ActiveForm::end(); ?>