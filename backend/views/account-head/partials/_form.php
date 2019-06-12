<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Fees */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$form = ActiveForm::begin([
            'id' => 'AccountHead',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
    
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\AccountHead::getAccountHeadTitleDropdown(), ['class' => 'chzn-select']
            )->label('Account Title');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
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
                <?= Html::submitButton(!$model->isNewRecord ? 'Update' : 'Create', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['account-head/index']) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
