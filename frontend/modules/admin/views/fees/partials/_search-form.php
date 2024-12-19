<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'FeesForm',
    'action' => \yii\helpers\Url::toRoute(['fees/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
            <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                )->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'stream_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Stream::getStreamDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
