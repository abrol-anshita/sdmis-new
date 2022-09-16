<?php

$actionId = Yii::$app->controller->action->id;
$this->registerJs('AiController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'OtherTransactionSearchForm',
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);

$showSearchCls = ((isset($searchParams['OtherTransactionSearch']) && !empty($searchParams['OtherTransactionSearch'])) || (isset($searchParams['PcpCalendarSearch']) && !empty($searchParams['PcpCalendarSearch']))) ? "style='display:block;'": "";
?>
<div class="filters-wrapper adm-u-pad7_10" <?= $showSearchCls ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group field-cmsgroupsearch-name">
                    <?=
                        $form->field($model, 'transaction_id')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Transaction Id'
                        ])->label(FALSE);;
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'status', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                    common\models\OtherTransaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group field-cmsgroupsearch-name">
                    <?=
                        $form->field($model, 'from_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group field-cmsgroupsearch-name">
                    <?=
                        $form->field($model, 'to_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                            'placeholder' => 'To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::a('Clear', [''], ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>

                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
            </div>
        </diV>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>