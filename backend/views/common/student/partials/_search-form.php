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

<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['StudentSearch']) && !empty($searchParams['StudentSearch'])) ? "style='display:block;'" : "" ?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1" data-index='1'>
         <div class="cop-form--container">  
             <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                            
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
         </div>

         <div class="form-grider design1" data-index='2'>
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

         <div class="form-grider design1" data-index='3'>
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
        
         <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
         <div class="form-grider design1" data-index='4'>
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
         <?php endif; ?>
        
         <div class="form-grider design1" data-index='5'>
         <?php
            $statusArr = common\models\Student::getStatusDropdown();
            if (\Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()) {
                $statusArr = common\models\Student::getOnDemandStatusDropdown();
            }
            ?>
         <div class="cop-form--container">  
             <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                            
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
         </div>

         <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
         <div class="form-grider design1" data-index='6'>
         <div class="cop-form--container">  
             <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                            
                        <?=
                        $form->field($model, 'pay_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Payment Status']
                    )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div> 
         </div>
         <?php endif; ?>

         <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
         <div class="form-grider design1" data-index='7'>
         <div class="cop-form--container">  
             <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <div class="chosen-container chosen-container-single">
                            
                        <?=
                        $form->field($model, 'is_existing_learner', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Existing Learner']
                    )->label(FALSE);
                        ?>
                    </div>
                </div>
            </div> 
         </div>
         <?php endif; ?>
        
         <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
         <div class="form-grider design1" data-index='8'>
             <div class="cop-form--container">
                 <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">      
                   
                        <?=
                            $form->field($model, 'reference_no')->textInput([
                                'placeholder' => 'Reference Number',
                                'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                            ])->label(FALSE)
                        ?>
                     </div>
                 </div>
            </div>
            <?php endif; ?>

        
            <div class="form-grider design1" data-index='9'>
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
            
             <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
             <div class="form-grider design1" data-index='9'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                    
                            <?=
                                $form->field($model, 'mobile_no')->textInput([
                                    'placeholder' => 'Mobile Number',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
             <?php endif; ?>  
            
             <div class="form-grider design1" data-index='11'>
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

             <div class="form-grider design1" data-index='12'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                    
                            <?=
                                $form->field($model, 'father_name')->textInput([
                                    'placeholder' => 'Father Name',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='13'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'mother_name')->textInput([
                                    'placeholder' => 'Mother Name',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='14'>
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

             <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
             <div class="form-grider design1" data-index='15'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'aadhaar_number')->textInput([
                                    'placeholder' => 'Aadhaar Number',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
             <?php endif; ?>

             <div class="form-grider design1" data-index='16'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'short_fee', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    [1 => 'Paid', 2 => 'Unpaid'], ['class' => 'chzn-select', 'prompt' => 'Select Short Fee Status']
                            )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='17'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'doc_status', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList([1 => 'Document Reuploaded', 2 => 'No Document'], ['class' => 'chzn-select', 'prompt' => 'Select Document Status']
                                )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>

             <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()): ?>
             <div class="form-grider design1" data-index='18'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'is_books_sent', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Book Sent']
                                   )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
             <?php endif; ?>

             <div class="form-grider design1" data-index='19'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'is_toc', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select Toc']
                                  )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='20'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='21'>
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

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <div class="form-grider design1" data-index='22'>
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

             <div class="form-grider design1" data-index='23'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'nodal_center', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(\common\models\StudyCenter::getNodalCenters(), ['class' => 'chzn-select', 'prompt' => 'Select Nodal Center']
                                   )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
  
             <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()): ?>   
             <div class="form-grider design1" data-index='24'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'part_admission', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(\common\models\StudyCenter::getNodalCenters(), ['class' => 'chzn-select', 'prompt' => 'Select Part Admission']
                                   )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
             <?php endif; ?>

             <?php if (\Yii::$app->user->hasAccountantRole() || \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>    
                <div class="form-grider design1" data-index='25'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'transaction_id')->textInput([
                                    'placeholder' => 'Transaction ID',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
          

             <div class="form-grider design1" data-index='26'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'transaction_date')->textInput([
                                    'placeholder' => 'Transaction Date',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
             <?php endif; ?>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()):
            ?>

            <div class="form-grider design1" data-index='27'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'from_date')->textInput([
                                    'placeholder' => 'Registration From Date',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='28'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'to_date')->textInput([
                                    'placeholder' => 'Registration To Date',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to_date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
        <?php endif; ?>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()): ?> 
            <div class="form-grider design1" data-index='29'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'exam_from_date')->textInput([
                                    'placeholder' => 'Exam From Date',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 from_date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
          
             <div class="form-grider design1" data-index='30'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'exam_to_date')->textInput([
                                    'placeholder' => 'Exam to Date',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to_date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>
     
        <?php endif; ?>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>

            <div class="form-grider design1" data-index='31'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                     </div>
                 </div>
             </div>
        <?php endif; ?>

        <?php if (\Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?> 
            <div class="form-grider design1" data-index='32'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'admission_type', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(\common\models\search\StudentSearch::admissionType(), ['class' => 'chzn-select', 'prompt' => 'Admission Type']
                                )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
     
        <?php endif; ?>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?> 
            <div class="form-grider design1" data-index='33'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                 </div>
             </div>

             <div class="form-grider design1" data-index='34'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                 </div>
             </div>

             <div class="form-grider design1" data-index='35'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'applied_eservice', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    [1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Is Applied Eservice']
                            )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
             <div class="form-grider design1" data-index='36'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'result_status', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    StudentSearch::getResultStatus(), ['class' => 'chzn-select', 'prompt' => 'Result Status']
                            )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>
 
             <div class="form-grider design1" data-index='37'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                              <?=
                                $form->field($model, 'e_service_id', [
                                    'template' => "{label}\n{input}\n{hint}\n{error}",
                                ])
                                ->dropDownList(
                                    \common\models\Eservice::getEserviceDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select E-service']
                            )->label(FALSE);
                                ?>
                     </div>
                 </div>
             </div>

             <div class="form-grider design1" data-index='38'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                     </div>
                 </div>
             </div>
             <div class="form-grider design1" data-index='39'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                     </div>
                 </div>
             </div>
             <?php endif; ?>
     
             <div class="form-grider design1" data-index='40'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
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
                     </div>
                 </div>
             </div>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasMakerRole()): ?>
            <div class="form-grider design1" data-index='41'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                            <?=
                                $form->field($model, 'master_name')->textInput([
                                    'placeholder' => 'Student Master Name',
                                    'class'      =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 to_date'
                                ])->label(FALSE)
                            ?>
                     </div>
                 </div>
             </div>

        <?php endif; ?>

        <div class="form-grider design1" data-index='42'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                    <?=
                        $form->field($model, 'is_deleted', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList([0 => 'Is Deleted No', 1 => 'Is Deleted Yes',], ['class' => 'chzn-select', 'prompt' => 'Select Is Deleted Status']
                        )->label(FALSE);
                ?>
                     </div>
                 </div>
             </div>
        
             <div class="form-grider design1" data-index='43'>
                <div class="cop-form--container">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                            
                    <?=
                        $form->field($model, 'vos_pay_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            [0 => 'No', 1 => 'Yes'], ['class' => 'chzn-select', 'prompt' => 'Select VOS Payment Status']
                    )->label(FALSE);
                ?>
                     </div>
                 </div>
             </div>
 
        <div class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn btn-primary adm-u-pad20-25 theme-button mb-3', 'type' => 'submit']) ?>
          </div>

        <div class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="btn  adm-u-pad20 ml-3 mr-3 btn-secondary ">Reset</a>
        </div>

        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
            <div class="action-button">
                <input type="submit" class="btn btn-primary adm-u-pad20 theme-button mb-3" value="Export" formaction="/student/export-student">
        </div>

        <?php endif; ?>
      </div>
    <span class="pull-right has-margin-bottom-10"><a href="javascript:;" class="link-blue showMoreFilter more">More advance filter <i class="fa fa-caret-down"></i></a></span>
    <div class="clearfix"></div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
        </div>