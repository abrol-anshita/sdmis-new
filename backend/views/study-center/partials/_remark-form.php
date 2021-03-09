<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'remarkForm',
    'options' => [
        'class' => 'widget__wrapper-searchFilter',
        'autocomplete' => 'off'
    ],
]);
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?=
        $form->field($model, 'message')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            // 'readonly' => !$model->isNewRecord,
            'placeholder' => 'Add Remark'
        ])->label('Remark');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton('Add', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['study-center/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>