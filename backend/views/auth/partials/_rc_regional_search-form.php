<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'ResultCorrectionReportForm',
    'action' => \yii\helpers\Url::toRoute(['auth/result-correction-regional-wise-report']),
    'method' => 'GET',
]);
?>
    <ul>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    \common\models\Regional::getRegionalCenterDropdown(), ['class' => '', 'prompt' => 'Regional']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'result_correction_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\StudentResultCorrection::getStatus(), ['class' => '', 'prompt' => 'Result Correction Status']
                    )->label(FALSE);
            ?>
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', ['auth/result-correction-regional-wise-report'], ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
        </li>
        <li class="action-button">
            
        </li>
    </ul>
<?php \yii\bootstrap\ActiveForm::end(); ?>