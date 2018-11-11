<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'CourseMediumSearchForm',
    'action' => \yii\helpers\Url::toRoute(['course-medium/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['CourseMediumSearch']) && !empty($searchParams['CourseMediumSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'medium_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>