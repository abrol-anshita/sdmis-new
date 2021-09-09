<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'EventForm',
    'action' => \yii\helpers\Url::toRoute(['event/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['EventSearch']) && !empty($searchParams['EventSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'placeholder' => 'Title'
                ])->label(FALSE)
            ?>
        </li>
        <li>

            <div class="cog-select">
                <?=
                        $form->field($model, 'type', [
                            'template' => "{input}",
                        ])
                        ->dropDownList($notificationType, ['class' => 'chzn-select', 'prompt' => 'Select Type'])->label(FALSE)
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>