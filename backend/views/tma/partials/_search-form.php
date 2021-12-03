<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => \yii\helpers\Url::toRoute(['tma/index']),
    'method' => 'GET',
]);
?>
<div class="filters-wrapper"  <?= (isset($searchParams['TmaSearch']) && !empty($searchParams['TmaSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        
        <li>
            <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                )->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'subject_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                )->label(FALSE)
            ?>         
        </li>
        <li>
            <?=
                $form->field($model, 'medium_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Medium::getStudyMediumDropdown(NULL, [
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'is_verified', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Tma::getStatusDropdown(), ['class' => 'chosen-select', 'prompt' => 'Select Status']
                    )->label(False)
            ?>
        </li>
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/tma/index']) ?>" class="button grey small">Reset</a>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>