<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\FeeDetail */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$url = !empty($accountHeadCode) ? \yii\helpers\Url::toRoute(['account-head-detail/save', 'accountHeadCode' => $accountHeadCode]): \yii\helpers\Url::toRoute(['account-head-detail/update', 'guid' => $model->guid]);
$form = ActiveForm::begin([
            'id' => 'AccountHeadDetail',
            'action' => $url,
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
 <div class="row">
 <div class="col-md-2 col-sm-2 col-xs-12">
        <?=
            $form->field($model, 'code', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(common\models\AccountHead::getAccountHeadTitleDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Account Head']
            )->label('Account Head Code');
        ?>
    </div>
      <div class="col-md-2 col-sm-2 col-xs-12">
        <?=
        $form->field($model, 'code')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Account Sub-Head Code'
        ]);
        ?>
    </div>
     <div class="col-md-2 col-sm-2 col-xs-12">
        <?=
        $form->field($model, 'title')->textInput([
            'autofocus' => false,
            'class' => 'c9n-ippt',
            'placeholder' => 'Title'
        ]);
        ?>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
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
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
