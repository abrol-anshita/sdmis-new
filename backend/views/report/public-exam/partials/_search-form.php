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
$showSearchCls = (isset($searchParams['AccountSearchForm']) && array_filter($searchParams['AccountSearchForm'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($isAdmissionReport)): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'stream__block_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Stream::getStreamDropdown([
                            'showBlock' => TRUE,
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($isExamFee)): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' =>true,'isAllowFilter' => 1
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'stream_block_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([StudentExamSubject::APRIL_EXAM => 'April', StudentExamSubject::OCTOBER_EXAM => 'October'], ['class' => 'chzn-select', 'prompt' => 'Select Session']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'state_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\location\State::getStateDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select State']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'district_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select District']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Study Centre']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($isExamFee) || !empty($isTmaFee)): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'course_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php if (!empty($isPractical)): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'is_practical', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Practical']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <?php if (!empty($isTmaFee)): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Enrollment No'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                            'placeholder' => 'To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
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
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'sort', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($list, ['class' => 'chzn-select', 'prompt' => 'Sort']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'sort_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([4 => 'SORT_ASC', 3 => 'SORT_DESC'],['class' => 'chzn-select']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($isRecheckReval)): ?>
            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasDevRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'state_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\location\State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                            )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <?=
                            $form->field($model, 'district_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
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
                            $form->field($model, 'enrollment_no')->textInput([
                                'placeholder' => 'Enrollment Number',
                                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                            ])->label(FALSE)
                        ?>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <div class="chosen-container chosen-container-single">

                            <?=
                            $form->field($model, 'course_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                            )->label(FALSE);
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-grider design1">
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                
                    <?=
                            $form->field($model, 'subject_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(
                                common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
                    
                        
                    </div>
                </div>
            </div>
            <?php if (!$isRecheckReval): ?>
                <div class="form-grider design1">
                    <div class="cop-form--container">
                        <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <?=
                                $form->field($model, 'exam_type', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList([
                                    StudentRecheckSubject::TYPE_ONDEMAND_EXAM => 'On Demand',
                                    StudentRecheckSubject::TYPE_PUBLIC_EXAM => 'Public Exam',
                                ])->label(FALSE);
                            ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Exam From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Exam To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'application_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Application From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'application_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Application To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_year', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                            'disallowStatus' => true,
                            'startCode' => '2022',
                            'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Exam Year']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_month', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([
                            common\models\PublicExamAttendance::APRIL_EXAM => 'April',
                            common\models\PublicExamAttendance::OCTOBER_EXAM => 'October',
                        ], ['class' => 'chzn-select', 'prompt' => 'Exam Month']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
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
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'sort', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($list, ['class' => 'chzn-select', 'prompt' => 'Sort']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="form-group dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'sort_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([4 => 'SORT_ASC', 3 => 'SORT_DESC'],['class' => 'chzn-select']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
            
        <?php endif; ?>

        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1','style'=>'background-color: #2e3281' , 'type' => 'submit']) ?>
            
        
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
                    if($exportCheck == \common\models\StudentRecheckSubject::EXPORT_RECHECK_PUBLIC_EXAM){
                        $link = "/report/public-exam/recheck-fee-export";
                    }elseif($exportCheck == \common\models\StudentRecheckSubject::EXPORT_RE_EVAL_PUBLIC_EXAM){
                        $link = "/report/public-exam/re-eval-fee-export";
                    }elseif($exportCheck == \common\models\StudentRecheckSubject::EXPORT_RECHECK_ON_DEMAND){
                        $link = "/report/public-exam/recheck-fee-export-on-demand";
                    }elseif($exportCheck == \common\models\StudentRecheckSubject::EXPORT_RE_EVAL_ON_DEMAND){
                        $link = "/report/public-exam/re-eval-fee-export-on-demand";
                    }
                }
            ?>
            <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1 exportStudent" style="background-color: #2e3281" value="Export" formaction="<?= $link; ?>">
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 resetForm', 'style'=>'color: #fff', 'type' => 'reset']) ?>
        <?php endif; ?>
       </div>
    </div>
    
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
