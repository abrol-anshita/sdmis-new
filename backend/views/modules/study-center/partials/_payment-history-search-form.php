<?php

$actionId = Yii::$app->controller->action->id;
$this->registerJs('PcpController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'OtherTransactionSearchForm',
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);
?>
<div class="filters-wrapper" <?= ((isset($searchParams['OtherTransactionSearch']) && !empty($searchParams['OtherTransactionSearch'])) || (isset($searchParams['PcpCalendarSearch']) && !empty($searchParams['PcpCalendarSearch']))) ? "style='display:block;'": "" ?>>
    <ul>
        
        
        
        <li>
            <?=
                $form->field($model, 'transaction_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Transaction Id'
                ])->label(FALSE);;
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\OtherTransaction::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(FALSE);
            ?>
        </li>
        
        
        <li>
            <?=
                $form->field($model, 'from_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
        </li>
        <li>
            <?=
                $form->field($model, 'to_date')->textInput([
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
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