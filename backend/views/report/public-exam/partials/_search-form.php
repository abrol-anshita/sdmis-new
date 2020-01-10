<?php

use common\models\report\PublicExamSearch;
use common\models\StudentRecheckSubject;
use common\models\StudentExamSubject;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['AccountSearchForm']) && !empty($searchParams['AccountSearchForm'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (!empty($isAdmissionReport)): ?>
            <li>
                <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\AcademicYear::getAcademicYearDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'stream__block_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\Stream::getStreamDropdown([
                                    'showBlock' => TRUE,
                                    'forceCache' => TRUE,
                                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                                ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (!empty($isExamFee)): ?>
            <li>
                <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\AcademicYear::getAcademicYearDropdown([
                                    'disallowStatus' => true
                                ]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'stream_block_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [StudentExamSubject::APRIL_EXAM => 'April', StudentExamSubject::OCTOBER_EXAM => 'October'], ['class' => 'chzn-select', 'prompt' => 'Select Session']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'state_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'district_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select District']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (!empty($isExamFee) || !empty($isTmaFee)): ?>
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
            <?php if (!empty($isPractical)): ?>
                <li>
                    <?=
                            $form->field($model, 'is_practical', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList([1 => 'Yes']
                                    , ['class' => 'chzn-select', 'prompt' => 'Is Practical']
                            )->label(FALSE);
                    ?>
                </li>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (!empty($isTmaFee)): ?>
            <li>
                <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'enrollment_no', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->textInput(['placeholder' => 'Enrollment No'])->label(FALSE);
                ?>
            </li>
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
        <?php if (!empty($isExamFee) || !empty($isTmaFee)): ?>
            <?php
            $list = [];
            if (!empty($isExamFee)) {
                $list = PublicExamSearch::getSortDropDown(PublicExamSearch::TYPE_EXAM_FEE);
            }
            elseif (!empty($isTmaFee)) {
                $list = PublicExamSearch::getSortDropDown(PublicExamSearch::TYPE_TMA_FEE);
            }
            ?>
            <li>
                <?=
                        $form->field($model, 'sort', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($list
                                , ['class' => 'chzn-select', 'prompt' => 'Sort']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'sort_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([4 => 'SORT_ASC', 3 => 'SORT_DESC']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (!empty($isRecheckReval)): ?>
            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                <li>
                    <?=
                            $form->field($model, 'state_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                    common\models\location\State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                            )->label(FALSE);
                    ?>
                </li>
                <li>
                    <?=
                            $form->field($model, 'district_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                    common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
                            )->label(FALSE);
                    ?>
                </li>
            <?php endif; ?>
            <li>
                <?=
                        $form->field($model, 'exam_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([
                            StudentRecheckSubject::TYPE_ONDEMAND_EXAM => 'On Demand',
                            StudentRecheckSubject::TYPE_PUBLIC_EXAM => 'Public Exam',
                                ]
                               // , ['class' => 'chzn-select', 'prompt' => 'Exam Type']
                        )->label(FALSE);
                ?>
            <?php // echo
//                    $form->field($model, 'block_code', [
//                        'template' => "{label}\n{input}\n{hint}\n{error}",
//                    ])
//                    ->dropDownList(
//                            [common\models\Block::STREAM_1BLOCK_1_CODE => 'Stream 1 Block 1',
//                             common\models\Block::STREAM_1BLOCK_2_CODE => 'Stream 1 Block 2', 
//                             common\models\Block::STREAM_3BLOCK_1_CODE => 'Stream 3 Block 1',
//                             common\models\Block::STREAM_3BLOCK_2_CODE => 'Stream 3 Block 2',
//                             common\models\Block::STREAM_4BLOCK_1_CODE => 'Stream 4 Block 1',
//                             common\models\Block::STREAM_4BLOCK_2_CODE => 'Stream 4 Block 2',
//                            ],
//                            ['class' => 'chzn-select', 'prompt' => 'Select Block']
//                    )->label(FALSE);
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'exam_from_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'Exam From Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'exam_to_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'Exam To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
         <li>
            <?=
            $form->field($model, 'application_from_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'Application From Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'application_to_date')->textInput([
                'class' => 'c9n-ippt from__date',
                'placeholder' => 'Application To Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
                <?=
                        $form->field($model, 'exam_year', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                                'disallowStatus' => true,
//                                'forceCache' => TRUE,
//                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
                                'isAllowFilter' => 1])
                                , ['class' => 'chzn-select', 'prompt' => 'Exam Year']
                        )->label(FALSE);
                ?>
        </li>
        <li>
                <?=
                        $form->field($model, 'exam_month', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([
                            common\models\PublicExamAttendance::APRIL_EXAM => 'April',
                            common\models\PublicExamAttendance::OCTOBER_EXAM => 'October',
                                ]
                                , ['class' => 'chzn-select', 'prompt' => 'Exam Month']
                        )->label(FALSE);
                ?>
        </li>
         <?php
            $list = [];
            if (!empty($isRecheckReval)) {
                $list = PublicExamSearch::getSortDropDown(PublicExamSearch::TYPE_RECHECK_FEE);
            }
            if (!empty($isRecheckReval)) {
                $list = PublicExamSearch::getSortDropDown(PublicExamSearch::TYPE_REEVAL_FEE);
            }
            ?>
        <?php if (empty($isRecheckReval)): ?>
            <li>
                <?=
                        $form->field($model, 'sort', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($list
                                , ['class' => 'chzn-select', 'prompt' => 'Sort']
                        )->label(FALSE);
                ?>
            </li>
            <li>
                <?=
                        $form->field($model, 'sort_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([4 => 'SORT_ASC', 3 => 'SORT_DESC']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
            
        <?php endif; ?>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <?php if (!empty($isExamFee) || !empty($isTmaFee) || $isRecheckReval): ?>
            <?php
            $link = '#';
            if (!empty($isExamFee)) {
                if (!empty($subjectExport)) {
                    $link = "/report/public-exam/exam-fee-subject-wise-export";
                }
                else {
                    $link = "/report/public-exam/exam-fee-export";
                }
            }
            elseif (!empty($isTmaFee)) {
                $link = "/report/public-exam/tma-export";
            }elseif ($isRecheckReval) {
                if($isRecheckReval == \common\models\StudentRecheckSubject::TYPE_RECHECK){
                    $link = "/report/public-exam/recheck-fee-export";
                }else{
                    $link = "/report/public-exam/re-eval-fee-export";
                }
            }
            ?>
            <li class="action-button">
                <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= $link; ?>">
            </li>
            <li class="action-button">
               <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
           </li>
        <?php endif; ?>

    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>

