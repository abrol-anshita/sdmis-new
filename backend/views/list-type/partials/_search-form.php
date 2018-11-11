<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'listTypeSearchForm',
            'action' => \yii\helpers\Url::toRoute(['list-type/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ListTypeSearch']) && !empty($searchParams['ListTypeSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'placeholder' => 'Search'
            ])->label(FALSE)
            ?>
        </li>
        <li>

            <div class="cog-select">
                <?=
                        $form->field($model, 'type', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($listTypeArr, ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>