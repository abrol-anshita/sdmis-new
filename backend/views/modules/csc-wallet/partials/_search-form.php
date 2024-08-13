<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'RefundSummarySearchForm',
    'method' => 'GET',
]);
$this->registerJs('AcademicYearController.createUpdate();');
$showSearchCls = (isset($searchParams['RefundSummarySearch']) && !empty($searchParams['RefundSummarySearch'])) ? "style='display:block;'": "";
?>
<div class="filters-wrapper adm-u-pad7_10" <?= $showSearchCls ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'transaction_id')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Merchant Txm',
                            'maxlength' => true,
                        ])->label(FALSE)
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
                            'placeholder' => 'CSC Txn',
                            'maxlength' => true,
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'refund_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Refund Date'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            </div>
        </div>
    </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
