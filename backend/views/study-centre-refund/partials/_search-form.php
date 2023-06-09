<?php
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
    ],
]);
$showSearchCls = (isset($searchParams['StudyCenterRefundSearch']) && array_filter($searchParams['StudyCenterRefundSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col3 col3--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                    <?=
                    $form->field($model, 'transaction_id')->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'maxlength' => true,
                        'placeholder' => 'Transaction No'
                    ])->label(FALSE);
                    ?>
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
                    $form->field($model, 'is_consumed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Transaction::getIsconsumedStatus(), ['class' => 'chzn-select', 'prompt' => 'Select Consumed Status']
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
                    ->dropDownList(
                            common\models\Transaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(FALSE);
            ?>
            </div>
        </div>
  </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
            <?=
            $form->field($model, 'amount')->textInput([
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'maxlength' => true,
                'placeholder' => 'Amount'
            ])->label(FALSE);
            ?>
            </div>
        </div>
            
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::a('Clear', [''], ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
        </div>
        </div>



    </div>
</div>
                
<?php \yii\bootstrap\ActiveForm::end(); ?>