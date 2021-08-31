<?php

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ExamCenterCalendarSearchForm',
            'action' => \yii\helpers\Url::toRoute(['exam-center-practical/exam-seats']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ExamCenterCalendarSearch']) && !empty($searchParams['ExamCenterCalendarSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
         <li>
            <?=
                    $form->field($model, 'exam_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\ExamCentrePractical::getExamCenterDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'from_date')->textInput([
                'placeholder' => 'From Date',
                'class'=>'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'to_date')->textInput([
                'placeholder' => 'To Date',
                'class'=>'selectdatePicker'
            ])->label(FALSE)
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>