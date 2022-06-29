<?php
$searchParams = Yii::$app->request->queryParams;

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);
$tmaAllocatedList = \common\models\StudentSubject::getTmaAllocatedUnAllocated();
$academicList = common\models\AcademicYear::getAcademicYearsForFilter();
$blockCodeList = common\models\Block::getBlockStreamDropdown(['streamCode' => common\models\Stream::STREAM_1CODE]);
$this->registerJs('TmaAllocationController.createUpdate();');

$tmaAllocationDropdown = \yii\helpers\ArrayHelper::merge([
        common\models\search\TmaReAllocationSearch::TMA_ALLOCATION_STATUS_NO_SELECTION => 'Select Allocation Status'
    ], 
    \common\models\StudentSubject::getTmaAllocatedUnAllocated()
);

$route = ['tma-student-re-allocation-subject-list', 'TmaReAllocationSearch[rc_level]' => $model->rc_level];
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'BlockDateForm',
            'action' => \yii\helpers\Url::toRoute($route),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['BlockDateSearch']) && !empty($searchParams['BlockDateSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <?php if (Yii::$app->user->hasAdminRole()): ?>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select js-regionalCenterFilter', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
            ?>
        </li>
        <?php endif; ?>
        <?php if ((Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) && empty($model->rc_level)) : ?>
        <li>
            <?=
                    $form->field($model, 'study_center_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($studyCenterList, ['class' => 'chzn-select js-dropdownStudyCenterFilter', 'prompt' => 'Select Study Centre']
                    )->label(FALSE);
            ?>
        </li>
        <?php endif; ?>
        <li>
            <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'tma_medium_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                    )->label(FALSE);
            ?>
        </li>

        <li>
            <?=
                    $form->field($model, 'tma_allocation_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList( $tmaAllocationDropdown,  ['class' => 'chzn-select',]
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'academicYearCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($academicList, ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'blockCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($blockCodeList, ['class' => 'chzn-select', 'prompt' => 'Select Block']
                    )->label(FALSE);
            ?>
        </li>
        
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="small button grey">Reset</a></li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
