<?php
use common\models\Student;

$searchParams = Yii::$app->request->queryParams;
// $showSearchCls = (isset($searchParams['AgniveerSearch']) && array_filter($searchParams['AgniveerSearch'])) ? "" : "hide";
$this->registerJs('CommonStudentController.createUpdate();');
$form = yii\bootstrap\ActiveForm::begin([
    'action' => \yii\helpers\Url::toRoute(['student/agniveer-students']),
    'method' => 'GET',
    'options' => [
        'autocomplete' => 'off',
        'id' => 'StudentSearchForm',
    ]
]);
?>
<div class="filters-wrapper adm-u-pad7_10">
    
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton studentSummaryFilters">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">

                        <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\AcademicYear::getAcademicYearsForFilter([
                            'disallowStatus' => true,
                            'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">

                        <?=
                        $form->field($model, 'stream_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            common\models\Stream::getStreamDropdown([
                                'showBlock' => TRUE,
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                            ]),  ['class' => 'chzn-select', 'prompt' => 'Select stream']
                        )->label(FALSE);
                        ?>
                    </div>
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
                            common\models\Course::getCourseDropdown(), ['class' => 'chzn-select js-agniveer-courseCode', 'prompt' => 'Select Course']
                        )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (\Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRegionalCenterRole() || \Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">

                        <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">

                        <?=
                        $form->field($model, 'study_center_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([], ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Center']
                        )->label(FALSE);
                        ?>
                    </div>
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


                    <?=
                        $form->field($model, 'name')->textInput([
                            'placeholder' => 'Student Name',
                            'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <?php if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                    <?=
                        $form->field($model, 'email')->textInput([
                            'placeholder' => 'Email',
                            'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                        ])->label(FALSE)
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
                        ->dropDownList(
                            common\models\Subject::getSubjectDropdown(null,[
                                'isAgniveerSecAndSrSec'=> true,
                                'joinWithCourseGroupSubject' => 'innerJoin',
                                'joinWithCourseGroup' => 'innerJoin',
                                'isSpecialCategory' => [Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY],
                                
                            ]), ['class' => 'chzn-select js-agniveer-subjectCode', 'prompt' => 'Select Subject']
                       )->label(FALSE);
                  ?>
                  
                       
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">

                        <?=
                        $form->field($model, 'trade_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Trade::getTradeDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Trade']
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
                        $form->field($model, 'tmaMarksAwarded', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])->dropDownList(['no' => 'TMA Not Marked', 'yes' => 'TMA Marked',], ['class' => 'chzn-select', 'prompt' => 'Select TMA Marked']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                    <?=
                        $form->field($model, 'theoryMarksAwarded', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])->dropDownList(['no' => 'Theory Not Marked', 'yes' => 'Theory Marked',], ['class' => 'chzn-select', 'prompt' => 'Select Theory Marked']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">

                    <?=
                        $form->field($model, 'practicalMarksAwarded', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])->dropDownList(['no' => 'Practical Not Marked', 'yes' => 'Practical Marked',], ['class' => 'chzn-select', 'prompt' => 'Select Practical Marked']
                        )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>

        <div class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3 studentSearchBtn', 'type' => 'submit']) ?>
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary  ">Reset</a>
            <input type="submit" class="btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3  theme-button" value="Export"
                formaction="/student/export-agniveer-data" />
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>