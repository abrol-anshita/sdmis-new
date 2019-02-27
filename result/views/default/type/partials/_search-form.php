<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ResultTypeForm',
            'action' => \yii\helpers\Url::toRoute(['type/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ResultTypeSearch']) && !empty($searchParams['ResultTypeSearch'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'search')->textInput([
                'placeholder' => 'Search'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\ResultType::getTypeArray(), ['class' => 'chzn-select']
                )->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>