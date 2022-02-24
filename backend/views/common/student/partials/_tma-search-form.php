<?php

$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
$tmaEvaluationStatusList = common\models\StudentSubject::getTmaEvaluationStatus();
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TmaSearchForm',
            'action' => (isset($url) && !empty($url)) ? yii\helpers\Url::toRoute([$url]) : '',
            'method' => 'GET',
        ]);
$academicYearList = \common\models\AcademicYear::getAllAcademicYears([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY,
                            'startCode' => date('Y') - 5,
                            'streamCode' => \common\models\Stream::STREAM_1CODE
                        ]);


?>
<div class="filters-wrapper" <?= (isset($searchParams['TmaSearch']) && !empty($searchParams['TmaSearch'])) ? "style='display:block;'" : "" ?>>
    <ul>
       <?php if($type != \common\models\Student::TMA_CURRENT_SESSION): ?>
        <li>
            <?=
                $form->field($model, 'academic_year_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($academicYearList, ['class' => 'chzn-select', 'prompt' => 'Select Academic Year','disabled']
                )->label(FALSE);
            ?>
        </li> 
        <?php endif; ?>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li>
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
         <?php if($type != \common\models\Student::TMA_CURRENT_SESSION): ?>
        <li>
            <?=
                $form->field($model, 'block_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Block::getBlockStreamDropdown([
                            'showBlock' => TRUE,
                            'forceCache' => TRUE,
                            'streamCode' => common\models\Stream::STREAM_1CODE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Stream']
                )->label(FALSE);
            ?>
        </li>
         <?php endif; ?>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        common\models\Course::getCourseDropdown([
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select course-code', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'enrollment_no')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Enrollment Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'reference_no')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Reference Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'name')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Student Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'father_name')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Father Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'mother_name')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Mother Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li>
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
        <?php endif; ?>
        <li>
            <?=
                $form->field($model, 'subject_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(common\models\Subject::getSubjectDropdown(
                    null,[
                        'isSubjectExpertSubjectOnly'=>'innerJoin',
                        'subjectExpertId'=> $model->subject_expert_id,
                    ]), ['class' => 'chzn-select dropdownSubject', 'prompt' => 'Select Subject']
                )->label(FALSE);
            ?>
        </li>
        <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
        <li>
            <?=
                $form->field($model, 'is_pcp_student', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [ 0 => 'Self', 1 => 'Mapped'], ['class' => 'chzn-select js-mappedStudentSearch', 'prompt' => 'Select Student Type']
                )->label(FALSE);
            ?>
        </li>
        <!-- <//?= $form->field($model, 'is_pcp_student')->hiddenInput(['class'=>'js-mappedStudentSearch','value' => 0])->label(false); ?> -->
        <?php endif; ?>
        <?php if (Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()): ?>
            <li>
                <?=
                    $form->field($model, 'tma_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($tmaStatusList, ['class' => 'chzn-select', 'prompt' => 'Select TMA Status']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li>
            <?=
                $form->field($model, 'tma_evaluation_status', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList($tmaEvaluationStatusList, ['class' => 'chzn-select', 'prompt' => 'Select TMA Evaluation Status']
                )->label(FALSE);
            ?>
        </li>
    </ul>
    <ul>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li> 
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/' . Yii::$app->request->getPathInfo()]) ?>" class="button grey small has-margin-left-10">Reset</a>
        </li>
        <?php if($type == \common\models\Student::TMA_CURRENT_SESSION){
           $export_class =  'tma_export';
           $print_class = 'tma_report';
        }elseif($type == common\models\Student::TMA_PREVIOUS_YEAR){
            $export_class =  'tma_previous_export';
            $print_class = 'tma_previous_report';
        }else{
            $export_class ='tma_late_export';
            $print_class = 'tma_late_report';
        }?>

        <?php if($export && !Yii::$app->user->hasSubjectExpertRole()){ ?>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Export', ["class" => "button blue small $export_class"]) ?>
        </li>
         <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Print', ["class" => "button blue small $print_class"]) ?>
        </li>
        <?php }?>  

    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
