<?php
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
    ],
]);

$showSearchCls = (isset($searchParams['TransactionSearch']) && array_filter($searchParams['TransactionSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'transaction_id')->textInput([
                                'class'    =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'maxlength' => true,
                                'placeholder' =>   'Transaction No'
                            ])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'type', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                            
                            ])  ->dropDownList(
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
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                
                            ])   ->dropDownList(
                                common\models\Transaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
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
                                'class'    =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'maxlength' => true,
                                'placeholder' =>   'Amount'
                            ])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'reference_id', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                            
                            ]) ->dropDownList(
                                common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                        )->label(FALSE);
                        ?>
                    </div>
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