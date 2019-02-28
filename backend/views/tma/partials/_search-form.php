<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);

?>
<div class="filters-wrapper" <?= (isset($searchParams['StudentEserviceSearch']) && !empty($searchParams['StudentEserviceSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\AcademicYear::getAllAcademicYears([
                        'forceCache' => TRUE,
                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
        </li>  
       
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    common\models\Course::getCourseDropdown([
                    'forceCache' => TRUE,
                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                ]), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Student Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        
        <li>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment Number',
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