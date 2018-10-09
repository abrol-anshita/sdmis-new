<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentEserviceSearchForm',
    'action' => \yii\helpers\Url::toRoute(['student-eservice/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['StudentEserviceSearch']) && !empty($searchParams['StudentEserviceSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'request_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Request Id'
                ])->label(FALSE);;
            ?>
        </li>
       <li>
            <?=
                $form->field($model, 'eservice_id')
                ->dropDownList(\common\models\Eservice::getList(), ['class' => 'chzn-select', 'prompt' => 'Select EService'])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>