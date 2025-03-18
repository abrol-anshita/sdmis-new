<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TransactionSearchForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>



<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <div class="form-grider design1">
        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            
            <?=
                yii\bootstrap\Html::textInput('txnid', '', [
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Transaction Id',
                    'required' => TRUE
                ]);
            ?>
        </div>
    </div>

        <div class="form-grider design1">
            <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    yii\bootstrap\Html::dropDownList('method', NULL, [
                        \common\models\Transaction::PAYMENT_TYPE_UBI => 'UBI',
                        \common\models\Transaction::PAYMENT_TYPE_IDBI => 'IDBI',
                        \common\models\Transaction::PAYMENT_TYPE_HDFC => 'HDFC',
                        \common\models\Transaction::PAYMENT_TYPE_IHDFC => 'IHDFC',
                       \common\models\Transaction::PAYMENT_TYPE_ICICI => 'ICICI',
                       \common\models\Transaction::PAYMENT_TYPE_BOI => 'BOI',
                       \common\models\Transaction::PAYMENT_MODE_SYNDICATE => 'SYNDICATE', 
                       \common\models\Transaction::PAYMENT_TYPE_CCAVENUE => 'CCAVENUE', \common\models\Transaction::PAYMENT_MODE_BLEAP => 'BLEAP',
                        ], [
                        'class' => 'chzn-select', 'prompt' => 'Select Gateway'
                    ]);
                ?>
            </div>
        </div>
        <?= \yii\helpers\Html::submitButton('Check Status', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>


 </div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
              
            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>