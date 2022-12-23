<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentResultCorrectionSearchForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);
$this->registerJs('StudentEserviceController.fromDatePicker();');
$this->registerJs('StudentEserviceController.toDatePicker();');
$this->registerJs('StudentEserviceController.approvedFromDatePicker();');
$this->registerJs('StudentEserviceController.approvedToDatePicker();');
$ResultCorrectionList = common\models\ResultCorrection::getList([
                    'forceCache' => TRUE,
                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                ]);

$showSearchCls = (isset($searchParams['StudentResultCorrectionSearch']) && array_filter($searchParams['StudentResultCorrectionSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'result_correction_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($ResultCorrectionList, ['class' => 'chzn-select', 'prompt' => 'Select Result Correction'])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                   <?=
                        $form->field($model, 'request_id')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Request Id'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?php
                        $statusArr = common\models\StudentResultCorrection::getStatus();
                    ?>
                    <?=
                        $form->field($model, 'status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            $statusArr, ['class' => 'chzn-select', 'prompt' => 'Select Request Status']
                            )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
                
       
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
           
            <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Subject::getAllSubjectDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                        )->label(FALSE);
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
                            'placeholder' => 'Request From Date'
                        ])->label(FALSE);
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
                            'placeholder' => 'Request To Date'
                        ])->label(FALSE)
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                        'disallowStatus' => true,
                        'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
                    ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               
                    <?=
                        $form->field($model, 'stream_code', [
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
                   
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
               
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
                   
                </div>
            </div>
        </div>
                
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?php
                        $statusArr = common\models\Student::getStatusDropdown();
                        
                    ?>
                    <?=
                        $form->field($model, 'application_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            $statusArr, ['class' => 'chzn-select', 'prompt' => 'Select Application Status']
                     )->label(FALSE);
                    ?>
                   
                </div>
            </div>
        </div>
                
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'approved_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 approved_from__date',
                            'placeholder' => 'Approved From Date'
                        ])->label(FALSE)
                    ?>
                   
                </div>
            </div>
        </div>
                
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'approved_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 approved_to__date',
                            'placeholder' => 'Approved To Date',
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
                        $form->field($model, 'student_name')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 ',
                            'placeholder' => 'Student Name',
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
                        $form->field($model, 'reference_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 ',
                            'placeholder' => 'Reference Number',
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
                        $form->field($model, 'enrollment_no')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 ',
                            'placeholder' => 'Enrollment Number',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                   
                </div>
            </div>
        </div>
                

        <div class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3', 'type' => 'submit']) ?>

            <a href="<?= yii\helpers\Url::toRoute(['/'.Yii::$app->request->getPathInfo()]) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Reset</a>
        </div>


    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>