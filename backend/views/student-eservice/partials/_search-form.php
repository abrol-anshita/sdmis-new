<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'StudentEserviceSearchForm',
    'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
    'method' => 'GET',
]);
$this->registerJs('StudentEserviceController.fromDatePicker();');
$this->registerJs('StudentEserviceController.toDatePicker();');
$this->registerJs('StudentEserviceController.approvedFromDatePicker();');
$this->registerJs('StudentEserviceController.approvedToDatePicker();');
$this->registerJs('StudentEserviceController.exportReport();');
$this->registerJs('StudentEserviceController.exportAddressReport();');
$eserviceList = common\models\Eservice::getList([
                    'forceCache' => TRUE,
                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                ]);
if(Yii::$app->user->hasEvalVerifierRole()
                || Yii::$app->user->hasEvalApproverRole()){
    $eserviceList = common\models\Eservice::getChangeList();
}

if(Yii::$app->user->hasStudentEserviceViewerRole()){
    $eserviceList = common\models\Eservice::getMMList();
}

?>

<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['StudentEserviceSearch']) && !empty($searchParams['StudentEserviceSearch'])) ? "style='display:block;'": "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'eservice_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($eserviceList, ['class' => 'chzn-select', 'prompt' => 'Select EService'])->label(FALSE)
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
                  $statusArr = common\models\StudentEservice::getStatus();
                   if (Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasSOSSSRole()) {
                  unset($statusArr[1]);
                 }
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
                <?php if(Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
             
                    <?=
                        $form->field($model, 'result_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Student::getExamAppearedDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select', 'prompt' => 'Select Exam Status']
                        )->label(FALSE);
                    ?>
                      <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                  <?php if(Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                    ?>
                      <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                   <?=
                        $form->field($model, 'from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Request From Date'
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
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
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
//                                'forceCache' => TRUE,
//                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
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
               
                    <?=
                        $form->field($model, 'result_declared', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Student::getResultDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select', 'prompt' => 'Select Result Declared']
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
                if (\Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()) {
                    $statusArr = common\models\Student::getOnDemandStatusDropdown();
                }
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
                <?php
                $statusArr = common\models\Student::getStatusDropdown();
                if (\Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()) {
                    $statusArr = common\models\Student::getOnDemandStatusDropdown();
                }
                ?>
                    <?=
                        $form->field($model, 'approved_from_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from_date',
                            'placeholder' => 'Approved From Date'
                        ])->label(FALSE)
                    ?>
                   
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php
                $statusArr = common\models\Student::getStatusDropdown();
                if (\Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()) {
                    $statusArr = common\models\Student::getOnDemandStatusDropdown();
                }
                ?>
                    <?=
                        $form->field($model, 'approved_to_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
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
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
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
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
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
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                            'placeholder' => 'Enrollment Number',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
                   
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?php
                $statusArr = common\models\Eservice::getDeliveryType()
                ?>
                   <?=
                        $form->field($model, 'delivery_mode', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            $statusArr, ['class' => 'chzn-select', 'prompt' => 'Select Delivery Mode']
                     )->label(FALSE);
                    ?>
                   
                </div>
            </div>
        </div>

        <div class="action-button">
        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3', 'type' => 'submit']) ?>
      
      <?= \yii\helpers\Html::submitButton('Export', ['class' => 'btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary   eservice_export']) ?>


      <?= \yii\helpers\Html::submitButton('Address', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-3 mb-3 eservice_address_export']) ?>


      <a href="<?= yii\helpers\Url::toRoute(['/'.Yii::$app->request->getPathInfo()]) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary ">Reset</a>
        </div>


     </div>
 </div>

           
     
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>