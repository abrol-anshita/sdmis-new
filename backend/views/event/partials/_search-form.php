<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'EventForm',
    'action' => \yii\helpers\Url::toRoute(['event/index']),
    'method' => 'GET',
]);

$this->registerJs('StudentEserviceController.fromDatePicker();');
$this->registerJs('StudentEserviceController.toDatePicker();');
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
        <li>
            <?=
            $form->field($model, 'start_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'Request From Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'end_date')->textInput([
                'class' => 'c9n-ippt to__date',
                'placeholder' => 'Request To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>