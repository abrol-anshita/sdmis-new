<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'RefundSummarySearchForm',
    'method' => 'GET',
]);
$this->registerJs('AcademicYearController.createUpdate();');
?>
<div class="filters-wrapper" <?= (isset($searchParams['RefundSummarySearch']) && !empty($searchParams['RefundSummarySearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'transaction_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Merchant Txm'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'gateway_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'CSC Txn'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'refund_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Refund Date'
                ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>