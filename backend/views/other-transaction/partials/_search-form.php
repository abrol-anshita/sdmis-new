<?php
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
    ],
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['TransactionSearch']) && !empty($searchParams['TransactionSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'transaction_id')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Transaction No'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Transaction::getTypeDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Bank']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Transaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'amount')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Amount'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'reference_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                    )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::a('Clear', [''], ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>