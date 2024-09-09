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
<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['BlockDateSearch']) && !empty($searchParams['BlockDateSearch'])) ? "": "hide" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                                $form->field($model, 'regional_code', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select js-regionalCenterFilter', 'prompt' => 'Select Regional Centre']
                                )->label(FALSE);
                        ?>
                    </div>
                  </div>
                </div>
        <?php endif; ?>
        <?php if ((Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) && empty($model->rc_level)) : ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                                $form->field($model, 'study_center_id', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList($studyCenterList, ['class' => 'chzn-select js-dropdownStudyCenterFilter', 'prompt' => 'Select Study Centre']
                                )->label(FALSE);
                        ?>
                    </div>
                  </div>
                </div>
        <?php endif; ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'subject_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'tma_medium_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'tma_allocation_status', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList( $tmaAllocationDropdown,  ['class' => 'chzn-select',]
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'academicYearCode', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList($academicList, ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'blockCode', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($blockCodeList, ['class' => 'chzn-select', 'prompt' => 'Select Block']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a></li>
        </div>
    </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>