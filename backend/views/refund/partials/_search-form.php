<?php
use common\models\Transaction;
use common\models\TransactionRefund;
use common\models\Regional;
use yii\helpers\Url;

$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
    ],
]);
if(!empty($initiate)){
    $status = Transaction::getStatusDropdown();
}else{
    $status = TransactionRefund::getStatus();
}
$showSearchCls = (isset($searchParams['RefundSearch']) && array_filter($searchParams['RefundSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10  <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                          $form->field($model, 'reference_no')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Reference No',
                        'maxlength' => true,
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'enrollment_no')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Enrollment No',
                        'maxlength' => true,
                    ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'email')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Email',
                        'maxlength' => true,
                    ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
               ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'transaction_id')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' => 'Transaction No',
                        'maxlength' => true,
                    ])->label(FALSE);
                  ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'gateway_id')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Gateway Id',
                    'maxlength' => true,
                ])->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Transaction::getTypeDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Bank']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($status, ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(FALSE);
              ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'is_consumed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Transaction::getIsconsumedStatus(), ['class' => 'chzn-select', 'prompt' => 'Select Consumed Status']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
            $form->field($model, 'amount')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'placeholder' => 'Amount',
                'maxlength' => true,
            ])->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'from_date')->textInput([
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                    'placeholder' => 'From Date'
                ])->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                $form->field($model, 'to_date')->textInput([
                    'autofocus' => false,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                    'placeholder' => 'To Date'
                ])->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        <div class="action-button">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
          <?= \yii\helpers\Html::a('Reset', [''], ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
            <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="Export" formaction="<?= Url::to([$export]); ?>">           
            </div>
        </diV>
    </div>
 </div>

        
           
<?php \yii\bootstrap\ActiveForm::end(); ?>