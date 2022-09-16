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

$showSearchCls = ((isset($searchParams['PcpBatchSearch']) && !empty($searchParams['PcpBatchSearch'])) || (isset($searchParams['PcpCalendarSearch']) && !empty($searchParams['PcpCalendarSearch']))) ? "style='display:block;'": "";
?>
<div class="filters-wrapper adm-u-pad7_10 " <?= $showSearchCls  ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">

        <?php if(!\Yii::$app->user->hasStudyCenterRole()): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                            $form->field($model, 'academic_year_code', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>    
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
        </div>
            </div>
        </div>  
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
        </div>
            </div>
        </div>  
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
                </div>
            </div>
        </div>  
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
        <?php if($actionId == 'batch'): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'name')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 name',
                            'placeholder' => 'Name',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>  
        <?php endif; ?>
        <?php if($actionId == 'calendar'): ?>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'from_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'From Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>  
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'to_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                            'placeholder' => 'To Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE);
                    ?>
                </div>
            </div>
        </div>  
        <?php endif; ?>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
                <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                <?php if($actionId == 'calendar'): ?>
                        <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1 exportCalendarDetail" value="Export" formaction="/modules/study-center/calendar-export">
                        <input type="print" class="btn theme-button adm-u-pad15_22 text-light printCalendarDetail" value="Print" formaction="/modules/study-center/calendar-print">
                <?php endif; ?>
            </div>
        </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>