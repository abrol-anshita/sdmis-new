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
?>
<div class="filters-wrapper" <?= (isset($searchParams['TransactionSearch']) && !empty($searchParams['TransactionSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'reference_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Reference No'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment No'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'email')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Email'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
            ?>
        </li>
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
            $form->field($model, 'gateway_id')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Gateway Id'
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
                    ->dropDownList($status, ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'is_consumed', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(Transaction::getIsconsumedStatus(), ['class' => 'chzn-select', 'prompt' => 'Select Consumed Status']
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
                $form->field($model, 'from_date')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'From Date'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'to_date')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'To Date'
                ])->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::a('Reset', [''], ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li>
            <input type="submit" class="button blue small" value="Export" formaction="<?= Url::to([$export]); ?>">           
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>