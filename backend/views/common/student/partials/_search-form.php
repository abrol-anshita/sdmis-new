<?php
use common\models\User;
use common\models\Role;
use common\models\search\StudentSearch;
use common\models\Student;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;
$form = yii\bootstrap\ActiveForm::begin([
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off',
                'id' => 'StudentSearchForm',
            ]
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['StudentSearch']) && !empty($searchParams['StudentSearch'])) ? "style='display:block;'" : "" ?>>
    <ul class="studentSummaryFilters">
        <li data-index='1'>
            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                                'disallowStatus' => true,
                                'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
        </li> 
        <li data-index='2'> 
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
        </li>
        <li data-index='3'>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li data-index='4'>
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
        <li data-index='5'>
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
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li data-index='6'>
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
            <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasMPDDRole()): ?>
            <li data-index='7'>
                <?=
                        $form->field($model, 'is_existing_learner', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Existing Learner']
                        )->label(FALSE);
                ?>
            </li> 
        <?php endif; ?>
        <li data-index='8'>
            <?=
            $form->field($model, 'reference_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Reference Number',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='9'>
            <?=
            $form->field($model, 'enrollment_no')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Enrollment Number',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li data-index='10'>
                <?=
                $form->field($model, 'mobile_no')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Mobile',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li data-index='11'>
            <?=
            $form->field($model, 'name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Student Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='12'>
            <?=
            $form->field($model, 'father_name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Father Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li data-index='13'>
            <?=
            $form->field($model, 'mother_name')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Mother Name',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li  data-index='14'>
            <?=
            $form->field($model, 'email')->textInput([
                'class' => 'c9n-ippt',
                'placeholder' => 'Email',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li data-index='15'>
                <?=
                $form->field($model, 'aadhaar_number')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Aadhaar Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li data-index='16'>
            <div class="cog-select">
                <?=
                        $form->field($model, 'short_fee', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([1 => 'Paid', 2 => 'Unpaid'], ['class' => 'chzn-select', 'prompt' => 'Select Short Fee Status']
                        )->label(FALSE);
                ?>
            </div>
        </li>
        <li data-index='17'>
            <div class="cog-select">
                <?=
                        $form->field($model, 'doc_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([1 => 'Document Reuploaded', 2 => 'No Document'], ['class' => 'chzn-select', 'prompt' => 'Select Document Status']
                        )->label(FALSE);
                ?>
            </div>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()): ?>
            <li data-index='18'>
                <?=
                        $form->field($model, 'is_books_sent', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Book Sent']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>

        <li data-index='19'>
            <?=
                    $form->field($model, 'is_toc', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Toc']
                    )->label(FALSE);
            ?>
        </li>
        <li data-index='20'>
            <?=
                    $form->field($model, 'previous_board', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Board::getBoardDropdown(NULL, [
                                'forceCache' => TRUE,
                                'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                            ]), ['class' => 'chzn-select', 'prompt' => 'Select Board']
                    )->label(FALSE);
            ?>
        </li>
        <li data-index='21'>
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
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li  data-index='22'>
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

            <li  data-index='23'>
                <?=
                        $form->field($model, 'nodal_center', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(\common\models\StudyCenter::getNodalCenters(), ['class' => 'chzn-select', 'prompt' => 'Select Nodal Center']
                        )->label(FALSE);
                ?>
            </li>  
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()): ?> 
            <li data-index='24'>
                <?=
                        $form->field($model, 'part_admission', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Part Admission']
                        )->label(FALSE);
                ?>
            </li> 
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAccountantRole() || \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>    
            <li data-index='25'>
                <?=
                $form->field($model, 'transaction_id')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Transaction ID'
                ])->label(FALSE);
                ?>
            </li>
            <li data-index='26'>
                <?=
                $form->field($model, 'transaction_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Transaction Date'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()):
            ?>
            <li data-index='27'>
                <?=
                $form->field($model, 'from_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Registration From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
            <li data-index='28'>
                <?=
                $form->field($model, 'to_date')->textInput([
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'Registration To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()): ?> 
            <li  data-index='29'>
                <?=
                $form->field($model, 'exam_from_date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Exam From Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
            <li  data-index='30'>
                <?=
                $form->field($model, 'exam_to_date')->textInput([
                    'class' => 'c9n-ippt to__date',
                    'placeholder' => 'Exam To Date',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>    
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li   data-index='31'>
                <?=
                        $form->field($model, 'state_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\location\State::getStateDropdown([
                                    'forceCache' => TRUE,
                                    'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                                ]), ['class' => 'chzn-select', 'prompt' => 'Select State']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?> 
            <li data-index='32'>
                <div class="cog-select">
                    <?=
                            $form->field($model, 'admission_type', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(\common\models\search\StudentSearch::admissionType(), ['class' => 'chzn-select', 'prompt' => 'Admission Type']
                            )->label(FALSE);
                    ?>
                </div>
            </li>
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?> 
            <li data-index='33'>
                <div>
                    <?=
                            $form->field($model, 'verified_by', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(User::getUserDropdown([
                                'roleId' => [Role::ROLE_VERIFIER, Role::ROLE_NEPIA_CHECKER, Role::ROLE_ONDEMAND_CHECKER]
                            ]), ['class' => 'chzn-select', 'prompt' => 'Verified By']
                            )->label(FALSE);
                    ?>
                </div>
            </li>
            <li data-index='34'>
                <div>
                    <?=
                            $form->field($model, 'approved_by', [
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])
                            ->dropDownList(User::getUserDropdown([
                                'roleId' => [Role::ROLE_SUPERADMIN, Role::ROLE_ADMIN, Role::ROLE_SUBADMIN, Role::ROLE_MAKER, Role::ROLE_NEPIA_MAKER, Role::ROLE_ONDEMAND_MAKER]
                            ]), ['class' => 'chzn-select', 'prompt' => 'Approved By']
                            )->label(FALSE);
                    ?>
                </div>
            </li>
            <li data-index='35'>
                <?=
                        $form->field($model, 'applied_eservice', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Applied Eservice']
                        )->label(FALSE);
                ?>
            </li>
            <li data-index='36'>
                <?=
                        $form->field($model, 'result_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                StudentSearch::getResultStatus(), ['class' => 'chzn-select', 'prompt' => 'Result Status']
                        )->label(FALSE);
                ?>
            </li>
            <li data-index='37'>
                <?=
                        $form->field($model, 'e_service_id', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                \common\models\Eservice::getEserviceDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select E-service']
                        )->label(FALSE);
                ?>
            </li>
            <li data-index='38'>
                <?=
                        $form->field($model, 'marksheet_received', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [
                                    Student::MARSHEET_RECEIVED_YES => 'Received', 
                                    Student::MARSHEET_RECEIVED_NO => 'Not Received'
                                ], ['class' => 'chzn-select', 'prompt' => 'Failed Marksheet Status']
                        )->label(FALSE);
                ?>
            </li>
            <li data-index='39'>
                <?=
                        $form->field($model, 'admission_category', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [
                                Student::ADMISSION_TYPE_DOMESTIC => 'Domestic', 
                                Student::ADMISSION_TYPE_FOREIGN => 'Foreign'
                                ], ['class' => 'chzn-select', 'prompt' => 'Admission Category']
                        )->label(FALSE);
                ?>
            </li>
            <li data-index='40'>
                <?=
                        $form->field($model, 'form_step', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [
                                    1 => '1', 
                                    2 => '2',
                                    3 => '3',
                                    4 => '4',
                                    5 => '5',
                                ], ['class' => 'chzn-select', 'prompt' => 'Form Step']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasMakerRole()): ?>
            <li data-index='41'>
                <?=
                $form->field($model, 'master_name')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Student Master Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        
        <li data-index='42'>
            <div class="cog-select">
                <?=
                        $form->field($model, 'is_deleted', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([0 => 'Is Deleted No', 1 => 'Is Deleted Yes',], ['class' => 'chzn-select', 'prompt' => 'Select Is Deleted Status']
                        )->label(FALSE);
                ?>
            </div>
        </li>
        <li data-index='43'>
            <div class="cog-select">
                <?=
                        $form->field($model, 'vos_pay_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select VOS Payment Status']
                        )->label(FALSE);
                ?>
            </div>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <li class="action-button">
                <input type="submit" class="button blue small exportStudent" value="Export" formaction="/student/export-student">
            </li>
        <?php endif; ?>
    </ul>
    <span class="pull-right has-margin-bottom-10"><a href="javascript:;" class="link-blue showMoreFilter more">More advance filter <i class="fa fa-caret-down"></i></a></span>
    <div class="clearfix"></div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>