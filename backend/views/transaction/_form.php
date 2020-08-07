<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TransactionSearchForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>

<div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?=
            yii\bootstrap\Html::textInput('txnid', '', [
                'autofocus' => false,
                'class' => 'c9n-ippt',
                'placeholder' => 'Transaction Id',
                'required' => TRUE
            ]);
            ?>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="form-group">
            <?=
            yii\bootstrap\Html::dropDownList('method', NULL, [
                \common\models\Transaction::PAYMENT_TYPE_UBI => 'UBI',
                \common\models\Transaction::PAYMENT_TYPE_IDBI => 'IDBI',
                \common\models\Transaction::PAYMENT_TYPE_HDFC => 'HDFC',
                \common\models\Transaction::PAYMENT_TYPE_IHDFC => 'IHDFC',
                \common\models\Transaction::PAYMENT_TYPE_ICICI => 'ICICI',
                    ], [
                'class' => 'chzn-select', 'prompt' => 'Select Gateway'
            ]);
            ?>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= \yii\helpers\Html::submitButton('Check Status', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>