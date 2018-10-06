<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentExamAttendanceSearchForm',
    'action' => \yii\helpers\Url::toRoute(['exam/attendance/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" style="display: block;">
    <ul>
        <li>
            <?=
                    $form->field($model, 'code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\PublicSubExamCenter::getExamCenterCodeDropdown([
                        'publicExamCenterCode' => $publicExamCenterCode
                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Sub Exam Center']
                    )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <input type="submit" class="button blue small exportAttendance" value="Export" formaction="/admin/exam/attendance/export">
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>