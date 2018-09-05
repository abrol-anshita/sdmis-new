<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

?>
<?php
$form = ActiveForm::begin([
            'id' => 'existingStudentForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'REGION')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'REGION'
        ])->label('REGION');
        ?>
    </div>  
    <div class="col-md-6 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'AINO_N')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'AINO_N'
        ])->label('AINO_N');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['existing-student/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
