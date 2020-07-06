<?php

$actionId = Yii::$app->controller->action->id;
$this->registerJs('PcpController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'PcpBatchSearchForm',
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
    'options' => [
        'autocomplete' => 'off'
    ]
        ]);
?>
<div class="filters-wrapper" <?= ((isset($searchParams['PcpBatchSearch']) && !empty($searchParams['PcpBatchSearch'])) || (isset($searchParams['PcpCalendarSearch']) && !empty($searchParams['PcpCalendarSearch']))) ? "style='display:block;'": "" ?>>
    <ul>
        <?php if(!\Yii::$app->user->hasStudyCenterRole()): ?>
        <li>
            <?=
                $form->field($model, 'study_center_id', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown([
                    'forceCache' => TRUE,
                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                ]), ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Center']
                )->label(FALSE);
            ?>
        </li>
        <?php endif; ?>
        <li>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                common\models\Stream::getStreamDropdown([
                    'showBlock' => TRUE,
                    'forceCache' => TRUE,
                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                ]), ['class' => 'chzn-select', 'prompt' => 'Select Block']
                )->label(FALSE);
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
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    common\models\Subject::getSubjectDropdown(NULL, [
                       'forceCache' => TRUE,
                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY 
                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>

            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                    common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>

        </li>
        <?php if($actionId == 'batch'): ?>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'class' => 'c9n-ippt name',
                    'placeholder' => 'Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
        </li>
        <?php endif; ?>
        <?php if($actionId == 'calendar'): ?>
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
        <?php endif; ?>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <?php if($actionId == 'calendar'): ?>
        <li class="action-button">
            <input type="submit" class="button blue small exportCalendarDetail" value="Export" formaction="/modules/study-center/calendar-export">
        </li>
        <li class="action-button">
            <input type="print" class="button blue small printCalendarDetail" value="Print" formaction="/modules/study-center/calendar-print">
        </li>
        <?php endif; ?>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>