<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentConnectionSearchForm',
    'action' => \yii\helpers\Url::toRoute(['student-connection/index']),
    'method' => 'GET',
]);
$this->registerJs('AcademicYearController.createUpdate();');
?>
<div class="filters-wrapper" <?= (isset($searchParams['StreamSearch']) && !empty($searchParams['StreamSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'student_name')->textInput([
                    'placeholder' => 'Student Name'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'type', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        \common\models\MessageLog::getTypeDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select Type']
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
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>