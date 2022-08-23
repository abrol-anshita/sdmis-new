<?php
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
    ],
]);
?>

<div class="filters-wrapper hide adm-u-pad7_10"  <?= (isset($searchParams['TransactionSearch']) && !empty($searchParams['TransactionSearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'transaction_id')->textInput([
                            'class'    =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
    </div>
 </div>
    


        <li class="action-button">
            <?= \yii\helpers\Html::a('Clear', [''], ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>