<?php
$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off',
                'id' => 'ObeStudentSearchForm',
            ]
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['ObeStudentSearch']) && !empty($searchParams['ObeStudentSearch'])) ? "style='display:block;'" : "" ?>>
    <ul class="studentSummaryFilters">
        <li data-index='1'>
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
        </li>
        
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <li data-index='2'>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                                    'forceCache' => TRUE,
                                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY]), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Center']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
            
        <li data-index='3'>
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
        </li>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <li data-index='4'>
                <?=
                        $form->field($model, 'pay_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Payment Status']
                        )->label(FALSE);
                ?>
            </li>
            <?php endif;?>
        
        <li data-index='5'>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment Number',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        
        <li data-index='6'>
            <?=
            $form->field($model, 'name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Student Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='7'>
            <?=
            $form->field($model, 'father_name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Father Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='8'>
            <?=
            $form->field($model, 'mother_name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Mother Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <li data-index='9'>
                <?=
                $form->field($model, 'aadhaar_number')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Aadhaar Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
            <li  data-index='10'>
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

            <li  data-index='11'>
                <?=
                        $form->field($model, 'nodal_center', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\StudyCenter::getNodalCenters(), ['class' => 'chzn-select', 'prompt' => 'Select Nodal Center']
                        )->label(FALSE);
                ?>
            </li>  
        <?php endif; ?>
        
        
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()):
            ?>
            <li data-index='12'>
                <?=
                $form->field($model, 'from_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Registration From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
            <li data-index='13'>
                <?=
                $form->field($model, 'to_date')->textInput([
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'Registration To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        
       
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
        <li class="action-button">
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="/student/export-student">
        </li>
    </ul>
    <span class="pull-right has-margin-bottom-10"><a href="javascript:;" class="link-blue showMoreFilter more">More advance filter <i class="fa fa-caret-down"></i></a></span>
    <div class="clearfix"></div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>